@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <a href="{{ route('notifikasi') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-neutral-600 hover:text-neutral-900 hover:underline">
        &larr; {{ __('app.kembali_notifikasi') }}
    </a>

    @if ($errors->any())
        <div class="rounded-xl bg-rose-50 px-4 py-3 text-sm text-rose-700">
            @foreach ($errors->all() as $galat)
                <p>{{ $galat }}</p>
            @endforeach
        </div>
    @endif

    <div class="space-y-2 rounded-2xl border border-neutral-200 bg-white p-5">
        <h1 class="text-lg font-bold text-neutral-900">{{ $tindakan->labelJenis() }}</h1>
        <p class="text-sm text-neutral-800">{{ __('app.alasan_dari_admin') }}: {{ $tindakan->alasan }}</p>
        <p class="text-xs text-neutral-500">{{ $tindakan->created_at->diffForHumans() }} · {{ $tindakan->labelBanding() }}</p>

        @if ($tindakan->hapus_pada && $tindakan->status === 'berlaku')
            <p class="rounded-xl bg-amber-50 px-3 py-2 text-sm text-amber-800">
                {{ __('app.akun_akan_dihapus_pada', ['waktu' => $tindakan->waktuHapus()]) }}
            </p>
        @endif

        @if ($tindakan->kontenTerkait())
            <div class="mt-3 rounded-xl bg-neutral-50 p-3">
                <p class="text-xs font-semibold text-neutral-500">
                    {{ $tindakan->jenis === 'hapus_komentar' ? __('app.isi_balasan') : __('app.isi_postingan') }}
                </p>
                <p class="mt-1 whitespace-pre-line text-sm text-neutral-800">{{ $tindakan->kontenTerkait() }}</p>
            </div>
        @endif

        @if ($tindakan->status === 'dibatalkan')
            <p class="text-sm font-semibold text-emerald-700">{{ __('app.tindakan_dibatalkan') }}</p>
        @elseif ($tindakan->status === 'dihapus')
            <p class="text-sm font-semibold text-rose-700">{{ __('app.akun_dihapus_jadwal') }}</p>
        @endif
    </div>

    @if ($tindakan->bisaBanding())
        <form method="POST" action="{{ route('banding.store', $tindakan->id) }}" enctype="multipart/form-data"
            onsubmit="return confirm('{{ __('app.kirim_banding_konfirmasi') }}')"
            class="space-y-3 rounded-2xl border border-neutral-200 bg-white p-5">
            @csrf
            <h2 class="text-sm font-bold text-neutral-900">{{ __('app.ajukan_banding') }}</h2>
            <p class="text-xs text-neutral-500">{{ __('app.jelaskan_banding') }}</p>

            <textarea name="isi_banding" rows="4" minlength="20" maxlength="1000" required
                class="block w-full rounded-xl border-neutral-300 text-sm placeholder:text-neutral-400 focus:border-neutral-900 focus:ring-0"
                placeholder="{{ __('app.tulis_pembelaan') }}">{{ old('isi_banding') }}</textarea>

            <div class="space-y-1">
                <label class="block text-xs font-semibold text-neutral-700">{{ __('app.lampiran_bukti_opsional') }}</label>
                <input type="file" name="lampiran[]" multiple
                    class="block w-full text-sm text-neutral-700 file:mr-3 file:rounded-full file:border-0 file:bg-neutral-900 file:px-4 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-neutral-700">
                <p class="text-xs text-neutral-500">{{ __('app.boleh_file_apa_pun') }}</p>
            </div>

            <button type="submit" class="rounded-full bg-neutral-900 px-5 py-2 text-sm font-semibold text-white hover:bg-neutral-700">
                {{ __('app.kirim_banding') }}
            </button>
        </form>
    @elseif ($tindakan->banding_isi)
        <div class="space-y-3 rounded-2xl border border-neutral-200 bg-white p-5">
            <p class="text-xs font-semibold text-neutral-500">{{ __('app.pembelaanmu') }}</p>
            <p class="whitespace-pre-line text-sm text-neutral-800">{{ $tindakan->banding_isi }}</p>

            @if ($tindakan->lampiran->isNotEmpty())
                <div class="space-y-1">
                    <p class="text-xs font-semibold text-neutral-500">{{ __('app.lampiran') }}</p>
                    @foreach ($tindakan->lampiran as $file)
                        <p class="text-sm text-neutral-700">{{ $file->nama_asli }}</p>
                    @endforeach
                </div>
            @endif

            @if ($tindakan->catatan_admin)
                <p class="pt-2 text-xs text-neutral-600">{{ __('app.catatan_admin') }}: {{ $tindakan->catatan_admin }}</p>
            @endif
        </div>
    @endif
</div>
@endsection