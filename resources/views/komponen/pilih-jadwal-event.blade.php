@php
    $scopeTerpilih = $scopeTerpilih ?? 'Umum';
    $statusTerpilih = $statusTerpilih ?? 'Dibuka';
    $tanggalMulai = $tanggalMulai ?? '';
    $tanggalSelesai = $tanggalSelesai ?? '';
    $waktuTerpilih = $waktuTerpilih ?? '';
    $modeRentang = filled($tanggalSelesai);

    preg_match('/^(\d{2})\.(\d{2})\s*-\s*(\d{2})\.(\d{2})/', (string) $waktuTerpilih, $cocokWaktu);
    $jamMulai = $cocokWaktu[1] ?? '08';
    $menitMulai = $cocokWaktu[2] ?? '00';
    $jamSelesai = $cocokWaktu[3] ?? '12';
    $menitSelesai = $cocokWaktu[4] ?? '00';
    $nilaiWaktu = $jamMulai.'.'.$menitMulai.' - '.$jamSelesai.'.'.$menitSelesai.' WIB';

    $daftarJam = array_map(fn (int $n): string => str_pad((string) $n, 2, '0', STR_PAD_LEFT), range(0, 23));
    $daftarMenit = array_map(fn (int $n): string => str_pad((string) $n, 2, '0', STR_PAD_LEFT), range(0, 59));
@endphp

