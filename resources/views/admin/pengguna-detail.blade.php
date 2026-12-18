@extends('layouts.app')

@section('content')
<div class="space-y-5">
    <h1 class="text-xl font-bold text-neutral-900">{{ __('app.panel_admin') }}</h1>
    @include('admin._menu')

    @if ($errors->any())
        <div class="rounded-xl bg-rose-50 px-4 py-3 text-sm text-rose-700">
            @foreach ($errors->all() as $galat)
                <p>{{ $galat }}</p>
            @endforeach
        </div>
    @endif

    <a href="{{ route('admin.pengguna') }}" class="inline-block text-sm text-neutral-600 hover:underline">&larr; {{ __('app.semua_pengguna') }}</a>

    <div class="rounded-2xl border border-neutral-200 bg-white p-5">
        <h2 class="text-lg font-bold text-neutral-900">{{ $pengguna->name }}</h2>
        <p class="text-sm text-neutral-500">{{ $pengguna->email }}</p>
        <p class="mt-1 text-xs text-neutral-500">{{ $pengguna->nim ?? '-' }} · {{ $pengguna->prodi ?? '-' }}</p>
        <p class="text-xs text-neutral-500">{{ $pengguna->kampus ?? '-' }} · {{ $pengguna->kota ?? '-' }}</p>
        <p class="mt-3 text-sm text-neutral-600">
            <span class="font-semibold text-neutral-900">{{ $pengguna->laporan_total }}</span> laporan diterima ·
            <span class="font-semibold text-rose-600">{{ $pengguna->laporan_ditindak }}</span> ditindak
        </p>
    </div>

    @php $tindakanAktif = $pengguna->tindakanSuspendAktif(); @endphp

    @if ($pengguna->tidakAktif())
        <div class="space-y-3 rounded-2xl border border-rose-200 bg-rose-50 p-5">
            <p class="text-sm font-bold text-rose-700">
                {{ $pengguna->status_akun === 'dihapus' ? __('app.akun_dihapus') : __('app.akun_disuspend') }}
            </p>
            @if ($tindakanAktif?->hapus_pada)
                <p class="text-sm text-rose-700">{{ __('app.akan_dihapus_otomatis', ['waktu' => $tindakanAktif->waktuHapus()]) }}</p>
            @endif
            <p class="text-sm text-rose-700">{{ __('app.alasan_titik', ['alasan' => $pengguna->alasan_tindakan]) }}</p>
            <form method="POST" action="{{ route('admin.pengguna.aktifkan', $pengguna->id) }}">
                @csrf
                <button type="submit" class="rounded-full bg-neutral-900 px-5 py-2 text-sm font-semibold text-white hover:bg-neutral-700">
                    {{ __('app.aktifkan_kembali') }}
                </button>
            </form>
        </div>
    @else
        <form method="POST" action="{{ route('admin.pengguna.tindak', $pengguna->id) }}"
            onsubmit="return confirm('{{ __('app.jalankan_tindakan_konfirmasi') }}')"
            class="space-y-3 rounded-2xl border border-neutral-200 bg-white p-5">
            @csrf
            <h3 class="text-sm font-bold text-neutral-900">{{ __('app.tindakan') }}</h3>
            <p class="text-xs text-neutral-500">
                {{ __('app.penjelasan_tindakan_2') }}
                {{ __('app.banding_hanya_sebelum_hapus') }}
            </p>

            <div>
                <label for="tindakan" class="block text-xs font-medium text-neutral-700">{{ __('app.tindakan') }}</label>
                <x-combo-box id="tindakan" name="tindakan" :opsi="['suspend', 'suspend_hapus']"
                    :labels="['suspend' => __('app.suspend_saja'), 'suspend_hapus' => __('app.suspend_lalu_hapus')]"
                    :nilai="old('tindakan', 'suspend')" :hanya-pilih="true" />
            </div>

            <div>
                <label for="tenggang_hari" class="block text-xs font-medium text-neutral-700">{{ __('app.dihapus_setelah_hari') }}</label>
                <input id="tenggang_hari" name="tenggang_hari" type="number" min="1" max="30" value="{{ old('tenggang_hari', 3) }}"
                    class="mt-1 block w-full rounded-xl border-neutral-300 text-sm focus:border-neutral-900 focus:ring-0">
            </div>

            <div>
                <label for="alasan" class="block text-xs font-medium text-neutral-700">{{ __('app.alasan_dilihat_pengguna') }}</label>
                <textarea id="alasan" name="alasan" rows="3" maxlength="500" required
                    class="mt-1 block w-full rounded-xl border-neutral-300 text-sm focus:border-neutral-900 focus:ring-0">{{ old('alasan') }}</textarea>
            </div>

            <button type="submit" class="rounded-full bg-rose-600 px-5 py-2 text-sm font-semibold text-white hover:bg-rose-700">
                {{ __('app.jalankan_sekarang') }}
            </button>
        </form>
    @endif
    
    <section class="space-y-3">
        <h2 class="text-sm font-bold text-neutral-900">{{ __('app.riwayat_tindakan') }}</h2>

        @forelse ($riwayatTindakan as $tindakan)
            <div class="rounded-2xl border border-neutral-200 bg-white p-4">
                <div class="flex items-center justify-between gap-2 text-xs text-neutral-500">
                    <span>{{ $tindakan->labelJenis() }} · {{ $tindakan->created_at->diffForHumans() }}</span>
                    <span class="rounded-full bg-neutral-100 px-2 py-0.5 font-semibold">{{ $tindakan->labelBanding() }}</span>
                </div>
                <p class="mt-2 text-sm text-neutral-800">{{ __('app.alasan_titik', ['alasan' => $tindakan->alasan]) }}</p>
                @if ($tindakan->post)
                    <p class="mt-1 text-xs text-neutral-500">{{ __('app.postingan_isi', ['isi' => \Illuminate\Support\Str::limit($tindakan->post->konten, 120)]) }}</p>
                @endif
            </div>
        @empty
            <div class="rounded-2xl border border-dashed border-neutral-300 bg-white p-6 text-center text-sm text-neutral-500">
                {{ __('app.belum_ada_tindakan') }}
            </div>
        @endforelse
    </section>

    <section class="space-y-3">
        <h2 class="text-sm font-bold text-neutral-900">{{ __('app.laporan_terbaru_postingannya') }}</h2>

        @forelse ($laporan as $item)
            <div class="rounded-2xl border border-neutral-200 bg-white p-4">
                <div class="flex items-center justify-between gap-2 text-xs text-neutral-500">
                    <span>{{ __('app.alasan') }}: <b class="text-rose-600">{{ $item->alasan }}</b> · {{ $item->created_at->diffForHumans() }}</span>
                    <span class="rounded-full bg-neutral-100 px-2 py-0.5 font-semibold capitalize">{{ $item->status }}</span>
                </div>
                <p class="mt-2 text-sm text-neutral-800">{{ \Illuminate\Support\Str::limit($item->post->konten, 120) }}</p>
            </div>
        @empty
            <div class="rounded-2xl border border-dashed border-neutral-300 bg-white p-6 text-center text-sm text-neutral-500">
                {{ __('app.belum_ada_laporan') }}
            </div>
        @endforelse
    </section>

    <section class="space-y-3">
        <h2 class="text-sm font-bold text-neutral-900">{{ __('app.laporan_akun_terbaru') }}</h2>

        @forelse ($laporanAkun as $item)
            <div class="rounded-2xl border border-neutral-200 bg-white p-4">
                <div class="flex items-center justify-between gap-2 text-xs text-neutral-500">
                    <span>{{ __('app.alasan') }}: <b class="text-rose-600">{{ \App\Support\Terjemahan::alasanLaporan($item->alasan) }}</b> · {{ __('app.oleh') }} {{ $item->pelapor->name ?? __('app.pengguna_terhapus') }} · {{ $item->created_at->diffForHumans() }}</span>
                    <span class="rounded-full bg-neutral-100 px-2 py-0.5 font-semibold capitalize">{{ $item->status }}</span>
                </div>
                @if ($item->keterangan)
                    <p class="mt-2 text-sm italic text-neutral-600">"{{ $item->keterangan }}"</p>
                @endif
            </div>
        @empty
            <div class="rounded-2xl border border-dashed border-neutral-300 bg-white p-6 text-center text-sm text-neutral-500">
                {{ __('app.belum_ada_laporan_akun') }}
            </div>
        @endforelse
    </section>
</div>
@endsection
