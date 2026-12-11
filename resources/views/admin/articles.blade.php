@extends('admin.layout')
@section('title','Moderasi Journal')
@section('content')
<div class="gm-ad-heading"><h1>Moderasi Journal.</h1><p>Periksa artikel yang diajukan oleh Seller.</p></div>
@forelse($articles as $a)<section class="gm-ad-card" style="margin-bottom:18px"><h2>{{ $a->title }}</h2><p>{{ $a->store?->store_name ?? 'Artikel platform' }} · {{ $a->store_id ? $a->moderation_status : ($a->is_published?'Published':'Draft') }}</p><p>{{ $a->excerpt }}</p><details><summary>Baca isi artikel</summary><p style="white-space:pre-wrap">{{ $a->body }}</p>@if($a->image)<img src="{{ \App\Services\PublicMedia::url($a->image) }}" alt="Sampul" style="max-width:240px">@endif</details>@if($a->store_id && $a->moderation_status==='pending')<form method="POST" action="{{ route('admin.articles.moderate',$a) }}" style="margin-top:15px">@csrf @method('PATCH')<label>Catatan keputusan<textarea name="note" maxlength="1000" rows="3" style="display:block;width:100%"></textarea></label><button class="gm-ad-button" name="decision" value="approved">Setujui</button><button class="gm-ad-button reject" name="decision" value="rejected">Tolak</button></form>@endif</section>@empty<p>Belum ada artikel.</p>@endforelse
{{ $articles->links('pagination::simple-default') }}
@endsection
