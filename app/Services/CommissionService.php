<?php

namespace App\Services;

use App\Models\Order;
use App\Models\SellerOrder;
use App\Models\PlatformCommission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CommissionService
{
    // ==============================
    // HITUNG KOMISI PRODUK
    // ==============================

    public function calculate(
        float $subtotal,
        float $rate
    ): array {

        $commission = round(
            $subtotal * $rate / 100,
            0,
            PHP_ROUND_HALF_UP
        );

        $sellerNet = $subtotal - $commission;

        return [
            'commission_rate' => $rate,
            'commission_amount' => $commission,
            'seller_net_amount' => $sellerNet,
        ];
    }

    // ==============================
    // CATAT KOMISI SETELAH PEMBAYARAN
    // ==============================

    public function recordPaidOrder(Order $order): void
    {
        DB::transaction(function () use ($order) {

            $order = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->payment_status !== 'paid') {
                return;
            }

            $order->load('sellerOrders.items');

            foreach ($order->sellerOrders as $sellerOrder) {

                foreach ($sellerOrder->items as $item) {

                    // Abaikan transaksi lama tanpa snapshot komisi

                    if (
                        $item->commission_rate === null ||
                        $item->commission_amount === null ||
                        $item->seller_net_amount === null
                    ) {
                        continue;
                    }

                    PlatformCommission::firstOrCreate(

                        [
                            'order_item_id' => $item->id,
                        ],

                        [
                            'reference_number' =>
                                'GM-COM-' .
                                Str::upper((string) Str::ulid()),

                            'seller_order_id' =>
                                $sellerOrder->id,

                            'store_id' =>
                                $sellerOrder->store_id,

                            'store_name' =>
                                $sellerOrder->store_name,

                            'product_name' =>
                                $item->product_name,

                            'quantity' =>
                                $item->quantity,

                            'product_subtotal' =>
                                $item->subtotal,

                            'commission_rate' =>
                                $item->commission_rate,

                            'commission_amount' =>
                                $item->commission_amount,

                            'seller_net_amount' =>
                                $item->seller_net_amount,

                            'status' => 'pending',

                        ]
                    );
                }
            }
        });
    }

    // ==============================
    // AKUI PENDAPATAN KOMISI
    // ==============================

    public function recognize(SellerOrder $sellerOrder): void
    {
        DB::transaction(function () use ($sellerOrder) {

            $sellerOrder = SellerOrder::whereKey($sellerOrder->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $sellerOrder->status !== 'completed' ||
                $sellerOrder->order?->payment_status !== 'paid' || !$sellerOrder->completed_at || $sellerOrder->completed_at->gt(now()->subDays(7)) || $sellerOrder->hasActiveDispute()
            ) {
                return;
            }

            if ($sellerOrder->disputes()
                ->whereIn('status', ['open', 'in_review', 'reviewing', 'escalated'])
                ->exists()) {
                return;
            }

            PlatformCommission::where(
                'seller_order_id',
                $sellerOrder->id
            )->where(
                'status',
                'pending'
            )->update([
                'status' => 'earned',
                'recognized_at' => now(),
            ]);
        });
    }

    // ==============================
    // TAHAN KOMISI KARENA SENGKETA
    // ==============================

    public function hold(SellerOrder $sellerOrder): void
    {
        PlatformCommission::where(
            'seller_order_id',
            $sellerOrder->id
        )->whereIn(
            'status',
            ['pending', 'earned']
        )->update([
            'status' => 'held',
        ]);
    }

    // ==============================
    // LEPASKAN KOMISI SETELAH SENGKETA
    // ==============================

    public function releaseHold(SellerOrder $sellerOrder): void
    {
        DB::transaction(function () use ($sellerOrder) {

            $sellerOrder = SellerOrder::whereKey($sellerOrder->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $sellerOrder->order?->payment_status !== 'paid' || $sellerOrder->hasActiveDispute() ||
                $sellerOrder->disputes()
                    ->whereIn('status', ['open', 'in_review', 'reviewing', 'escalated'])
                    ->exists()
            ) {
                return;
            }

            if (!in_array($sellerOrder->status, [
                'processing',
                'shipped',
                'completed',
            ], true)) {
                return;
            }

            $commissions = PlatformCommission::where(
                'seller_order_id',
                $sellerOrder->id
            )->where(
                'status',
                'held'
            )->lockForUpdate()->get();

            foreach ($commissions as $commission) {

                $completed =
                    $sellerOrder->status === 'completed' && $sellerOrder->completed_at && $sellerOrder->completed_at->lte(now()->subDays(7));

                $commission->update([
                    'status' => $completed
                        ? 'earned'
                        : 'pending',

                    'recognized_at' => $completed
                        ? ($commission->recognized_at ?? now())
                        : null,
                ]);
            }
        });
    }

    // ==============================
    // BATALKAN KOMISI REFUND PENUH
    // ==============================

    public function reverse(
        SellerOrder $sellerOrder,
        string $reason
    ): void {

        PlatformCommission::where(
            'seller_order_id',
            $sellerOrder->id
        )->whereIn(
            'status',
            ['pending', 'held', 'earned']
        )->update([
            'status' => 'reversed',
            'reversed_at' => now(),
            'reversal_reason' => $reason,
        ]);
    }
}
