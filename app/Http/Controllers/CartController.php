<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // =====================================
    // MENAMPILKAN KERANJANG
    // =====================================

    public function index()
    {
        $cart = session('cart', []);

        $products = Product::with('store')
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        foreach ($cart as $id => &$item) {

            $product = $products->get($id);

            if (!$product) {
                unset($cart[$id]);
                continue;
            }

            $item['product_id'] = $product->id;
            $item['name'] = $product->name;
            $item['price'] = (float) $product->price;
            $item['image'] = $product->image;
            $item['stock'] = $product->stock;
            $item['store_id'] = $product->store_id;

            $item['store_name'] =
                $product->store?->store_name
                ?? 'Toko belum tersedia';

            $item['available'] =
                $product->is_active
                && $product->store?->isOperational()
                && (!auth()->check() || (int)$product->store->user_id!==(int)auth()->id())
                && $product->stock >= $item['quantity'];

            $item['selected'] =
                ($item['selected'] ?? true)
                && $item['available'];
        }

        unset($item);

        session(['cart' => $cart]);

        $groupedCart = collect($cart)
            ->groupBy(function ($item) {
                return $item['store_id'] ?? 'unassigned';
            });

        $total = collect($cart)
            ->filter(fn ($item) => $item['selected'])
            ->sum(fn ($item) =>
                $item['price'] * $item['quantity']
            );

        return view('pages.cart', compact(
            'cart',
            'groupedCart',
            'total'
        ));
    }

    // =====================================
    // TAMBAH PRODUK
    // =====================================

    public function add(Request $request, Product $product)
    {
        $data = $request->validate([
            'quantity' => 'nullable|integer|min:1|max:99',
        ]);

        $product->load('store');

        if (
            auth()->check() &&
            $product->store &&
            (int) $product->store->user_id === (int) auth()->id()
        ) {
            return back()->with(
                'error',
                'Kamu tidak dapat membeli produk dari tokomu sendiri.'
            );
        }

        if (!$product->store?->isOperational() || !$product->is_active) {
            return back()->with(
                'error',
                'Produk sedang tidak tersedia.'
            );
        }

        $quantity = $data['quantity'] ?? 1;

        $cart = session('cart', []);

        $id = $product->id;

        $newQuantity =
            ($cart[$id]['quantity'] ?? 0) + $quantity;

        if (
            $newQuantity > $product->stock
            || $newQuantity > 99
        ) {
            return back()->with(
                'error',
                'Jumlah produk melebihi batas atau stok tersedia.'
            );
        }

        $cart[$id] = [
            'product_id' => $id,
            'name' => $product->name,
            'price' => (float) $product->price,
            'quantity' => $newQuantity,
            'image' => $product->image,
            'stock' => $product->stock,
            'store_id' => $product->store_id,
            'store_name' => $product->store->store_name,
            'available' => true,
            'selected' => true,
        ];

        session(['cart' => $cart]);

        return redirect()
            ->route('cart')
            ->with(
                'success',
                'Produk ditambahkan ke keranjang.'
            );
    }

    // =====================================
    // UPDATE KERANJANG
    // =====================================

    public function update(Request $request)
    {
        $data = $request->validate([
            'quantities' => 'nullable|array',
            'quantities.*' => 'integer|min:1|max:99',

            'selected' => 'nullable|array',
            'selected.*' => 'integer|distinct',

            'action' => 'nullable|in:update,checkout',
        ]);

        $cart = session('cart', []);

        $selectedIds = array_map(
            'intval',
            $data['selected'] ?? []
        );

        $products = Product::with('store')
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        foreach ($cart as $id => &$item) {

            $product = $products->get($id);

            if (!$product) {
                unset($cart[$id]);
                continue;
            }

            $quantity = (int) (
                $data['quantities'][$id]
                ?? $item['quantity']
            );

            $isSelected = in_array(
                (int) $id,
                $selectedIds,
                true
            );

            if (
                $isSelected
                && (
                    !$product->is_active
                    || !$product->store?->isOperational()
                    || (auth()->check() && (int)$product->store->user_id===(int)auth()->id())
                    || $quantity > $product->stock
                )
            ) {
                return back()->with(
                    'error',
                    'Produk ' . $product->name .
                    ' tidak tersedia atau stok tidak mencukupi.'
                );
            }

            $item['quantity'] = $quantity;
            $item['price'] = (float) $product->price;
            $item['name'] = $product->name;
            $item['image'] = $product->image;
            $item['stock'] = $product->stock;
            $item['store_id'] = $product->store_id;

            $item['store_name'] =
                $product->store?->store_name
                ?? 'Toko belum tersedia';

            $item['available'] =
                $product->is_active
                && $product->store?->isOperational()
                && (!auth()->check() || (int)$product->store->user_id!==(int)auth()->id())
                && $quantity <= $product->stock;

            $item['selected'] =
                $isSelected && $item['available'];
        }

        unset($item);

        session(['cart' => $cart]);

        if (($data['action'] ?? 'update') === 'checkout') {

            $selectedCart = collect($cart)
                ->filter(fn ($item) => $item['selected'])
                ->all();

            if (empty($selectedCart)) {
                return back()->with(
                    'error',
                    'Pilih minimal satu produk untuk checkout.'
                );
            }

            session()->forget('buy_now');

            return redirect()->route('checkout');
        }

        return back()->with(
            'success',
            'Keranjang berhasil diperbarui.'
        );
    }

    // =====================================
    // HAPUS PRODUK
    // =====================================

    public function remove(int $id)
    {
        $cart = session('cart', []);

        unset($cart[$id]);

        session(['cart' => $cart]);

        return back()->with(
            'success',
            'Produk dihapus dari keranjang.'
        );
    }
}
