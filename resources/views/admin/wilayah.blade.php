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

    {{-- Tambah kota --}}
    <form method="POST" action="{{ route('admin.wilayah.kota.store') }}"
        class="flex gap-2 rounded-2xl border border-neutral-200 bg-white p-4">
        @csrf
        <input type="text" name="nama" required maxlength="100" placeholder="{{ __('app.nama_kota_baru') }}"
            class="min-w-0 flex-1 rounded-xl border-neutral-300 text-sm placeholder:text-neutral-400 focus:border-neutral-900 focus:ring-0">
        <button type="submit" class="shrink-0 rounded-full bg-neutral-900 px-4 py-2 text-sm font-semibold text-white hover:bg-neutral-700">
            {{ __('app.tambah_kota') }}
        </button>
    </form>

    @forelse ($daftarKota as $kota)
        <section class="overflow-hidden rounded-2xl border border-neutral-200 bg-white">
            {{-- Kota --}}
            <div class="flex items-center gap-2 bg-neutral-50 px-4 py-3">
                <form method="POST" action="{{ route('admin.wilayah.kota.update', $kota->id) }}" class="flex min-w-0 flex-1 items-center gap-2">
                    @csrf
                    @method('PATCH')
                    <input type="text" name="nama" value="{{ $kota->nama }}" required maxlength="100"
                        class="min-w-0 flex-1 rounded-xl border-neutral-300 py-1.5 text-sm font-bold focus:border-neutral-900 focus:ring-0">
                    <button type="submit" class="shrink-0 rounded-full border border-neutral-300 px-3 py-1 text-xs font-semibold text-neutral-700 hover:border-neutral-900">
                        {{ __('app.simpan') }}
                    </button>
                </form>
                <span class="shrink-0 text-xs text-neutral-500">{{ __('app.pengguna_count', ['jumlah' => $perKota[$kota->nama] ?? 0]) }}</span>
                <form method="POST" action="{{ route('admin.wilayah.kota.destroy', $kota->id) }}"
                    onsubmit="return confirm('{{ __('app.hapus_kota_konfirmasi') }}')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-full border border-rose-200 px-3 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-600 hover:text-white">
                        {{ __('app.hapus') }}
                    </button>
                </form>
            </div>

            {{-- Kampus --}}
            @foreach ($kota->kampus as $kampus)
                <div class="flex items-center gap-2 border-t border-neutral-100 px-4 py-2.5">
                    <form method="POST" action="{{ route('admin.wilayah.kampus.update', $kampus->id) }}" class="flex min-w-0 flex-1 items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="nama" value="{{ $kampus->nama }}" required maxlength="255"
                            class="min-w-0 flex-1 rounded-xl border-neutral-300 py-1.5 text-sm focus:border-neutral-900 focus:ring-0">
                        <button type="submit" class="shrink-0 rounded-full border border-neutral-300 px-3 py-1 text-xs font-semibold text-neutral-700 hover:border-neutral-900">
                            {{ __('app.simpan') }}
                        </button>
                    </form>
                    <span class="shrink-0 text-xs text-neutral-500">{{ __('app.pengguna_count', ['jumlah' => $perKampus[$kota->nama.'|'.$kampus->nama] ?? 0]) }}</span>
                    <form method="POST" action="{{ route('admin.wilayah.kampus.destroy', $kampus->id) }}"
                        onsubmit="return confirm('{{ __('app.hapus_kampus_konfirmasi') }}')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-full border border-rose-200 px-3 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-600 hover:text-white">
                            {{ __('app.hapus') }}
                        </button>
                    </form>
                </div>
            @endforeach

            {{-- Tambah kampus --}}
            <form method="POST" action="{{ route('admin.wilayah.kampus.store', $kota->id) }}"
                class="flex gap-2 border-t border-neutral-100 px-4 py-3">
                @csrf
                <input type="text" name="nama" required maxlength="255" placeholder="{{ __('app.tambah_kampus_di', ['kota' => $kota->nama]) }}"
                    class="min-w-0 flex-1 rounded-xl border-neutral-300 py-1.5 text-sm placeholder:text-neutral-400 focus:border-neutral-900 focus:ring-0">
                <button type="submit" class="shrink-0 rounded-full bg-neutral-900 px-4 py-1.5 text-xs font-semibold text-white hover:bg-neutral-700">
                    {{ __('app.tambah') }}
                </button>
            </form>
        </section>
    @empty
        <div class="rounded-2xl border border-dashed border-neutral-300 bg-white p-6 text-center text-sm text-neutral-500">
            {{ __('app.belum_ada_kota') }}
        </div>
    @endforelse
</div>
@endsection