<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminUserController extends Controller
{
    // ==============================
    // ADMIN ACCESS
    // ==============================

    private function ensureAdmin(): void
    {
        abort_unless(
            auth()->user()?->role === 'admin',
            403
        );
    }

    // ==============================
    // DAFTAR PENGGUNA
    // ==============================

    public function index(Request $request)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'search' => 'nullable|string|max:150',
            'role' => 'nullable|in:all,customer,seller',
            'status' => 'nullable|in:all,active,suspended',
        ]);

        $search = trim($data['search'] ?? '');
        $role = $data['role'] ?? 'all';
        $status = $data['status'] ?? 'all';

        $baseQuery = User::whereIn('role', [
            'customer',
            'seller',
        ]);

        $stats = [
            'total' => (clone $baseQuery)->count(),

            'customers' => (clone $baseQuery)
                ->where('role', 'customer')
                ->count(),

            'sellers' => (clone $baseQuery)
                ->where('role', 'seller')
                ->count(),

            'suspended' => (clone $baseQuery)
                ->where('account_status', 'suspended')
                ->count(),
        ];

        $users = (clone $baseQuery)

            ->with('store')

            ->when($search !== '', function ($query) use ($search) {

                $query->where(function ($query) use ($search) {

                    $query->where(
                        'name',
                        'like',
                        '%' . $search . '%'
                    )

                    ->orWhere(
                        'email',
                        'like',
                        '%' . $search . '%'
                    );

                });

            })

            ->when($role !== 'all', function ($query) use ($role) {

                $query->where('role', $role);

            })

            ->when($status !== 'all', function ($query) use ($status) {

                $query->where('account_status', $status);

            })

            ->latest()

            ->paginate(15)

            ->withQueryString();

        return view('admin.users.index', compact(
            'users',
            'stats',
            'search',
            'role',
            'status'
        ));
    }

    // ==============================
    // DETAIL PENGGUNA
    // ==============================

    public function show(User $user)
    {
        $this->ensureAdmin();

        abort_unless(
            in_array($user->role, [
                'customer',
                'seller',
            ], true),
            403
        );

        $user->load('store');

        return view('admin.users.show', compact(
            'user'
        ));
    }

    // ==============================
    // TANGGUHKAN AKUN
    // ==============================

    public function suspend(Request $request, User $user)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'suspension_reason' =>
                'required|string|min:10|max:1000',
        ]);

        DB::transaction(function () use ($user, $data) {

            $user = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                in_array($user->role, [
                    'customer',
                    'seller',
                ], true),
                403
            );

            abort_unless(
                $user->account_status === 'active',
                422,
                'Akun sudah ditangguhkan.'
            );

            abort_if($user->store && $user->store->sellerOrders()->whereIn('status',['pending_payment','processing','shipped'])->whereHas('order',fn($q)=>$q->whereIn('payment_status',['pending','paid','refund_review']))->exists(),422,'Toko masih memiliki pesanan berjalan. Gunakan penonaktifan operasional terlebih dahulu.');
            $user->update([
                'account_status' => 'suspended',

                'suspension_reason' =>
                    $data['suspension_reason'],

                'suspended_at' => now(),

                'remember_token' => null,
            ]);
            \App\Models\AdminActivityLog::record('account_suspended',auth()->id(),$user->store?->id,$data['suspension_reason'],['user_id'=>$user->id]);
        });

        return back()->with(
            'success',
            'Akun pengguna berhasil ditangguhkan.'
        );
    }

    // ==============================
    // AKTIFKAN KEMBALI
    // ==============================

    public function activate(User $user)
    {
        $this->ensureAdmin();

        DB::transaction(function () use ($user) {

            $user = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                in_array($user->role, [
                    'customer',
                    'seller',
                ], true),
                403
            );

            abort_unless(
                $user->account_status === 'suspended',
                422
            );

            $user->update([
                'account_status' => 'active',
                'suspension_reason' => null,
                'suspended_at' => null,
            ]);
            \App\Models\AdminActivityLog::record('account_activated',auth()->id(),$user->store?->id,null,['user_id'=>$user->id]);
        });

        return back()->with(
            'success',
            'Akun pengguna berhasil diaktifkan kembali.'
        );
    }
}
