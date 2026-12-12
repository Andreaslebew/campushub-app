@extends('layouts.app')

@section('content')
<div class="space-y-5">
    <h1 class="text-xl font-bold text-neutral-900">{{ __('app.panel_admin') }}</h1>
    @include('admin._menu')

    <div class="grid grid-cols-3 gap-3">
        <div class="rounded-2xl border border-neutral-200 bg-white p-4">
            <p class="text-xs text-neutral-500">{{ __('app.total_pengguna') }}</p>
            <p class="mt-1 text-2xl font-bold">{{ $total }}</p>
        </div>
        <div class="rounded-2xl border border-neutral-200 bg-white p-4">
            <p class="text-xs text-neutral-500">{{ __('app.kota_terbanyak') }}</p>
            <p class="mt-1 truncate text-sm font-bold">{{ ($statKota->first()['total'] ?? 0) > 0 ? $statKota->first()['nama'] : '-' }}</p>
        </div>
        <div class="rounded-2xl border border-neutral-200 bg-white p-4">
            <p class="text-xs text-neutral-500">{{ __('app.kampus_terbanyak') }}</p>
            <p class="mt-1 truncate text-sm font-bold">{{ ($statKampus->first()['total'] ?? 0) > 0 ? $statKampus->first()['nama'] : '-' }}</p>
        </div>
    </div>

    {{-- Carousel: pengguna per kota & per kampus (geser atau pakai panah/titik) --}}
    <section class="space-y-3 rounded-2xl border border-neutral-200 bg-white p-5" data-carousel-statistik data-abaikan-geser>
        <div class="flex items-center justify-between gap-3">
            <button type="button" data-carousel-sebelumnya aria-label="{{ __('app.sebelumnya') }}"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-neutral-300 text-neutral-600 transition hover:border-neutral-900 hover:text-neutral-900">
                <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </button>

            <div class="min-w-0 flex-1 text-center">
                <h2 data-carousel-judul class="text-sm font-bold text-neutral-900">{{ __('app.pengguna_per_kota') }}</h2>
                <h2 data-carousel-judul class="hidden text-sm font-bold text-neutral-900">{{ __('app.pengguna_per_kampus') }}</h2>
            </div>

            <button type="button" data-carousel-berikutnya aria-label="{{ __('app.berikutnya') }}"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-neutral-300 text-neutral-600 transition hover:border-neutral-900 hover:text-neutral-900">
                <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        </div>

        <div class="flex justify-center gap-2">
            <button type="button" data-carousel-titik="0" aria-label="{{ __('app.pengguna_per_kota') }}"
                class="h-2 w-2 rounded-full bg-neutral-900"></button>
            <button type="button" data-carousel-titik="1" aria-label="{{ __('app.pengguna_per_kampus') }}"
                class="h-2 w-2 rounded-full bg-neutral-300"></button>
        </div>

        <div data-carousel-viewport class="overflow-hidden">
            <div data-carousel-track class="flex items-start">

                {{-- Panel 1: per kota --}}
                <div data-carousel-panel class="w-full shrink-0 space-y-3">
                    @php $maksKota = max(1, $statKota->max('total')); @endphp

                    @forelse ($statKota as $baris)
                        <div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="font-medium text-neutral-900">{{ $baris['nama'] }}</span>
                                <span class="text-neutral-600">
                                    {{ $baris['total'] }}
                                    <span class="text-xs text-neutral-400">({{ $total > 0 ? round($baris['total'] / $total * 100) : 0 }}%)</span>
                                </span>
                            </div>
                            <div class="mt-1 h-2 overflow-hidden rounded-full bg-neutral-100">
                                <div class="h-full rounded-full bg-neutral-900" style="width: {{ $baris['total'] / $maksKota * 100 }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-neutral-500">{{ __('app.belum_ada_data') }}</p>
                    @endforelse
                </div>

                {{-- Panel 2: per kampus --}}
                <div data-carousel-panel class="w-full shrink-0 space-y-3" aria-hidden="true">
                    @php $maksKampus = max(1, $statKampus->max('total')); @endphp

                    @forelse ($statKampus as $baris)
                        <div>
                            <div class="flex items-center justify-between gap-2 text-sm">
                                <span class="min-w-0 truncate font-medium text-neutral-900">
                                    {{ $baris['nama'] }} <span class="text-xs font-normal text-neutral-400">· {{ $baris['kota'] }}</span>
                                </span>
                                <span class="shrink-0 text-neutral-600">
                                    {{ $baris['total'] }}
                                    <span class="text-xs text-neutral-400">({{ $total > 0 ? round($baris['total'] / $total * 100) : 0 }}%)</span>
                                </span>
                            </div>
                            <div class="mt-1 h-2 overflow-hidden rounded-full bg-neutral-100">
                                <div class="h-full rounded-full bg-neutral-900" style="width: {{ $baris['total'] / $maksKampus * 100 }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-neutral-500">{{ __('app.belum_ada_data') }}</p>
                    @endforelse
                </div>

            </div>
        </div>
    </section>
