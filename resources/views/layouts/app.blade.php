<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth"
    data-tema="{{ auth()->check() ? auth()->user()->nilaiPengaturan('tema') : 'sistem' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Campushub') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <script>
            (function () {
                var media = window.matchMedia('(prefers-color-scheme: dark)');
                var pilihan = document.documentElement.dataset.tema || 'sistem';
                function terapkan() {
                    var tema = pilihan === 'sistem' ? (media.matches ? 'gelap' : 'terang') : pilihan;
                    document.documentElement.dataset.aktif = tema;
                }
                terapkan();
                if (pilihan === 'sistem' && media.addEventListener) {
                    media.addEventListener('change', terapkan);
                }
            })();
        </script>
    </head>

    <body class="min-h-screen flex flex-col font-sans text-neutral-900 antialiased">

        <!-- Navbar -->
        <nav id="navbar-utama" class="sticky top-0 z-50 border-b border-neutral-200 bg-white/90 backdrop-blur">
            @php
                $tabs = [
                    ['label' => __('app.tab_fyp'), 'url' => '/', 'aktif' => request()->is('/')],
                    ['label' => __('app.tab_forum_kota'), 'url' => '/kota', 'aktif' => request()->is('kota')],
                    ['label' => __('app.tab_forum_kampus'), 'url' => '/kampus', 'aktif' => request()->is('kampus')],
                    ['label' => __('app.tab_event'), 'url' => '/event', 'aktif' => request()->is('event')],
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
                                class="rounded-full px-3 py-1.5 text-sm font-semibold text-neutral-700 hover:bg-neutral-100">{{ __('app.masuk') }}</a>
                            <a href="{{ route('register') }}"
                                class="rounded-full bg-neutral-900 px-3 py-1.5 text-sm font-semibold text-white hover:bg-neutral-700">{{ __('app.daftar') }}</a>
                        @endguest
                    </div>
                </div>

                <!-- Baris 2: tab navigasi + tombol filter -->
                @unless ($sembunyikanTab)
                    <div class="tab-bar-wrapper grid grid-cols-[2.5rem_minmax(0,1fr)_2.5rem] items-center border-t border-neutral-100 px-2 sm:px-4 lg:grid-cols-[2.75rem_minmax(0,1fr)_2.75rem]">
                        <div aria-hidden="true"></div>

                        {{-- Tab-tab --}}
                        <div data-tab-navigasi class="tab-bar-tabs relative flex w-full items-center gap-2 overflow-x-auto sm:gap-3 md:gap-4 lg:gap-3 xl:gap-4">
                            @foreach ($tabs as $tab)
                                <a href="{{ $tab['url'] }}"
                                    class="relative flex h-12 shrink-0 items-center whitespace-nowrap px-3 text-base transition sm:px-4 sm:text-[17px]
                                    {{ $tab['aktif'] ? 'font-bold text-neutral-900' : 'text-neutral-500 hover:text-neutral-900' }}
                                    {{ $loop->first ? 'ml-auto' : '' }} {{ $loop->last ? 'mr-auto' : '' }}">
                                    {{ $tab['label'] }}
                                    @if ($tab['aktif'])
                                        <span data-indikator-tab class="absolute inset-x-3 bottom-0 h-0.75 rounded-full bg-neutral-900 sm:inset-x-4 lg:inset-x-5"></span>
                                    @endif
                                </a>
                            @endforeach
                        </div>

                        <div class="flex justify-end">
                            {{-- Tombol filter (muncul jika halaman menyediakan konten filter) --}}
                            @hasSection('filter-panel')
                                <button type="button" id="tombol-filter-navbar"
                                    class="relative flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-neutral-300 text-neutral-600 transition hover:border-neutral-900 hover:text-neutral-900 active:bg-neutral-100"
                                    aria-label="{{ __('app.buka_filter') }}">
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
                    toast.className = 'fixed left-1/2 top-16 z-[60] w-[calc(100%-2rem)] max-w-sm -translate-x-1/2 kk-kartu px-4 py-3 text-sm shadow-lg';

                    var judul = document.createElement('p');
                    judul.className = 'font-semibold text-neutral-900';
                    judul.textContent = @json(__('app.perlu_ditinjau'));

                    var isi = document.createElement('p');
                    isi.className = 'mt-0.5 line-clamp-2 text-neutral-600';
                    isi.textContent = @json(__('app.laporan_banding_menunggu')).replace(':jumlah', selisih);

                    toast.append(judul, isi);
                    document.body.appendChild(toast);
                    setTimeout(function () { toast.remove(); }, 8000);
                }

                function tampilkanToast(item) {
                    var toast = document.createElement('a');
                    toast.href = urlNotifikasi + '/' + item.id + '/baca';
                    toast.className = 'fixed left-1/2 top-16 z-[60] w-[calc(100%-2rem)] max-w-sm -translate-x-1/2 kk-kartu px-4 py-3 text-sm shadow-lg';

                    var judul = document.createElement('p');
                    judul.className = 'font-semibold text-neutral-900';
                    judul.textContent = item.tipe === 'komentar' ? @json(__('app.balasan_baru')) : @json(__('app.notifikasi_baru'));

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
        <script>
            (function () {
                // Geser kiri/kanan di layar kecil (di bawah lg) untuk pindah antar tab, dengan animasi
                var URUTAN_TAB_UTAMA = ['/', '/kota', '/kampus', '/event'];
                var JARAK_MINIMAL = 70;
                var MAKS_DURASI = 600;
                var DURASI_KELUAR = 240;
                var DURASI_KEMBALI = 220;
                var DURASI_MASUK = 280;
                var DURASI_TAB = 320;
                var KUNCI_ARAH = 'campushub-arah-geser';
                var KURVA = 'cubic-bezier(0.22, 1, 0.36, 1)';
                var ELEMEN_ABAIKAN = 'input, textarea, select, video, [contenteditable="true"], [data-abaikan-geser]';
                var SELECTOR_TAB = '[data-tab-navigasi] a, [data-geser-tab] a';

                var kontenUtama = document.querySelector('main.main-content');
                var sentuhan = null;
                var sedangPindah = false;

                function layarKecil() {
                    return window.matchMedia('(max-width: 1023px)').matches;
                }

                function animasiDikurangi() {
                    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                }

                function lightboxTerbuka() {
                    var lightbox = document.getElementById('lightbox-media');
                    return !!lightbox && !lightbox.classList.contains('hidden');
                }

                // Sentuhan yang dimulai di area yang masih bisa digulir ke arah geseran tidak memicu pindah tab
                function adaGulirKeArah(elemen, dx) {
                    for (var el = elemen; el && el !== document.body; el = el.parentElement) {
                        if (el.nodeType !== 1) continue;
                        var gaya = window.getComputedStyle(el);
                        var bisaGulir = (gaya.overflowX === 'auto' || gaya.overflowX === 'scroll')
                            && el.scrollWidth > el.clientWidth + 1;
                        if (!bisaGulir) continue;
                        if (dx < 0 && el.scrollLeft < el.scrollWidth - el.clientWidth - 1) return true;
                        if (dx > 0 && el.scrollLeft > 1) return true;
                    }
                    return false;
                }

                // Pada halaman Akun/Pengguna hanya bagian tab dan daftar yang digeser; kartu profil tetap
                function targetGeser() {
                    return document.querySelector('[data-panel-geser]') || kontenUtama;
                }

                // Tujuan (URL) untuk arah geseran, atau null jika sudah di ujung tab
                function tujuanGeser(dx) {
                    var grupTab = document.querySelector('[data-geser-tab]');
                    if (grupTab) {
                        var daftarTab = Array.prototype.slice.call(grupTab.querySelectorAll('a'));
                        var indeksAktif = daftarTab.findIndex(function (tab) {
                            return tab.getAttribute('aria-current') === 'page';
                        });
                        if (indeksAktif === -1) return null;
                        var tab = daftarTab[indeksAktif + (dx < 0 ? 1 : -1)];
                        return tab ? tab.getAttribute('href') : null;
                    }

                    var halamanSaatIni = window.location.pathname.replace(/\/$/, '') || '/';
                    var indeksTab = URUTAN_TAB_UTAMA.indexOf(halamanSaatIni);
                    if (indeksTab === -1) return null;
                    return URUTAN_TAB_UTAMA[indeksTab + (dx < 0 ? 1 : -1)] || null;
                }

                // Konten mengikuti jari, dibatasi agar tidak keluar terlalu jauh dari layar
                function ikutiJari(dx) {
                    var target = targetGeser();
                    if (!target || animasiDikurangi()) return;

                    var batas = window.innerWidth * 0.85;
                    var geseran = Math.max(-batas, Math.min(batas, dx));
                    target.style.transition = 'none';
                    target.style.transform = 'translate3d(' + geseran + 'px, 0, 0)';
                    target.style.opacity = String(1 - Math.min(Math.abs(geseran) / 800, 0.25));
                }

                // Konten kembali ke posisi semula jika geseran belum cukup
                function kembali() {
                    kembaliIndikator();
                    pusatkanTabAktif(true);
                    var target = targetGeser();
                    if (!target || !target.style.transform) return;

                    target.style.transition = 'transform ' + DURASI_KEMBALI + 'ms ' + KURVA + ', opacity ' + DURASI_KEMBALI + 'ms ease-out';
                    target.style.transform = '';
                    target.style.opacity = '';
                    setTimeout(function () { target.style.transition = ''; }, DURASI_KEMBALI + 20);
                }

                // Warna teks tab yang tidak aktif, diambil dari tab lain di grup yang sama
                function warnaTabNonaktif() {
                    var daftar = document.querySelectorAll(SELECTOR_TAB);
                    for (var i = 0; i < daftar.length; i++) {
                        if (!daftar[i].querySelector('[data-indikator-tab]')) {
                            return getComputedStyle(daftar[i]).color;
                        }
                    }
                    return 'rgb(115, 115, 115)';
                }

                // Tab lama memudar dan garis bawahnya hilang sebelum pindah halaman
                function animasiTabKeluar(anchorAktif) {
                    anchorAktif.animate(
                        [{ color: getComputedStyle(anchorAktif).color }, { color: warnaTabNonaktif() }],
                        { duration: DURASI_KELUAR, easing: 'ease-out', fill: 'forwards' }
                    );
                }

                // Tab baru menyala dengan warna yang memudar, dan garis bawah meluncur dari tab lama
                function animasiTabMasuk(hrefLama) {
                    if (animasiDikurangi()) return;

                    var indikator = document.querySelector('[data-indikator-tab]');
                    var anchorBaru = indikator ? indikator.closest('a') : null;
                    if (!anchorBaru) return;

                    var warnaAwal = warnaTabNonaktif();
                    anchorBaru.animate(
                        [{ color: warnaAwal }, { color: getComputedStyle(anchorBaru).color }],
                        { duration: DURASI_TAB, easing: 'ease-out' }
                    );

                    var anchorLama = Array.prototype.find.call(document.querySelectorAll(SELECTOR_TAB), function (a) {
                        return a.getAttribute('href') === hrefLama;
                    });
                    if (!hrefLama || !anchorLama || anchorLama === anchorBaru) return;

                    var rLama = anchorLama.getBoundingClientRect();
                    var rBaru = anchorBaru.getBoundingClientRect();
                    if (!rBaru.width) return;

                    var dx = rLama.left - rBaru.left;
                    var skala = rLama.width / rBaru.width;
                    indikator.style.transformOrigin = 'left center';
                    indikator.animate(
                        [
                            { transform: 'translate3d(' + dx + 'px, 0, 0) scaleX(' + skala + ')' },
                            { transform: 'translate3d(0, 0, 0) scaleX(1)' }
                        ],
                        { duration: DURASI_TAB, easing: KURVA }
                    );
                }

                function cariTab(href) {
                    return Array.prototype.find.call(document.querySelectorAll(SELECTOR_TAB), function (a) {
                        return a.getAttribute('href') === href;
                    }) || null;
                }

                // Deretan tab ikut bergeser agar tab yang dipilih selalu berada di tengah
                function posisiTengah(kontainer, tab) {
                    var maks = Math.max(0, kontainer.scrollWidth - kontainer.clientWidth);
                    var posisi = tab.offsetLeft + tab.offsetWidth / 2 - kontainer.clientWidth / 2;
                    return Math.max(0, Math.min(maks, posisi));
                }

                function pusatkanTabAktif(halus) {
                    var kontainer = document.querySelector('[data-tab-navigasi]');
                    var indikator = document.querySelector('[data-indikator-tab]');
                    var aktif = indikator ? indikator.closest('a') : null;
                    if (!kontainer || !aktif) return;

                    var posisi = posisiTengah(kontainer, aktif);
                    if (halus && !animasiDikurangi()) {
                        kontainer.scrollTo({ left: posisi, behavior: 'smooth' });
                    } else {
                        kontainer.scrollLeft = posisi;
                    }
                }

                // Saat geser ke tab tujuan, deretan tab bergerak dari tab aktif ke tab tujuan sebesar p
                function geserTabKeTengah(hrefTujuan, p, halus) {
                    var kontainer = document.querySelector('[data-tab-navigasi]');
                    var indikator = document.querySelector('[data-indikator-tab]');
                    var aktif = indikator ? indikator.closest('a') : null;
                    var tujuan = cariTab(hrefTujuan);
                    if (!kontainer || !aktif || !tujuan || tujuan.closest('[data-tab-navigasi]') !== kontainer) return;

                    var dari = posisiTengah(kontainer, aktif);
                    var ke = posisiTengah(kontainer, tujuan);
                    var posisi = dari + (ke - dari) * p;
                    if (halus && !animasiDikurangi()) {
                        kontainer.scrollTo({ left: posisi, behavior: 'smooth' });
                    } else {
                        kontainer.scrollLeft = posisi;
                    }
                }

                // Garis bawah tab aktif bergeser ke tab tujuan sebesar p (0 = tab aktif, 1 = tab tujuan)
                function posisikanIndikator(p, hrefTujuan, transisi) {
                    var indikator = document.querySelector('[data-indikator-tab]');
                    var anchorAktif = indikator ? indikator.closest('a') : null;
                    var anchorTujuan = cariTab(hrefTujuan);
                    if (!indikator || !anchorAktif || !anchorTujuan || anchorTujuan === anchorAktif) return;

                    var rAktif = anchorAktif.getBoundingClientRect();
                    var rTujuan = anchorTujuan.getBoundingClientRect();
                    if (!rAktif.width || !rTujuan.width) return;

                    var geserX = (rTujuan.left - rAktif.left) * p;
                    var skala = 1 + (rTujuan.width / rAktif.width - 1) * p;
                    indikator.style.transformOrigin = 'left center';
                    indikator.style.transition = transisi || 'none';
                    indikator.style.transform = 'translate3d(' + geserX + 'px, 0, 0) scaleX(' + skala + ')';
                }

                // Garis bawah kembali ke tab aktif jika geseran dibatalkan
                function kembaliIndikator() {
                    var indikator = document.querySelector('[data-indikator-tab]');
                    if (!indikator || !indikator.style.transform) return;

                    indikator.style.transition = 'transform ' + DURASI_KEMBALI + 'ms ' + KURVA;
                    indikator.style.transform = '';
                    setTimeout(function () { indikator.style.transition = ''; }, DURASI_KEMBALI + 20);
                }

                // Konten keluar ke arah geseran, lalu pindah halaman
                function pindahDenganAnimasi(url, dx) {
                    sedangPindah = true;

                    var indikatorAktif = document.querySelector('[data-indikator-tab]');
                    var anchorAktif = indikatorAktif ? indikatorAktif.closest('a') : null;
                    try {
                        sessionStorage.setItem(KUNCI_ARAH, JSON.stringify({
                            arah: dx < 0 ? 'kiri' : 'kanan',
                            waktu: Date.now(),
                            dari: anchorAktif ? anchorAktif.getAttribute('href') : null
                        }));
                    } catch (e) {}

                    if (document.querySelector('[data-geser-tab]')) {
                        try { sessionStorage.setItem('campushub-pindah-tab-internal', JSON.stringify({ waktu: Date.now() })); } catch (e) {}
                    }

                    var target = targetGeser();
                    if (!target || animasiDikurangi()) {
                        window.location.href = url;
                        return;
                    }

                    if (anchorAktif) animasiTabKeluar(anchorAktif);
                    posisikanIndikator(1, url, 'transform ' + DURASI_KELUAR + 'ms ' + KURVA);
                    geserTabKeTengah(url, 1, true);

                    var lebar = window.innerWidth;
                    target.style.transition = 'transform ' + DURASI_KELUAR + 'ms ' + KURVA + ', opacity ' + DURASI_KELUAR + 'ms ease-out';
                    target.style.transform = 'translate3d(' + (dx < 0 ? -lebar : lebar) + 'px, 0, 0)';
                    target.style.opacity = '0';
                    setTimeout(function () { window.location.href = url; }, DURASI_KELUAR);
                }

                // Konten masuk dari arah geseran setelah halaman baru dimuat
                function masukDenganAnimasi() {
                    var data = null;
                    try {
                        data = JSON.parse(sessionStorage.getItem(KUNCI_ARAH));
                        sessionStorage.removeItem(KUNCI_ARAH);
                    } catch (e) {}

                    if (!data || Date.now() - data.waktu > 2500 || animasiDikurangi()) return;

                    var target = targetGeser();
                    if (target) {
                        var geser = data.arah === 'kiri' ? 60 : -60;
                        target.animate([
                            { transform: 'translate3d(' + geser + 'px, 0, 0)', opacity: 0 },
                            { transform: 'translate3d(0, 0, 0)', opacity: 1 }
                        ], { duration: DURASI_MASUK, easing: KURVA });
                    }

                    animasiTabMasuk(data.dari);
                }

                document.addEventListener('touchstart', function (event) {
                    if (sedangPindah || !layarKecil() || lightboxTerbuka() || event.touches.length !== 1 || event.target.closest(ELEMEN_ABAIKAN)) {
                        sentuhan = null;
                        return;
                    }
                    var titik = event.touches[0];
                    sentuhan = { x: titik.clientX, y: titik.clientY, waktu: Date.now(), target: event.target, terkunci: false, dx: 0, tujuan: null };
                }, { passive: true });

                document.addEventListener('touchmove', function (event) {
                    if (!sentuhan || sedangPindah || event.touches.length !== 1) return;

                    var titik = event.touches[0];
                    var dx = titik.clientX - sentuhan.x;
                    var dy = titik.clientY - sentuhan.y;

                    if (!sentuhan.terkunci) {
                        if (Math.abs(dx) < 10 && Math.abs(dy) < 10) return;
                        // Gerakan vertikal, atau area yang masih bisa digulir: biarkan browser menangani
                        if (Math.abs(dx) < Math.abs(dy) * 1.5 || adaGulirKeArah(sentuhan.target, dx)) {
                            sentuhan = null;
                            return;
                        }
                        sentuhan.terkunci = true;
                    }

                    sentuhan.dx = dx;
                    sentuhan.tujuan = tujuanGeser(dx);

                    // Sudah di ujung tab: konten tidak bergerak sama sekali
                    if (!sentuhan.tujuan) return;
                    ikutiJari(dx);
                    var progres = Math.min(Math.abs(dx) / (window.innerWidth * 0.5), 1);
                    posisikanIndikator(progres, sentuhan.tujuan);
                    geserTabKeTengah(sentuhan.tujuan, progres);
                }, { passive: true });

                document.addEventListener('touchend', function () {
                    if (!sentuhan) return;
                    var asal = sentuhan;
                    sentuhan = null;
                    if (!asal.terkunci) return;

                    var jauh = Math.abs(asal.dx) >= JARAK_MINIMAL;
                    var cepat = Date.now() - asal.waktu <= MAKS_DURASI || Math.abs(asal.dx) > window.innerWidth * 0.4;

                    if (asal.tujuan && jauh && cepat) {
                        pindahDenganAnimasi(asal.tujuan, asal.dx);
                    } else {
                        kembali();
                    }
                }, { passive: true });

                document.addEventListener('touchcancel', function () {
                    if (sentuhan && sentuhan.terkunci) kembali();
                    sentuhan = null;
                }, { passive: true });

                masukDenganAnimasi();
                pusatkanTabAktif(false);
                window.addEventListener('resize', function () { pusatkanTabAktif(false); });
            })();
        </script>

        <script>
            (function () {
                // Riwayat aplikasi: tumpukan halaman yang ditinggalkan (terakhir = halaman sebelumnya)
                var KUNCI_RIWAYAT = 'campushub-riwayat';
                var KUNCI_PULIH = 'campushub-gulir-kembali';
                // Penanda: perpindahan ini (tab profil, geseran tab, atau tombol kembali) tidak dicatat sebagai halaman baru
                var KUNCI_LEWATI = 'campushub-pindah-tab-internal';
                var MAKS_RIWAYAT = 30;

                function baca(kunci) {
                    try { return JSON.parse(sessionStorage.getItem(kunci)); } catch (e) { return null; }
                }

                function tulis(kunci, nilai) {
                    try { sessionStorage.setItem(kunci, JSON.stringify(nilai)); } catch (e) {}
                }

                function hapus(kunci) {
                    try { sessionStorage.removeItem(kunci); } catch (e) {}
                }

                function ambilRiwayat() {
                    var riwayat = baca(KUNCI_RIWAYAT);
                    return Array.isArray(riwayat) ? riwayat : [];
                }

                // Tandai perpindahan tab di dalam halaman profil agar tidak dicatat sebagai halaman baru
                document.addEventListener('click', function (event) {
                    if (event.target.closest && event.target.closest('[data-geser-tab] a')) {
                        tulis(KUNCI_LEWATI, { waktu: Date.now() });
                    }
                }, true);

                // Saat meninggalkan halaman, catat halaman ini ke riwayat beserta posisi gulirnya
                window.addEventListener('pagehide', function () {
                    var lewati = baca(KUNCI_LEWATI);
                    hapus(KUNCI_LEWATI);
                    if (lewati && Date.now() - lewati.waktu < 5000) return;

                    var riwayat = ambilRiwayat();
                    if (riwayat.length && riwayat[riwayat.length - 1].url === window.location.href) return;

                    riwayat.push({ url: window.location.href, y: window.scrollY, waktu: Date.now() });
                    if (riwayat.length > MAKS_RIWAYAT) riwayat = riwayat.slice(-MAKS_RIWAYAT);
                    tulis(KUNCI_RIWAYAT, riwayat);
                });

                // Buang entri yang sama dengan halaman ini (mis. setelah reload)
                var riwayat = ambilRiwayat();
                while (riwayat.length && riwayat[riwayat.length - 1].url === window.location.href) {
                    riwayat.pop();
                }
                tulis(KUNCI_RIWAYAT, riwayat);

                var pulih = baca(KUNCI_PULIH);
                hapus(KUNCI_PULIH);

                // Tombol kembali: satu klik langsung ke halaman sebelumnya dari riwayat
                var tombol = document.querySelector('[data-tombol-kembali]');
                if (tombol) {
                    var teratas = riwayat[riwayat.length - 1];
                    if (teratas && teratas.url) {
                        tombol.setAttribute('href', teratas.url);
                    }

                    tombol.addEventListener('click', function (event) {
                        var riwayatTerkini = ambilRiwayat();
                        var tujuan = riwayatTerkini.pop();
                        if (!tujuan) return; // tidak ada riwayat: pakai tujuan bawaan tombol

                        event.preventDefault();
                        tulis(KUNCI_RIWAYAT, riwayatTerkini);
                        tulis(KUNCI_PULIH, tujuan);
                        tulis(KUNCI_LEWATI, { waktu: Date.now() });
                        window.location.href = tujuan.url;
                    });
                }

                // Setelah kembali, pulihkan posisi gulir halaman tujuan
                function pulihkanGulir() {
                    if (!pulih || window.location.hash || pulih.url !== window.location.href) return;
                    window.scrollTo({ top: pulih.y, behavior: 'instant' });
                }

                pulihkanGulir();
                window.addEventListener('load', pulihkanGulir);
            })();
        </script>
    @include('komponen.lightbox-media')
    @include('komponen.validasi-indonesia')
    </body>
</html>