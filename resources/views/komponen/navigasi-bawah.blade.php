@php
    $jumlahNotifikasiBelumDibaca = auth()->check()
        ? auth()->user()->jumlahNotifikasiBelumDibaca()
        : 0;

    $jumlahPerluTinjau = auth()->check() ? auth()->user()->jumlahPerluTinjau() : 0;

    $menu = [
        ['url' => url('/'),                                                   'aktif' => request()->is('/', 'kota*', 'kampus*'), 'ikon' => 'home'],
        ['url' => route('cari'),                                              'aktif' => request()->is('cari*'),       'ikon' => 'search'],
        ['url' => route('post.create'),                                       'aktif' => request()->is('buat*'),       'ikon' => 'plus'],
        ['url' => auth()->check() ? route('notifikasi') : route('login'),    'aktif' => request()->is('notifikasi*'), 'ikon' => 'bell'],
        ['url' => route('akun.index'),                                        'aktif' => request()->is('akun*'),       'ikon' => 'profil'],
    ];

    if (auth()->check() && auth()->user()->isAdmin()) {
        $menu[] = ['url' => route('admin.dashboard'), 'aktif' => request()->is('admin*'), 'ikon' => 'admin'];
    }
@endphp

<nav class="navigasi-bawah fixed inset-x-0 bottom-0 z-50 border-t border-neutral-200 bg-white">
    <div class="mx-auto flex max-w-md items-center justify-around py-2">
        @foreach ($menu as $item)
            <a href="{{ $item['url'] }}"
                class="relative flex flex-1 justify-center py-2 transition {{ $item['aktif'] ? 'text-neutral-900' : 'text-neutral-400 hover:text-neutral-700' }}">

                @if ($item['ikon'] === 'home')
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z" />
                    </svg>

                @elseif ($item['ikon'] === 'search')
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.2-5.2M16.5 10.5a6 6 0 11-12 0 6 6 0 0112 0z" />
                    </svg>

                @elseif ($item['ikon'] === 'plus')
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" d="M12 8v8M8 12h8" />
                    </svg>

                @elseif ($item['ikon'] === 'bell')
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <span data-lencana-notifikasi
                        style="{{ $jumlahNotifikasiBelumDibaca > 0 ? '' : 'display:none' }}"
                        class="absolute right-[calc(50%-14px)] top-1.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold leading-none text-white">@if ($jumlahNotifikasiBelumDibaca > 0){{ $jumlahNotifikasiBelumDibaca > 9 ? '9+' : $jumlahNotifikasiBelumDibaca }}@endif</span>

                @elseif ($item['ikon'] === 'admin')
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                    </svg>
                    <span data-lencana-admin
                        style="{{ $jumlahPerluTinjau > 0 ? '' : 'display:none' }}"
                        class="absolute right-[calc(50%-14px)] top-1.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold leading-none text-white">@if ($jumlahPerluTinjau > 0){{ $jumlahPerluTinjau > 9 ? '9+' : $jumlahPerluTinjau }}@endif</span>

                @else
                    <svg class="h-7 w-7" fill="{{ $item['aktif'] ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <circle cx="12" cy="8" r="4" />
                        <path stroke-linecap="round" d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7z" />
                    </svg>
                @endif
            </a>
        @endforeach
    </div>
</nav>