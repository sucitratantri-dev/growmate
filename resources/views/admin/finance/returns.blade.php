@extends('admin.layout')
@section('title','Retur & Refund')
@section('content')
<div class="gm-fin"><h1>Retur & refund.</h1><p>Tinjau kasus per toko. Dana ditahan sampai penyelesaian. Tetapkan nominal refund dahulu, lalu lakukan transfer manual dan catat bukti. Sistem tidak mengirim uang.</p>@include('finance.errors')
@forelse($cases as $case)
@php($o=$case->sellerOrder)
<section class="gm-fin-card"><div class="gm-fin-head"><h2>Kasus #{{ $case->id }} · {{ $o->store_name }}</h2><span class="gm-fin-status">{{ ['open'=>'Diajukan','reviewing'=>'Ditinjau','approved_refund'=>'Refund disetujui — menunggu transfer','refunded'=>'Dana dikembalikan','closed'=>'Ditutup'][$case->status]??$case->status }}</span></div>
<p>{{ $o->order_number }} · {{ $case->reason_type }}</p><p>{{ $case->reason }}</p>
@if($case->evidence)<a href="{{ route('admin.returns.file',[$case,'evidence']) }}" target="_blank" rel="noopener">Bukti Customer</a>@endif
<p>Tanggapan Seller: {{ $case->seller_response??'Belum ada' }}</p>
@if($case->return_tracking)<p>Resi retur: {{ $case->return_tracking }} · <a href="{{ route('admin.returns.file',[$case,'return']) }}" target="_blank" rel="noopener">Bukti pengiriman retur</a></p>@endif
@if($case->return_received_at)<p>Barang retur diterima Seller: {{ $case->return_received_at }}</p>@elseif($case->seller_decision==='return_required')<p>Retur fisik belum diterima Seller.</p>@endif
@if(in_array($case->status,['open','reviewing','approved_refund']))
@php($dest=$case->refund_destination)
<p>Tujuan refund: {{ $dest['bank']??'' }} · {{ $dest['account']??'' }} · {{ $dest['holder']??'' }}</p>
@if($case->status==='approved_refund')
<div class="gm-fin-alert"><b>Nominal refund terkunci: Rp{{ number_format($case->refund_total,0,',','.') }}</b><p>{{ $case->admin_note }}</p><p>Transfer tepat ke rekening di atas setelah memastikan rekening dan penerima. Catat transaksi yang benar-benar berhasil; jangan transfer ulang apabila status bank belum jelas.</p></div>
<form method="POST" action="{{ route('admin.returns.resolve',$case) }}" enctype="multipart/form-data" class="gm-fin-form" onsubmit="return confirm('Dana sudah benar-benar ditransfer?')">@csrf<input type="hidden" name="decision" value="refund"><label>Nominal transfer aktual<input name="amount" type="number" step="0.01" required value="{{ $case->refund_total }}"></label><label>Referensi transfer unik<input name="reference" maxlength="160" required></label><label>Bukti transfer refund<input name="proof" type="file" required accept="image/jpeg,image/png,image/webp"></label><label>Catatan transfer<textarea name="note" required minlength="10" maxlength="2000"></textarea></label><label class="gm-fin-check"><input name="confirmed" type="checkbox" value="1" required>Saya sudah memastikan dana yang benar-benar ditransfer sesuai rencana.</label><button class="gm-fin-btn">Catat refund berhasil</button></form>
<details><summary>Batalkan rencana refund hanya jika belum ditransfer</summary><form method="POST" action="{{ route('admin.returns.resolve',$case) }}" class="gm-fin-form">@csrf<input type="hidden" name="decision" value="close"><label>Alasan<textarea name="note" required minlength="10" maxlength="2000"></textarea></label><label class="gm-fin-check"><input type="checkbox" name="confirmed" value="1" required>Belum ada transfer refund dan hak Customer telah diselesaikan.</label><button class="gm-fin-btn gm-fin-danger">Tutup kasus tanpa refund</button></form></details>
@else
<form method="POST" action="{{ route('admin.returns.resolve',$case) }}" class="gm-fin-form">@csrf<label>Keputusan<select name="decision"><option value="approve_refund">Tetapkan nominal refund (belum transfer)</option><option value="close">Tutup tanpa refund (termasuk penggantian yang sudah selesai)</option></select></label><p>Nominal refund per produk, berdasarkan nilai tersisa:</p>
@foreach($o->commissions as $pc)<label>{{ $pc->product_name }} · Maks. Rp{{ number_format($pc->product_subtotal,0,',','.') }}<input name="items[{{ $pc->order_item_id }}]" type="number" min="0" max="{{ (int)$pc->product_subtotal }}" value="0"></label>@endforeach
<label>Refund ongkir<input name="shipping" type="number" min="0" max="{{ max(0,(int)$o->shipping_cost-(int)$o->returns()->where('status','refunded')->sum('shipping_refund')) }}" value="0"></label><p>Pembatalan sebelum pengiriman wajib mengembalikan seluruh pesanan toko termasuk ongkir. Untuk pengiriman yang sudah berjalan, ongkir ditetapkan terpisah.</p><label>Catatan keputusan, retur fisik dan biaya pengiriman<textarea name="note" required minlength="10" maxlength="2000"></textarea></label><label class="gm-fin-check"><input name="confirmed" type="checkbox" value="1" required>Saya telah memeriksa hak Customer, tanggapan Seller, dan bukti yang diperlukan. Belum ada transfer refund.</label><button class="gm-fin-btn">Simpan keputusan</button></form>
@endif
@else<p>Keputusan: {{ $case->admin_note }}</p>@if($case->refund_proof)<p>Refund Rp{{ number_format($case->refund_total,0,',','.') }} · <a href="{{ route('admin.returns.file',[$case,'refund']) }}" target="_blank" rel="noopener">Bukti refund</a></p>@endif @endif
</section>
@empty<section class="gm-fin-card">Belum ada pengajuan retur.</section>@endforelse {{ $cases->links('pagination::simple-default') }}</div>
@endsection
