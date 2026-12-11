@extends('seller.layout')
@section('title','Pengaturan Chat')
@section('content')
<section class="gm-chat-workspace"><header class="gm-chat-heading"><div><span class="gm-chat-kicker">SELLER CHAT SETTINGS</span><h1>Pengaturan chat</h1><p>Atur jam pelayanan dan balasan pelanggan. Pesan otomatis tidak aktif secara default.</p></div><a class="gm-chat-start" href="{{ route('seller.chat.index') }}">Kembali ke chat</a></header>
<form method="POST" action="{{ route('seller.chat.settings.update') }}" class="seller-panel gm-chat-settings">@csrf @method('PATCH')
<h2>Pesan sambutan</h2><input type="hidden" name="welcome_enabled" value="0"><label><input type="checkbox" name="welcome_enabled" value="1" @checked(old('welcome_enabled',$preferences['welcome_enabled']))> Aktifkan sambutan pertama</label><textarea name="welcome_message" required maxlength="500" rows="3">{{ old('welcome_message',$preferences['welcome_message']) }}</textarea>
<h2>Jam pelayanan (WIB)</h2><div class="gm-chat-hours"><label>Buka<input name="opens" type="time" required value="{{ old('opens',$preferences['opens']) }}"></label><label>Tutup<input name="closes" type="time" required value="{{ old('closes',$preferences['closes']) }}"></label></div><p>Jam buka dan tutup berlaku setiap hari. Jam tutup dapat melewati tengah malam.</p>
<input type="hidden" name="away_enabled" value="0"><label><input type="checkbox" name="away_enabled" value="1" @checked(old('away_enabled',$preferences['away_enabled']))> Aktifkan balasan di luar jam pelayanan</label><textarea name="away_message" required maxlength="500" rows="3">{{ old('away_message',$preferences['away_message']) }}</textarea><p>Balasan di luar jam pelayanan paling banyak satu kali per hari per percakapan, dan diutamakan daripada sambutan pertama.</p>
<h2>Template jawaban cepat</h2><label>Isi satu template per baris (maksimal 10)<textarea name="quick_replies" maxlength="1500" rows="6">{{ old('quick_replies',implode("\n",$preferences['quick_replies'])) }}</textarea></label><button class="gm-chat-send">Simpan pengaturan chat</button>
</form></section>
@endsection
