@forelse ($feed as $item)
    @if ($item['tipe'] === 'event')
        @include('komponen.kartu-event', ['event' => $item['data']])
    @else
        @include('komponen.kartu-post', ['post' => $item['data']])
    @endif
@empty
    <div class="rounded-2xl border border-dashed border-neutral-300 bg-white p-8 text-center text-sm text-neutral-500">
        {{ request()->filled('media') ? __('app.tidak_ada_postingan_media') : 'Belum ada postingan saat ini.' }}
    </div>
@endforelse