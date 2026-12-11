@auth
    @if(in_array(auth()->user()->role,['customer','seller'],true))
    <form method="POST" action="{{ $action }}" class="gm-chat-start-form">@csrf
        <button type="submit" class="gm-chat-start"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M21 11.5a9 9 0 0 1-13 8L3 21l1.5-5A9 9 0 1 1 21 11.5Z"/></svg>{{ $label }}</button>
    </form>
    @endif
@else
    <a href="{{ route('login') }}" class="gm-chat-start">{{ $label }} · Masuk</a>
@endauth
