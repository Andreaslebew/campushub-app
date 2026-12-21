@extends('layouts.app')

@php
    $urut = request('urut', 'teramai');
    $hanyaProdi = request()->boolean('hanya_prodi');
    $prodiSaya = auth()->user()?->prodi;
    $kotaSaya = auth()->user()?->kota;
    $kampusSaya = auth()->user()?->kampus;

    // Filter media: bisa memilih Foto, Video, atau keduanya (postingan yang punya salah satunya)
    $mediaAktif = \App\Support\DummyData::filterMedia(request());
    $urlMedia = function (string $jenis) use ($mediaAktif) {
        $baru = in_array($jenis, $mediaAktif, true)
            ? array_diff($mediaAktif, [$jenis])
            : array_merge($mediaAktif, [$jenis]);
        $baru = array_values(array_intersect(['foto', 'video'], $baru));

        return request()->fullUrlWithQuery(['media' => $baru ? implode(',', $baru) : null]);
    };

    // Filter tanya-jawab: topik, hanya pertanyaan, dan pertanyaan yang belum terjawab
    $tanyaJawab = \App\Support\DummyData::filterTanyaJawab(request());
    $topikAktif = $tanyaJawab['topik'];
    $belumTerjawabAktif = $tanyaJawab['belum_terjawab'];
    $pertanyaanAktif = $tanyaJawab['pertanyaan'] && ! $belumTerjawabAktif;
    $mengikutiAktif = \App\Support\DummyData::filterMengikuti(request());
    $adaFilter = $hanyaProdi || $urut === 'terbaru' || $mediaAktif || $topikAktif || $tanyaJawab['pertanyaan'] || $mengikutiAktif;
@endphp

{{-- Indikator filter aktif (titik di tombol slider) --}}
@section('filter-aktif-indikator')
    @if ($adaFilter)
        <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-neutral-900"></span>
    @endif
@endsection

