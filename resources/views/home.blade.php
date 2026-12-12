@extends('layouts.app')

@php
    $urut = request('urut', 'teramai');
    $hanyaProdi = request()->boolean('hanya_prodi');
    $prodiSaya = auth()->user()?->prodi;
    $kotaSaya = auth()->user()?->kota;
    $kampusSaya = auth()->user()?->kampus;
@endphp

{{-- Indikator filter aktif (titik di tombol slider) --}}
@section('filter-aktif-indikator')
    @if ($hanyaProdi || $urut === 'terbaru')
        <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-neutral-900"></span>
    @endif
@endsection

{{-- Konten panel filter di navbar --}}
@section('filter-panel')
    <div class="space-y-3">

        {{-- Urutan --}}
        <div class="flex items-center gap-2">
            <span class="shrink-0 text-xs font-semibold text-neutral-500">{{ __('app.urutan') }}</span>
            <a href="{{ request()->fullUrlWithQuery(['urut' => 'teramai']) }}"
                class="rounded-full border px-4 py-1.5 text-sm font-medium transition
                {{ $urut === 'teramai' ? 'border-neutral-900 bg-neutral-900 text-white' : 'border-neutral-300 bg-white text-neutral-700 hover:border-neutral-900' }}">
                {{ __('app.teramai') }}
            </a>
            <a href="{{ request()->fullUrlWithQuery(['urut' => 'terbaru']) }}"
                class="rounded-full border px-4 py-1.5 text-sm font-medium transition
                {{ $urut === 'terbaru' ? 'border-neutral-900 bg-neutral-900 text-white' : 'border-neutral-300 bg-white text-neutral-700 hover:border-neutral-900' }}">
                {{ __('app.terbaru') }}
            </a>
        </div>

        {{-- Filter prodi otomatis: tidak perlu memilih, cukup aktifkan --}}
        @if ($prodiSaya)
            <div class="flex flex-wrap items-center gap-2">
                <span class="shrink-0 text-xs font-semibold text-neutral-500">Prodi</span>
                <a href="{{ request()->fullUrlWithQuery(['hanya_prodi' => $hanyaProdi ? null : 1]) }}"
                    class="rounded-full border px-4 py-1.5 text-sm font-medium transition
                    {{ $hanyaProdi ? 'border-neutral-900 bg-neutral-900 text-white' : 'border-neutral-300 bg-white text-neutral-700 hover:border-neutral-900' }}">
                    {{ $hanyaProdi ? __('app.hanya_prefix') : '' }}{{ $prodiSaya }}
                </a>
            </div>
        @endif

        {{-- Info lingkup forum pengguna --}}
        @if (request()->is('kota*') && $kotaSaya)
            <p class="text-xs text-neutral-500">{{ __('app.menampilkan_kota') }} <span class="font-semibold text-neutral-700">{{ $kotaSaya }}</span>.</p>
        @elseif (request()->is('kampus*') && $kampusSaya)
            <p class="text-xs text-neutral-500">{{ __('app.menampilkan_kampus') }} <span class="font-semibold text-neutral-700">{{ $kampusSaya }}</span>.</p>
        @endif

        @if ($hanyaProdi || $urut === 'terbaru')
            <a href="{{ url()->current() }}" class="inline-block text-xs text-neutral-400 underline hover:text-neutral-700">
                {{ __('app.reset_filter') }}
            </a>
        @endif
    </div>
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