@extends('admin.layout')
@section('title','Pengawasan Toko')
@section('content')
<div class="gm-ad-heading"><span class="eyebrow">SELLER OPERATIONS</span><h1>{{ $store->store_name }}</h1><p>Pengawasan operasional toko tanpa menangguhkan akun pembeli.</p></div>
@include('admin.reports.tabs')
<div class="gm-ad-stats">@foreach(['Produk'=>$store->products_count,'Status'=>$store->operational_status==='active'?'Aktif':'Nonaktif','Aktivitas terakhir'=>$store->last_activity_at?->format('d/m/Y')??'—','Permintaan aktivasi'=>$store->reactivation_requested_at?->format('d/m/Y')??'—'] as $label=>$value)<div class="gm-ad-stat"><span>{{ $label }}</span><strong style="font-size:21px">{{ $value }}</strong></div>@endforeach</div>
<section class="gm-ad-card"><h2>Keputusan operasional</h2><p>Penonaktifan menghentikan penjualan baru; pesanan lama tetap dapat diproses. Batas tanpa produk: {{ $settings->no_product_limit_days }} hari; tanpa aktivitas: {{ $settings->inactivity_limit_days }} hari.</p>
@if($store->deactivation_reason)<p>Alasan terakhir: {{ $store->deactivation_reason }}</p>@endif
<form class="gm-ops-form" method="POST" action="{{ route('admin.reports.stores.change',$store) }}" onsubmit="return confirm('Simpan keputusan operasional?')">@csrf @method('PATCH')
<label>Keputusan<select name="decision">@if($store->operational_status==='active')<option value="deactivate">Nonaktifkan toko</option>@else<option value="activate">Aktifkan kembali</option>@if($store->reactivation_requested_at)<option value="decline">Tolak permintaan aktivasi</option>@endif @endif</select></label>
<label>Alasan<textarea name="reason" required minlength="10" maxlength="1000" rows="3">{{ old('reason') }}</textarea></label><button class="gm-ad-button">Simpan keputusan</button></form></section>
<section class="gm-ad-card gm-ops-space"><h2>Riwayat tindakan toko</h2>@include('admin.reports.log-table'){{ $logs->links() }}</section>
@endsection