{{-- Konten panel filter di navbar --}}
@section('filter-panel')
    @php
        $kelasWadah = 'flex w-full rounded-full border border-neutral-300 bg-white p-0.5';
        $kelasSegmen = 'flex flex-1 items-center justify-center rounded-full px-3 py-1.5 text-center text-sm font-medium leading-tight transition';
        $kelasAktif = 'bg-neutral-900 text-white';
        $kelasNormal = 'text-neutral-700 hover:text-neutral-900';
        $kelasLabel = 'mb-1.5 block text-xs font-semibold text-neutral-500';
        $kelasChip = 'rounded-full border px-4 py-1.5 text-sm font-medium transition';
        $kelasChipAktif = 'border-neutral-900 bg-neutral-900 text-white';
        $kelasChipNormal = 'border-neutral-300 bg-white text-neutral-700 hover:border-neutral-900';
    @endphp

    <div class="space-y-4">

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

            {{-- Urutan --}}
            <div>
                <span class="{{ $kelasLabel }}">{{ __('app.urutan') }}</span>
                <div class="{{ $kelasWadah }}">
                    <a href="{{ request()->fullUrlWithQuery(['urut' => 'teramai']) }}"
                        aria-current="{{ $urut === 'teramai' ? 'true' : 'false' }}"
                        class="{{ $kelasSegmen }} {{ $urut === 'teramai' ? $kelasAktif : $kelasNormal }}">
                        {{ __('app.teramai') }}
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['urut' => 'terbaru']) }}"
                        aria-current="{{ $urut === 'terbaru' ? 'true' : 'false' }}"
                        class="{{ $kelasSegmen }} {{ $urut === 'terbaru' ? $kelasAktif : $kelasNormal }}">
                        {{ __('app.terbaru') }}
                    </a>
                </div>
            </div>

            {{-- Media: foto dan/atau video (boleh keduanya) --}}
            <div>
                <span class="{{ $kelasLabel }}">{{ __('app.media') }}</span>
                <div class="{{ $kelasWadah }}">
                    <a href="{{ $urlMedia('foto') }}"
                        aria-pressed="{{ in_array('foto', $mediaAktif, true) ? 'true' : 'false' }}"
                        class="{{ $kelasSegmen }} {{ in_array('foto', $mediaAktif, true) ? $kelasAktif : $kelasNormal }}">
                        {{ __('app.foto') }}
                    </a>
                    <a href="{{ $urlMedia('video') }}"
                        aria-pressed="{{ in_array('video', $mediaAktif, true) ? 'true' : 'false' }}"
                        class="{{ $kelasSegmen }} {{ in_array('video', $mediaAktif, true) ? $kelasAktif : $kelasNormal }}">
                        {{ __('app.video') }}
                    </a>
                </div>
            </div>

            {{-- Tanya-jawab: semua, pertanyaan, atau belum terjawab (saling meniadakan) --}}
            <div>
                <span class="{{ $kelasLabel }}">{{ __('app.tj_filter_judul') }}</span>
                <div class="{{ $kelasWadah }}">
                    <a href="{{ request()->fullUrlWithQuery(['pertanyaan' => null, 'belum_terjawab' => null]) }}"
                        aria-pressed="{{ ! $tanyaJawab['pertanyaan'] ? 'true' : 'false' }}"
                        class="{{ $kelasSegmen }} {{ ! $tanyaJawab['pertanyaan'] ? $kelasAktif : $kelasNormal }}">
                        {{ __('app.semua') }}
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['pertanyaan' => 1, 'belum_terjawab' => null]) }}"
                        aria-pressed="{{ $pertanyaanAktif ? 'true' : 'false' }}"
                        class="{{ $kelasSegmen }} {{ $pertanyaanAktif ? $kelasAktif : $kelasNormal }}">
                        {{ __('app.tj_pertanyaan') }}
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['belum_terjawab' => 1, 'pertanyaan' => null]) }}"
                        aria-pressed="{{ $belumTerjawabAktif ? 'true' : 'false' }}"
                        class="{{ $kelasSegmen }} {{ $belumTerjawabAktif ? $kelasAktif : $kelasNormal }}">
                        {{ __('app.tj_belum_terjawab') }}
                    </a>
                </div>
            </div>

            {{-- Topik: satu daftar pilihan, tidak lagi deretan tombol --}}
            <div>
                <label for="filter-topik" class="{{ $kelasLabel }}">{{ __('app.tj_topik') }}</label>
                <x-combo-box id="filter-topik" name="topik" :opsi="config('akademik.topik', [])"
                        :labels="collect(config('akademik.topik', []))->mapWithKeys(fn ($topik) => [$topik => __('app.tj_topik_'.$topik)])->all()"
                        :nilai="$topikAktif ?? ''" :hanya-pilih="true" :kosongkan="__('app.tj_semua_topik')" />
            </div>
        </div>

        {{-- Prodi otomatis dan info lingkup --}}
        <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2">
            <div class="flex flex-wrap items-center gap-x-3 gap-y-2">
                @auth
                    <a href="{{ request()->fullUrlWithQuery(['mengikuti' => $mengikutiAktif ? null : 1]) }}"
                        aria-pressed="{{ $mengikutiAktif ? 'true' : 'false' }}"
                        class="{{ $kelasChip }} {{ $mengikutiAktif ? $kelasChipAktif : $kelasChipNormal }}">
                        {{ __('app.filter_mengikuti') }}
                    </a>
                @endauth

                @if ($prodiSaya)
                    <span class="text-xs font-semibold text-neutral-500">Prodi</span>
                    <a href="{{ request()->fullUrlWithQuery(['hanya_prodi' => $hanyaProdi ? null : 1]) }}"
                        aria-pressed="{{ $hanyaProdi ? 'true' : 'false' }}"
                        class="{{ $kelasChip }} {{ $hanyaProdi ? $kelasChipAktif : $kelasChipNormal }}">
                        {{ $hanyaProdi ? __('app.hanya_prefix') : '' }}{{ $prodiSaya }}
                    </a>
                @endif

                @if (request()->is('kota*') && $kotaSaya)
                    <p class="text-xs text-neutral-500">{{ __('app.menampilkan_kota') }} <span class="font-semibold text-neutral-700">{{ $kotaSaya }}</span>.</p>
                @elseif (request()->is('kampus*') && $kampusSaya)
                    <p class="text-xs text-neutral-500">{{ __('app.menampilkan_kampus') }} <span class="font-semibold text-neutral-700">{{ $kampusSaya }}</span>.</p>
                @endif
            </div>

            {{-- Reset filter: selalu tampil; aktif (bisa ditekan) saat ada filter yang dipakai --}}
            @if ($adaFilter)
                <a href="{{ url()->current() }}"
                    class="inline-flex items-center gap-1.5 rounded-full border border-neutral-900 bg-white px-4 py-1.5 text-sm font-semibold text-neutral-900 transition hover:bg-neutral-900 hover:text-white">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v6h6M20 20v-6h-6M5.6 15A8 8 0 0019 12.4M18.4 9A8 8 0 005 11.6" />
                    </svg>
                    {{ __('app.reset_filter') }}
                </a>
            @else
                <span aria-disabled="true"
                    class="inline-flex items-center gap-1.5 rounded-full border border-neutral-200 bg-white px-4 py-1.5 text-sm font-medium text-neutral-400">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v6h6M20 20v-6h-6M5.6 15A8 8 0 0019 12.4M18.4 9A8 8 0 005 11.6" />
                    </svg>
                    {{ __('app.reset_filter') }}
                </span>
            @endif
        </div>
    </div>

    <script>
        (function () {
            // Pilih topik langsung memuat ulang daftar dengan parameter topik yang baru
            window.addEventListener('combo-berubah', function (e) {
                if (e.detail.id !== 'filter-topik') {
                    return;
                }

                var alamat = new URL(window.location.href);
                if (e.detail.nilai) {
                    alamat.searchParams.set('topik', e.detail.nilai);
                } else {
                    alamat.searchParams.delete('topik');
                }
                window.location.href = alamat.toString();
            });
        })();
    </script>
