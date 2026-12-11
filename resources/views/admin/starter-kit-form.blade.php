
@extends('admin.layout')

@section('content')
    <div class="admin-heading">
        <div>
            <span class="eyebrow">KIT BUILDER</span>
            <h1>{{ $kit->exists ? 'Edit' : 'Buat' }} Starter Kit</h1>
        </div>

        <a href="{{ route('admin.starter-kits') }}">← Kembali</a>
    </div>

    <form
        class="form-card"
        method="post"
        enctype="multipart/form-data"
        action="{{ $kit->exists ? route('admin.starter-kits.update', $kit) : route('admin.starter-kits.store') }}"
    >
        @csrf

        @if($kit->exists)
            @method('PUT')
        @endif

        <label>
            Nama paket
            <input
                name="name"
                required
                value="{{ old('name', $kit->name) }}"
            >
        </label>

        <label>
            Kategori
            <select name="category" required>
                @foreach([
                    'vegetable' => 'Vegetable Kits',
                    'flower' => 'Flower Kits',
                    'balcony' => 'Balcony Kits',
                    'beginner' => 'Beginner Kits'
                ] as $key => $label)
                    <option
                        value="{{ $key }}"
                        @selected(old('category', $kit->category) == $key)
                    >
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </label>

        <label>
            Deskripsi
            <textarea name="description">{{ old('description', $kit->description) }}</textarea>
        </label>

        <label>
            Harga paket (Rp)
            <input
                type="number"
                name="price"
                min="0"
                required
                value="{{ old('price', $kit->price) }}"
            >
        </label>

        <label>
            Foto paket
            <input
                type="file"
                name="image"
                accept="image/*"
            >

            @if($kit->image)
                <small>Foto saat ini: {{ $kit->image }}</small>
            @endif
        </label>

        <h3>Pilih produk yang menjadi isi paket</h3>

        <div class="kit-admin-products">
            @foreach($products as $product)
                @php($existing = $kit->items->firstWhere('product_id', $product->id))

                <label class="kit-admin-product">
                    <input
                        type="checkbox"
                        name="products[]"
                        value="{{ $product->id }}"
                        @checked($existing || in_array($product->id, old('products', [])))
                    >

                    <span>
                        {{ $product->name }}

                        <small>
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </small>
                    </span>

                    <input
                        type="number"
                        name="quantities[{{ $product->id }}]"
                        min="1"
                        max="99"
                        value="{{ old('quantities.'.$product->id, $existing->quantity ?? 1) }}"
                        aria-label="Jumlah {{ $product->name }}"
                    >
                </label>
            @endforeach
        </div>

        <label class="check">
            <input
                type="checkbox"
                name="is_active"
                value="1"
                @checked(old('is_active', $kit->is_active ?? true))
            >
            Tampilkan di website
        </label>

        <button class="btn">Simpan Starter Kit</button>
    </form>
@endsection
