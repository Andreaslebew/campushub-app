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
        <select id="scope-event" name="scope"
            class="block w-full rounded-xl border-neutral-300 px-4 py-2.5 text-xs sm:text-sm focus:border-neutral-900 focus:ring-0 @error('scope') is-invalid @enderror">
            <option value="Umum" @selected($scopeTerpilih === 'Umum')>{{ __('app.umum_opsi') }}</option>
            <option value="Kampus" @selected($scopeTerpilih === 'Kampus')>{{ __('app.kampus_opsi', ['kampus' => auth()->user()->kampus ?? __('app.kampus_ini')]) }}</option>
        </select>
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
                    <select data-jam="mulai-jam"
                        class="block w-full rounded-xl border-neutral-300 px-4 py-2 text-xs sm:text-sm focus:border-neutral-900 focus:ring-0">
                        @foreach ($daftarJam as $jam)
                            <option value="{{ $jam }}" @selected($jam === $jamMulai)>{{ $jam }}</option>
                        @endforeach
                    </select>
                    <span class="font-bold text-neutral-500">:</span>
                    <select data-jam="mulai-menit"
                        class="block w-full rounded-xl border-neutral-300 px-4 py-2 text-xs sm:text-sm focus:border-neutral-900 focus:ring-0">
                        @foreach ($daftarMenit as $menit)
                            <option value="{{ $menit }}" @selected($menit === $menitMulai)>{{ $menit }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="space-y-1">
                <span class="text-[11px] font-semibold text-neutral-600">{{ __('app.jam_selesai') }}</span>
                <div class="flex items-center gap-1.5">
                    <select data-jam="selesai-jam"
                        class="block w-full rounded-xl border-neutral-300 px-4 py-2 text-xs sm:text-sm focus:border-neutral-900 focus:ring-0">
                        @foreach ($daftarJam as $jam)
                            <option value="{{ $jam }}" @selected($jam === $jamSelesai)>{{ $jam }}</option>
                        @endforeach
                    </select>
                    <span class="font-bold text-neutral-500">:</span>
                    <select data-jam="selesai-menit"
                        class="block w-full rounded-xl border-neutral-300 px-4 py-2 text-xs sm:text-sm focus:border-neutral-900 focus:ring-0">
                        @foreach ($daftarMenit as $menit)
                            <option value="{{ $menit }}" @selected($menit === $menitSelesai)>{{ $menit }}</option>
                        @endforeach
                    </select>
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
        <select id="status-event" name="status"
            class="block w-full rounded-xl border-neutral-300 px-4 py-2.5 text-xs sm:text-sm focus:border-neutral-900 focus:ring-0">
            <option value="Dibuka" @selected($statusTerpilih === 'Dibuka')>{{ __('app.dibuka_opsi') }}</option>
            <option value="Ditutup" @selected($statusTerpilih === 'Ditutup')>{{ __('app.ditutup_opsi') }}</option>
        </select>
        @error('status')
            <p class="text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>
</div>

<script>
    (function () {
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
        const jamMulai = wadah.querySelector('[data-jam="mulai-jam"]');
        const menitMulai = wadah.querySelector('[data-jam="mulai-menit"]');
        const jamSelesai = wadah.querySelector('[data-jam="selesai-jam"]');
        const menitSelesai = wadah.querySelector('[data-jam="selesai-menit"]');
        const inputWaktu = document.getElementById('waktu');

        function dua(angka) {
            return String(angka).padStart(2, '0');
        }

        function menitDariWaktu(jam, menit) {
            return parseInt(jam.value, 10) * 60 + parseInt(menit.value, 10);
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
            const jamMulaiAngka = parseInt(jamMulai.value, 10);
            const menitMulaiAngka = parseInt(menitMulai.value, 10);

            Array.from(jamSelesai.options).forEach(function (opsi) {
                opsi.disabled = adaBatas && parseInt(opsi.value, 10) < jamMulaiAngka;
            });

            const jamSelesaiSama = parseInt(jamSelesai.value, 10) === jamMulaiAngka;
            Array.from(menitSelesai.options).forEach(function (opsi) {
                opsi.disabled = adaBatas && jamSelesaiSama && parseInt(opsi.value, 10) <= menitMulaiAngka;
            });

            if (adaBatas && menitDariWaktu(jamSelesai, menitSelesai) <= menitDariWaktu(jamMulai, menitMulai)) {
                if (menitMulaiAngka < 59) {
                    jamSelesai.value = dua(jamMulaiAngka);
                    menitSelesai.value = dua(menitMulaiAngka + 1);
                } else if (jamMulaiAngka < 23) {
                    jamSelesai.value = dua(jamMulaiAngka + 1);
                    menitSelesai.value = '00';
                }
            }
        }

        function perbaruiWaktu() {
            inputWaktu.value = jamMulai.value + '.' + menitMulai.value + ' - ' + jamSelesai.value + '.' + menitSelesai.value + ' WIB';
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
        [jamMulai, menitMulai, jamSelesai, menitSelesai].forEach(function (elemen) {
            elemen.addEventListener('change', perbaruiSemua);
        });

        aturMode(!tanggalSelesai.disabled);
    })();
</script>
