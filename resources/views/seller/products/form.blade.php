@extends('seller.layout')

@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')

@section('content')
    <div class="seller-page-header">
        <div>
            <span class="seller-eyebrow">MANAJEMEN TOKO</span>
            <h1>{{ $product->exists ? 'Edit Produk' : 'Tambah Produk' }}</h1>
            <p>Lengkapi informasi produk yang akan ditampilkan di toko Anda.</p>
        </div>

        <a href="{{ route('seller.products') }}" class="seller-primary-link">
            ← Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        class="form-card" enctype="multipart/form-data"
        method="POST"
        action="{{ $product->exists
            ? route('seller.products.update', $product)
            : route('seller.products.store') }}"
    >
        @csrf

        @if ($product->exists)
            @method('PUT')
        @endif

        <div class="seller-product-photo-field" style="margin-bottom:18px;">
            <label for="product-image-input" style="display:block;font-weight:600;margin-bottom:8px;">Foto produk {{ $product->exists ? '(opsional jika tidak ingin mengganti)' : '(wajib)' }}</label>
            <input
                id="product-image-input"
                type="file"
                name="image"
                accept="image/jpeg,image/png,image/webp"
                {{ $product->exists ? '' : 'required' }}
            >
            <small style="display:block;color:#718078;margin-top:6px;">Format JPG, PNG, atau WEBP. Maksimal 4 MB.</small>
            <div style="margin-top:12px;">
                <img
                    id="product-image-preview"
                    src="{{ $product->image ? \App\Services\PublicMedia::url($product->image) : asset('images/gm-placeholder.svg') }}"
                    alt="Preview foto produk"
                    style="display:block;width:180px;height:150px;object-fit:cover;border:1px solid #dfe7df;border-radius:12px;background:#f4f7f1;"
                >
            </div>
            @error('image')<small style="display:block;color:#b42318;margin-top:6px;">{{ $message }}</small>@enderror
        </div>
        <label>
            Nama Produk
            <input
                type="text"
                name="name"
                required
                value="{{ old('name', $product->name) }}"
                placeholder="Masukkan nama produk"
            >
        </label>

        <label>
            Kategori
            <select name="category_id" required>
                <option value="">Pilih kategori</option>

                @foreach ($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        @selected(old('category_id', $product->category_id) == $category->id)
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </label>

        <label>
            Deskripsi
            <textarea
                name="description"
                rows="5"
                placeholder="Jelaskan informasi produk..."
            >{{ old('description', $product->description) }}</textarea>
        </label>

        <div class="form-row">
            <label>
                Harga (Rp)
                <input
                    type="number"
                    name="price"
                    min="0"
                    required
                    value="{{ old('price', $product->price) }}"
                >
            </label>

            <label>
                Stok tersedia (di luar pesanan yang sudah direservasi)
                @if($product->exists)<input type="hidden" name="stock_baseline" value="{{ $product->stock }}">@endif
                <input
                    type="number"
                    name="stock"
                    min="0"
                    required
                    value="{{ old('stock', $product->stock ?? 0) }}"
                >
            </label>

            <label>
                Stok Minimum
                <input
                    type="number"
                    name="min_stock"
                    min="0"
                    value="{{ old('min_stock', $product->min_stock ?? 3) }}"
                >
            </label>
        </div>

        <label>
            Tingkat Kesulitan
            <input
                type="text"
                name="difficulty"
                value="{{ old('difficulty', $product->difficulty) }}"
                placeholder="Contoh: Mudah"
            >
        </label>

        <label>
            Kebutuhan Cahaya
            <input
                type="text"
                name="sunlight"
                value="{{ old('sunlight', $product->sunlight) }}"
                placeholder="Contoh: Sinar matahari tidak langsung"
            >
        </label>

        <label>
            Kebutuhan Air
            <input
                type="text"
                name="water_needs"
                value="{{ old('water_needs', $product->water_needs) }}"
                placeholder="Contoh: Penyiraman 2 kali sehari"
            >
        </label>

        <label>
            Estimasi Panen (Hari)
            <input
                type="number"
                name="harvest_days"
                min="0"
                value="{{ old('harvest_days', $product->harvest_days) }}"
                placeholder="Contoh: 60"
            >
        </label>

        <label class="check">
            <input type="hidden" name="is_active" value="0">
            <input
                type="checkbox"
                name="is_active"
                value="1"
                @checked(old('is_active', $product->is_active ?? true))
            >
            Aktifkan produk
        </label>

        <button type="submit" class="btn">
            {{ $product->exists ? 'Simpan Perubahan' : 'Tambah Produk' }}
        </button>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const input = document.getElementById('product-image-input');
            const preview = document.getElementById('product-image-preview');

            if (!input || !preview) return;

            input.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (!file) return;

                if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                    this.value = '';
                    alert('Pilih foto JPG, PNG, atau WEBP.');
                    return;
                }

                preview.src = URL.createObjectURL(file);
            });
        });
    </script>
@endsection