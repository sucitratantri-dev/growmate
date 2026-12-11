<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SellerController extends Controller
{
    // =====================================
    // FORM PENDAFTARAN SELLER
    // =====================================

    public function create()
    {
        $user = auth()->user();

        if ($user?->role === 'seller') {
            return redirect()->route('seller.dashboard');
        }

        if ($user?->role === 'admin') {
            abort(403);
        }

        $store = $user?->store;

        if ($store && in_array(
            $store->status,
            ['pending', 'approved']
        )) {
            return redirect()
                ->route('seller.application.status');
        }

        return view(
            'seller.register',
            compact('user', 'store')
        );
    }

    // =====================================
    // SIMPAN PENGAJUAN SELLER
    // =====================================

    public function store(Request $request)
    {
        $user = $request->user();

        $isGuest = !$user;

        if ($user && $user->role !== 'customer') {
            abort(403);
        }

        $store = $user?->store;

        if ($store && $store->status !== 'rejected') {
            return redirect()
                ->route('seller.application.status');
        }

        // VALIDASI INFORMASI TOKO DAN KTP

        $rules = [
            'store_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('stores', 'store_name')
                    ->ignore($store?->id),
            ],

            'phone' => [
                'required',
                'string',
                'max:30',
            ],

            'address' => 'required|string|max:1000',

            'description' => 'required|string|max:2000',

            'ktp' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'ktp_consent' => 'accepted',
        ];

        // GUEST HARUS MEMBUAT AKUN

        if ($isGuest) {

            $rules['name'] =
                'required|string|max:120';

            $rules['email'] =
                'required|email|max:255|unique:users,email';

            $rules['password'] =
                'required|string|min:8|max:72|confirmed';

        }

        $data = $request->validate($rules, [
            'email.unique' =>
                'Email sudah terdaftar. Silakan login terlebih dahulu.',

            'store_name.unique' =>
                'Nama toko sudah digunakan.',

            'ktp.required' =>
                'Foto KTP wajib diunggah.',

            'ktp.image' =>
                'File KTP harus berupa gambar.',

            'ktp.mimes' =>
                'Format KTP harus JPG, JPEG, PNG, atau WEBP.',

            'ktp.max' =>
                'Ukuran foto KTP maksimal 2 MB.',

            'ktp_consent.accepted' =>
                'Persetujuan penggunaan data wajib diberikan.',
        ]);

        // SIMPAN KTP KE STORAGE PRIVAT

        $ktpPath = $request->file('ktp')
            ->store('seller-ktp', 'local');

        if (!$ktpPath) {
            return back()
                ->withInput($request->except([
                    'password',
                    'password_confirmation',
                    'ktp',
                ]))
                ->withErrors([
                    'ktp' => 'Foto KTP gagal disimpan.',
                ]);
        }

        $oldKtp = null;

        try {

            $user = DB::transaction(function () use (
                $user,
                $isGuest,
                $data,
                $ktpPath,
                &$oldKtp
            ) {

                // BUAT AKUN CUSTOMER JIKA MASIH GUEST

                if ($isGuest) {

                    $user = User::create([
                        'name' => $data['name'],
                        'email' => $data['email'],
                        'phone' => $data['phone'],
                        'password' => Hash::make(
                            $data['password']
                        ),
                        'role' => 'customer',
                    ]);

                } else {

                    $user = User::whereKey($user->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    abort_unless(
                        $user->role === 'customer',
                        403
                    );

                }

                $store = $user->store()
                    ->lockForUpdate()
                    ->first();

                abort_if(
                    $store && $store->status !== 'rejected',
                    422,
                    'Pengajuan toko sudah tersedia.'
                );

                // BUAT SLUG TOKO

                $baseSlug = Str::slug(
                    $data['store_name']
                ) ?: 'toko';

                $slug = $baseSlug . '-' .
                    Str::lower(Str::random(8));

                // DATA TOKO

                $storeData = [
                    'store_name' => $data['store_name'],

                    'slug' => $slug,

                    'description' => $data['description'],

                    'phone' => $data['phone'],

                    'address' => $data['address'],

                    'ktp_path' => $ktpPath,

                    'ktp_consent_at' => now(),

                    'ktp_verified_at' => null,

                    'status' => 'pending',
                ];

                if ($store) {

                    $oldKtp = $store->ktp_path;

                    $store->update($storeData);

                } else {

                    $user->store()->create($storeData);

                }

                return $user;
            });

        } catch (\Throwable $e) {

            Storage::disk('local')->delete($ktpPath);

            throw $e;
        }

        // HAPUS KTP LAMA SETELAH PENGAJUAN ULANG BERHASIL

        if ($oldKtp) {
            Storage::disk('local')->delete($oldKtp);
        }

        // LOGIN OTOMATIS UNTUK PENDAFTAR BARU

        if ($isGuest) {

            Auth::login($user);

            $request->session()->regenerate();

        }

        return redirect()
            ->route('seller.application.status')
            ->with(
                'success',
                'Pengajuan toko berhasil dikirim. Silakan tunggu verifikasi Admin Growmate.'
            );
    }

    // =====================================
    // STATUS PENGAJUAN
    // =====================================

    public function applicationStatus()
    {
        $user = auth()->user();

        abort_unless(
            in_array($user->role, [
                'customer',
                'seller',
            ]),
            403
        );

        $store = $user->store;

        if (!$store) {
            return redirect()->route('seller.register');
        }

        return view(
            'seller.application-status',
            compact('store')
        );
    }

    // =====================================
    // SELLER DASHBOARD
    // =====================================


public function dashboard()
{
    $user = auth()->user();

    abort_unless(
        $user && $user->role === 'seller' && $user->account_status === 'active',
        403
    );

    $store = $user->store;

    abort_unless(
        $store && $store->status === 'approved',
        403
    );

    // PRODUK MILIK TOKO INI

    $productQuery = \App\Models\Product::where(
        'store_id',
        $store->id
    );

    $products = (clone $productQuery)
        ->with('category')
        ->latest()
        ->take(5)
        ->get();

    // KATEGORI PRODUK MILIK SELLER

    $categories = \Illuminate\Support\Facades\DB::table('categories')->where('categories.is_active',true)
        ->leftJoin('products', function ($join) use ($store) {
            $join->on('categories.id', '=', 'products.category_id')
                ->where('products.store_id', '=', $store->id);
        })
        ->select(
            'categories.id',
            'categories.name','categories.image','categories.sort_order'
        )
        ->selectRaw('COUNT(products.id) as products_count')
        ->groupBy('categories.id', 'categories.name','categories.image','categories.sort_order')
        ->orderBy('categories.sort_order')->orderBy('categories.name')
        ->get();

    // PESANAN YANG TELAH DIBAYAR

    $paidOrders = \App\Models\SellerOrder::where(
        'store_id',
        $store->id
    )->whereHas('order', function ($query) {

        $query->where('payment_status', 'paid');

    })->whereIn('status', [
        'processing',
        'shipped',
        'completed',
    ]);

    // PESANAN TERBARU

    $latestOrders = (clone $paidOrders)
        ->latest()
        ->take(5)
        ->get();

    // PRODUK TERJUAL

    $soldItems = \App\Models\OrderItem::whereHas(
        'sellerOrder',
        function ($query) use ($store) {

            $query->where('store_id', $store->id)
                ->where('status', 'completed')
                ->whereHas('order', function ($orderQuery) {

                    $orderQuery->where(
                        'payment_status',
                        'paid'
                    );

                });

        }
    );

    // TOP ITEM / PRODUK TERLARIS

    $topProducts = (clone $soldItems)
        ->with('product')
        ->selectRaw(
            'product_id, product_name, SUM(quantity) as total_qty'
        )
        ->groupBy('product_id', 'product_name')
        ->orderByDesc('total_qty')
        ->take(3)
        ->get();

    // RINGKASAN TOKO

    $stats = [

        'products' => (clone $productQuery)->count(),

        'sold' => (clone $soldItems)->sum('quantity'),

        'orders' => (clone $paidOrders)->count(),

        'revenue' => (clone $soldItems)->sum('subtotal'),

    ];

    return view('seller.dashboard', compact(
        'store',
        'stats',
        'categories',
        'products',
        'topProducts',
        'latestOrders'
    ));
}
}
