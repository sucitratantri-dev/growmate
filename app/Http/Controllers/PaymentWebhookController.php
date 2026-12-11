<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\InventoryMovement;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\CommissionService;

class PaymentWebhookController extends Controller
{
    public function midtrans(
        Request $request,
        MidtransService $service
    ) {

        abort(410, 'Midtrans dinonaktifkan. Rekonsiliasi transaksi lama secara manual.');
        $data = $request->all();

        abort_unless(
            $service->validSignature($data),
            403
        );

        // Verify the actual status with the payment provider; the signed notification
        // does not cryptographically bind all status fields.
        $verified = $service->confirmedStatus((string)($data['order_id'] ?? ''));
        abort_unless(($verified['order_id'] ?? null) === ($data['order_id'] ?? null), 422);
        $data = $verified;

        DB::transaction(function () use ($data) {

            // Lock order to prevent duplicate processing

            $order = Order::where(
                'order_number',
                $data['order_id'] ?? ''
            )
                ->lockForUpdate()
                ->firstOrFail();

            $payment = $order->payment()
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                is_numeric($data['gross_amount'] ?? null)
                && number_format(
                    (float) $data['gross_amount'],
                    2,
                    '.',
                    ''
                ) === number_format(
                    (float) $order->total,
                    2,
                    '.',
                    ''
                ),
                422
            );

            $status =
                $data['transaction_status'] ?? 'pending';

            $isPaid =
                $status === 'settlement'
                || (
                    $status === 'capture'
                    && ($data['fraud_status'] ?? '') === 'accept'
                );

            // Jangan memproses pembayaran sukses dua kali

            // A verified refund event must be handled before the paid idempotency guard.
            if (in_array($status, ['refund','partial_refund'], true)) {
                if (!in_array($order->payment_status,['paid','refund_review'],true)) return;
                if ($status === 'refund' && isset($data['refund_amount']) && is_numeric($data['refund_amount']) && (float)$data['refund_amount'] === (float)$order->total) {
                    foreach ($order->sellerOrders()->lockForUpdate()->get() as $so) {
                        app(CommissionService::class)->reverse($so,'Refund penuh terkonfirmasi oleh Midtrans.');
                        $so->statusHistories()->create(['old_status'=>$so->status,'new_status'=>'refunded','actor_type'=>'system','description'=>'Refund penuh terkonfirmasi oleh Midtrans.']);
                        $so->update(['status'=>'refunded']);
                        $so->shipment?->update(['status'=>'refunded']);
                        $so->disputes()->whereIn('status',['open','reviewing','escalated'])->update(['status'=>'resolved','resolved_at'=>now(),'admin_response'=>'Refund penuh terkonfirmasi oleh Midtrans.']);
                    }
                    $order->update(['payment_status'=>'refunded','status'=>'refunded']);
                    \App\Models\AdminActivityLog::record('refund_verified',null,null,'Refund penuh pesanan terkonfirmasi. Stok tidak dikembalikan otomatis.',['order_id'=>$order->id]);
                } else {
                    foreach ($order->sellerOrders()->lockForUpdate()->get() as $so) app(CommissionService::class)->hold($so);
                    if($order->payment_status!=='refund_review') \App\Models\AdminActivityLog::record('refund_review',null,null,'Refund sebagian atau nominal belum terverifikasi; komisi ditahan.',['order_id'=>$order->id]);
                    $order->update(['payment_status'=>'refund_review']);
                }
                $payment->update(['status'=>$status,'raw_response'=>$data]);
                return;
            }
            if (in_array($order->payment_status,['paid','refunded','refund_review'],true)) return;

            // =========================================
            // PAYMENT SUCCESS
            // =========================================

            if ($isPaid) {

                $order->load([
                    'items',
                    'sellerOrders.shipment',
                ]);

                $quantities = $order->items
                    ->groupBy('product_id')
                    ->map(fn ($items) =>
                        $items->sum('quantity')
                    );

                $products = Product::whereIn(
                    'id',
                    $quantities->keys()
                )
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                // Validasi stok sebelum pengurangan

                foreach ($quantities as $id => $quantity) {

                    $product = $products->get($id);

                    if (
                        !$product ||
                        $product->stock < $quantity
                    ) {
                        throw new \RuntimeException(
                            'Pembayaran diterima, tetapi stok tidak mencukupi. Transaksi membutuhkan rekonsiliasi Admin.'
                        );
                    }
                }

                // Reduce stock

                foreach ($order->items as $item) {

                    $product = $products->get(
                        $item->product_id
                    );

                    $product->decrement(
                        'stock',
                        $item->quantity
                    );

                    InventoryMovement::create([
                        'product_id' => $product->id,

                        'type' => 'out',

                        'quantity' => $item->quantity,

                        'reference' =>
                            'Order ' . $order->order_number,

                        'notes' => 'Penjualan marketplace',
                    ]);
                }

                // Update main order

                $order->update([
                    'payment_status' => 'paid',
                    'status' => 'processing',
                ]);

                app(CommissionService::class)
                    ->recordPaidOrder($order);

                // Update each seller order

                foreach ($order->sellerOrders as $sellerOrder) {

                    $oldStatus = $sellerOrder->status;

                    $sellerOrder->update([
                        'status' => 'processing',
                    ]);

                    $sellerOrder->shipment?->update([
                        'status' => 'processing',
                    ]);

                    $sellerOrder->statusHistories()->create([
                        'changed_by' => null,

                        'old_status' => $oldStatus,

                        'new_status' => 'processing',

                        'actor_type' => 'system',

                        'description' =>
                            'Pembayaran berhasil dikonfirmasi.',
                    ]);
                }

            }

            // =========================================
            // EXPIRED OR FAILED PAYMENT
            // =========================================

            elseif (
                in_array($status, [
                    'expire',
                    'cancel',
                    'deny',
                ])
            ) {

                $order->update([
                    'payment_status' => $status,
                    'status' => 'cancelled',
                ]);

                foreach ($order->sellerOrders as $sellerOrder) {

                    if (
                        $sellerOrder->status === 'cancelled'
                    ) {
                        continue;
                    }

                    $oldStatus = $sellerOrder->status;

                    $sellerOrder->update([
                        'status' => 'cancelled',
                    ]);

                    $sellerOrder->shipment?->update([
                        'status' => 'cancelled',
                    ]);

                    $sellerOrder->statusHistories()->create([
                        'changed_by' => null,

                        'old_status' => $oldStatus,

                        'new_status' => 'cancelled',

                        'actor_type' => 'system',

                        'description' =>
                            'Pembayaran dibatalkan atau kedaluwarsa.',
                    ]);
                }
            }

            // UPDATE PAYMENT RECORD

            $payment->update([
                'status' => $status,
                'raw_response' => $data,
            ]);

        });

        return response()->json([
            'ok' => true,
        ]);
    }
}
