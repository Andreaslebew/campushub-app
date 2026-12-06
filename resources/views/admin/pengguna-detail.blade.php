@extends('layouts.app')

@section('content')
<div class="space-y-5">
    <h1 class="text-xl font-bold text-neutral-900">Panel Admin</h1>
    @include('admin._menu')

    @if ($errors->any())
        <div class="rounded-xl bg-rose-50 px-4 py-3 text-sm text-rose-700">
            @foreach ($errors->all() as $galat)
                <p>{{ $galat }}</p>
            @endforeach
        </div>
    @endif

    <a href="{{ route('admin.pengguna') }}" class="inline-block text-sm text-neutral-600 hover:underline">&larr; Semua pengguna</a>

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
                {{ $pengguna->status_akun === 'dihapus' ? 'Akun dihapus' : 'Akun disuspend' }}
            </p>
            @if ($tindakanAktif?->hapus_pada)
                <p class="text-sm text-rose-700">Akan dihapus otomatis pada {{ $tindakanAktif->waktuHapus() }}.</p>
            @endif
            <p class="text-sm text-rose-700">Alasan: {{ $pengguna->alasan_tindakan }}</p>
            <form method="POST" action="{{ route('admin.pengguna.aktifkan', $pengguna->id) }}">
                @csrf
                <button type="submit" class="rounded-full bg-neutral-900 px-5 py-2 text-sm font-semibold text-white hover:bg-neutral-700">
                    Aktifkan kembali
                </button>
            </form>
        </div>
    @else
        <form method="POST" action="{{ route('admin.pengguna.tindak', $pengguna->id) }}"
            onsubmit="return confirm('Jalankan tindakan sekarang? Pengguna akan langsung diberi tahu.')"
            class="space-y-3 rounded-2xl border border-neutral-200 bg-white p-5">
            @csrf
            <h3 class="text-sm font-bold text-neutral-900">Tindakan</h3>
            <p class="text-xs text-neutral-500">
                Suspend berlaku seketika dan pengguna bisa membanding. Pilih "suspend lalu hapus" untuk menjadwalkan penghapusan.
                Banding hanya bisa diajukan sebelum jadwal penghapusan.
            </p>

            <div>
                <label for="tindakan" class="block text-xs font-medium text-neutral-700">Tindakan</label>
                <select id="tindakan" name="tindakan"
                    class="mt-1 block w-full rounded-xl border-neutral-300 text-sm focus:border-neutral-900 focus:ring-0">
                    <option value="suspend" @selected(old('tindakan') === 'suspend')>Suspend saja</option>
                    <option value="suspend_hapus" @selected(old('tindakan') === 'suspend_hapus')>Suspend lalu hapus (dijadwalkan)</option>
                </select>
            </div>

            <div>
                <label for="tenggang_hari" class="block text-xs font-medium text-neutral-700">Dihapus setelah (hari), jika memilih hapus</label>
                <input id="tenggang_hari" name="tenggang_hari" type="number" min="1" max="30" value="{{ old('tenggang_hari', 3) }}"
                    class="mt-1 block w-full rounded-xl border-neutral-300 text-sm focus:border-neutral-900 focus:ring-0">
            </div>

            <div>
                <label for="alasan" class="block text-xs font-medium text-neutral-700">Alasan (dilihat pengguna)</label>
                <textarea id="alasan" name="alasan" rows="3" maxlength="500" required
                    class="mt-1 block w-full rounded-xl border-neutral-300 text-sm focus:border-neutral-900 focus:ring-0">{{ old('alasan') }}</textarea>
            </div>

            <button type="submit" class="rounded-full bg-rose-600 px-5 py-2 text-sm font-semibold text-white hover:bg-rose-700">
                Jalankan sekarang
            </button>
        </form>
    @endif
    
    <section class="space-y-3">
        <h2 class="text-sm font-bold text-neutral-900">Riwayat tindakan</h2>

        @forelse ($riwayatTindakan as $tindakan)
            <div class="rounded-2xl border border-neutral-200 bg-white p-4">
                <div class="flex items-center justify-between gap-2 text-xs text-neutral-500">
                    <span>{{ $tindakan->labelJenis() }} · {{ $tindakan->created_at->diffForHumans() }}</span>
                    <span class="rounded-full bg-neutral-100 px-2 py-0.5 font-semibold">{{ $tindakan->labelBanding() }}</span>
                </div>
                <p class="mt-2 text-sm text-neutral-800">Alasan: {{ $tindakan->alasan }}</p>
                @if ($tindakan->post)
                    <p class="mt-1 text-xs text-neutral-500">Postingan: {{ \Illuminate\Support\Str::limit($tindakan->post->konten, 120) }}</p>
                @endif
            </div>
        @empty
            <div class="rounded-2xl border border-dashed border-neutral-300 bg-white p-6 text-center text-sm text-neutral-500">
                Belum ada tindakan.
            </div>
        @endforelse
    </section>

    <section class="space-y-3">
        <h2 class="text-sm font-bold text-neutral-900">Laporan terbaru terhadap postingannya</h2>

        @forelse ($laporan as $item)
            <div class="rounded-2xl border border-neutral-200 bg-white p-4">
                <div class="flex items-center justify-between gap-2 text-xs text-neutral-500">
                    <span>Alasan: <b class="text-rose-600">{{ $item->alasan }}</b> · {{ $item->created_at->diffForHumans() }}</span>
                    <span class="rounded-full bg-neutral-100 px-2 py-0.5 font-semibold capitalize">{{ $item->status }}</span>
                </div>
                <p class="mt-2 text-sm text-neutral-800">{{ \Illuminate\Support\Str::limit($item->post->konten, 120) }}</p>
            </div>
        @empty
            <div class="rounded-2xl border border-dashed border-neutral-300 bg-white p-6 text-center text-sm text-neutral-500">
                Belum ada laporan.
            </div>
        @endforelse
    </section>
</div>
@endsection