<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth"
    data-tema="{{ auth()->check() ? auth()->user()->nilaiPengaturan('tema') : 'sistem' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Campushub') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=ibm-plex-sans:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <script>
            (function () {
                var tema = document.documentElement.dataset.tema;
                if (!tema || tema === 'sistem') {
                    tema = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'gelap' : 'terang';
                }
                document.documentElement.dataset.aktif = tema;
            })();
        </script>
    </head>

    <body class="min-h-screen flex flex-col font-sans text-neutral-900 antialiased">

        <!-- Navbar -->
        <nav id="navbar-utama" class="sticky top-0 z-50 border-b border-neutral-200 bg-white/90 backdrop-blur">
            @php
                $tabs = [
                    ['label' => 'FYP', 'url' => '/', 'aktif' => request()->is('/')],
                    ['label' => 'Forum Kota', 'url' => '/kota', 'aktif' => request()->is('kota')],
                    ['label' => 'Forum Kampus', 'url' => '/kampus', 'aktif' => request()->is('kampus')],
                    ['label' => 'Event', 'url' => '/event', 'aktif' => request()->is('event')],
                ];
                $sembunyikanTab = ! request()->is('/', 'kota', 'kampus', 'event');
            @endphp

            <div class="mx-auto max-w-6xl">

                <!-- Baris 1: logo dan tombol tamu -->
                <div class="flex h-14 items-center justify-between px-4">
                    <a href="/" class="flex shrink-0 items-center gap-2">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg border-2 border-neutral-900 text-sm font-bold">C</span>
                        <span class="text-lg font-bold tracking-tight">Campushub</span>
                    </a>

                    <div class="flex shrink-0 items-center gap-2">
                        @guest
                            <a href="{{ route('login') }}"
                                class="rounded-full px-3 py-1.5 text-sm font-semibold text-neutral-700 hover:bg-neutral-100">Masuk</a>
                            <a href="{{ route('register') }}"
                                class="rounded-full bg-neutral-900 px-3 py-1.5 text-sm font-semibold text-white hover:bg-neutral-700">Daftar</a>
                        @endguest
                    </div>
                </div>

                <!-- Baris 2: tab navigasi + tombol filter -->
                @unless ($sembunyikanTab)
                    <div class="tab-bar-wrapper grid grid-cols-[2.5rem_minmax(0,1fr)_2.5rem] items-center border-t border-neutral-100 px-2 sm:px-4 lg:grid-cols-[2.75rem_minmax(0,1fr)_2.75rem]">
                        <div aria-hidden="true"></div>

                        {{-- Tab-tab --}}
                        <div class="tab-bar-tabs flex w-full items-center gap-2 overflow-x-auto sm:gap-3 md:gap-4 lg:gap-3 xl:gap-4">
                            @foreach ($tabs as $tab)
                                <a href="{{ $tab['url'] }}"
                                    class="relative flex h-12 shrink-0 items-center whitespace-nowrap px-3 text-base transition sm:px-4 sm:text-[17px]
                                    {{ $tab['aktif'] ? 'font-bold text-neutral-900' : 'text-neutral-500 hover:text-neutral-900' }}
                                    {{ $loop->first ? 'ml-auto' : '' }} {{ $loop->last ? 'mr-auto' : '' }}">
                                    {{ $tab['label'] }}
                                    @if ($tab['aktif'])
                                        <span class="absolute inset-x-3 bottom-0 h-0.75 rounded-full bg-neutral-900 sm:inset-x-4 lg:inset-x-5"></span>
                                    @endif
                                </a>
                            @endforeach
                        </div>

                        <div class="flex justify-end">
                            {{-- Tombol filter (muncul jika halaman menyediakan konten filter) --}}
                            @hasSection('filter-panel')
                                <button type="button" id="tombol-filter-navbar"
                                    class="relative flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-neutral-300 text-neutral-600 transition hover:border-neutral-900 hover:text-neutral-900 active:bg-neutral-100"
                                    aria-label="Buka filter">
                                    {{-- Ikon slider / filter --}}
                                    <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <line x1="4"  y1="6"  x2="20" y2="6"  stroke-linecap="round"/>
                                        <line x1="4"  y1="12" x2="20" y2="12" stroke-linecap="round"/>
                                        <line x1="4"  y1="18" x2="20" y2="18" stroke-linecap="round"/>
                                        <circle cx="9"  cy="6"  r="2.5" fill="white" stroke="currentColor"/>
                                        <circle cx="15" cy="12" r="2.5" fill="white" stroke="currentColor"/>
                                        <circle cx="9"  cy="18" r="2.5" fill="white" stroke="currentColor"/>
                                    </svg>
                                    {{-- Titik indikator filter aktif --}}
                                    @yield('filter-aktif-indikator')
                                </button>
                            @endif
                        </div>
                    </div>

                    {{-- Panel filter (tersembunyi, toggle via JS) --}}
                    @hasSection('filter-panel')
                        <div id="panel-filter-navbar" class="hidden border-t border-neutral-100 bg-white px-4 py-3 shadow-sm">
                            @yield('filter-panel')
                        </div>
                    @endif
                @endunless
            </div>
        </nav>

        <!-- Desktop layout wrapper: sidebar | content | spacer -->
        <div class="desktop-layout-wrapper flex-1" style="--navbar-height: {{ $sembunyikanTab ? '3.5rem' : '6.8125rem' }};">

            {{-- Sidebar navigasi desktop (hidden on mobile via CSS) --}}
            <div class="desktop-sidebar-container">
                @include('komponen.navigasi-samping')
            </div>

            <!-- Konten utama -->
            <main class="main-content desktop-content-area w-full max-w-2xl flex-1 px-4 py-5 pb-24">
                @if (session('sukses'))
                    <div class="mb-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                        {{ session('sukses') }}
                    </div>
                @endif

                @if (session('gagal'))
                    <div class="mb-4 rounded-xl bg-rose-50 px-4 py-3 text-sm text-rose-700">
                        {{ session('gagal') }}
                    </div>
                @endif

                @yield('content')
            </main>

            {{-- Right spacer for symmetry on desktop --}}
            <div class="desktop-spacer"></div>
        </div>

        <!-- Navigasi bawah (mobile only, hidden on desktop via CSS) -->
        @include('komponen.navigasi-bawah')

        <script>
            (function () {
                var nav = document.getElementById('navbar-utama');
                if (nav) {
                    var setNavH = function () {
                        document.documentElement.style.setProperty('--navbar-height', nav.offsetHeight + 'px');
                    };
                    setNavH();
                    window.addEventListener('resize', setNavH);
                }

                var btn   = document.getElementById('tombol-filter-navbar');
                var panel = document.getElementById('panel-filter-navbar');
                if (btn && panel) {
                    btn.addEventListener('click', function () {
                        var hidden = panel.classList.toggle('hidden');
                        btn.setAttribute('aria-expanded', hidden ? 'false' : 'true');
                        if (nav) {
                            setTimeout(function () {
                                document.documentElement.style.setProperty('--navbar-height', nav.offsetHeight + 'px');
                            }, 50);
                        }
                    });
                }

                if (window.location.hash) {
                    var el = document.querySelector(window.location.hash);
                    if (el) {
                        setTimeout(function () {
                            el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        }, 100);
                    }
                }
            })();
        </script>

        @auth
        <script>
            (function () {
                var urlTerbaru = @json(route('notifikasi.terbaru'));
                var urlNotifikasi = @json(url('/notifikasi'));
                var sejak = {{ (int) auth()->user()->notifikasiUntukDitampilkan()->max('id') }};
                var lencana = document.querySelectorAll('[data-lencana-notifikasi]');
                var lencanaAdmin = document.querySelectorAll('[data-lencana-admin]');
                var jumlahAdmin = {{ (int) auth()->user()->jumlahPerluTinjau() }};
                var urlAdmin = @json(route('admin.dashboard'));

                function perbaruiLencana(jumlah) {
                    lencana.forEach(function (el) {
                        el.textContent = jumlah > 9 ? '9+' : (jumlah > 0 ? jumlah : '');
                        el.style.display = jumlah > 0 ? '' : 'none';
                    });
                }

                function perbaruiLencanaAdmin(jumlah) {
                    lencanaAdmin.forEach(function (el) {
                        el.textContent = jumlah > 9 ? '9+' : (jumlah > 0 ? jumlah : '');
                        el.style.display = jumlah > 0 ? '' : 'none';
                    });

                    if (jumlah > jumlahAdmin) {
                        tampilkanToastAdmin(jumlah - jumlahAdmin);
                    }
                    jumlahAdmin = jumlah;
                }

                function tampilkanToastAdmin(selisih) {
                    var toast = document.createElement('a');
                    toast.href = urlAdmin;
                    toast.className = 'fixed left-1/2 top-16 z-[60] w-[calc(100%-2rem)] max-w-sm -translate-x-1/2 rounded-2xl border border-neutral-200 bg-white px-4 py-3 text-sm shadow-lg';

                    var judul = document.createElement('p');
                    judul.className = 'font-semibold text-neutral-900';
                    judul.textContent = 'Perlu ditinjau';

                    var isi = document.createElement('p');
                    isi.className = 'mt-0.5 line-clamp-2 text-neutral-600';
                    isi.textContent = selisih + ' laporan atau banding baru menunggu tinjauan admin.';

                    toast.append(judul, isi);
                    document.body.appendChild(toast);
                    setTimeout(function () { toast.remove(); }, 8000);
                }

                function tampilkanToast(item) {
                    var toast = document.createElement('a');
                    toast.href = urlNotifikasi + '/' + item.id + '/baca';
                    toast.className = 'fixed left-1/2 top-16 z-[60] w-[calc(100%-2rem)] max-w-sm -translate-x-1/2 rounded-2xl border border-neutral-200 bg-white px-4 py-3 text-sm shadow-lg';

                    var judul = document.createElement('p');
                    judul.className = 'font-semibold text-neutral-900';
                    judul.textContent = item.tipe === 'komentar' ? 'Balasan baru' : 'Notifikasi baru';

                    var isi = document.createElement('p');
                    isi.className = 'mt-0.5 line-clamp-2 text-neutral-600';
                    isi.textContent = item.pesan;

                    toast.append(judul, isi);
                    document.body.appendChild(toast);
                    setTimeout(function () { toast.remove(); }, 8000);
                }

                function cekNotifikasi() {
                    if (document.hidden) return;

                    fetch(urlTerbaru + '?sejak=' + sejak, {
                        headers: { 'Accept': 'application/json' },
                        credentials: 'same-origin'
                    })
                        .then(function (res) { return res.ok ? res.json() : null; })
                        .then(function (data) {
                            if (!data) return;
                            perbaruiLencana(data.jumlah_belum_dibaca);
                            perbaruiLencanaAdmin(data.jumlah_perlu_tinjau || 0);
                            data.baru.forEach(tampilkanToast);
                            sejak = Math.max(sejak, data.id_terakhir);
                        })
                        .catch(function () {});
                }

                setInterval(cekNotifikasi, 5000);
            })();
        </script>
        @endauth

        <script>
            (function () {
                var kunciGulirSuka = 'campushub-gulir-suka';
                var kunciPosisiMenu = 'campushub-posisi-menu';

                function bacaJson(kunci) {
                    try { return JSON.parse(sessionStorage.getItem(kunci)); } catch (e) { return null; }
                }

                function tulisJson(kunci, nilai) {
                    try { sessionStorage.setItem(kunci, JSON.stringify(nilai)); } catch (e) {}
                }

                // Simpan posisi gulir halaman saat tombol suka ditekan, agar tidak kembali ke atas setelah halaman dimuat ulang
                document.addEventListener('submit', function (event) {
                    var form = event.target;
                    if (!(form instanceof HTMLFormElement) || !/\/suka$/.test(form.getAttribute('action') || '')) return;

                    tulisJson(kunciGulirSuka, { path: window.location.pathname, y: window.scrollY });
                });

                // Simpan posisi geser menu yang bisa digulir horizontal (mis. menu panel admin) sebelum pindah halaman
                window.addEventListener('pagehide', function () {
                    var posisi = {};
                    document.querySelectorAll('[data-simpan-posisi]').forEach(function (el) {
                        posisi[el.dataset.simpanPosisi] = el.scrollLeft;
                    });
                    tulisJson(kunciPosisiMenu, posisi);
                });

                var posisiMenu = bacaJson(kunciPosisiMenu) || {};
                var gulirSuka = bacaJson(kunciGulirSuka);
                try { sessionStorage.removeItem(kunciGulirSuka); } catch (e) {}

                function pulihkanPosisi() {
                    document.querySelectorAll('[data-simpan-posisi]').forEach(function (el) {
                        var nilai = posisiMenu[el.dataset.simpanPosisi];
                        if (typeof nilai === 'number') el.scrollLeft = nilai;
                    });

                    if (gulirSuka && gulirSuka.path === window.location.pathname && !window.location.hash) {
                        window.scrollTo({ top: gulirSuka.y, behavior: 'instant' });
                    }
                }

                pulihkanPosisi();
                // Ulangi setelah seluruh konten (termasuk gambar) dimuat, karena tinggi halaman bisa berubah
                window.addEventListener('load', pulihkanPosisi);
            })();
        </script>
    @include('komponen.lightbox-media')
    @include('komponen.validasi-indonesia')
    </body>
</html>