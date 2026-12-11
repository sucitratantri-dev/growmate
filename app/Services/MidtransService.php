<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;

class MidtransService
{
    public function createQris(Order $order): Payment
    {
        $cfg = config('services.midtrans');

        if (
            empty($cfg['enabled']) ||
            empty($cfg['server_key'])
        ) {
            throw new \RuntimeException(
                'Midtrans belum diaktifkan.'
            );
        }

        $order->loadMissing([
            'items',
            'sellerOrders',
            'user',
            'payment',
        ]);

        if ($order->payment) {
            return $order->payment;
        }

        $base = $cfg['production']
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';

        // PRODUCT DETAILS

        $itemDetails = $order->items->map(
            function ($item) {

                return [
                    'id' => 'PRODUCT-' . $item->id,

                    'price' => (int) $item->price,

                    'quantity' => $item->quantity,

                    'name' => mb_substr(
                        $item->product_name,
                        0,
                        50
                    ),
                ];

            }
        )->values();

        // SHIPPING COST PER STORE

        foreach ($order->sellerOrders as $sellerOrder) {

            if ($sellerOrder->shipping_cost > 0) {

                $itemDetails->push([
                    'id' => 'SHIPPING-' . $sellerOrder->id,

                    'price' =>
                        (int) $sellerOrder->shipping_cost,

                    'quantity' => 1,

                    'name' => mb_substr(
                        'Ongkir ' . $sellerOrder->store_name,
                        0,
                        50
                    ),
                ]);

            }
        }

        // Kompatibilitas pesanan lama

        if (
            $order->sellerOrders->isEmpty() &&
            $order->shipping_cost > 0
        ) {
            $itemDetails->push([
                'id' => 'SHIPPING-' . $order->id,
                'price' => (int) $order->shipping_cost,
                'quantity' => 1,
                'name' => 'Biaya pengiriman',
            ]);
        }

        // VALIDATE PAYMENT AMOUNT

        $calculatedTotal = $itemDetails->sum(
            fn ($item) =>
                $item['price'] * $item['quantity']
        );

        if ($calculatedTotal != $order->total) {

            throw new \RuntimeException(
                'Nominal rincian pembayaran tidak sesuai dengan total pesanan.'
            );

        }

        // SEND REQUEST TO MIDTRANS

        $response = Http::withBasicAuth(
            $cfg['server_key'],
            ''
        )
            ->acceptJson()
            ->asJson()
            ->timeout(30)
            ->post($base . '/v2/charge', [

                'payment_type' => 'qris',
                'qris' => ['acquirer' => 'gopay'],

                'transaction_details' => [

                    'order_id' => $order->order_number,

                    'gross_amount' => (int) $order->total,
                ],

                'customer_details' => [

                    'first_name' => $order->shipping_name,

                    'email' => $order->user->email,

                    'phone' => $order->shipping_phone,
                ],

                'item_details' =>
                    $itemDetails->values()->all(),

                'custom_expiry' => [
                    'expiry_duration' => 15,
                    'unit' => 'minute',
                ],
            ]);

        $data = $response->json();
        if (!$response->successful() || (string) ($data['status_code'] ?? '') !== '201') {
            // Do not log credentials, customer data or the full gateway response.
            throw new \RuntimeException('Midtrans charge rejected: HTTP '.$response->status().' / gateway code '.preg_replace('/[^0-9]/', '', (string) ($data['status_code'] ?? '')));
        }

        $action = collect($data['actions'] ?? [])
            ->first(
                fn ($action) =>
                    ($action['name'] ?? '') === 'generate-qr-code'
            );

        if (
            empty($data['transaction_id']) ||
            empty($action['url'])
        ) {

            throw new \RuntimeException(
                'QRIS tidak berhasil dibuat oleh gateway.'
            );

        }

        // SAVE PAYMENT

        return Payment::create([
            'order_id' => $order->id,

            'gateway' => 'midtrans',

            'gateway_transaction_id' =>
                $data['transaction_id'],

            'payment_type' => 'qris',

            'qr_url' => $action['url'],

            'gross_amount' => $order->total,

            'status' =>
                $data['transaction_status'] ?? 'pending',

            'expires_at' => now()->addMinutes(15),

            'raw_response' => $data,
        ]);
    }

    // =========================================
    // VERIFY WEBHOOK SIGNATURE
    // =========================================

    public function confirmedStatus(string $orderNumber): array
    {
        $cfg=config('services.midtrans');
        abort_unless(!empty($cfg['server_key']),503,'Midtrans belum dikonfigurasi.');
        $base=!empty($cfg['production'])?'https://api.midtrans.com':'https://api.sandbox.midtrans.com';
        return Http::withBasicAuth($cfg['server_key'],'')->acceptJson()->timeout(15)
            ->get($base.'/v2/'.rawurlencode($orderNumber).'/status')->throw()->json();
    }

    public function validSignature(array $data): bool
    {
        $key = config(
            'services.midtrans.server_key'
        );

        if (
            empty($key) ||
            empty($data['signature_key'])
        ) {
            return false;
        }

        $expected = hash(
            'sha512',

            ($data['order_id'] ?? '') .
            ($data['status_code'] ?? '') .
            ($data['gross_amount'] ?? '') .
            $key
        );

        return hash_equals(
            $expected,
            $data['signature_key']
        );
    }
}
