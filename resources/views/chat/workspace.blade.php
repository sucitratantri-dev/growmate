@extends($seller?'seller.layout':'layouts.app')
@section('title',$seller?'Chat Pelanggan':'Pesan Saya')
@section('content')
<section class="gm-chat-workspace">
 <header class="gm-chat-heading"><div><span class="gm-chat-kicker">GROWMATE CONVERSATIONS</span><h1>{{ $seller?'Chat Pelanggan':'Pesan saya' }}</h1><p>{{ $seller?'Bantu pelanggan menemukan kebutuhan berkebunnya.':'Konsultasi produk dan pesanan langsung dengan toko.' }}</p></div>@if(!$seller)<a class="gm-chat-start" href="{{ route('shop') }}">Jelajahi produk</a>@else<a class="gm-chat-start" href="{{ route('seller.chat.settings') }}">Pengaturan chat</a>@endif</header>
 <div class="gm-chat-shell {{ $room?'has-room':'' }}">
  <aside class="gm-chat-list"><h2>Percakapan</h2>
   <form method="GET" action="{{ route($seller?'seller.chat.index':'chat.index') }}" class="gm-chat-search"><input name="q" aria-label="Cari percakapan" placeholder="Cari {{ $seller?'pelanggan':'toko' }}..." value="{{ request('q') }}">@if(request()->boolean('archived'))<input type="hidden" name="archived" value="1">@endif<button>Cari</button></form>
   <div class="gm-chat-tabs"><a class="{{ !request()->boolean('archived')?'active':'' }}" href="{{ route($seller?'seller.chat.index':'chat.index') }}">Kotak masuk</a><a class="{{ request()->boolean('archived')?'active':'' }}" href="{{ route($seller?'seller.chat.index':'chat.index',['archived'=>1]) }}">Arsip</a></div>
   <div data-chat-inbox data-inbox-url="{{ route($seller?'seller.chat.inbox':'chat.inbox',request()->only(['q','archived','page'])) }}" data-current="{{ $room?->id }}">
   @forelse($rooms as $entry)
    @php($name=$seller?($entry->customer?->name??'Pelanggan'):($entry->store?->store_name??'Toko'))
    <a class="gm-chat-room-link {{ $room?->id===$entry->id?'active':'' }}" href="{{ route($seller?'seller.chat.show':'chat.show',[$entry,'archived'=>request()->boolean('archived')?1:null]) }}"><span class="gm-chat-avatar">{{ mb_strtoupper(mb_substr($name,0,1)) }}</span><span class="gm-chat-room-copy"><strong>{{ $name }}</strong><small>{{ $entry->latestMessage?->message ?: ($entry->latestMessage?'Lampiran':'Mulai percakapan') }}</small></span><span class="gm-chat-room-meta"><small>{{ $entry->last_message_at?->format('d/m') }}</small>@if($entry->unread_count)<b>{{ min(99,$entry->unread_count) }}</b>@endif</span></a>
   @empty <p class="gm-chat-empty">Belum ada percakapan di sini.</p> @endforelse
   </div>
   <div class="gm-chat-pages">{{ $rooms->links('pagination::simple-default') }}</div>
  </aside>
  @if($room)
   @php($name=$seller?($room->customer?->name??'Pelanggan'):($room->store?->store_name??'Toko'))
   <section class="gm-chat-room" data-chat-room data-feed="{{ route('chat.feed',$room) }}" data-report="{{ route('chat.report',$room) }}" data-product-url="{{ url('/products') }}" data-kit-url="{{ url('/starter-kits') }}" data-order-url="{{ url($seller?'/seller/orders':'/orders') }}" data-seller="{{ $seller?1:0 }}" data-asset-url="{{ asset('') }}">
    <header class="gm-chat-room-head"><a class="gm-chat-back" href="{{ route($seller?'seller.chat.index':'chat.index') }}" aria-label="Kembali ke percakapan">←</a><span class="gm-chat-avatar">{{ mb_strtoupper(mb_substr($name,0,1)) }}</span><div><strong>{{ $name }}</strong><small>{{ $seller?'Pelanggan Growmate':($room->store?->isOperational()?'Toko terverifikasi':'Toko sedang nonaktif') }}</small></div><form method="POST" action="{{ route('chat.archive',$room) }}">@csrf @method('PATCH')<input type="hidden" name="restore" value="{{ ($seller?$room->seller_archived_at:$room->customer_archived_at)?1:0 }}"><button class="gm-chat-quiet">{{ ($seller?$room->seller_archived_at:$room->customer_archived_at)?'Pulihkan':'Arsipkan' }}</button></form></header>
    <div class="gm-chat-history" data-history role="log" aria-label="Riwayat pesan"><button type="button" class="gm-chat-quiet gm-chat-older" data-older hidden>Muat pesan sebelumnya</button><p class="gm-chat-empty" data-chat-placeholder>Memuat percakapan...</p><div data-messages></div></div>
    <div class="gm-chat-composer">
     <div class="gm-chat-status" data-chat-status role="status"></div>
     <div class="gm-chat-quick">@foreach($seller?\App\Http\Controllers\ChatController::preferences($room->store)['quick_replies']:['Apakah stok tersedia?','Bagaimana cara menanamnya?','Kapan bisa dikirim?'] as $quick)<button type="button" data-quick="{{ $quick }}">{{ $quick }}</button>@endforeach</div>
     <form method="POST" enctype="multipart/form-data" action="{{ route('chat.send',$room) }}" data-chat-form>@csrf
      <div class="gm-chat-reply" data-reply-preview hidden><span></span><button type="button" data-clear-reply aria-label="Batal balas">×</button></div><input type="hidden" name="reply_to_id" value="">
      <div class="gm-chat-reference" data-ref-preview {{ empty($draft)?'hidden':'' }}><span>{{ $draft['title']??'' }}</span><button type="button" data-clear-ref aria-label="Hapus lampiran">×</button></div>
      <input type="hidden" name="type" value="{{ $draft['type']??'' }}"><input type="hidden" name="ref" value="{{ $draft['id']??'' }}">
      <div class="gm-chat-attach"><label>Foto <input name="photo" type="file" accept="image/jpeg,image/png,image/webp"></label><select data-catalog aria-label="Lampirkan produk atau paket"><option value="">+ Produk / Starter Kit</option>@foreach($catalog as $p)<option value="product:{{ $p->id }}">Produk · {{ $p->name }}</option>@endforeach @foreach($kits as $p)<option value="kit:{{ $p->id }}">Paket · {{ $p->name }}</option>@endforeach</select></div>
      <div class="gm-chat-input"><textarea name="message" rows="2" maxlength="2000" placeholder="Tulis pesan..." aria-label="Tulis pesan"></textarea><button type="submit" class="gm-chat-send">Kirim <span aria-hidden="true">➤</span></button></div>
     </form><noscript>Aktifkan JavaScript untuk membaca pesan dan menerima pembaruan otomatis.</noscript>
    </div>
   </section>
  @else
   <section class="gm-chat-welcome"><div class="gm-chat-welcome-icon">✳</div><h2>Percakapan dimulai dari sini</h2><p>{{ $seller?'Pilih pelanggan dari daftar. Kamu juga dapat menghubungi pembeli melalui detail pesanan.':'Pilih toko dari daftar atau mulai chat melalui detail produk, Starter Kits, dan pesanan.' }}</p></section>
  @endif
 </div>
</section>
@endsection
@push('scripts')
<script src="{{ asset('js/chat-room.js') }}?v=2" defer></script>
<script src="{{ asset('js/chat-inbox.js') }}?v=1" defer></script>
@endpush
