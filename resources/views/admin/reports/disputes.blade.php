@extends('admin.layout')
@section('title','Sengketa Pengiriman')
@section('content')
<div class="gm-ad-heading"><h1>Sengketa pengiriman.</h1><p>Akses khusus penyelesaian kendala, bukan laporan pembelian rutin. Jangan menutup sengketa sebelum pemeriksaan selesai.</p></div>@include('admin.reports.tabs')
@forelse($disputes as $case)
<section class="gm-ad-card gm-ops-space"><h2>{{ $case->sellerOrder->store_name }} · Kasus #{{ $case->id }}</h2><p>Referensi: {{ $case->sellerOrder->order_number }} · {{ $case->status }}</p><dl class="gm-ad-information"><dt>Keluhan</dt><dd>{{ $case->reason }}</dd><dt>Tanggapan Seller</dt><dd>{{ $case->seller_response??'Belum ada' }}</dd></dl><form class="gm-ops-form" method="POST" action="{{ route('admin.reports.disputes.resolve',$case) }}" onsubmit="return confirm('Simpan keputusan sengketa?')">@csrf @method('PATCH')<label>Keputusan<select name="decision"><option value="resolve">Kendala selesai (tanpa refund)</option>@if($case->sellerOrder->status==='shipped')<option value="extend">Perpanjang batas konfirmasi</option>@endif</select></label><label>Hari tambahan (jika diperpanjang)<input type="number" name="days" min="1" max="30"></label><label>Alasan<textarea name="reason" required minlength="10" maxlength="2000"></textarea></label><button class="gm-ad-button">Simpan keputusan</button></form><p>Refund harus direkonsiliasi melalui penyedia pembayaran; halaman ini tidak mengirim refund.</p></section>
@empty<section class="gm-ad-card"><div class="gm-ad-empty">Tidak ada sengketa aktif.</div></section>@endforelse
{{ $disputes->links() }}
@endsection
