@if (! empty($foto))
    <img src="{{ asset($foto) }}" alt="" class="avatar-foto {{ $kelas ?? '' }}">
@else
    <div class="avatar-inisial {{ $kelas ?? '' }}" aria-hidden="true">{{ $inisial }}</div>
@endif
