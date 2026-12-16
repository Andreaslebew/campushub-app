@extends('layouts.app')

@section('content')
<div class="space-y-5">
    <h1 class="text-xl font-bold text-neutral-900">{{ __('app.panel_admin') }}</h1>
    @include('admin._menu')

    <form method="GET" action="{{ route('admin.pengguna') }}" class="flex gap-2">
        <input type="search" name="q" value="{{ $q }}" placeholder="{{ __('app.cari_nama_email_nim') }}"
            class="min-w-0 flex-1 rounded-xl border-neutral-300 text-sm placeholder:text-neutral-400 focus:border-neutral-900 focus:ring-0">
        <div class="w-40">
            <x-combo-box id="filter-status" name="status" :opsi="['dihapus', 'suspend']"
                :labels="['dihapus' => __('app.dihapus'), 'suspend' => __('app.disuspend')]"
                :nilai="$status ?? ''" :hanya-pilih="true" :kosongkan="__('app.semua')" />
        </div>
        <script>
            // Kirim ulang form saat status dipilih, seperti perilaku dropdown sebelumnya
            window.addEventListener('combo-berubah', function (e) {
                if (e.detail.id !== 'filter-status') {
                    return;
                }
                var form = document.getElementById('filter-status').closest('form');
                setTimeout(function () { form.submit(); }, 0);
            });
        </script>
    </form>

    <p class="text-xs text-neutral-500">{{ __('app.diurutkan_pelaporan') }}</p>

    <div class="space-y-3">
        @forelse ($pengguna as $item)
            <a href="{{ route('admin.pengguna.show', $item->id) }}"
                class="flex items-center justify-between gap-3 rounded-2xl border border-neutral-200 bg-white p-4 transition hover:border-neutral-400">
                <div class="min-w-0">
                    <p class="truncate text-sm font-bold text-neutral-900">{{ $item->name }}</p>
                    <p class="truncate text-xs text-neutral-500">{{ $item->kampus ?? '-' }} · {{ $item->kota ?? '-' }}</p>
                    <p class="mt-1 text-xs text-neutral-500">{{ __('app.laporan_ditindak', ['jumlah' => $item->laporan_total, 'ditindak' => $item->laporan_ditindak]) }}</p>
                </div>

                @if ($item->status_akun === 'suspend')
                    <span class="shrink-0 rounded-full bg-rose-100 px-2.5 py-0.5 text-[11px] font-semibold text-rose-600">{{ __('app.disuspend') }}</span>
                @elseif ($item->status_akun === 'dihapus')
                    <span class="shrink-0 rounded-full bg-neutral-200 px-2.5 py-0.5 text-[11px] font-semibold text-neutral-700">{{ __('app.dihapus') }}</span>
                @endif            
            </a>
        @empty
            <div class="rounded-2xl border border-dashed border-neutral-300 bg-white p-6 text-center text-sm text-neutral-500">
                {{ __('app.pengguna_tidak_ditemukan') }}
            </div>
        @endforelse
    </div>

    {{ $pengguna->links() }}
</div>
@endsection