</div>

<script>
    (function () {
        var kartu = document.querySelector('[data-carousel-statistik]');
        if (!kartu) return;

        var viewport = kartu.querySelector('[data-carousel-viewport]');
        var track = kartu.querySelector('[data-carousel-track]');
        var panel = Array.prototype.slice.call(kartu.querySelectorAll('[data-carousel-panel]'));
        var judul = Array.prototype.slice.call(kartu.querySelectorAll('[data-carousel-judul]'));
        var titik = Array.prototype.slice.call(kartu.querySelectorAll('[data-carousel-titik]'));
        var kurva = 'cubic-bezier(0.22, 1, 0.36, 1)';
        var durasi = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 300;
        var aktif = 0;

        track.style.transition = 'transform ' + durasi + 'ms ' + kurva;
        viewport.style.transition = 'height ' + durasi + 'ms ' + kurva;

        // Tinggi area mengikuti panel yang sedang tampil, agar tidak ada ruang kosong di bawahnya
        function aturTinggi() {
            viewport.style.height = panel[aktif].offsetHeight + 'px';
        }

        function tampilkan(indeks) {
            aktif = (indeks + panel.length) % panel.length;

            track.style.transform = 'translate3d(' + (-aktif * 100) + '%, 0, 0)';

            panel.forEach(function (p, i) {
                p.setAttribute('aria-hidden', i !== aktif ? 'true' : 'false');
                p.inert = i !== aktif;
            });

            judul.forEach(function (j, i) {
                j.classList.toggle('hidden', i !== aktif);
            });

            titik.forEach(function (t, i) {
                t.classList.toggle('bg-neutral-900', i === aktif);
                t.classList.toggle('bg-neutral-300', i !== aktif);
                t.setAttribute('aria-current', i === aktif ? 'true' : 'false');
            });

            aturTinggi();
        }

        kartu.querySelector('[data-carousel-sebelumnya]').addEventListener('click', function () { tampilkan(aktif - 1); });
        kartu.querySelector('[data-carousel-berikutnya]').addEventListener('click', function () { tampilkan(aktif + 1); });
        titik.forEach(function (t) {
            t.addEventListener('click', function () { tampilkan(parseInt(t.dataset.carouselTitik, 10)); });
        });

        // Geser jari ke kiri/kanan untuk pindah panel
        var mulaiX = null;
        var mulaiY = null;
        kartu.addEventListener('touchstart', function (event) {
            mulaiX = event.touches[0].clientX;
            mulaiY = event.touches[0].clientY;
        }, { passive: true });

        kartu.addEventListener('touchend', function (event) {
            if (mulaiX === null) return;
            var dx = event.changedTouches[0].clientX - mulaiX;
            var dy = event.changedTouches[0].clientY - mulaiY;
            mulaiX = null;
            if (Math.abs(dx) < 50 || Math.abs(dx) < Math.abs(dy) * 1.5) return;
            tampilkan(dx < 0 ? aktif + 1 : aktif - 1);
        }, { passive: true });

        window.addEventListener('resize', aturTinggi);
        window.addEventListener('load', aturTinggi);
        tampilkan(0);
    })();
</script>
@endsection
