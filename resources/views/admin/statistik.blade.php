@extends('layouts.app')

@section('content')
<div class="space-y-5">
    <h1 class="text-xl font-bold text-neutral-900">Panel Admin</h1>
    @include('admin._menu')

    <div class="grid grid-cols-3 gap-3">
        <div class="rounded-2xl border border-neutral-200 bg-white p-4">
            <p class="text-xs text-neutral-500">Total pengguna</p>
            <p class="mt-1 text-2xl font-bold">{{ $total }}</p>
        </div>
        <div class="rounded-2xl border border-neutral-200 bg-white p-4">
            <p class="text-xs text-neutral-500">Kota terbanyak</p>
            <p class="mt-1 truncate text-sm font-bold">{{ ($statKota->first()['total'] ?? 0) > 0 ? $statKota->first()['nama'] : '-' }}</p>
        </div>
        <div class="rounded-2xl border border-neutral-200 bg-white p-4">
            <p class="text-xs text-neutral-500">Kampus terbanyak</p>
            <p class="mt-1 truncate text-sm font-bold">{{ ($statKampus->first()['total'] ?? 0) > 0 ? $statKampus->first()['nama'] : '-' }}</p>
        </div>
    </div>

    {{-- Per kota --}}
    <section class="space-y-3 rounded-2xl border border-neutral-200 bg-white p-5">
        <h2 class="text-sm font-bold text-neutral-900">Pengguna per kota</h2>
        @php $maksKota = max(1, $statKota->max('total')); @endphp

        @forelse ($statKota as $baris)
            <div>
                <div class="flex items-center justify-between text-sm">
                    <span class="font-medium text-neutral-900">{{ $baris['nama'] }}</span>
                    <span class="text-neutral-600">
                        {{ $baris['total'] }}
                        <span class="text-xs text-neutral-400">({{ $total > 0 ? round($baris['total'] / $total * 100) : 0 }}%)</span>
                    </span>
                </div>
                <div class="mt-1 h-2 overflow-hidden rounded-full bg-neutral-100">
                    <div class="h-full rounded-full bg-neutral-900" style="width: {{ $baris['total'] / $maksKota * 100 }}%"></div>
                </div>
            </div>
        @empty
            <p class="text-sm text-neutral-500">Belum ada data.</p>
        @endforelse
    </section>

    {{-- Per kampus --}}
    <section class="space-y-3 rounded-2xl border border-neutral-200 bg-white p-5">
        <h2 class="text-sm font-bold text-neutral-900">Pengguna per kampus</h2>
        @php $maksKampus = max(1, $statKampus->max('total')); @endphp

        @forelse ($statKampus as $baris)
            <div>
                <div class="flex items-center justify-between gap-2 text-sm">
                    <span class="min-w-0 truncate font-medium text-neutral-900">
                        {{ $baris['nama'] }} <span class="text-xs font-normal text-neutral-400">· {{ $baris['kota'] }}</span>
                    </span>
                    <span class="shrink-0 text-neutral-600">
                        {{ $baris['total'] }}
                        <span class="text-xs text-neutral-400">({{ $total > 0 ? round($baris['total'] / $total * 100) : 0 }}%)</span>
                    </span>
                </div>
                <div class="mt-1 h-2 overflow-hidden rounded-full bg-neutral-100">
                    <div class="h-full rounded-full bg-neutral-900" style="width: {{ $baris['total'] / $maksKampus * 100 }}%"></div>
                </div>
            </div>
        @empty
            <p class="text-sm text-neutral-500">Belum ada data.</p>
        @endforelse
    </section>
</div>
@endsection