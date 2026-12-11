
@extends('admin.layout')

@section('content')
    <div class="admin-heading">
        <div>
            <span class="eyebrow">CURATED COLLECTIONS</span>
            <h1>Kelola Starter Kits</h1>
        </div>

        <a class="btn" href="{{ route('admin.starter-kits.create') }}">
            + Buat paket
        </a>
    </div>

    <div class="admin-card table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama paket</th>
                    <th>Kategori</th>
                    <th>Isi</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($kits as $kit)
                    <tr>
                        <td>{{ $kit->name }}</td>
                        <td>{{ ucfirst($kit->category) }}</td>
                        <td>{{ $kit->items_count }} produk</td>
                        <td>Rp {{ number_format($kit->price, 0, ',', '.') }}</td>
                        <td>{{ $kit->is_active ? 'Aktif' : 'Nonaktif' }}</td>

                        <td>
                            <a href="{{ route('admin.starter-kits.edit', $kit) }}">
                                Edit
                            </a>

                            <form
                                class="inline"
                                method="post"
                                action="{{ route('admin.starter-kits.delete', $kit) }}"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    class="link-button danger"
                                    onclick="return confirm('Nonaktifkan paket ini?')"
                                >
                                    Nonaktifkan
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Belum ada Starter Kit.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $kits->links() }}
    </div>
@endsection
