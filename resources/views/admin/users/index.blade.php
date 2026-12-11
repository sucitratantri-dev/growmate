
@extends('admin.layout')

@section('title', 'Kelola Pengguna')

@section('content')

<section class="gm-users-page">

    <div class="gm-ad-heading">

        <span class="eyebrow">
            USER MANAGEMENT
        </span>

        <h1>Kelola pengguna.</h1>

        <p>
            Pantau dan kelola akun Customer
            serta Seller yang terdaftar di Growmate.
        </p>

    </div>

    {{-- STATISTIK --}}

    <div class="gm-ad-stats">

        <a href="{{ route('admin.users') }}"
           class="gm-ad-stat">

            <span>Total pengguna</span>

            <strong>{{ $stats['total'] }}</strong>

            <small>Customer dan Seller</small>

        </a>

        <a href="{{ route('admin.users', ['role' => 'customer']) }}"
           class="gm-ad-stat">

            <span>Customer</span>

            <strong>{{ $stats['customers'] }}</strong>

            <small>Pengguna dengan role Customer</small>

        </a>

        <a href="{{ route('admin.users', ['role' => 'seller']) }}"
           class="gm-ad-stat stat-approved">

            <span>Seller</span>

            <strong>{{ $stats['sellers'] }}</strong>

            <small>Pengguna dengan role Seller</small>

        </a>

        <a href="{{ route('admin.users', ['status' => 'suspended']) }}"
           class="gm-ad-stat stat-rejected">

            <span>Ditangguhkan</span>

            <strong>{{ $stats['suspended'] }}</strong>

            <small>Akun dengan akses dibatasi</small>

        </a>

    </div>

    {{-- DAFTAR PENGGUNA --}}

    <section class="gm-ad-card">

        <div class="gm-ad-card-head">

            <h2>Daftar pengguna</h2>

            <p>
                Informasi akun yang terdaftar
                pada platform Growmate.
            </p>

        </div>

        {{-- PENCARIAN DAN FILTER --}}

        <form
            method="GET"
            action="{{ route('admin.users') }}"
            class="gm-ad-filters"
        >

            <input
                type="search"
                name="search"
                value="{{ $search }}"
                placeholder="Cari nama atau email..."
                aria-label="Cari pengguna"
            >

            <select name="role" aria-label="Filter role">

                <option value="all"
                    @selected($role === 'all')>
                    Semua role
                </option>

                <option value="customer"
                    @selected($role === 'customer')>
                    Customer
                </option>

                <option value="seller"
                    @selected($role === 'seller')>
                    Seller
                </option>

            </select>

            <select name="status" aria-label="Filter status">

                <option value="all"
                    @selected($status === 'all')>
                    Semua status
                </option>

                <option value="active"
                    @selected($status === 'active')>
                    Aktif
                </option>

                <option value="suspended"
                    @selected($status === 'suspended')>
                    Ditangguhkan
                </option>

            </select>

            <button type="submit"
                    class="gm-ad-button">
                Cari
            </button>

            <a href="{{ route('admin.users') }}"
               class="gm-ad-button secondary">
                Reset
            </a>

        </form>

        {{-- TABEL --}}

        <div class="gm-ad-table-wrap">

            <table class="gm-ad-table gm-users-table">

                <thead>

                    <tr>
                        <th>Pengguna</th>
                        <th>Role</th>
                        <th>Nama toko</th>
                        <th>Terdaftar sejak</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($users as $user)

                        <tr>

                            <td>

                                <div class="gm-user-identity">

                                    <div class="gm-user-avatar">

                                        {{ mb_strtoupper(
                                            mb_substr($user->name, 0, 1)
                                        ) }}

                                    </div>

                                    <div>

                                        <strong>
                                            {{ $user->name }}
                                        </strong>

                                        <small>
                                            {{ $user->email }}
                                        </small>

                                    </div>

                                </div>

                            </td>

                            <td>

                                <span class="gm-user-role {{ $user->role }}">

                                    {{ ucfirst($user->role) }}

                                </span>

                            </td>

                            <td>

                                {{ $user->role === 'seller'
                                    ? ($user->store?->store_name ?? '—')
                                    : '—' }}

                            </td>

                            <td>

                                {{ $user->created_at->format('d/m/Y') }}

                            </td>

                            <td>

                                <span class="gm-user-status {{ $user->account_status }}">

                                    <span class="gm-user-dot"></span>

                                    {{ $user->isSuspended()
                                        ? 'Ditangguhkan'
                                        : 'Aktif' }}

                                </span>

                            </td>

                            <td>

                                <a
                                    href="{{ route('admin.users.show', $user) }}"
                                    class="gm-ad-button"
                                >
                                    Detail →
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6">

                                <div class="gm-ad-empty">

                                    <h3>Pengguna tidak ditemukan.</h3>

                                    <p>
                                        Coba gunakan pencarian
                                        atau filter lainnya.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="gm-ad-pagination">
            {{ $users->links() }}
        </div>

    </section>

</section>

@endsection
