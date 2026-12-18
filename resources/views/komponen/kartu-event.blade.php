@php
    $inisial = mb_strtoupper(mb_substr($event['penulis'] ?? $event['penyelenggara'] ?? 'E', 0, 1));
    $fotoPenulis = \App\Models\User::fotoProfilUntuk(isset($event['user_id']) ? (int) $event['user_id'] : null);
    $isKampus = ($event['scope'] ?? '') === 'Kampus';
    $tanggalAwal = \Carbon\Carbon::parse($event['tanggal'])->locale(app()->getLocale());
    $adaRentang = ! empty($event['tanggal_selesai']) && $event['tanggal_selesai'] !== $event['tanggal'];
    $tanggal = $adaRentang
        ? $tanggalAwal->translatedFormat('d F Y').' – '.\Carbon\Carbon::parse($event['tanggal_selesai'])->locale(app()->getLocale())->translatedFormat('d F Y')
        : $tanggalAwal->translatedFormat('l, d F Y');
    $statusDibuka = ($event['status'] ?? 'Dibuka') !== 'Ditutup';
    $sudahSuka = (bool) ($event['disukai'] ?? false);
    $mapsUrl = !empty($event['lokasi_url']) ? $event['lokasi_url'] : 'https://www.google.com/maps/search/?api=1&query=' . urlencode($event['lokasi'] ?? '');
    $urlDetail = route('event.show', ['id' => $event['id'], 'from' => request()->getRequestUri()]);
    $bisaBuka = ! ($tanpaLinkDetail ?? false);
@endphp

