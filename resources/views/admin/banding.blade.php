@extends('layouts.app')

@section('content')
<div class="space-y-5">
    <h1 class="text-xl font-bold text-neutral-900">{{ __('app.panel_admin') }}</h1>
    @include('admin._menu')

    <nav class="flex gap-2">
        @foreach (['menunggu' => __('app.menunggu'), 'diterima' => __('app.diterima'), 'ditolak' => __('app.ditolak')] as $nilai => $label)
            <a href="{{ route('admin.banding', ['status' => $nilai]) }}"
                class="rounded-full px-3.5 py-1.5 text-sm font-medium {{ $status === $nilai ? 'bg-neutral-900 text-white' : 'border border-neutral-300 text-neutral-700 hover:border-neutral-900' }}">
                {{ $label }}
            </a>
        @endforeach
    </nav>

    @forelse ($banding as $item)
        <article class="space-y-3 rounded-2xl border border-neutral-200 bg-white p-4">
            <p class="text-sm font-bold text-neutral-900">
                {{ $item->user->name ?? __('app.pengguna_default') }}
                <span class="font-normal text-neutral-500">· {{ $item->labelJenis() }} · {{ $item->banding_pada?->diffForHumans() }}</span>
            </p>

            <p class="text-xs text-neutral-500">{{ __('app.alasan_admin') }}: <span class="text-neutral-800">{{ $item->alasan }}</span></p>

            @if ($item->kontenTerkait())
                <p class="text-sm text-neutral-700">
                    {{ $item->jenis === 'hapus_komentar' ? __('app.isi_balasan') : __('app.isi_postingan') }}:
                    {{ \Illuminate\Support\Str::limit($item->kontenTerkait(), 200) }}
                </p>
            @endif

            <div class="rounded-xl bg-neutral-50 p-3">
                <p class="text-xs font-semibold text-neutral-500">{{ __('app.pembelaan_pengguna') }}</p>
                <p class="mt-1 whitespace-pre-line text-sm text-neutral-800">{{ $item->banding_isi }}</p>
            </div>

            @if ($item->lampiran->isNotEmpty())
                <div class="space-y-1">
                    <p class="text-xs font-semibold text-neutral-500">{{ __('app.lampiran_bukti') }}</p>
                    @foreach ($item->lampiran as $file)
                        <a href="{{ route('admin.banding.lampiran', $file->id) }}"
                            class="block text-sm text-blue-600 hover:underline">
                            {{ $file->nama_asli }} ({{ number_format($file->ukuran / 1024, 0) }} KB)
                        </a>
                    @endforeach
                </div>
            @endif

            @if ($item->catatan_admin)
                <p class="text-xs text-neutral-600">{{ __('app.catatan_admin') }}: {{ $item->catatan_admin }}</p>
            @endif

            @if ($item->banding_status === 'menunggu')
                <form method="POST" action="{{ route('admin.banding.putuskan', $item->id) }}" class="space-y-2"
                    onsubmit="return confirm('{{ __('app.simpan_keputusan_konfirmasi') }}')">
                    @csrf
                    @method('PATCH')
                    <select name="keputusan"
                        class="block w-full rounded-xl border-neutral-300 text-sm focus:border-neutral-900 focus:ring-0">
                        <option value="terima">{{ __('app.terima_pulihkan') }}</option>
                        <option value="tolak">{{ __('app.tolak_tetap_berlaku') }}</option>
                    </select>
                    <input type="text" name="catatan_admin" maxlength="500" placeholder="{{ __('app.catatan_opsional') }}"
                        class="block w-full rounded-xl border-neutral-300 text-sm placeholder:text-neutral-400 focus:border-neutral-900 focus:ring-0">
                    <button type="submit" class="rounded-full bg-neutral-900 px-5 py-2 text-sm font-semibold text-white hover:bg-neutral-700">
                        {{ __('app.simpan_keputusan') }}
                    </button>
                </form>
            @else
                <p class="text-xs font-semibold text-neutral-600">{{ $item->labelBanding() }}</p>
            @endif
        </article>
    @empty
        <div class="rounded-2xl border border-dashed border-neutral-300 bg-white p-6 text-center text-sm text-neutral-500">
            {{ __('app.tidak_ada_banding_status') }}
        </div>
    @endforelse

    {{ $banding->links() }}
</div>
@endsection