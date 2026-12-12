@extends('layouts.app')

{{-- Indikator filter aktif (titik di tombol slider) --}}
@section('filter-aktif-indikator')
    @if (request('kategori') || request('scope') || request('q'))
        <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-neutral-900"></span>
    @endif
@endsection

{{-- Konten panel filter di navbar --}}
@section('filter-panel')
    <form method="GET" action="{{ route('event') }}" class="space-y-3">

        {{-- Search --}}
        <label class="flex w-full items-center gap-2 rounded-full border border-neutral-300 bg-white px-4 py-2 focus-within:border-neutral-900">
            <svg class="h-4 w-4 shrink-0 text-neutral-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.2-5.2M16.5 10.5a6 6 0 11-12 0 6 6 0 0112 0z" />
            </svg>
            <input type="search" name="q" value="{{ request('q') }}"
                placeholder="{{ __('app.cari_event') }}"
                class="w-full border-0 bg-transparent p-0 text-sm placeholder:text-neutral-400 focus:ring-0">
        </label>

        {{-- Kategori & Scope --}}
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div class="space-y-1.5">
                <label for="kategori" class="text-xs font-semibold text-neutral-700">{{ __('app.kategori') }}</label>
                @php $labelKategori = collect($daftarKategori)->mapWithKeys(fn ($kat) => [$kat => \App\Support\Terjemahan::kategori($kat)])->all(); @endphp
                <x-combo-box name="kategori" :opsi="$daftarKategori" :labels="$labelKategori" :nilai="request('kategori', '')" :hanya-pilih="true" :kosongkan="__('app.semua_kategori')" />
            </div>

            @auth
                <div class="space-y-1.5">
                    <label for="scope" class="text-xs font-semibold text-neutral-700">{{ __('app.cakupan') }}</label>
                    <x-combo-box name="scope" :opsi="['Umum', 'Kampus']" :labels="['Umum' => __('app.umum'), 'Kampus' => __('app.kampus')]" :nilai="request('scope', '')" :hanya-pilih="true" :kosongkan="__('app.umum_dan_kampus')" />
                </div>
            @endauth
        </div>

        {{-- Aksi --}}
        <div class="flex gap-2">
            <button type="submit"
                class="flex-1 rounded-full bg-neutral-900 py-2 text-sm font-semibold text-white hover:bg-neutral-700">
                {{ __('app.terapkan') }}
            </button>
            <a href="{{ route('event') }}"
                class="flex-1 rounded-full border border-neutral-300 py-2 text-center text-sm font-medium text-neutral-700 hover:border-neutral-900">
                {{ __('app.reset') }}
            </a>
        </div>
    </form>
@endsection

@section('content')
<div class="space-y-4">

    <p class="text-sm text-neutral-500">{{ __('app.event_ditemukan', ['jumlah' => count($events)]) }}</p>

    <div class="space-y-3">
        @forelse ($events as $e)
            @include('komponen.kartu-event', ['event' => $e])
        @empty
            <div class="rounded-2xl border border-dashed border-neutral-300 bg-white p-8 text-center text-sm text-neutral-500">
                {{ __('app.belum_ada_event_filter') }}
            </div>
        @endforelse
    </div>
</div>
@endsection
