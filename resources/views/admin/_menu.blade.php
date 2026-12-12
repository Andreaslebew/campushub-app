@php
    $menuAdmin = [
        ['url' => route('admin.dashboard'), 'label' => __('app.ringkasan'), 'aktif' => request()->routeIs('admin.dashboard'), 'jumlah' => 0],
        ['url' => route('admin.laporan'), 'label' => __('app.laporan'), 'aktif' => request()->routeIs('admin.laporan*'), 'jumlah' => $jumlahLaporanMenunggu ?? 0],
        ['url' => route('admin.postingan'), 'label' => __('app.postingan'), 'aktif' => request()->routeIs('admin.postingan*'), 'jumlah' => 0],
        ['url' => route('admin.pengguna'), 'label' => __('app.pengguna'), 'aktif' => request()->routeIs('admin.pengguna*'), 'jumlah' => 0],
        ['url' => route('admin.wilayah'), 'label' => __('app.kota_kampus'), 'aktif' => request()->routeIs('admin.wilayah*'), 'jumlah' => 0],
        ['url' => route('admin.statistik'), 'label' => __('app.statistik'), 'aktif' => request()->routeIs('admin.statistik'), 'jumlah' => 0],
        ['url' => route('admin.banding'), 'label' => __('app.banding'), 'aktif' => request()->routeIs('admin.banding*'), 'jumlah' => $jumlahBandingMenunggu ?? 0],
    ];
@endphp

<nav id="menu-panel-admin" data-simpan-posisi="menu-panel-admin" class="flex gap-2 overflow-x-auto">
    @foreach ($menuAdmin as $item)
        <a href="{{ $item['url'] }}"
            class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-3.5 py-1.5 text-sm font-medium transition
            {{ $item['aktif'] ? 'bg-neutral-900 text-white' : 'border border-neutral-300 text-neutral-700 hover:border-neutral-900' }}">
            {{ $item['label'] }}
            @if ($item['jumlah'] > 0)
                <span class="rounded-full px-1.5 text-[11px] font-bold leading-5
                    {{ $item['aktif'] ? 'bg-white text-neutral-900' : 'bg-rose-600 text-white' }}">{{ $item['jumlah'] }}</span>
            @endif
        </a>
    @endforeach
</nav>