<article id="event-{{ $event['id'] }}"
    @if ($bisaBuka)
        data-href="{{ $urlDetail }}"
        onclick="if (!event.target.closest('a,button,form,details,summary,input,select,textarea,label,video') && !window.getSelection().toString()) { window.location.href = this.dataset.href; }"
    @endif
    class="scroll-mt-24 rounded-2xl border border-neutral-200 bg-white p-4 sm:p-5 transition hover:bg-neutral-50/60 {{ $bisaBuka ? 'cursor-pointer' : '' }}">
    <div class="flex items-start justify-between gap-3">
        <div class="flex min-w-0 items-center gap-3">
            @include('komponen.avatar', ['foto' => $fotoPenulis, 'inisial' => $inisial, 'kelas' => 'avatar-kecil'])

            <div class="min-w-0">
                <h6 class="truncate text-[15px] font-bold leading-tight text-neutral-900">
                    @if (!empty($event['user_id']))
                        <a href="{{ route('pengguna.show', $event['user_id']) }}" class="hover:underline">{{ $event['penulis'] }}</a>
                    @else
                        {{ $event['penulis'] }}
                    @endif
                </h6>
                <p class="truncate text-sm text-neutral-500">{{ __('app.event_label') }} · {{ $tanggal }}</p>
            </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            @if ($bisaEdit ?? false)
                <a href="{{ route('event.edit', $event['id']) }}" title="{{ __('app.edit') }}" aria-label="{{ __('app.edit') }}"
                    class="ikon-aksi ikon-aksi-tombol">
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
                </a>
            @endif

            <span title="{{ $isKampus ? __('app.kampus') : __('app.umum') }}"
                class="ikon-aksi">
                @if ($isKampus)
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 00-.491 6.347A48.62 48.62 0 0112 20.904a48.62 48.62 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.636 50.636 0 00-2.658-.813A59.906 59.906 0 0112 3.493a59.903 59.903 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5" />
                </svg>
                @else
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418" />
                </svg>
                @endif
                <span class="sr-only">{{ $isKampus ? __('app.kampus') : __('app.umum') }}</span>
            </span>

        </div>
    </div>

    <div class="mt-3">
        <span class="inline-block rounded-full px-3 py-0.5 text-xs font-semibold {{ $statusDibuka ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-700' }}">
            {{ $statusDibuka ? __('app.pendaftaran_dibuka') : __('app.pendaftaran_ditutup') }}
        </span>
    </div>

    <h3 class="mt-2 text-[15px] font-bold leading-snug text-neutral-900">{{ $event['judul'] }}</h3>

    <div class="mt-2 space-y-1 text-sm text-neutral-700">
        <p>🕒 {{ $event['waktu'] }}</p>
        <p>
            📍 <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer" class="font-medium text-emerald-800 hover:underline inline-flex items-center gap-1">
                {{ $event['lokasi'] }}
                <svg class="h-3 w-3 opacity-60 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
            </a>
        </p>
        <p>🎟️ {{ $event['biaya'] }}</p>
        <p>🏷️ {{ __('app.penyelenggara') }}: {{ $event['penyelenggara'] }}</p>
    </div>

    <p class="mt-3 text-[15px] leading-relaxed text-neutral-900">{{ $event['deskripsi'] }}</p>

    {{-- Lampiran Foto Event --}}
    @if (!empty($event['foto']))
        <button type="button" data-lightbox="image" data-src="{{ asset($event['foto']) }}" aria-label="{{ __('app.perbesar_foto_event') }}"
            class="mt-3 block w-full cursor-zoom-in overflow-hidden rounded-xl border border-neutral-200 bg-neutral-100">
            <img src="{{ asset($event['foto']) }}" alt="{{ __('app.foto_event') }}" class="max-h-96 w-full object-contain">
        </button>
    @endif

    {{-- Lampiran Video Event --}}
    @if (!empty($event['video']))
        <div class="relative mt-3 overflow-hidden rounded-xl border border-neutral-200 bg-black">
            <video src="{{ asset($event['video']) }}" controls class="max-h-96 w-full object-contain"></video>
            <button type="button" data-lightbox="video" data-src="{{ asset($event['video']) }}" aria-label="{{ __('app.perbesar_video_event') }}" title="{{ __('app.perbesar_video') }}"
                class="absolute right-2 top-2 rounded-full bg-black/60 p-1.5 text-white hover:bg-black/80">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                </svg>
            </button>
        </div>
    @endif

    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-4">
            <span class="rounded-md bg-neutral-100 px-2 py-1 text-xs text-neutral-600">{{ $event['kategori'] }}</span>

            @auth
                <form method="POST" action="{{ route('event.suka', $event['id']) }}">
                    @csrf
                    <button type="submit"
                        class="flex items-center gap-1.5 text-sm transition {{ $sudahSuka ? 'text-rose-600' : 'text-neutral-500 hover:text-rose-600' }}">
                        <svg class="h-[18px] w-[18px]" fill="{{ $sudahSuka ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.49-2.02-4.5-4.5-4.5-1.74 0-3.25 1-4 2.46C12.75 4.75 11.24 3.75 9.5 3.75 7.02 3.75 5 5.76 5 8.25c0 4.5 7 11.25 7 11.25s7-6.75 7-11.25z" />
                        </svg>
                        <span>{{ $event['suka'] }}</span>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="flex items-center gap-1.5 text-sm text-neutral-500 hover:text-rose-600">
                    <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.49-2.02-4.5-4.5-4.5-1.74 0-3.25 1-4 2.46C12.75 4.75 11.24 3.75 9.5 3.75 7.02 3.75 5 5.76 5 8.25c0 4.5 7 11.25 7 11.25s7-6.75 7-11.25z" />
                    </svg>
                    <span>{{ $event['suka'] }}</span>
                </a>
            @endauth

            @if ($tanpaLinkDetail ?? false)
                <span class="flex items-center gap-1.5 text-sm text-neutral-500" aria-label="{{ __('app.jumlah_balasan', ['jumlah' => $event['komentar']]) }}">
                    <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3h6m-6.75 7.5l-3.75 3V6.75A2.25 2.25 0 016 4.5h12a2.25 2.25 0 012.25 2.25v9a2.25 2.25 0 01-2.25 2.25H7.5z" />
                </svg>
                    <span>{{ $event['komentar'] }}</span>
                </span>
            @else
                <a href="{{ route('event.show', ['id' => $event['id'], 'from' => request()->getRequestUri()]) }}"
                    aria-label="{{ __('app.komentar_balasan', ['jumlah' => $event['komentar']]) }}"
                    class="flex items-center gap-1.5 text-sm text-neutral-500 transition hover:text-neutral-900">
                    <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3h6m-6.75 7.5l-3.75 3V6.75A2.25 2.25 0 016 4.5h12a2.25 2.25 0 012.25 2.25v9a2.25 2.25 0 01-2.25 2.25H7.5z" />
                </svg>
                    <span>{{ $event['komentar'] }}</span>
                </a>
            @endif
        </div>
    </div>
</article>
