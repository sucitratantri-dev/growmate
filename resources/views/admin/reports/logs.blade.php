@extends('admin.layout')
@section('title','Riwayat Tindakan')
@section('content')
<div class="gm-ad-heading"><h1>Riwayat tindakan.</h1><p>Catatan keputusan operasional dan perubahan kebijakan.</p></div>@include('admin.reports.tabs')
<section class="gm-ad-card"><h2>Aktivitas Admin dan sistem</h2>@include('admin.reports.log-table'){{ $logs->links() }}</section>
<section class="gm-ad-card gm-ops-space"><h2>Perubahan pengaturan</h2><div class="gm-ad-table-wrap"><table class="gm-ad-table"><thead><tr><th>Waktu</th><th>ID Admin</th><th>Nilai lama</th><th>Nilai baru</th></tr></thead><tbody>@forelse($settingsLogs as $entry)<tr><td>{{ $entry->created_at }}</td><td>{{ $entry->user_id }}</td><td><pre>{{ json_encode(json_decode($entry->old_values),JSON_PRETTY_PRINT) }}</pre></td><td><pre>{{ json_encode(json_decode($entry->new_values),JSON_PRETTY_PRINT) }}</pre></td></tr>@empty<tr><td colspan="4">Belum ada perubahan.</td></tr>@endforelse</tbody></table></div></section>
@endsection
