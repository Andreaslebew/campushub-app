@php
    $inisial = mb_strtoupper(mb_substr($post['penulis'] ?? 'U', 0, 1));
    $isKampus = in_array(strtolower($post['scope'] ?? ''), ['kampus']);
    $sudahSuka = (bool) ($post['disukai'] ?? false);
    $punyaSaya = auth()->check() && ($post['user_id'] ?? null) === auth()->id();
    $urlDetail = route('post.show', ['id' => $post['id'], 'from' => request()->getRequestUri()]);
    $bisaBuka = ! ($tanpaLinkDetail ?? false);
    $jenisPost = $post['jenis'] ?? 'diskusi';
    $topikPost = $post['topik'] ?? null;
    $terjawabPost = (bool) ($post['terjawab'] ?? false);
@endphp

<article id="post-{{ $post['id'] }}"
    @if ($bisaBuka)
        data-href="{{ $urlDetail }}"
        onclick="if (!event.target.closest('a,button,form,details,summary,input,select,textarea,label,video') && !window.getSelection().toString()) { window.location.href = this.dataset.href; }"
    @endif
    class="scroll-mt-24 rounded-2xl border border-neutral-200 bg-white p-4 sm:p-5 transition hover:bg-neutral-50/60 {{ $bisaBuka ? 'cursor-pointer' : '' }}">
    <div class="flex items-start justify-between gap-3">
        <div class="flex min-w-0 items-center gap-3">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-neutral-200 text-sm font-bold text-neutral-600">
                {{ $inisial }}
            </div>

            <div class="min-w-0">
                <h6 class="truncate text-[15px] font-bold leading-tight text-neutral-900">
                    @if (!empty($post['user_id']))
                        <a href="{{ route('pengguna.show', $post['user_id']) }}" class="hover:underline">{{ $post['penulis'] }}</a>
                    @else
                        {{ $post['penulis'] }}
                    @endif
                </h6>
                <p class="truncate text-sm text-neutral-500">
                    {{ $post['kampus'] }}
                    @if (!empty($post['waktu']))
                        · {{ $post['waktu'] }}
                    @endif
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            @if ($bisaEdit ?? false)
                <a href="{{ route('post.edit', $post['id']) }}"
                    class="inline-flex items-center gap-1 rounded-full border border-neutral-300 bg-white px-2.5 py-1 text-xs font-semibold text-neutral-700 transition hover:border-neutral-900 hover:bg-neutral-900 hover:text-white">
                    <span>{{ __('app.edit') }}</span>
                </a>
            @endif

            {{-- Hapus: hanya untuk admin --}}
            @can('admin')
                <form method="POST" action="{{ route('admin.postingan.destroy', $post['id']) }}"
                    onsubmit="return confirm('{{ __('app.konfirmasi_hapus_post') }}')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="rounded-full border border-rose-200 px-2.5 py-1 text-xs font-semibold text-rose-600 transition hover:bg-rose-600 hover:text-white">
                        {{ __('app.hapus') }}
                    </button>
                </form>
            @endcan

            {{-- Lapor: untuk user yang login, selain pada postingan sendiri --}}
            @auth
                @if (! $punyaSaya)
                    <details class="relative">
                        <summary class="list-none cursor-pointer rounded-full border border-neutral-300 px-2.5 py-1 text-xs font-semibold text-neutral-600 transition hover:border-rose-500 hover:text-rose-600">
                            {{ __('app.lapor') }}
                        </summary>

                        <form method="POST" action="{{ route('post.lapor', $post['id']) }}"
                            class="absolute right-0 z-20 mt-2 w-64 space-y-2 rounded-xl border border-neutral-200 bg-white p-3 shadow-lg">
                            @csrf
                            @php
                                    $labelAlasanLaporan = collect(\App\Models\LaporanPost::ALASAN)->mapWithKeys(fn ($alasan) => [$alasan => \App\Support\Terjemahan::alasanLaporan($alasan)])->all();
                                @endphp
                                <x-combo-box id="alasan-laporan-{{ $post['id'] }}" name="alasan" :opsi="\App\Models\LaporanPost::ALASAN"
                                    :labels="$labelAlasanLaporan" :hanya-pilih="true" :kosongkan="__('app.pilih_alasan')" required
                                    class="text-xs" />
                            <textarea name="keterangan" rows="2" maxlength="500" placeholder="{{ __('app.keterangan_opsional') }}"
                                class="w-full rounded-lg border-neutral-300 text-xs placeholder:text-neutral-400 focus:border-neutral-900 focus:ring-0"></textarea>
                            <button type="submit"
                                class="w-full rounded-lg bg-rose-600 py-1.5 text-xs font-semibold text-white hover:bg-rose-700">
                                {{ __('app.kirim_laporan') }}
                            </button>
                        </form>
                    </details>
                @endif
            @endauth

            <span class="rounded-full border px-3 py-0.5 text-xs font-semibold
                {{ $isKampus ? 'border-neutral-900 text-neutral-900' : 'border-neutral-300 text-neutral-600' }}">
                {{ $isKampus ? __('app.kampus') : __('app.kota') }}
            </span>
        </div>
    </div>

    @if ($jenisPost === 'pertanyaan' || $topikPost)
        <div class="mt-3 flex flex-wrap items-center gap-2">
            @if ($jenisPost === 'pertanyaan')
                <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">❓ {{ __('app.tj_pertanyaan') }}</span>
                @if ($terjawabPost)
                    <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">✓ {{ __('app.tj_terjawab') }}</span>
                @else
                    <span class="rounded-full bg-neutral-100 px-2.5 py-0.5 text-xs font-semibold text-neutral-600">{{ __('app.tj_belum_terjawab') }}</span>
                @endif
            @endif

            @if ($topikPost && in_array($topikPost, config('akademik.topik', []), true))
                <a href="{{ route('home', ['topik' => $topikPost]) }}"
                    class="rounded-full border border-neutral-300 px-2.5 py-0.5 text-xs font-semibold text-neutral-600 transition hover:border-neutral-900 hover:text-neutral-900">
                    #{{ __('app.tj_topik_'.$topikPost) }}
                </a>
            @endif
        </div>
    @endif

    <p class="mt-3 text-[15px] leading-relaxed text-neutral-900 whitespace-pre-line">{{ $post['konten'] }}</p>

    {{-- Lampiran Foto --}}
    @if (!empty($post['foto']))
        <button type="button" data-lightbox="image" data-src="{{ asset($post['foto']) }}" aria-label="{{ __('app.perbesar_foto_postingan') }}"
            class="mt-3 block w-full cursor-zoom-in overflow-hidden rounded-xl border border-neutral-200 bg-neutral-100">
            <img src="{{ asset($post['foto']) }}" alt="{{ __('app.foto_postingan') }}" class="max-h-96 w-full object-contain">
        </button>
    @endif

    {{-- Lampiran Video --}}
    @if (!empty($post['video']))
        <div class="relative mt-3 overflow-hidden rounded-xl border border-neutral-200 bg-black">
            <video src="{{ asset($post['video']) }}" controls class="max-h-96 w-full object-contain"></video>
            <button type="button" data-lightbox="video" data-src="{{ asset($post['video']) }}" aria-label="{{ __('app.perbesar_video_postingan') }}" title="{{ __('app.perbesar_video') }}"
                class="absolute right-2 top-2 rounded-full bg-black/60 p-1.5 text-white hover:bg-black/80">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                </svg>
            </button>
        </div>
    @endif

    {{-- Lampiran Lokasi Google Maps --}}
    @if (!empty($post['lokasi']))
        <div class="mt-3">
            <a href="{{ $post['lokasi'] }}" target="_blank" rel="noopener noreferrer"
                class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-800 transition hover:bg-emerald-100">
                <svg class="h-3.5 w-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-5.5-7-11a7 7 0 1114 0c0 5.5-7 11-7 11z" />
                    <circle cx="12" cy="10" r="2.5" />
                </svg>
                <span class="truncate max-w-[260px]">{{ $post['lokasi_nama'] ?? __('app.lihat_lokasi_maps') }}</span>
                <svg class="h-3 w-3 opacity-60 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
            </a>
        </div>
    @endif

    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-4">
            <span class="rounded-md bg-neutral-100 px-2 py-1 text-xs text-neutral-600">
                {{ __('app.prodi') }}: {{ $post['prodi'] }}
            </span>

            @auth
                <form method="POST" action="{{ route('post.suka', $post['id']) }}">
                    @csrf
                    <button type="submit"
                        class="flex items-center gap-1.5 text-sm transition {{ $sudahSuka ? 'text-rose-600' : 'text-neutral-500 hover:text-rose-600' }}">
                        <svg class="h-[18px] w-[18px]" fill="{{ $sudahSuka ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.49-2.02-4.5-4.5-4.5-1.74 0-3.25 1-4 2.46C12.75 4.75 11.24 3.75 9.5 3.75 7.02 3.75 5 5.76 5 8.25c0 4.5 7 11.25 7 11.25s7-6.75 7-11.25z" />
                        </svg>
                        <span>{{ $post['suka'] ?? 0 }}</span>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="flex items-center gap-1.5 text-sm text-neutral-500 hover:text-rose-600">
                    <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.49-2.02-4.5-4.5-4.5-1.74 0-3.25 1-4 2.46C12.75 4.75 11.24 3.75 9.5 3.75 7.02 3.75 5 5.76 5 8.25c0 4.5 7 11.25 7 11.25s7-6.75 7-11.25z" />
                    </svg>
                    <span>{{ $post['suka'] ?? 0 }}</span>
                </a>
            @endauth

            @if ($tanpaLinkDetail ?? false)
                <span class="flex items-center gap-1.5 text-sm text-neutral-500" aria-label="{{ __('app.jumlah_balasan', ['jumlah' => $post['komentar'] ?? 0]) }}">
                    <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3h6m-6.75 7.5l-3.75 3V6.75A2.25 2.25 0 016 4.5h12a2.25 2.25 0 012.25 2.25v9a2.25 2.25 0 01-2.25 2.25H7.5z" />
                </svg>
                    <span>{{ $post['komentar'] ?? 0 }}</span>
                </span>
            @else
                <a href="{{ route('post.show', ['id' => $post['id'], 'from' => request()->getRequestUri()]) }}"
                    aria-label="{{ __('app.komentar_balasan', ['jumlah' => $post['komentar'] ?? 0]) }}"
                    class="flex items-center gap-1.5 text-sm text-neutral-500 transition hover:text-neutral-900">
                    <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3h6m-6.75 7.5l-3.75 3V6.75A2.25 2.25 0 016 4.5h12a2.25 2.25 0 012.25 2.25v9a2.25 2.25 0 01-2.25 2.25H7.5z" />
                </svg>
                    <span>{{ $post['komentar'] ?? 0 }}</span>
                </a>
            @endif
        </div>
    </div>
</article>
