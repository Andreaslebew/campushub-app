@extends('layouts.app')

@section('content')
<div class="space-y-5">
    <h1 class="text-xl font-bold text-neutral-900">{{ __('app.panel_admin') }}</h1>
    @include('admin._menu')

    @if ($laporanMenunggu > 0 || $bandingMenunggu > 0)
        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
            <p class="font-semibold">{{ __('app.ada_perlu_ditinjau') }}</p>
            <div class="mt-2 flex flex-wrap gap-3">
                @if ($laporanMenunggu > 0)
                    <a href="{{ route('admin.laporan') }}" class="rounded-full bg-rose-600 px-3 py-1 text-xs font-semibold text-white hover:bg-rose-700">
                        {{ __('app.laporan_menunggu_n', ['jumlah' => $laporanMenunggu]) }}
                    </a>
                @endif
                @if ($bandingMenunggu > 0)
                    <a href="{{ route('admin.banding') }}" class="rounded-full bg-rose-600 px-3 py-1 text-xs font-semibold text-white hover:bg-rose-700">
                        {{ __('app.banding_menunggu_n', ['jumlah' => $bandingMenunggu]) }}
                    </a>
                @endif
            </div>
        </div>
    @endif

    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
        <div class="rounded-2xl border border-neutral-200 bg-white p-4">
            <p class="text-xs text-neutral-500">{{ __('app.pengguna') }}</p>
            <p class="mt-1 text-2xl font-bold">{{ $jumlahPengguna }}</p>
        </div>
        <div class="rounded-2xl border border-neutral-200 bg-white p-4">
            <p class="text-xs text-neutral-500">{{ __('app.postingan') }}</p>
            <p class="mt-1 text-2xl font-bold">{{ $jumlahPostingan }}</p>
        </div>
        <div class="rounded-2xl border p-4 {{ $laporanMenunggu > 0 ? 'border-rose-200 bg-rose-50' : 'border-neutral-200 bg-white' }}">
            <p class="text-xs text-neutral-500">{{ __('app.laporan_menunggu') }}</p>
            <p class="mt-1 text-2xl font-bold {{ $laporanMenunggu > 0 ? 'text-rose-600' : '' }}">{{ $laporanMenunggu }}</p>
        </div>
        <div class="rounded-2xl border p-4 {{ $bandingMenunggu > 0 ? 'border-rose-200 bg-rose-50' : 'border-neutral-200 bg-white' }}">
            <p class="text-xs text-neutral-500">{{ __('app.banding_menunggu') }}</p>
            <p class="mt-1 text-2xl font-bold {{ $bandingMenunggu > 0 ? 'text-rose-600' : '' }}">{{ $bandingMenunggu }}</p>
        </div>
    </div>

    <section class="space-y-3">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-bold text-neutral-900">{{ __('app.laporan_terbaru') }}</h2>
            <a href="{{ route('admin.laporan') }}" class="text-sm text-neutral-600 hover:underline">{{ __('app.lihat_semua') }}</a>
        </div>

        @forelse ($laporanTerbaru as $laporan)
            @include('admin._kartu-laporan', ['laporan' => $laporan])
        @empty
            <div class="rounded-2xl border border-dashed border-neutral-300 bg-white p-6 text-center text-sm text-neutral-500">
                {{ __('app.tidak_ada_laporan_tinjauan') }}
            </div>
        @endforelse
    </section>
</div>
@endsection