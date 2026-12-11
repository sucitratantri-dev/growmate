
@extends('admin.layout')

@section('content')
    <div class="admin-heading">
        <div>
            <span class="eyebrow">CATALOG</span>
            <h1>Kelola Produk</h1>
        </div>

        <a class="btn" href="{{ route('admin.products.create') }}">
            + Tambah produk
        </a>
    </div>

    <div class="admin-card table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($products as $p)
                    <tr>
                        <td>{{ $p->name }}</td>
                        <td>Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                        <td>{{ $p->stock }}</td>
                        <td>{{ $p->is_active ? 'Aktif' : 'Nonaktif' }}</td>

                        <td>
                            <a href="{{ route('admin.products.edit', $p) }}">
                                Edit
                            </a>

                            <form
                                class="inline"
                                method="post"
                                action="{{ route('admin.products.delete', $p) }}"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    class="link-button danger"
                                    onclick="return confirm('Nonaktifkan produk ini?')"
                                >
                                    Nonaktifkan
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $products->links() }}
    </div>
@endsection
