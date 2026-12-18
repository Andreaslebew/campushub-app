@extends('layouts.app')

@section('content')
<div class="space-y-5">
    <h1 class="text-xl font-bold text-neutral-900">{{ __('app.panel_admin') }}</h1>
    @include('admin._menu')

    <div class="flex flex-wrap gap-2">
        @foreach (['postingan' => __('app.laporan_postingan'), 'akun' => __('app.laporan_akun')] as $nilaiJenis => $labelJenis)
            <a href="{{ route('admin.laporan', ['jenis' => $nilaiJenis]) }}"
                class="rounded-full px-3 py-1 text-xs font-semibold
                {{ $jenis === $nilaiJenis ? 'bg-neutral-900 text-white' : 'border border-neutral-300 text-neutral-600' }}">
                {{ $labelJenis }}
            </a>
        @endforeach
    </div>

    <div class="flex flex-wrap gap-2">
        @foreach (['menunggu' => __('app.menunggu'), 'ditindak' => __('app.ditindak'), 'diabaikan' => __('app.diabaikan')] as $nilai => $label)
            <a href="{{ route('admin.laporan', ['status' => $nilai, 'jenis' => $jenis]) }}"
                class="rounded-full px-3 py-1 text-xs font-semibold
                {{ $status === $nilai ? 'bg-neutral-900 text-white' : 'border border-neutral-300 text-neutral-600' }}">
                {{ $label }} ({{ $ringkasan[$nilai] ?? 0 }})
            </a>
        @endforeach
    </div>

    <div class="space-y-3">
        @forelse ($laporan as $item)
            @if ($jenis === 'akun')
                @include('admin._kartu-laporan-akun', ['laporan' => $item])
            @else
                @include('admin._kartu-laporan', ['laporan' => $item])
            @endif
        @empty
            <div class="rounded-2xl border border-dashed border-neutral-300 bg-white p-6 text-center text-sm text-neutral-500">
                {{ __('app.tidak_ada_laporan_status') }}
            </div>
        @endforelse
    </div>

    {{ $laporan->links() }}
</div>
@endsection
