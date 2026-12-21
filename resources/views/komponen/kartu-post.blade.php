@php
    $inisial = mb_strtoupper(mb_substr($post['penulis'] ?? 'U', 0, 1));
    $fotoPenulis = \App\Models\User::fotoProfilUntuk(isset($post['user_id']) ? (int) $post['user_id'] : null);
    $isKampus = in_array(strtolower($post['scope'] ?? ''), ['kampus']);
    $sudahSuka = (bool) ($post['disukai'] ?? false);
    $punyaSaya = auth()->check() && ($post['user_id'] ?? null) === auth()->id();
    $urlDetail = route('post.show', ['id' => $post['id'], 'from' => request()->getRequestUri()]);
    $bisaBuka = ! ($tanpaLinkDetail ?? false);
    $jenisPost = $post['jenis'] ?? 'diskusi';
    $topikPost = $post['topik'] ?? null;
    $terjawabPost = (bool) ($post['terjawab'] ?? false);
    $sudahSimpan = (bool) ($post['disimpan'] ?? false);
    $lencanaUtama = $post['lencana'][0] ?? null;
@endphp

<article id="post-{{ $post['id'] }}"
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
                @if ($lencanaUtama)
                    <p class="mt-1 inline-flex max-w-full items-center truncate rounded-full bg-amber-50 px-2 py-0.5 text-xs font-semibold text-amber-800 ring-1 ring-amber-200">
                        🏅 {{ __('app.lencana_ahli', ['topik' => __('app.tj_topik_'.$lencanaUtama['topik'])]) }}
                    </p>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            @if ($bisaEdit ?? false)
                <a href="{{ route('post.edit', $post['id']) }}" title="{{ __('app.edit') }}" aria-label="{{ __('app.edit') }}"
                    class="ikon-aksi ikon-aksi-tombol">
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
                </a>
            @endif

            {{-- Hapus: hanya untuk admin --}}
            @can('admin')
                <form method="POST" action="{{ route('admin.postingan.destroy', $post['id']) }}"
                    onsubmit="return confirm('{{ __('app.konfirmasi_hapus_post') }}')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" title="{{ __('app.hapus') }}" aria-label="{{ __('app.hapus') }}"
                        class="ikon-aksi ikon-aksi-tombol">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                </svg>
                    </button>
                </form>
            @endcan

            {{-- Lapor: untuk user yang login, selain pada postingan sendiri --}}
            @auth
                @if (! $punyaSaya)
                    <details class="relative">
                        <summary title="{{ __('app.lapor') }}" aria-label="{{ __('app.lapor') }}"
                            class="list-none ikon-aksi ikon-aksi-tombol ikon-lapor">
                            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v1.5M3 21v-6m0 0l2.77-.693a9 9 0 016.208.682l.108.054a9 9 0 006.086.71l3.114-.732a48.524 48.524 0 01-.005-10.499l-3.11.732a9 9 0 01-6.085-.711l-.108-.054a9 9 0 00-6.208-.682L3 4.5M3 15V4.5" />
                </svg>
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

            <span title="{{ $isKampus ? __('app.kampus') : __('app.kota') }}"
                class="ikon-aksi">
                @if ($isKampus)
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 00-.491 6.347A48.62 48.62 0 0112 20.904a48.62 48.62 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.636 50.636 0 00-2.658-.813A59.906 59.906 0 0112 3.493a59.903 59.903 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5" />
                </svg>
                @else
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008z" />
                </svg>
                @endif
                <span class="sr-only">{{ $isKampus ? __('app.kampus') : __('app.kota') }}</span>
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
            @auth
                <form method="POST" action="{{ route('post.simpan', $post['id']) }}">
                    @csrf
                    <button type="submit"
                        title="{{ $sudahSimpan ? __('app.hapus_simpan') : __('app.simpan') }}"
                        aria-label="{{ $sudahSimpan ? __('app.hapus_simpan') : __('app.simpan') }}"
                        class="flex items-center gap-1.5 text-sm transition {{ $sudahSimpan ? 'text-neutral-900' : 'text-neutral-500 hover:text-neutral-900' }}">
                        <svg class="h-[18px] w-[18px]" fill="{{ $sudahSimpan ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z" />
                        </svg>
                    </button>
                </form>
            @endauth
        </div>
    </div>
</article>
