
@extends('admin.layout')

@section('content')
    <div class="admin-heading">
        <div>
            <h1>{{ $product->exists ? 'Edit' : 'Tambah' }} Produk</h1>
        </div>

        <a href="{{ route('admin.products') }}">← Kembali</a>
    </div>

    <form
        class="form-card"
        method="post"
        action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
    >
        @csrf

        @if($product->exists)
            @method('PUT')
        @endif

        <label>
            Nama produk
            <input
                name="name"
                required
                value="{{ old('name', $product->name) }}"
            >
        </label>

        <label>
            Kategori
            <select name="category_id">
                <option value="">Pilih kategori</option>

                @foreach($categories as $c)
                    <option
                        value="{{ $c->id }}"
                        @selected(old('category_id', $product->category_id) == $c->id)
                    >
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>
        </label>

        <label>
            Deskripsi
            <textarea name="description">{{ old('description', $product->description) }}</textarea>
        </label>

        <div class="form-row">
            <label>
                Harga
                <input
                    type="number"
                    name="price"
                    min="0"
                    required
                    value="{{ old('price', $product->price) }}"
                >
            </label>

            <label>
                Stok
                <input
                    type="number"
                    name="stock"
                    min="0"
                    required
                    value="{{ old('stock', $product->stock ?? 0) }}"
                >
            </label>

            <label>
                Stok minimum
                <input
                    type="number"
                    name="min_stock"
                    min="0"
                    value="{{ old('min_stock', $product->min_stock ?? 3) }}"
                >
            </label>
        </div>

        <label>
            Tingkat kesulitan
            <input
                name="difficulty"
                value="{{ old('difficulty', $product->difficulty) }}"
            >
        </label>

        <label>
            Kebutuhan cahaya
            <input
                name="sunlight"
                value="{{ old('sunlight', $product->sunlight) }}"
            >
        </label>

        <label>
            Kebutuhan air
            <input
                name="water_needs"
                value="{{ old('water_needs', $product->water_needs) }}"
            >
        </label>

        <label>
            Estimasi panen (hari)
            <input
                type="number"
                name="harvest_days"
                value="{{ old('harvest_days', $product->harvest_days) }}"
            >
        </label>

        <label class="check">
            <input
                type="checkbox"
                name="is_active"
                value="1"
                @checked(old('is_active', $product->is_active ?? true))
            >
            Aktif
        </label>

        <button class="btn">Simpan produk</button>
    </form>
@endsection