<div id="jadwal-event" class="space-y-4">
    {{-- Jangkauan event --}}
    <div class="space-y-1.5">
        <label for="scope-event" class="block text-xs sm:text-sm font-semibold text-neutral-900">{{ __('app.jangkauan_event') }}</label>
        <x-combo-box id="scope-event" name="scope" :opsi="['Umum', 'Kampus']"
            :labels="['Umum' => __('app.umum_opsi'), 'Kampus' => __('app.kampus_opsi', ['kampus' => auth()->user()->kampus ?? __('app.kampus_ini')])]"
            :nilai="$scopeTerpilih" :hanya-pilih="true" class="{{ $errors->has('scope') ? 'is-invalid' : '' }}" />
        <p class="text-[11px] text-neutral-500">
            {{ __('app.jangkauan_keterangan') }}
        </p>
        @error('scope')
            <p class="text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Tanggal: satu hari atau beberapa hari --}}
    <div class="space-y-2">
        <div class="flex items-center justify-between gap-2">
            <span class="text-xs sm:text-sm font-semibold text-neutral-900">{{ __('app.tanggal_pelaksanaan') }}</span>
            <div class="inline-flex rounded-full border border-neutral-300 bg-white p-0.5">
                <button type="button" data-mode="satu"
                    class="rounded-full px-3 py-1 text-xs font-semibold transition {{ $modeRentang ? 'text-neutral-600' : 'bg-neutral-900 text-white' }}">
                    {{ __('app.satu_hari') }}
                </button>
                <button type="button" data-mode="rentang"
                    class="rounded-full px-3 py-1 text-xs font-semibold transition {{ $modeRentang ? 'bg-neutral-900 text-white' : 'text-neutral-600' }}">
                    {{ __('app.beberapa_hari') }}
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div class="space-y-1">
                <label for="tanggal" data-label-tanggal class="text-[11px] font-semibold text-neutral-600">
                    {{ $modeRentang ? __('app.dari_tanggal') : __('app.tanggal') }}
                </label>
                <input id="tanggal" name="tanggal" type="date" value="{{ $tanggalMulai }}"
                    class="block w-full rounded-xl border-neutral-300 px-4 py-2 text-xs sm:text-sm focus:border-neutral-900 focus:ring-0">
                @error('tanggal')
                    <p class="text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div data-wrap-selesai class="space-y-1 {{ $modeRentang ? '' : 'is-hidden' }}">
                <label for="tanggal-selesai" class="text-[11px] font-semibold text-neutral-600">{{ __('app.sampai_tanggal') }}</label>
                <input id="tanggal-selesai" name="tanggal_selesai" type="date" value="{{ $tanggalSelesai }}" @disabled(! $modeRentang)
                    class="block w-full rounded-xl border-neutral-300 px-4 py-2 text-xs sm:text-sm focus:border-neutral-900 focus:ring-0">
                @error('tanggal_selesai')
                    <p class="text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    {{-- Jam: pilih dari daftar, format 24 jam --}}
    <div class="space-y-2">
        <span class="text-xs sm:text-sm font-semibold text-neutral-900">
            {{ __('app.jam_pelaksanaan') }} <span class="font-normal text-neutral-500">{{ __('app.format_24_jam') }}</span>
        </span>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div class="space-y-1">
                <span class="text-[11px] font-semibold text-neutral-600">{{ __('app.jam_mulai') }}</span>
                <div class="flex items-center gap-1.5">
                    <div class="min-w-0 flex-1">
                        <x-combo-box id="jam-mulai" name="jam_mulai" :opsi="$daftarJam" :nilai="$jamMulai" :hanya-pilih="true" />
                    </div>
                    <span class="font-bold text-neutral-500">:</span>
                    <div class="min-w-0 flex-1">
                        <x-combo-box id="menit-mulai" name="menit_mulai" :opsi="$daftarMenit" :nilai="$menitMulai" :hanya-pilih="true" />
                    </div>
                </div>
            </div>

            <div class="space-y-1">
                <span class="text-[11px] font-semibold text-neutral-600">{{ __('app.jam_selesai') }}</span>
                <div class="flex items-center gap-1.5">
                    <div class="min-w-0 flex-1">
                        <x-combo-box id="jam-selesai" name="jam_selesai" :opsi="$daftarJam" :nilai="$jamSelesai" :hanya-pilih="true" />
                    </div>
                    <span class="font-bold text-neutral-500">:</span>
                    <div class="min-w-0 flex-1">
                        <x-combo-box id="menit-selesai" name="menit_selesai" :opsi="$daftarMenit" :nilai="$menitSelesai" :hanya-pilih="true" />
                    </div>
                </div>
            </div>
        </div>

        <input type="hidden" id="waktu" name="waktu" value="{{ $nilaiWaktu }}">
        @error('waktu')
            <p class="text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Status pendaftaran --}}
    <div class="space-y-1.5">
        <label for="status-event" class="block text-xs sm:text-sm font-semibold text-neutral-900">{{ __('app.status_pendaftaran') }}</label>
        <x-combo-box id="status-event" name="status" :opsi="['Dibuka', 'Ditutup']"
            :labels="['Dibuka' => __('app.dibuka_opsi'), 'Ditutup' => __('app.ditutup_opsi')]"
            :nilai="$statusTerpilih" :hanya-pilih="true" />
        @error('status')
            <p class="text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const wadah = document.getElementById('jadwal-event');
        if (!wadah) {
            return;
        }

        const tombolSatu = wadah.querySelector('[data-mode="satu"]');
        const tombolRentang = wadah.querySelector('[data-mode="rentang"]');
        const labelTanggal = wadah.querySelector('[data-label-tanggal]');
        const wrapSelesai = wadah.querySelector('[data-wrap-selesai]');
        const tanggalMulai = document.getElementById('tanggal');
        const tanggalSelesai = document.getElementById('tanggal-selesai');
        const inputWaktu = document.getElementById('waktu');
        const daftarJam = @json($daftarJam);
        const daftarMenit = @json($daftarMenit);

        // Nilai jam dan menit saat ini, diperbarui dari dropdown combo
        const nilaiJam = {
            'jam-mulai': @json($jamMulai),
            'menit-mulai': @json($menitMulai),
            'jam-selesai': @json($jamSelesai),
            'menit-selesai': @json($menitSelesai),
        };

        function dua(angka) {
            return String(angka).padStart(2, '0');
        }

        function menitDari(jam, menit) {
            return parseInt(jam, 10) * 60 + parseInt(menit, 10);
        }

        function atur(id, nilai) {
            nilaiJam[id] = nilai;
            window.aturCombo(id, { nilai: nilai });
        }

        function satuHari() {
            return tanggalSelesai.disabled || !tanggalSelesai.value || tanggalSelesai.value === tanggalMulai.value;
        }

        function sinkronTanggal() {
            tanggalSelesai.min = tanggalMulai.value;
            if (tanggalSelesai.value && tanggalSelesai.value < tanggalMulai.value) {
                tanggalSelesai.value = tanggalMulai.value;
            }
        }

        // Jika hari yang sama, jam selesai tidak boleh sebelum atau sama dengan jam mulai
        function batasiJamSelesai() {
            const adaBatas = satuHari();
            const jamMulaiAngka = parseInt(nilaiJam['jam-mulai'], 10);
            const menitMulaiAngka = parseInt(nilaiJam['menit-mulai'], 10);

            if (adaBatas && menitDari(nilaiJam['jam-selesai'], nilaiJam['menit-selesai']) <= menitDari(nilaiJam['jam-mulai'], nilaiJam['menit-mulai'])) {
                if (menitMulaiAngka < 59) {
                    atur('jam-selesai', dua(jamMulaiAngka));
                    atur('menit-selesai', dua(menitMulaiAngka + 1));
                } else if (jamMulaiAngka < 23) {
                    atur('jam-selesai', dua(jamMulaiAngka + 1));
                    atur('menit-selesai', '00');
                }
            }

            // Daftar pilihan jam dan menit selesai mengikuti jam mulai
            const jamSelesaiAngka = parseInt(nilaiJam['jam-selesai'], 10);
            window.aturCombo('jam-selesai', {
                opsi: daftarJam.filter(function (jam) {
                    return !adaBatas || parseInt(jam, 10) >= jamMulaiAngka;
                }),
            });
            window.aturCombo('menit-selesai', {
                opsi: daftarMenit.filter(function (menit) {
                    return !adaBatas || jamSelesaiAngka !== jamMulaiAngka || parseInt(menit, 10) > menitMulaiAngka;
                }),
            });
        }

        function perbaruiWaktu() {
            inputWaktu.value = nilaiJam['jam-mulai'] + '.' + nilaiJam['menit-mulai'] + ' - ' + nilaiJam['jam-selesai'] + '.' + nilaiJam['menit-selesai'] + ' WIB';
        }

        function perbaruiSemua() {
            batasiJamSelesai();
            perbaruiWaktu();
        }

        function aturMode(rentang) {
            wrapSelesai.classList.toggle('is-hidden', !rentang);
            tanggalSelesai.disabled = !rentang;
            if (!rentang) {
                tanggalSelesai.value = '';
            }
            labelTanggal.textContent = rentang ? @json(__('app.dari_tanggal')) : @json(__('app.tanggal'));

            tombolRentang.classList.toggle('bg-neutral-900', rentang);
            tombolRentang.classList.toggle('text-white', rentang);
            tombolRentang.classList.toggle('text-neutral-600', !rentang);

            tombolSatu.classList.toggle('bg-neutral-900', !rentang);
            tombolSatu.classList.toggle('text-white', !rentang);
            tombolSatu.classList.toggle('text-neutral-600', rentang);

            sinkronTanggal();
            perbaruiSemua();
        }

        tombolSatu.addEventListener('click', function () {
            aturMode(false);
        });
        tombolRentang.addEventListener('click', function () {
            aturMode(true);
        });
        tanggalMulai.addEventListener('change', function () {
            sinkronTanggal();
            perbaruiSemua();
        });
        tanggalSelesai.addEventListener('change', perbaruiSemua);

        // Pilihan jam dan menit dari dropdown combo
        window.addEventListener('combo-berubah', function (e) {
            if (!(e.detail.id in nilaiJam)) {
                return;
            }
            nilaiJam[e.detail.id] = e.detail.nilai;
            perbaruiSemua();
        });

        aturMode(!tanggalSelesai.disabled);
    });
</script>
