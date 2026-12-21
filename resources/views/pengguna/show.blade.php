@extends('layouts.app')

@section('content')
@php
    $asalKembali = request('from') ?: url()->previous();
    if (! $asalKembali || $asalKembali === url()->current()) {
        $asalKembali = url('/');
    }
@endphp
<div class="space-y-5">

    @include('komponen.tombol-kembali', ['asal' => $asalKembali])

    {{-- Kartu profil --}}
    <div class="rounded-2xl border border-neutral-200 bg-white p-5 sm:p-6">
        <div class="flex items-center gap-4">
            @include('komponen.avatar', ['foto' => $pengguna->foto_profil, 'inisial' => mb_strtoupper(mb_substr($pengguna->name, 0, 1)), 'kelas' => 'avatar-besar'])

            <div class="min-w-0 flex-1">
                <h1 class="truncate text-lg font-bold text-neutral-900">{{ $pengguna->name }}</h1>
                @if ($pengguna->nilaiPengaturan('tampilkan_detail_profil'))
                    <p class="mt-0.5 truncate text-xs text-neutral-500">{{ $pengguna->prodi ?? '-' }}</p>
                    <p class="truncate text-xs text-neutral-500">
                        {{ $pengguna->kampus ?? '-' }} · {{ $pengguna->kota ?? '-' }}
                    </p>
                @endif
            </div>
        </div>

        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-neutral-100 pt-4">
            <p class="text-sm text-neutral-600">
                <span class="font-semibold text-neutral-900">{{ count($postingan) }}</span> {{ __('app.postingan') }} ·
                <span class="font-semibold text-neutral-900">{{ count($postinganDisukai) }}</span> {{ __('app.disukai') }} ·
                <span class="font-semibold text-neutral-900">{{ $jumlahPengikut }}</span> {{ __('app.pengikut') }} ·
                <span class="font-semibold text-neutral-900">{{ $jumlahMengikuti }}</span> {{ __('app.mengikuti_label') }}
            </p>

            @auth
                @if (! $pengguna->isAdmin())
                    <form method="POST" action="{{ route('pengguna.ikuti', $pengguna->id) }}">
                        @csrf
                        <button type="submit"
                            class="rounded-full px-4 py-1.5 text-sm font-semibold transition {{ $sudahDiikuti ? 'border border-neutral-300 text-neutral-700 hover:border-rose-300 hover:text-rose-600' : 'bg-neutral-900 text-white hover:bg-neutral-700' }}">
                            {{ $sudahDiikuti ? __('app.berhenti_ikuti') : __('app.ikuti') }}
                        </button>
                    </form>
                @endif
            @endauth

            @auth
                @if (! $pengguna->isAdmin())
                    @php
                        $labelAlasanAkun = collect(\App\Models\LaporanAkun::ALASAN)->mapWithKeys(fn ($alasan) => [$alasan => \App\Support\Terjemahan::alasanLaporan($alasan)])->all();
                    @endphp
                    <details class="relative">
                        <summary class="list-none cursor-pointer tombol-lapor">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v1.5M3 21v-6m0 0l2.77-.693a9 9 0 016.208.682l.108.054a9 9 0 006.086.71l3.114-.732a48.524 48.524 0 01-.005-10.499l-3.11.732a9 9 0 01-6.085-.711l-.108-.054a9 9 0 00-6.208-.682L3 4.5M3 15V4.5" />
                            </svg>
                            {{ __('app.laporkan_akun') }}
                        </summary>

                        <form method="POST" action="{{ route('pengguna.lapor', $pengguna->id) }}"
                            class="absolute left-0 z-20 mt-2 w-64 max-w-[calc(100vw-2rem)] space-y-2 rounded-xl border border-neutral-200 bg-white p-3 shadow-lg">
                            @csrf
                            <x-combo-box id="alasan-laporan-akun-{{ $pengguna->id }}" name="alasan" :opsi="\App\Models\LaporanAkun::ALASAN"
                                :labels="$labelAlasanAkun" :hanya-pilih="true" :kosongkan="__('app.pilih_alasan')" required class="text-xs" />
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
        </div>
    </div>

    {{-- Lencana keahlian: jawaban terbantu yang sudah mencapai ambang per topik --}}
    @if (count($lencana) > 0)
        <div class="rounded-2xl border border-amber-200 bg-amber-50/60 p-4 sm:p-5">
            <h2 class="text-sm font-bold text-amber-900">{{ __('app.lencana_judul') }}</h2>
            <ul class="mt-2 flex flex-wrap gap-2">
                @foreach ($lencana as $item)
                    <li class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-amber-800 ring-1 ring-amber-200">
                        🏅 {{ __('app.lencana_ahli', ['topik' => __('app.tj_topik_'.$item['topik'])]) }}
                        <span class="font-normal text-amber-700">· {{ __('app.lencana_jumlah', ['jumlah' => $item['jumlah']]) }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tab --}}
    <div class="grid grid-cols-2 border-b border-neutral-200" data-geser-tab>
        <a href="{{ route('pengguna.show', ['id' => $pengguna->id, 'tab' => 'postingan']) }}"
            aria-current="{{ $tab === 'postingan' ? 'page' : 'false' }}"
            class="relative py-3 text-center text-sm transition
            {{ $tab === 'postingan' ? 'font-bold text-neutral-900' : 'text-neutral-500 hover:text-neutral-900' }}">
            {{ __('app.postingan') }}
            @if ($tab === 'postingan')
                <span data-indikator-tab class="absolute inset-x-0 bottom-0 h-[3px] rounded-full bg-neutral-900"></span>
            @endif
        </a>

        <a href="{{ route('pengguna.show', ['id' => $pengguna->id, 'tab' => 'disukai']) }}"
            aria-current="{{ $tab === 'disukai' ? 'page' : 'false' }}"
            class="relative py-3 text-center text-sm transition
            {{ $tab === 'disukai' ? 'font-bold text-neutral-900' : 'text-neutral-500 hover:text-neutral-900' }}">
            {{ __('app.disukai') }}
            @if ($tab === 'disukai')
                <span data-indikator-tab class="absolute inset-x-0 bottom-0 h-[3px] rounded-full bg-neutral-900"></span>
            @endif
        </a>
    </div>

    {{-- Daftar --}}
    <div data-panel-geser class="space-y-3">
        @forelse ($daftar as $post)
            @include('komponen.kartu-post', ['post' => $post])
        @empty
            <div class="rounded-2xl border border-dashed border-neutral-300 bg-white p-8 text-center text-sm text-neutral-500">
                @if ($tab === 'disukai')
                    {{ __('app.belum_suka_postingan', ['nama' => $pengguna->name]) }}
                @else
                    {{ __('app.belum_buat_postingan', ['nama' => $pengguna->name]) }}
                @endif
            </div>
        @endforelse
    </div>
</div>

@endsection