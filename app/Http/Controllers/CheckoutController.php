<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\SellerOrder;
use App\Models\{ManualQrisPayment,InventoryMovement};
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\PlatformSetting;
use App\Services\CommissionService;

class CheckoutController extends Controller
{
    private const SHIPPING_PER_STORE = 15000;

    // =========================================
    // CHECK CUSTOMER ROLE
    // =========================================

    private function ensureCustomer(): void
    {
        abort_unless(
            auth()->check() &&
            in_array(
                auth()->user()->role,
                ['customer', 'seller'],
                true
            ) &&
            auth()->user()->account_status === 'active',
            403
        );
    }

    // =========================================
    // GET SELECTED CART
    // =========================================

    private function selectedCart(): array
    {
        return session('buy_now')
            ?: collect(session('cart', []))
                ->filter(fn ($item) => $item['selected'] ?? true)
                ->all();
    }

    // =========================================
    // BUY NOW
    // =========================================

    public function buyNow(Request $request, Product $product)
    {
        $this->ensureCustomer();

        $data = $request->validate([
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        $product->load('store');

        if (
            !$product->is_active ||
            !$product->store ||
            !$product->store->isOperational() ||
            $product->stock < $data['quantity']
        ) {
            return back()->with(
                'error',
                'Produk atau stok tidak tersedia.'
            );
        }

        abort_if((int)$product->store->user_id === (int)auth()->id(), 403);
        session([
            'buy_now' => [
                $product->id => [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $data['quantity'],
                    'image' => $product->image,
                ],
            ],
        ]);

        return redirect()->route('checkout');
    }

    // =========================================
    // PREPARE CHECKOUT DATA
    // =========================================

    private function prepareCheckout(
        array $cart,
        bool $lock = false
    ): array {

        $query = Product::with('store')
            ->whereIn('id', array_keys($cart))
            ->orderBy('id');

        if ($lock) {
            $query->lockForUpdate();
        }

        $products = $query->get()->keyBy('id');
        if ($lock) {
            $lockedStores = \App\Models\Store::whereIn('id',$products->pluck('store_id')->filter()->unique())->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            foreach($products as $p) $p->setRelation('store',$lockedStores->get($p->store_id));
        }

        $items = collect();

        foreach ($cart as $id => $item) {

            $product = $products->get($id);

            $quantity = (int) $item['quantity'];

            if (
                !$product ||
                !$product->is_active ||
                !$product->store ||
                !$product->store->isOperational() ||
                $quantity < 1 ||
                $quantity > 99 ||
                $product->stock < $quantity
            ) {
                throw ValidationException::withMessages([
                    'cart' => 'Produk tidak tersedia atau stok tidak mencukupi. Periksa kembali keranjang.',
                ]);
            }

            if (
                (int) $product->store->user_id === (int) auth()->id()
            ) {
                throw ValidationException::withMessages([
                    'cart' => 'Kamu tidak dapat membeli produk dari tokomu sendiri.',
                ]);
            }

            $items->push([
                'product_id' => $product->id,
                'name' => $product->name,
                'image' => $product->image,
                'price' => (float) $product->price,
                'quantity' => $quantity,
                'subtotal' => $product->price * $quantity,
                'store_id' => $product->store_id,
                'store_name' => $product->store->store_name,
            ]);
        }

        $groupedCart = $items->groupBy('store_id');

        $subtotal = $items->sum('subtotal');

        $shipping = $groupedCart->count()
            * self::SHIPPING_PER_STORE;

        return [
            'cart' => $items,
            'groupedCart' => $groupedCart,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'shippingPerStore' => self::SHIPPING_PER_STORE,
            'total' => $subtotal + $shipping,
        ];
    }

    // =========================================
    // SHOW CHECKOUT
    // =========================================

    public function show()
    {
        $this->ensureCustomer();

        $cart = $this->selectedCart();

        if (empty($cart)) {
            return redirect()->route('cart')
                ->with('error', 'Pilih produk terlebih dahulu.');
        }

        try {

            $checkout = $this->prepareCheckout($cart);

        } catch (ValidationException $e) {

            return redirect()->route('cart')
                ->withErrors($e->errors());

        }

        session(['checkout_token'=>session('checkout_token') ?: Str::random(48)]);
        return view('pages.checkout', $checkout);
    }

    // =========================================
    // CREATE MULTI SELLER ORDER
    // =========================================

    public function store(
        Request $request
    ) {
        $this->ensureCustomer();

        $data = $request->validate([
            'checkout_token'=>'required|string|size:48',
            'shipping_name' => 'required|string|max:120',
            'shipping_phone' => 'required|string|max:30',
            'shipping_address' => 'required|string|max:1000',
            'notes' => 'nullable|string|max:500',
        ]);

        $token=$data['checkout_token'];
        $existing=ManualQrisPayment::where('checkout_token',$token)->whereHas('order',fn($q)=>$q->where('user_id',auth()->id()))->first();
        if($existing) return redirect()->route('payment.show',$existing->order_id);
        abort_unless(hash_equals((string)session('checkout_token'),$token),419);
        $settings=DB::table('qris_settings')->where('id',1)->first();
        if(!$settings?->image || !Storage::disk('local')->exists($settings->image)) return back()->withErrors(['payment'=>'QRIS belum diatur Admin. Silakan hubungi Growmate.'])->withInput();
        $buyNow = session('buy_now');
        $cart = $this->selectedCart();

        if (empty($cart)) {
            return redirect()->route('cart')
                ->with('error', 'Tidak ada produk yang dipilih.');
        }

        // Membuat transaksi utama dan subpesanan toko

        $order = DB::transaction(function () use (
            $cart,
            $data,$token,$settings
        ) {

            \App\Models\User::whereKey(auth()->id())->lockForUpdate()->firstOrFail();
            $existing=ManualQrisPayment::where('checkout_token',$token)->whereHas('order',fn($q)=>$q->where('user_id',auth()->id()))->first();
            if($existing)return $existing->order;
            $checkout = $this->prepareCheckout($cart,true);
            if($checkout['total']>9999999999.99)throw ValidationException::withMessages(['cart'=>'Total pesanan melebihi batas transaksi.']);

            $order = Order::create([
                'user_id' => auth()->id(),

                'order_number' =>
                    'GM-' .
                    now()->format('ymd') .
                    '-' .
                    strtoupper(Str::random(10)),

                'subtotal' => $checkout['subtotal'],
                'shipping_cost' => $checkout['shipping'],
                'total' => $checkout['total'],

                'status' => 'pending_payment',
                'payment_status' => 'pending',

                'shipping_name' => $data['shipping_name'],
                'shipping_phone' => $data['shipping_phone'],
                'shipping_address' => $data['shipping_address'],
                'notes' => $data['notes'] ?? null,
            ]);

            $order->manualQris()->create(['checkout_token'=>$token,'qris_image'=>$settings->image,'merchant'=>$settings->merchant,'deadline'=>now()->addHour(),'status'=>'pending']);
            $order->payment()->create(['gateway'=>'manual_qris','payment_type'=>'qris','gross_amount'=>$order->total,'status'=>'pending','expires_at'=>now()->addHour()]);
            // Reserve physical stock atomically before displaying payment instructions.
            foreach($checkout['cart'] as $item){
                Product::whereKey($item['product_id'])->decrement('stock',$item['quantity']);
                InventoryMovement::create(['product_id'=>$item['product_id'],'type'=>'out','quantity'=>$item['quantity'],'reference'=>$order->order_number,'notes'=>'Reservasi QRIS manual']);
            }
            $sequence = 1;
            $commissionRate = (float) PlatformSetting::current()->commission_rate;
            $commissionService = app(CommissionService::class);

            foreach (
                $checkout['groupedCart']
                as $storeId => $items
            ) {

                $storeSubtotal = $items->sum('subtotal');

                $storeShipping = self::SHIPPING_PER_STORE;



                // Pesanan khusus masing-masing Seller

                $sellerOrder = SellerOrder::create([
                    'order_id' => $order->id,

                    'store_id' => $storeId,

                    'store_name' =>
                        $items->first()['store_name'],

                    'order_number' =>
                        $order->order_number .
                        '-' .
                        str_pad(
                            $sequence,
                            2,
                            '0',
                            STR_PAD_LEFT
                        ),

                    'subtotal' => $storeSubtotal,

                    'shipping_cost' => $storeShipping,

                    'total' => $storeSubtotal + $storeShipping,

                    'status' => 'pending_payment',
                ]);

                // Produk berdasarkan toko

                foreach ($items as $item) {

                    $itemSubtotal = (float) $item['subtotal'];

                    $commission = $commissionService->calculate(
                        $itemSubtotal,
                        $commissionRate
                    );

                    OrderItem::create([
                        'order_id' => $order->id,

                        'seller_order_id' => $sellerOrder->id,

                        'product_id' => $item['product_id'],

                        'product_name' => $item['name'],

                        'price' => $item['price'],

                        'quantity' => $item['quantity'],

                        'subtotal' => $item['subtotal'],

                        'commission_rate' => $commission['commission_rate'],

                        'commission_amount' => $commission['commission_amount'],

                        'seller_net_amount' => $commission['seller_net_amount'],
                    ]);

                }

                // Informasi pengiriman awal

                $sellerOrder->shipment()->create([
                    'order_id' => $order->id,
                    'status' => 'pending_payment',
                ]);

                // Catat riwayat status

                $sellerOrder->statusHistories()->create([
                    'changed_by' => auth()->id(),
                    'old_status' => null,
                    'new_status' => 'pending_payment',
                    'actor_type' => 'customer',
                    'description' => 'Customer membuat pesanan.',
                ]);

                $sellerOrder->update([
                    'commission_total' => $sellerOrder
                        ->items()
                        ->sum('commission_amount'),

                    'seller_net_total' => $sellerOrder
                        ->items()
                        ->sum('seller_net_amount'),

                ]);

                $sequence++;
            }

            return $order;
        },3);

        session()->forget('checkout_token');

        // Hapus hanya produk yang sudah checkout

        if ($buyNow) {

            session()->forget('buy_now');

        } else {

            $remainingCart = session('cart', []);

            foreach (array_keys($cart) as $id) {
                unset($remainingCart[$id]);
            }

            session(['cart' => $remainingCart]);
        }

        return redirect()
            ->route('payment.show', $order)
            ->with(
                'success',
                'Pesanan berhasil dibuat. Silakan selesaikan pembayaran QRIS.'
            );
    }

    // =========================================
    // ORDER HISTORY
    // =========================================

    public function orders()
    {
        $this->ensureCustomer();

        $orders = Order::with([
            'items',
            'sellerOrders.items',
            'sellerOrders.shipment', 'manualQris',
        ])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('pages.orders', compact('orders'));
    }

    // =========================================
    // ORDER DETAIL
    // =========================================

    public function order(Order $order)
    {
        $this->ensureCustomer();
        abort_unless(
            $order->user_id == auth()->id(),
            403
        );

        $order->load([
            'items.product',
            'payment',
            'manualQris',
            'sellerOrders.returns',
            'sellerOrders.store',
            'sellerOrders.items.product',
            'sellerOrders.shipment',
            'sellerOrders.disputes',
            'sellerOrders.statusHistories',
        ]);

        return view(
            'pages.order-detail',
            compact('order')
        );
    }

    // =========================================
    // PAYMENT PAGE
    // =========================================

    public function payment(Order $order)
    {
        $this->ensureCustomer();

        abort_unless(
            $order->user_id == auth()->id(),
            403
        );

        $order->load([
            'payment',
            'manualQris',
            'sellerOrders',
        ]);

        return view(
            'pages.payment',
            compact('order')
        );
    }
}
