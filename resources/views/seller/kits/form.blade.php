@extends('seller.layout')
@section('title',$kit->exists?'Edit Starter Kit':'Buat Starter Kit')
@section('content')
<div class="seller-page-header"><h1>{{ $kit->exists?'Edit paket':'Buat paket' }}</h1><a href="{{ route('seller.starter-kits.index') }}">← Kembali</a></div>
<form class="form-card" enctype="multipart/form-data" method="POST" action="{{ $kit->exists?route('seller.starter-kits.update',$kit):route('seller.starter-kits.store') }}">@csrf @if($kit->exists) @method('PUT') @endif
<label>Nama paket<input name="name" required maxlength="160" value="{{ old('name',$kit->name) }}"></label><label>Kategori<select name="category">@foreach(['vegetable'=>'Vegetable Kits','flower'=>'Flower Kits','balcony'=>'Balcony Kits','beginner'=>'Beginner Kits'] as $key=>$label)<option value="{{ $key }}" @selected(old('category',$kit->category)===$key)>{{ $label }}</option>@endforeach</select></label><label>Deskripsi<textarea name="description">{{ old('description',$kit->description) }}</textarea></label><label>Foto paket<input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label>
<h2>Isi paket</h2><p class="gm-work-muted">Isi jumlah tiap produk (0 jika tidak dipilih). Harga paket mengikuti harga produk terkini; tidak ada diskon paket.</p>
@foreach($products as $p)<label class="gm-kit-item">{{ $p->name }} — Rp{{ number_format($p->price,0,',','.') }} · stok {{ $p->stock }}<input type="number" min="0" max="99" name="items[{{ $p->id }}]" value="{{ old('items.'.$p->id,$kit->exists?($kit->items->firstWhere('product_id',$p->id)?->quantity??0):0) }}"></label>@endforeach
@if($products->isEmpty())<p>Tambahkan produk aktif terlebih dahulu.</p>@endif
<label class="check"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$kit->is_active??true))> Tampilkan paket</label><button class="btn" @disabled($products->isEmpty())>Simpan paket</button></form>
@endsection
