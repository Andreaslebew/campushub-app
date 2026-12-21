@props([
    'nama',
    'foto' => null,
    'inisial' => 'U',
    'baris' => [],
    'statistik' => [],
])

<div {{ $attributes->class(['kk-kartu overflow-hidden']) }}>
    <div class="kk-sampul"></div>

    <div class="px-5 pb-5 sm:px-6 sm:pb-6">
        <div class="kk-profil-baris -mt-12 flex items-end justify-between gap-3">
            <div class="kk-avatar-cincin">
                @include('komponen.avatar', ['foto' => $foto, 'inisial' => $inisial, 'kelas' => 'avatar-besar'])
            </div>

        </div>

        <h1 class="kk-teks mt-3 truncate text-xl font-extrabold tracking-tight">{{ $nama }}</h1>

        @foreach ($baris as $teks)
            @if (filled($teks))
                <p class="kk-teks-redup truncate text-sm">{{ $teks }}</p>
            @endif
        @endforeach

        @if (! $slot->isEmpty())
            <div class="mt-4 flex flex-wrap items-center gap-2">
                {{ $slot }}
            </div>
        @endif

        <div class="mt-5 grid grid-cols-4 gap-2">
            @foreach ($statistik as $item)
                <div class="kk-stat">
                    <span class="kk-teks block text-lg font-extrabold leading-tight">{{ $item['nilai'] }}</span>
                    <span class="kk-teks-redup mt-0.5 block truncate text-[11px] font-semibold">{{ $item['label'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
