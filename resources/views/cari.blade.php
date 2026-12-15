@extends('layouts.app')

@section('content')
<div class="space-y-4"
     x-data="riwayatCari({ kunci: 'campushub.riwayat_cari.{{ auth()->id() ?? 'tamu' }}', q: @js($q) })">

    {{-- Search bar --}}
    <form method="GET" action="{{ route('cari') }}" @submit="simpan(teks)">
        <label class="flex w-full items-center gap-2 rounded-full border border-neutral-300 bg-white px-4 py-2.5 focus-within:border-neutral-900">
            <svg class="h-4 w-4 shrink-0 text-neutral-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.2-5.2M16.5 10.5a6 6 0 11-12 0 6 6 0 0112 0z" />
            </svg>
            <input
                type="search"
                name="q"
                x-model="teks"
                value="{{ $q }}"
                autocomplete="off"
                placeholder="{{ __('app.cari_placeholder') }}"
                autofocus
                class="w-full border-0 bg-transparent p-0 text-sm placeholder:text-neutral-400 focus:ring-0">
        </label>
    </form>

    {{-- Riwayat pencarian: tampil saat kolom pencarian kosong --}}
    <div x-show="tampilRiwayat" x-cloak class="overflow-hidden rounded-2xl border border-neutral-200 bg-white">
        <div class="flex items-center justify-between px-4 pb-1 pt-3">
            <p class="text-xs font-semibold uppercase tracking-wide text-neutral-500">{{ __('app.riwayat_pencarian') }}</p>
            <button type="button" @click="hapusSemua()" class="text-xs font-medium text-neutral-500 hover:text-neutral-900">
                {{ __('app.hapus_semua') }}
            </button>
        </div>
        <ul class="divide-y divide-neutral-100">
            <template x-for="item in riwayat" :key="item">
                <li class="flex items-center gap-1 pr-2">
                    <a :href="urlCari(item)" class="flex min-w-0 flex-1 items-center gap-3 px-4 py-2.5 text-sm text-neutral-700 hover:bg-neutral-50">
                        <svg class="h-4 w-4 shrink-0 text-neutral-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z" />
                        </svg>
                        <span class="truncate" x-text="item"></span>
                    </a>
                    <button type="button" @click="hapusItem(item)" aria-label="{{ __('app.hapus') }}"
                            class="shrink-0 rounded-full p-1.5 text-neutral-400 hover:bg-neutral-100 hover:text-neutral-700">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </li>
            </template>
        </ul>
    </div>

    {{-- Hasil pencarian --}}
    <div x-show="!tampilRiwayat">
    @if ($q === '')
        <div class="rounded-2xl border border-dashed border-neutral-300 bg-white p-10 text-center text-sm text-neutral-400">
            {{ __('app.ketik_untuk_mulai_cari') }}
        </div>
    @elseif (count($hasil) === 0)
        <div class="rounded-2xl border border-dashed border-neutral-300 bg-white p-10 text-center text-sm text-neutral-400">
            "{{ __('app.tidak_ada_hasil_untuk') }} <span class="font-semibold text-neutral-700">"{{ $q }}"</span>.
        </div>
    @else
        <p class="text-xs text-neutral-500">{{ __('app.jumlah_hasil_untuk', ['jumlah' => count($hasil)]) }} <span class="font-semibold">"{{ $q }}"</span></p>

        <div class="space-y-3">
            @foreach ($hasil as $item)
                @if ($item['tipe'] === 'event')
                    @include('komponen.kartu-event', ['event' => $item['data']])
                @else
                    @include('komponen.kartu-post', ['post' => $item['data']])
                @endif
            @endforeach
        </div>
    @endif
    </div>

</div>
@endsection

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('riwayatCari', ({ kunci, q }) => ({
            teks: q,
            riwayat: [],
            maks: 10,

            init() {
                this.riwayat = this.baca();
                // Pencarian yang baru saja dikirim (halaman hasil) masuk ke riwayat.
                if (q.trim() !== '') this.simpan(q);
            },

            get tampilRiwayat() {
                return this.teks.trim() === '' && this.riwayat.length > 0;
            },

            baca() {
                try {
                    const data = JSON.parse(localStorage.getItem(kunci) || '[]');
                    return Array.isArray(data) ? data.filter(i => typeof i === 'string') : [];
                } catch (e) {
                    return [];
                }
            },

            tulis() {
                try { localStorage.setItem(kunci, JSON.stringify(this.riwayat)); } catch (e) {}
            },

            simpan(nilai) {
                nilai = (nilai || '').trim().slice(0, 100);
                if (nilai === '') return;
                const lower = nilai.toLowerCase();
                this.riwayat = [nilai, ...this.riwayat.filter(i => i.toLowerCase() !== lower)].slice(0, this.maks);
                this.tulis();
            },

            hapusItem(nilai) {
                this.riwayat = this.riwayat.filter(i => i !== nilai);
                this.tulis();
            },

            hapusSemua() {
                this.riwayat = [];
                this.tulis();
            },

            urlCari(nilai) {
                return @js(route('cari')) + '?q=' + encodeURIComponent(nilai);
            },
        }));
    });
</script>

