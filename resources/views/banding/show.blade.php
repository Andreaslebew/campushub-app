@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <a href="{{ route('notifikasi') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-neutral-600 hover:text-neutral-900 hover:underline">
        &larr; Notifikasi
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
        <p class="text-sm text-neutral-800">Alasan dari admin: {{ $tindakan->alasan }}</p>
        <p class="text-xs text-neutral-500">{{ $tindakan->created_at->diffForHumans() }} · {{ $tindakan->labelBanding() }}</p>

        @if ($tindakan->post)
            <div class="mt-3 rounded-xl bg-neutral-50 p-3">
                <p class="text-xs font-semibold text-neutral-500">Isi postingan</p>
                <p class="mt-1 whitespace-pre-line text-sm text-neutral-800">{{ $tindakan->post->konten }}</p>
            </div>
        @endif

        @if ($tindakan->status === 'dibatalkan')
            <p class="text-sm font-semibold text-emerald-700">Tindakan ini sudah dibatalkan.</p>
        @endif
    </div>

    @if ($tindakan->bisaBanding())
        <form method="POST" action="{{ route('banding.store', $tindakan->id) }}"
            class="space-y-3 rounded-2xl border border-neutral-200 bg-white p-5">
            @csrf
            <h2 class="text-sm font-bold text-neutral-900">Ajukan banding</h2>
            <p class="text-xs text-neutral-500">Jelaskan kenapa menurutmu tindakan ini keliru. Jika admin terbukti salah, tindakan dibatalkan.</p>

            <textarea name="isi_banding" rows="4" minlength="20" maxlength="1000" required
                class="block w-full rounded-xl border-neutral-300 text-sm placeholder:text-neutral-400 focus:border-neutral-900 focus:ring-0"
                placeholder="Tulis pembelaanmu...">{{ old('isi_banding') }}</textarea>

            <button type="submit" class="rounded-full bg-neutral-900 px-5 py-2 text-sm font-semibold text-white hover:bg-neutral-700">
                Kirim banding
            </button>
        </form>
    @elseif ($tindakan->banding_isi)
        <div class="space-y-2 rounded-2xl border border-neutral-200 bg-white p-5">
            <p class="text-xs font-semibold text-neutral-500">Pembelaanmu</p>
            <p class="whitespace-pre-line text-sm text-neutral-800">{{ $tindakan->banding_isi }}</p>
            @if ($tindakan->catatan_admin)
                <p class="pt-2 text-xs text-neutral-600">Catatan admin: {{ $tindakan->catatan_admin }}</p>
            @endif
        </div>
    @endif
</div>
@endsection