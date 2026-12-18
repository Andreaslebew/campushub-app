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
            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-neutral-200 text-xl font-bold text-neutral-600">
                {{ mb_strtoupper(mb_substr($pengguna->name, 0, 1)) }}
            </div>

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
                <span class="font-semibold text-neutral-900">{{ count($postinganDisukai) }}</span> {{ __('app.disukai') }}
            </p>

            @auth
                @if (! $pengguna->isAdmin())
                    @php
                        $labelAlasanAkun = collect(\App\Models\LaporanAkun::ALASAN)->mapWithKeys(fn ($alasan) => [$alasan => \App\Support\Terjemahan::alasanLaporan($alasan)])->all();
                    @endphp
                    <details class="relative">
                        <summary class="list-none inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-neutral-300 px-3 py-1 text-xs font-semibold text-neutral-600 transition hover:border-rose-500 hover:text-rose-600">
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