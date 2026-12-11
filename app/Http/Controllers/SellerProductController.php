<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class SellerProductController extends Controller
{
    private function getStore(): Store
    {
        $user = auth()->user();

        abort_unless($user && $user->role === 'seller', 403);

        $store = $user->store;

        abort_unless($store && $store->status === 'approved' && $user->account_status === 'active', 403);

        return $store;
    }

    public function index(Request $request)
    {
        $store = $this->getStore();
        $request->validate(['q' => 'nullable|string|max:150', 'category' => 'nullable|integer|exists:categories,id']);

        $products = Product::where('store_id', $store->id)
            ->with('category')
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%' . $request->input('q') . '%'))
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->input('category')))
            ->latest()
            ->paginate(10)->withQueryString();

        return view('seller.products.index', ['products' => $products, 'store' => $store, 'categories' => Category::orderBy('name')->get()]);
    }

    public function create()
    {
        abort_unless($this->getStore()->isOperational(), 403);

        $product = new Product();
        $categories = Category::active()->get();

        return view('seller.products.form', compact('product', 'categories'));
    }

    public function store(Request $request)
    {
        $store = $this->getStore();
        abort_unless($store->isOperational(), 403);

        $data = $this->validateProduct($request);
        // New products must have a real uploaded image; no empty image record is created.
        $data['image'] = $this->storeProductImage($request);

        $data['store_id'] = $store->id;
        $data['slug'] = Str::slug($data['name']) . '-' . Str::lower(Str::random(12));
        $data['sku'] = 'GM-' . Str::upper(Str::random(16));
        $data['is_active'] = $request->boolean('is_active');

        try {
            DB::transaction(function () use ($data, $store) {
                $locked = Store::whereKey($store->id)->lockForUpdate()->firstOrFail();
                abort_unless($locked->isOperational(), 403);

                $category = Category::whereKey($data['category_id'])->lockForUpdate()->first();
                if (!$category?->is_active) {
                    throw ValidationException::withMessages(['category_id' => 'Kategori tidak lagi aktif. Pilih kategori lain.']);
                }

                Product::create($data);
                $locked->update([
                    'first_product_uploaded_at' => $locked->first_product_uploaded_at ?? now(),
                    'last_activity_at' => now(),
                ]);
            }, 3);
        } catch (Throwable $exception) {
            $this->deleteProductImage($data['image']);
            throw $exception;
        }

        return redirect()->route('seller.products')->with('success', 'Produk berhasil ditambahkan. Foto produk sudah tersimpan.');
    }

    public function edit(Product $product)
    {
        $store = $this->getStore();
        abort_unless((int) $product->store_id === (int) $store->id, 403);

        $categories = Category::where(fn ($q) => $q->where('is_active', true)->orWhere('id', $product->category_id))
            ->orderBy('sort_order')->orderBy('name')->get();

        return view('seller.products.form', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $store = $this->getStore();
        abort_unless((int) $product->store_id === (int) $store->id, 403);
        abort_unless($store->isOperational(), 403);

        $data = $this->validateProduct($request, $product);
        unset($data['image']); // Keep the existing photo if the seller does not choose a replacement.

        $baseline = $request->validate(['stock_baseline' => 'required|integer|min:0'])['stock_baseline'];
        $oldImage = $product->image;
        $newImage = null;

        if ($request->hasFile('image')) {
            $newImage = $this->storeProductImage($request);
            $data['image'] = $newImage;
        }

        try {
            DB::transaction(function () use ($product, $store, $data, $baseline) {
                $locked = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();
                $lockedStore = Store::whereKey($store->id)->lockForUpdate()->firstOrFail();

                abort_unless((int) $locked->store_id === (int) $lockedStore->id && $lockedStore->isOperational(), 403);

                if ((int) $locked->stock !== (int) $baseline) {
                    throw ValidationException::withMessages(['stock' => 'Stok berubah karena transaksi lain. Buka ulang halaman edit, lalu masukkan stok tersedia terbaru.']);
                }

                $category = Category::whereKey($data['category_id'])->lockForUpdate()->first();
                if (!$category || (!$category->is_active && (int) $category->id !== (int) $locked->category_id)) {
                    throw ValidationException::withMessages(['category_id' => 'Kategori tidak lagi aktif. Pilih kategori lain.']);
                }

                $locked->update($data);
                $lockedStore->update(['last_activity_at' => now()]);
            }, 3);
        } catch (Throwable $exception) {
            if ($newImage) {
                $this->deleteProductImage($newImage);
            }
            throw $exception;
        }

        // Remove the previous file only after the database update has succeeded.
        if ($newImage && $oldImage && $oldImage !== $newImage) {
            $this->deleteProductImage($oldImage);
        }

        return redirect()->route('seller.products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $store = $this->getStore();
        abort_unless((int) $product->store_id === (int) $store->id, 403);
        abort_unless($store->isOperational(), 403);

        // Preserve order history and kit references.
        $product->update(['is_active' => false]);
        $store->update(['last_activity_at' => now()]);

        return redirect()->route('seller.products')->with('success', 'Produk dinonaktifkan; riwayat penjualan tetap tersimpan.');
    }

    private function validateProduct(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'name' => 'required|string|max:160',
            // Required on create, optional on edit so sellers can keep their current photo.
            'image' => ($product ? 'nullable' : 'required') . '|image|mimes:jpg,jpeg,png,webp|max:4096',
            'category_id' => ['required', Rule::exists('categories', 'id')->where(fn ($q) => $q->where(fn ($x) => $x->where('is_active', true)->orWhere('id', $product?->category_id)))],
            'description' => 'nullable|string|max:10000',
            'price' => 'required|integer|min:1|max:999999999',
            'stock' => 'required|integer|min:0|max:1000000',
            'min_stock' => 'required|integer|min:0|max:1000000',
            'difficulty' => 'nullable|string|max:255',
            'sunlight' => 'nullable|string|max:255',
            'water_needs' => 'nullable|string|max:255',
            'harvest_days' => 'nullable|integer|min:0|max:100000',
        ]);
    }

    private function storeProductImage(Request $request): string
    {
        if (!$request->hasFile('image') || !$request->file('image')->isValid()) {
            throw ValidationException::withMessages(['image' => 'Pilih foto produk yang valid sebelum menyimpan produk.']);
        }

        $path = $request->file('image')->store('products', 'public');

        if (!$path || !Storage::disk('public')->exists($path)) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }

            throw ValidationException::withMessages(['image' => 'Foto gagal disimpan. Periksa penyimpanan server lalu coba lagi.']);
        }

        // Store a disk-relative path, e.g. products/abc123.jpg.
        // PublicMedia converts it to /storage/products/abc123.jpg for every storefront page.
        return $path;
    }

    private function deleteProductImage(?string $image): void
    {
        if (!$image || preg_match('~^https?://~i', $image)) {
            return;
        }

        $path = trim(str_replace('\\', '/', $image));
        $path = ltrim($path, '/');
        $path = preg_replace('~^(storage/|public/)+~', '', $path);

        // Only remove files managed by the product upload feature.
        if ($path && str_starts_with($path, 'products/') && !preg_match('~(^|/)\.\.(/|$)~', $path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
