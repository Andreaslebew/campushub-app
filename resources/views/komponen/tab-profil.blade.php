{{-- Tab bergaya segmen. data-geser-tab dan data-indikator-tab dipakai script geser tab di layouts/app. --}}
<div class="kk-tabs" data-geser-tab style="grid-template-columns: repeat({{ count($tabs) }}, minmax(0, 1fr));">
    @foreach ($tabs as $item)
        <a href="{{ $item['url'] }}" aria-current="{{ $item['aktif'] ? 'page' : 'false' }}" class="kk-tab">
            {{ $item['label'] }}
            @if ($item['aktif'])
                <span data-indikator-tab class="kk-tab-indikator"></span>
            @endif
        </a>
    @endforeach
</div>
