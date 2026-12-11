<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use App\Models\Article;
use App\Models\StarterKit;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\Store;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function products()
    {
        $products = Product::with('category')
            ->latest()
            ->paginate(15);

        return view('admin.products', compact('products'));
    }

    public function productCreate()
    {
        return view('admin.product-form', [
            'product' => new Product,
            'categories' => Category::all(),
        ]);
    }

    public function productStore(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|max:160',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'nullable|integer|min:0',
            'difficulty' => 'nullable',
            'sunlight' => 'nullable',
            'water_needs' => 'nullable',
            'harvest_days' => 'nullable|integer|min:0',
        ]);

        $d['slug'] = Str::slug($d['name']) . '-' . Str::lower(Str::random(4));
        $d['sku'] = 'GM' . now()->format('ymdHis');
        $d['is_active'] = $r->boolean('is_active');

        Product::create($d);

        return redirect()
            ->route('admin.products')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function productEdit(Product $product)
    {
        return view('admin.product-form', compact('product') + [
            'categories' => Category::all(),
        ]);
    }

    public function productUpdate(Request $r, Product $product)
    {
        $d = $r->validate([
            'name' => 'required|max:160',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'nullable|integer|min:0',
            'difficulty' => 'nullable',
            'sunlight' => 'nullable',
            'water_needs' => 'nullable',
            'harvest_days' => 'nullable|integer|min:0',
        ]);

        $d['is_active'] = $r->boolean('is_active');

        $product->update($d);

        return redirect()
            ->route('admin.products')
            ->with('success', 'Produk diperbarui.');
    }

    public function productDelete(Product $product)
    {
        $product->update(['is_active' => false]);

        return back()->with('success', 'Produk dinonaktifkan.');
    }

    public function orders()
    {
        $orders = Order::with('user')
            ->latest()
            ->paginate(20);

        return view('admin.orders', compact('orders'));
    }

    public function orderStatus(Request $r, Order $order)
    {
        $d = $r->validate([
            'status' => 'required|in:processing,shipped,completed,cancelled',
            'tracking_number' => 'nullable|string|max:100',
        ]);

        $order->update([
            'status' => $d['status'],
        ]);

        if ($r->filled('tracking_number')) {
            $order->shipments()->updateOrCreate([], [
                'courier' => $r->courier ?? 'Ekspedisi',
                'tracking_number' => $d['tracking_number'],
                'status' => $d['status'],
            ]);
        }

        return back()->with('success', 'Status pesanan diperbarui.');
    }

    public function articles()
    {
        $articles = Article::with('store')->latest()->paginate(20);

        return view('admin.articles', compact('articles'));
    }

    public function articleStore(Request $r)
    {
        $d = $r->validate([
            'title' => 'required|max:180',
            'excerpt' => 'nullable',
            'body' => 'required',
        ]);

        $d['slug'] = Str::slug($d['title']) . '-' . Str::lower(Str::random(4));
        $d['is_published'] = $r->boolean('is_published');
        $d['published_at'] = $d['is_published'] ? now() : null;

        Article::create($d);

        return back()->with('success', 'Artikel dibuat.');
    }

    public function starterKits()
    {
        $kits = StarterKit::withCount('items')
            ->latest()
            ->paginate(15);

        return view('admin.starter-kits', compact('kits'));
    }

    public function starterKitCreate()
    {
        return view('admin.starter-kit-form', [
            'kit' => new StarterKit,
            'products' => Product::where('is_active', 1)
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function starterKitStore(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|max:160',
            'description' => 'nullable|string',
            'category' => 'required|in:vegetable,flower,balcony,beginner',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:4096',
            'products' => 'required|array|min:1',
            'products.*' => 'required|exists:products,id',
            'quantities' => 'required|array',
            'quantities.*' => 'integer|min:1|max:99',
        ]);

        $kit = new StarterKit();

        $kit->fill([
            'name' => $d['name'],
            'slug' => Str::slug($d['name']) . '-' . Str::lower(Str::random(4)),
            'description' => $d['description'] ?? null,
            'category' => $d['category'],
            'price' => $d['price'],
            'is_active' => $r->boolean('is_active'),
        ]);

        if ($r->hasFile('image')) {
            $kit->image = $r->file('image')->store('starter-kits', 'public');
        }

        $kit->save();

        foreach ($d['products'] as $id) {
            $kit->items()->create([
                'product_id' => $id,
                'quantity' => $d['quantities'][$id] ?? 1,
            ]);
        }

        return redirect()
            ->route('admin.starter-kits')
            ->with('success', 'Starter Kit berhasil dibuat.');
    }

    public function starterKitEdit(StarterKit $starterKit)
    {
        $starterKit->load('items');

        return view('admin.starter-kit-form', [
            'kit' => $starterKit,
            'products' => Product::where('is_active', 1)
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function starterKitUpdate(Request $r, StarterKit $starterKit)
    {
        $d = $r->validate([
            'name' => 'required|string|max:160',
            'description' => 'nullable|string',
            'category' => 'required|in:vegetable,flower,balcony,beginner',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:4096',
            'products' => 'required|array|min:1',
            'products.*' => 'required|exists:products,id',
            'quantities' => 'required|array',
            'quantities.*' => 'integer|min:1|max:99',
        ]);

        $starterKit->fill([
            'name' => $d['name'],
            'description' => $d['description'] ?? null,
            'category' => $d['category'],
            'price' => $d['price'],
            'is_active' => $r->boolean('is_active'),
        ]);

        if ($r->hasFile('image')) {
            if ($starterKit->image) {
                Storage::disk('public')->delete($starterKit->image);
            }

            $starterKit->image = $r->file('image')->store('starter-kits', 'public');
        }

        $starterKit->save();

        $starterKit->items()->delete();

        foreach ($d['products'] as $id) {
            $starterKit->items()->create([
                'product_id' => $id,
                'quantity' => $d['quantities'][$id] ?? 1,
            ]);
        }

        return redirect()
            ->route('admin.starter-kits')
            ->with('success', 'Starter Kit berhasil diperbarui.');
    }

    public function starterKitDelete(StarterKit $starterKit)
    {
        $starterKit->update(['is_active' => false]);

        return back()->with('success', 'Starter Kit dinonaktifkan.');
    }


    // =====================================
    // PENGAJUAN SELLER
    // =====================================

    // Menampilkan daftar pengajuan toko
public function sellerApplications(Request $request)
{
    abort_unless(auth()->user()?->role === 'admin', 403);

    $request->validate([
        'search' => 'nullable|string|max:150',
        'status' => 'nullable|in:all,pending,approved,rejected',
    ]);

    $search = trim($request->input('search') ?? '');
    $status = $request->input('status') ?? 'all';

    // STATISTIK PENGAJUAN
    $stats = [
        'total' => Store::count(),
        'pending' => Store::where('status', 'pending')->count(),
        'approved' => Store::where('status', 'approved')->count(),
        'rejected' => Store::where('status', 'rejected')->count(),
    ];

    // DAFTAR PENGAJUAN
    $query = Store::with('user');

    // PENCARIAN
    if ($search !== '') {
        $query->where(function ($q) use ($search) {
            $q->where('store_name', 'like', '%' . $search . '%')
                ->orWhereHas('user', function ($userQuery) use ($search) {
                    $userQuery
                        ->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
        });
    }

    // FILTER STATUS
    if ($status !== 'all') {
        $query->where('status', $status);
    }

    $applications = $query
        ->latest()
        ->paginate(15)
        ->withQueryString();

    return view('admin.seller-applications', compact(
        'applications',
        'stats',
        'status',
        'search'
    ));
}    

    // Menampilkan detail pengajuan toko
    public function sellerApplicationDetail(Store $store)
    {
        abort_unless(
            auth()->user()?->role === 'admin',
            403
        );

        $store->load(['user', 'reviewer']);

        return view(
            'admin.seller-application-detail',
            compact('store')
        );
    }    
// Menyetujui pengajuan toko

public function sellerApplicationApprove(
    Request $request,
    Store $store
) {
    abort_unless(
        $request->user()?->role === 'admin',
        403
    );

    $request->validate([
        'identity_verified' => 'accepted',
    ]);

    DB::transaction(function () use ($store, $request) {

        // Kunci akun pemilik terlebih dahulu
        $user = User::whereKey($store->user_id)
            ->lockForUpdate()
            ->firstOrFail();

        $store = Store::whereKey($store->id)
            ->lockForUpdate()
            ->firstOrFail();

        abort_unless(
            $store->user_id === $user->id,
            422
        );

        // Pastikan pengajuan belum diproses
        abort_unless(
            $store->status === 'pending',
            422,
            'Pengajuan sudah diproses.'
        );

        // Pastikan pengguna masih Customer
        abort_unless(
            $user->role === 'customer',
            422
        );

        // Jangan setujui akun yang ditangguhkan
        abort_unless(
            $user->account_status === 'active',
            422,
            'Akun pengguna sedang ditangguhkan.'
        );

        // Pastikan dokumen tersedia
        abort_unless(
            $store->ktp_path &&
            $store->ktp_consent_at &&
            Storage::disk('local')->exists(
                $store->ktp_path
            ),
            422,
            'Dokumen KTP belum lengkap.'
        );

        // Setujui toko
        $store->update([
            'status' => 'approved',
            'operational_status' => 'active',
            'ktp_verified_at' => now(),
            'reviewed_at' => now(),
            'reviewed_by' => $request->user()->id,
            'rejection_reason' => null,
            'last_activity_at' => now(),
            'operational_since' => now(),
        ]);

        \App\Models\AdminActivityLog::record('seller_approved',$request->user()->id,$store->id);
        // Ubah role Customer menjadi Seller
        $user->update([
            'role' => 'seller',
        ]);

    });

    return redirect()
        ->route('admin.seller-applications')
        ->with(
            'success',
            'Pengajuan berhasil disetujui. Seller sekarang dapat mengakses Seller Center.'
        );
}

    // Menolak pengajuan toko
    public function sellerApplicationReject(Request $request, Store $store)
    {
        abort_unless($request->user()?->role === 'admin',403);
        $data=$request->validate(['rejection_reason'=>'required|string|min:10|max:1000']);
        DB::transaction(function() use($store,$request,$data){
            $locked=Store::whereKey($store->id)->lockForUpdate()->firstOrFail();
            abort_unless($locked->status==='pending',422);
            $locked->update(['status'=>'rejected','rejection_reason'=>$data['rejection_reason'],'reviewed_at'=>now(),'reviewed_by'=>$request->user()->id,'ktp_verified_at'=>null]);
            \App\Models\AdminActivityLog::record('seller_rejected',$request->user()->id,$locked->id,$data['rejection_reason']);
        });
        return redirect()->route('admin.seller-applications')->with('success','Pengajuan toko berhasil ditolak.');
    }



public function sellerApplicationKtp(Store $store)
{
    // Pastikan hanya admin yang dapat mengakses KTP
    abort_unless(
        auth()->check() && auth()->user()->role === 'admin',
        403
    );

    $disk = Storage::disk('local');

    // Pastikan path KTP tersedia
    abort_unless(
        $store->ktp_path && $disk->exists($store->ktp_path),
        404,
        'Dokumen KTP tidak ditemukan.'
    );

    // Ambil MIME type asli
    $mime = $disk->mimeType($store->ktp_path);

    $allowedMime = [
        'image/jpeg',
        'image/png',
        'image/webp',
    ];

    abort_unless(
        in_array($mime, $allowedMime, true),
        415,
        'Format dokumen tidak didukung.'
    );

    // Tentukan ekstensi sesuai format asli
    $extension = match ($mime) {
        'image/png' => 'png',
        'image/webp' => 'webp',
        default => 'jpg',
    };

    // Baca isi file secara langsung
    $contents = $disk->get($store->ktp_path);

    abort_unless(
        is_string($contents) && strlen($contents) > 0,
        404,
        'Isi dokumen tidak dapat dibaca.'
    );

    // Catat aktivitas admin
    \App\Models\AdminActivityLog::record(
        'ktp_accessed',
        auth()->id(),
        $store->id
    );

    // Kirim byte gambar langsung ke browser
    return response($contents, 200, [
        'Content-Type' => $mime,
        'Content-Length' => (string) strlen($contents),
        'Content-Disposition' =>
            'inline; filename="seller-ktp-' . $store->id . '.' . $extension . '"',
        'Cache-Control' =>
            'private, no-store, no-cache, must-revalidate, max-age=0',
        'Pragma' => 'no-cache',
        'Expires' => '0',
        'X-Content-Type-Options' => 'nosniff',
    ]);
}


}