@endsection

@section('content')
    <div id="daftar-feed" class="space-y-3">
        @include('komponen.daftar-feed', ['feed' => $feed ?? []])
    </div>

    {{-- Penanda: saat terlihat (mendekati bawah), batch berikutnya dimuat --}}
    <div id="penanda-feed" data-kursor="{{ $kursor ?? '' }}" class="h-px"></div>
    <p id="indikator-feed" class="hidden py-4 text-center text-sm text-neutral-500">{{ __('app.memuat_postingan') }}</p>

    <script>
        (function () {
            var daftar = document.getElementById('daftar-feed');
            var penanda = document.getElementById('penanda-feed');
            var indikator = document.getElementById('indikator-feed');

            if (!daftar || !penanda || !('IntersectionObserver' in window)) {
                return;
            }

            var kursor = penanda.dataset.kursor || '';
            var sedangMemuat = false;

            if (!kursor) {
                penanda.remove();
                indikator.remove();
                return;
            }

            var pengamat = null;

            var muatBerikutnya = async function () {
                if (sedangMemuat || !kursor) {
                    return;
                }

                sedangMemuat = true;
                indikator.classList.remove('hidden');

                var berhasil = false;

                try {
                    var respon = await fetch(window.location.href, {
                        credentials: 'same-origin',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-Feed-Kursor': kursor,
                            'Accept': 'text/html',
                        },
                    });

                    if (!respon.ok) {
                        throw new Error('Gagal memuat feed (' + respon.status + ')');
                    }

                    daftar.insertAdjacentHTML('beforeend', await respon.text());
                    kursor = respon.headers.get('X-Feed-Kursor') || '';
                    berhasil = true;
                } catch (galat) {
                    console.error(galat);
                }

                sedangMemuat = false;
                indikator.classList.add('hidden');

                if (!berhasil) {
                    return;
                }

                if (!kursor) {
                    pengamat.disconnect();
                    penanda.remove();
                    indikator.remove();
                    return;
                }

                pengamat.unobserve(penanda);
                pengamat.observe(penanda);
            };

            pengamat = new IntersectionObserver(function (entri) {
                if (entri[0].isIntersecting) {
                    muatBerikutnya();
                }
            }, { rootMargin: '800px 0px' });

            pengamat.observe(penanda);
        })();
    </script>
@endsection