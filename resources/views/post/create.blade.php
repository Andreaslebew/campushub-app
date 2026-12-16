@extends('layouts.app')

@section('content')
<div class="rounded-2xl border border-neutral-200 bg-white p-5 sm:p-6">
    <div class="mb-5 flex items-center justify-between">
        <div>
            <h1 class="text-lg font-bold text-neutral-900" id="form-title">{{ __('app.buat_postingan') }}</h1>
            <p class="mt-0.5 text-xs sm:text-sm text-neutral-500" id="form-desc">{{ __('app.buat_postingan_desk') }}</p>
        </div>
    </div>

    {{-- Switcher Jenis Postingan --}}
    <div class="type-switcher">
        <button type="button" id="tab-tipe-post" class="type-switcher-btn active">
            💬 {{ __('app.diskusi_forum') }}
        </button>
        <button type="button" id="tab-tipe-event" class="type-switcher-btn inactive">
            🎟️ {{ __('app.event_kampus') }}
        </button>
    </div>

    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs sm:text-sm text-rose-700">
            <p class="font-semibold">{{ __('app.ada_isian_belum_sesuai') }}</p>
            <ul class="mt-1 list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('post.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <input type="hidden" id="input-tipe" name="tipe" value="{{ old('tipe', 'post') }}">

        {{-- ================= FORM POSTINGAN BIASA ================= --}}
        <div id="section-post" class="space-y-4">
            <div class="rounded-xl border border-neutral-200 bg-neutral-50 px-4 py-3 text-xs sm:text-sm text-neutral-600">
                {{ __('app.diposting_sebagai') }} <span class="font-semibold text-neutral-900">{{ auth()->user()->prodi ?? '-' }}</span>
                · {{ auth()->user()->kampus ?? '-' }} · {{ auth()->user()->kota ?? '-' }}
            </div>

            <div class="space-y-1.5">
                <label for="scope-post" class="block text-xs sm:text-sm font-semibold text-neutral-900">{{ __('app.forum') }}</label>
                <select id="scope-post" name="scope"
                    class="block w-full rounded-xl border-neutral-300 px-4 py-2.5 text-xs sm:text-sm focus:border-neutral-900 focus:ring-0 
                    @error('scope') is-invalid @enderror">
                    <option value="Kota" @selected(old('scope') === 'Kota')>{{ __('app.forum_kota') }}</option>
                    <option value="Kampus" @selected(old('scope') === 'Kampus')>{{ __('app.forum_kampus') }}</option>
                </select>
                @error('scope')
                    <p class="text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="space-y-1.5">
                    <label for="jenis-post" class="block text-xs sm:text-sm font-semibold text-neutral-900">{{ __('app.tj_jenis') }}</label>
                    <select id="jenis-post" name="jenis"
                        class="block w-full rounded-xl border-neutral-300 px-4 py-2.5 text-xs sm:text-sm focus:border-neutral-900 focus:ring-0">
                        <option value="diskusi" @selected(old('jenis', 'diskusi') === 'diskusi')>💬 {{ __('app.tj_diskusi') }}</option>
                        <option value="pertanyaan" @selected(old('jenis') === 'pertanyaan')>❓ {{ __('app.tj_pertanyaan') }}</option>
                    </select>
                    @error('jenis')
                        <p class="text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="topik-post" class="block text-xs sm:text-sm font-semibold text-neutral-900">{{ __('app.tj_topik') }}</label>
                    <select id="topik-post" name="topik"
                        class="block w-full rounded-xl border-neutral-300 px-4 py-2.5 text-xs sm:text-sm focus:border-neutral-900 focus:ring-0">
                        <option value="">{{ __('app.tj_tanpa_topik') }}</option>
                        @foreach ($daftarTopik as $topik)
                            <option value="{{ $topik }}" @selected(old('topik') === $topik)>{{ __('app.tj_topik_'.$topik) }}</option>
                        @endforeach
                    </select>
                    @error('topik')
                        <p class="text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <p class="-mt-2 text-[11px] text-neutral-500">{{ __('app.tj_jenis_bantuan') }}</p>

            <div class="space-y-1.5">
                <label for="konten" class="block text-xs sm:text-sm font-semibold text-neutral-900">{{ __('app.isi_postingan') }}</label>
                <textarea id="konten" name="konten" rows="4" maxlength="500"
                    placeholder="{{ __('app.isi_postingan_placeholder') }}"
                    class="block w-full rounded-xl border-neutral-300 px-4 py-2.5 text-xs sm:text-sm placeholder:text-neutral-400 focus:border-neutral-900 focus:ring-0 @error('konten') is-invalid @enderror">{{ old('konten') }}</textarea>
                @error('konten')
                    <p class="text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- ================= FORM EVENT KAMPUS ================= --}}
        <div id="section-event" class="is-hidden space-y-4">
            <div class="space-y-1.5">
                <label for="judul" class="block text-xs sm:text-sm font-semibold text-neutral-900">{{ __('app.judul_event') }}</label>
                <input id="judul" name="judul" type="text" value="{{ old('judul') }}" maxlength="150"
                    placeholder="{{ __('app.judul_event_contoh') }}"
                    class="block w-full rounded-xl border-neutral-300 px-4 py-2.5 text-xs sm:text-sm focus:border-neutral-900 focus:ring-0">
                @error('judul')
                    <p class="text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="space-y-1.5">
                    <label for="penyelenggara" class="block text-xs sm:text-sm font-semibold text-neutral-900">{{ __('app.penyelenggara') }}</label>
                    <input id="penyelenggara" name="penyelenggara" type="text" value="{{ old('penyelenggara') }}" maxlength="100"
                        placeholder="{{ __('app.penyelenggara_contoh') }}"
                        class="block w-full rounded-xl border-neutral-300 px-4 py-2.5 text-xs sm:text-sm focus:border-neutral-900 focus:ring-0">
                    @error('penyelenggara')
                        <p class="text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="kategori" class="block text-xs sm:text-sm font-semibold text-neutral-900">{{ __('app.kategori_event') }}</label>
                    <select id="kategori" name="kategori"
                        class="block w-full rounded-xl border-neutral-300 px-4 py-2.5 text-xs sm:text-sm focus:border-neutral-900 focus:ring-0">
                        @foreach ($daftarKategori as $kat)
                            <option value="{{ $kat }}" @selected(old('kategori') === $kat)>{{ \App\Support\Terjemahan::kategori($kat) }}</option>
                        @endforeach
                        <option value="Lainnya">{{ __('app.lainnya') }}</option>
                    </select>
                </div>
            </div>

            @include('komponen.pilih-jadwal-event', [
                'scopeTerpilih' => old('scope', 'Umum'),
                'tanggalMulai' => old('tanggal', date('Y-m-d')),
                'tanggalSelesai' => old('tanggal_selesai'),
                'waktuTerpilih' => old('waktu'),
                'statusTerpilih' => old('status', 'Dibuka'),
            ])

            <div class="space-y-1.5">
                <label for="biaya" class="block text-xs sm:text-sm font-semibold text-neutral-900">{{ __('app.biaya_pendaftaran') }}</label>
                <input id="biaya" name="biaya" type="text" value="{{ old('biaya', __('app.gratis')) }}" maxlength="50"
                    placeholder="{{ __('app.biaya_contoh') }}"
                    class="block w-full rounded-xl border-neutral-300 px-4 py-2.5 text-xs sm:text-sm focus:border-neutral-900 focus:ring-0">
                @error('biaya')
                    <p class="text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-1.5">
                <label for="deskripsi" class="block text-xs sm:text-sm font-semibold text-neutral-900">{{ __('app.deskripsi_event') }}</label>
                <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="1000"
                    placeholder="{{ __('app.deskripsi_event_contoh') }}"
                    class="block w-full rounded-xl border-neutral-300 px-4 py-2.5 text-xs sm:text-sm placeholder:text-neutral-400 focus:border-neutral-900 focus:ring-0">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <p class="text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- ================= LAMPIRAN (FOTO, VIDEO, LOKASI) ================= --}}
        <div class="space-y-2 pt-2">
            {{-- Preview Foto --}}
            <div id="preview-foto-wrap" class="is-hidden">
                <div class="preview-media-box">
                    <img id="preview-foto-img" src="" alt="" class="h-28 w-28 object-cover">
                    <button type="button" id="btn-hapus-foto" class="preview-media-delete-btn" title="{{ __('app.hapus_foto') }}">
                        &times;
                    </button>
                </div>
            </div>

            {{-- Preview Video --}}
            <div id="preview-video-wrap" class="is-hidden">
                <div class="preview-media-box bg-black">
                    <video id="preview-video-tag" controls class="h-32 max-w-xs"></video>
                    <button type="button" id="btn-hapus-video" class="preview-media-delete-btn" title="{{ __('app.hapus_video') }}">
                        &times;
                    </button>
                </div>
            </div>

            {{-- Preview Lokasi Terpilih --}}
            <div id="preview-lokasi-wrap" class="is-hidden">
                <span class="chip-lokasi">
                    <svg class="h-3.5 w-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-5.5-7-11a7 7 0 1114 0c0 5.5-7 11-7 11z" />
                        <circle cx="12" cy="10" r="2.5" />
                    </svg>
                    <span id="preview-lokasi-text" class="truncate max-w-[220px]"></span>
                    <button type="button" id="btn-hapus-lokasi" class="ml-1 text-emerald-700 hover:text-rose-600 font-bold" title="{{ __('app.hapus_lokasi') }}">&times;</button>
                </span>
            </div>

            {{-- Panel Pilihan Lokasi Google Maps --}}
            <div id="panel-lokasi" class="is-hidden attachment-panel space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-neutral-800 flex items-center gap-1.5">
                        <svg class="h-4 w-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                        </svg>
                        {{ __('app.lokasi_tempat_acara') }}
                    </span>
                    <button type="button" id="btn-tutup-lokasi" class="text-xs text-neutral-400 hover:text-neutral-700">&times; {{ __('app.tutup') }}</button>
                </div>

                {{-- Opsi 1: Gunakan Lokasi Saat Ini (GPS) --}}
                <button type="button" id="btn-gps" class="w-full flex items-center justify-center gap-2 rounded-xl bg-white border border-neutral-300 py-2.5 px-3 text-xs font-semibold text-neutral-800 hover:border-neutral-900 hover:bg-neutral-100 transition shadow-sm">
                    <svg class="h-4 w-4 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="3" />
                        <path stroke-linecap="round" d="M12 2v3m0 14v3M2 12h3m14 0h3" />
                    </svg>
                    <span id="gps-status">{{ __('app.gunakan_gps') }}</span>
                </button>

                <div class="relative flex items-center justify-center">
                    <span class="h-px w-full bg-neutral-200"></span>
                    <span class="absolute bg-neutral-50 px-2 text-[10px] text-neutral-400 uppercase tracking-wider">{{ __('app.atau') }}</span>
                </div>

                {{-- Opsi 2: Cari / Ketik Nama Tempat --}}
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label class="text-[11px] font-semibold text-neutral-600">{{ __('app.pilih_tempat_gedung') }}</label>
                        <a href="https://www.google.com/maps" target="_blank" rel="noopener noreferrer" class="text-[11px] text-blue-600 hover:underline inline-flex items-center gap-0.5">
                            {{ __('app.buka_google_maps') }}
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                        </a>
                    </div>
                    <div class="flex gap-2">
                        <input type="text" id="input-lokasi-nama" name="lokasi_nama"
                            placeholder="{{ __('app.lokasi_contoh') }}"
                            class="min-w-0 flex-1 rounded-xl border-neutral-300 bg-white text-xs placeholder:text-neutral-400 focus:border-neutral-900 focus:ring-0">
                        <button type="button" id="btn-simpan-lokasi"
                            class="shrink-0 rounded-xl bg-neutral-900 px-3.5 py-2 text-xs font-semibold text-white hover:bg-neutral-700">
                            {{ __('app.pilih') }}
                        </button>
                    </div>
                </div>

                <input type="hidden" id="input-lokasi-url" name="lokasi" value="">
            </div>

            {{-- Toolbar Tombol Lampiran (Hanya Icon Saja) --}}
            <div class="flex items-center gap-1 pt-2 border-t border-neutral-100">
                <button type="button" id="btn-pilih-foto" class="toolbar-icon-btn btn-foto" title="{{ __('app.tambah_poster_foto') }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                    </svg>
                </button>
                <input type="file" id="input-foto" name="foto" accept="image/*" class="hidden">

                <button type="button" id="btn-pilih-video" class="toolbar-icon-btn btn-video" title="{{ __('app.tambah_teaser_video') }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-9A2.25 2.25 0 002.25 7.5v9a2.25 2.25 0 002.25 2.25z" />
                    </svg>
                </button>
                <input type="file" id="input-video" name="video" accept="video/*" class="hidden">

                <button type="button" id="btn-buka-lokasi" class="toolbar-icon-btn btn-lokasi" title="{{ __('app.lokasi_google_maps') }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                </button>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-3">
            <a href="{{ url('/') }}"
                class="rounded-full px-4 py-2 text-xs sm:text-sm font-medium text-neutral-600 hover:bg-neutral-100">{{ __('app.batal') }}</a>
            <button type="submit" id="btn-submit"
                class="rounded-full bg-neutral-900 px-6 py-2 text-xs sm:text-sm font-semibold text-white hover:bg-neutral-700">
                {{ __('app.terbitkan') }}
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Tipe switcher
        const tabPost = document.getElementById('tab-tipe-post');
        const tabEvent = document.getElementById('tab-tipe-event');
        const sectionPost = document.getElementById('section-post');
        const sectionEvent = document.getElementById('section-event');
        const inputTipe = document.getElementById('input-tipe');
        const formTitle = document.getElementById('form-title');
        const formDesc = document.getElementById('form-desc');
        const btnSubmit = document.getElementById('btn-submit');

        function setMode(mode) {
            inputTipe.value = mode;
            document.getElementById('scope-post').disabled = mode === 'event';
            document.getElementById('scope-event').disabled = mode !== 'event';
            if (mode === 'event') {
                tabEvent.classList.add('active');
                tabEvent.classList.remove('inactive');
                tabPost.classList.add('inactive');
                tabPost.classList.remove('active');

                sectionPost.classList.add('is-hidden');
                sectionEvent.classList.remove('is-hidden');

                formTitle.textContent = @json(__('app.publikasikan_event'));
                formDesc.textContent = @json(__('app.publikasikan_event_desk'));
                btnSubmit.textContent = @json(__('app.publikasikan_event'));
            } else {
                tabPost.classList.add('active');
                tabPost.classList.remove('inactive');
                tabEvent.classList.add('inactive');
                tabEvent.classList.remove('active');

                sectionEvent.classList.add('is-hidden');
                sectionPost.classList.remove('is-hidden');

                formTitle.textContent = @json(__('app.buat_postingan'));
                formDesc.textContent = @json(__('app.tulis_postingan_desk'));
                btnSubmit.textContent = @json(__('app.terbitkan'));
            }
        }

        tabPost.addEventListener('click', () => setMode('post'));
        tabEvent.addEventListener('click', () => setMode('event'));

        setMode(inputTipe.value === 'event' ? 'event' : 'post');

        // Foto
        const btnFoto = document.getElementById('btn-pilih-foto');
        const inputFoto = document.getElementById('input-foto');
        const wrapFoto = document.getElementById('preview-foto-wrap');
        const imgFoto = document.getElementById('preview-foto-img');
        const btnHapusFoto = document.getElementById('btn-hapus-foto');

        btnFoto.addEventListener('click', () => inputFoto.click());
        inputFoto.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    imgFoto.src = e.target.result;
                    wrapFoto.classList.remove('is-hidden');
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
        btnHapusFoto.addEventListener('click', function () {
            inputFoto.value = '';
            imgFoto.src = '';
            wrapFoto.classList.add('is-hidden');
        });

        // Video
        const btnVideo = document.getElementById('btn-pilih-video');
        const inputVideo = document.getElementById('input-video');
        const wrapVideo = document.getElementById('preview-video-wrap');
        const tagVideo = document.getElementById('preview-video-tag');
        const btnHapusVideo = document.getElementById('btn-hapus-video');

        btnVideo.addEventListener('click', () => inputVideo.click());
        inputVideo.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const url = URL.createObjectURL(this.files[0]);
                tagVideo.src = url;
                wrapVideo.classList.remove('is-hidden');
            }
        });
        btnHapusVideo.addEventListener('click', function () {
            inputVideo.value = '';
            tagVideo.src = '';
            wrapVideo.classList.add('is-hidden');
        });

        // Lokasi
        const btnBukaLokasi = document.getElementById('btn-buka-lokasi');
        const btnTutupLokasi = document.getElementById('btn-tutup-lokasi');
        const panelLokasi = document.getElementById('panel-lokasi');
        const inputNama = document.getElementById('input-lokasi-nama');
        const inputUrl = document.getElementById('input-lokasi-url');
        const btnSimpanLokasi = document.getElementById('btn-simpan-lokasi');
        const wrapLokasi = document.getElementById('preview-lokasi-wrap');
        const textLokasi = document.getElementById('preview-lokasi-text');
        const btnHapusLokasi = document.getElementById('btn-hapus-lokasi');
        const btnGps = document.getElementById('btn-gps');
        const gpsStatus = document.getElementById('gps-status');

        btnBukaLokasi.addEventListener('click', function () {
            panelLokasi.classList.toggle('is-hidden');
        });
        btnTutupLokasi.addEventListener('click', function () {
            panelLokasi.classList.add('is-hidden');
        });

        btnGps.addEventListener('click', function () {
            if (!navigator.geolocation) {
                alert(@json(__('app.gps_tidak_didukung')));
                return;
            }
            gpsStatus.textContent = @json(__('app.mendeteksi_lokasi'));
            navigator.geolocation.getCurrentPosition(
                function (pos) {
                    const lat = pos.coords.latitude.toFixed(6);
                    const lng = pos.coords.longitude.toFixed(6);
                    inputUrl.value = `https://www.google.com/maps?q=${lat},${lng}`;
                    inputNama.value = `Lokasi Saat Ini (${lat}, ${lng})`;
                    textLokasi.textContent = 'Lokasi Saat Ini (GPS)';
                    wrapLokasi.classList.remove('is-hidden');
                    panelLokasi.classList.add('is-hidden');
                    gpsStatus.textContent = @json(__('app.gunakan_gps'));
                },
                function (err) {
                    gpsStatus.textContent = @json(__('app.gunakan_gps'));
                    alert(@json(__('app.gagal_lokasi', ['pesan' => '__PESAN__'])).replace('__PESAN__', err.message));
                },
                { enableHighAccuracy: true, timeout: 8000 }
            );
        });

        btnSimpanLokasi.addEventListener('click', function () {
            const valNama = inputNama.value.trim();
            if (!valNama) {
                alert(@json(__('app.ketik_nama_tempat')));
                return;
            }
            inputUrl.value = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(valNama)}`;
            textLokasi.textContent = valNama;
            wrapLokasi.classList.remove('is-hidden');
            panelLokasi.classList.add('is-hidden');
        });

        btnHapusLokasi.addEventListener('click', function () {
            inputNama.value = '';
            inputUrl.value = '';
            wrapLokasi.classList.add('is-hidden');
        });
    });
</script>
@endsection
