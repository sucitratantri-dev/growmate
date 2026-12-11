@extends('seller.layout')
@section('title','Tulis Journal')
@section('content')
<div class="seller-page-header"><h1>{{ $article->exists?'Edit artikel':'Tulis artikel' }}</h1><a href="{{ route('seller.articles.index') }}">← Kembali</a></div>
<form class="form-card" method="POST" enctype="multipart/form-data" action="{{ $article->exists?route('seller.articles.update',$article):route('seller.articles.store') }}">@csrf @if($article->exists) @method('PUT') @endif
<label>Judul<input name="title" maxlength="180" required value="{{ old('title',$article->title) }}"></label><label>Ringkasan<textarea name="excerpt" maxlength="500">{{ old('excerpt',$article->excerpt) }}</textarea></label><label>Isi artikel<textarea name="body" rows="12" required>{{ old('body',$article->body) }}</textarea></label><label>Foto sampul<input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label><p class="gm-work-muted">Perubahan artikel yang sudah terbit akan menyembunyikan artikel sampai disetujui kembali.</p><div class="gm-work-actions"><button class="gm-work-btn" name="action" value="draft">Simpan draft</button><button class="btn" name="action" value="submit">Ajukan moderasi</button></div></form>
@endsection
