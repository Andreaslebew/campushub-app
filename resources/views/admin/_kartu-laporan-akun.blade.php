<article class="space-y-3 rounded-2xl border border-neutral-200 bg-white p-4">
    <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-neutral-500">
        <span>
            {{ __('app.alasan') }}: <b class="text-rose-600">{{ \App\Support\Terjemahan::alasanLaporan($laporan->alasan) }}</b>
            · {{ __('app.oleh') }} {{ $laporan->pelapor->name ?? __('app.pengguna_terhapus') }}
            · {{ $laporan->created_at->diffForHumans() }}
        </span>
        <span class="rounded-full bg-neutral-100 px-2 py-0.5 font-semibold capitalize">{{ $laporan->status }}</span>
    </div>

    @if ($laporan->keterangan)
        <p class="text-sm italic text-neutral-600">"{{ $laporan->keterangan }}"</p>
    @endif

    <div class="rounded-xl bg-neutral-50 p-3">
        <p class="text-xs text-neutral-500">{{ __('app.akun_dilaporkan') }}</p>
        <p class="text-sm font-semibold text-neutral-900">{{ $laporan->terlapor->name ?? __('app.pengguna_terhapus') }}</p>
        @if ($laporan->terlapor)
            <p class="text-xs text-neutral-500">{{ $laporan->terlapor->kampus ?? '-' }} · {{ $laporan->terlapor->kota ?? '-' }}</p>
            <a href="{{ route('pengguna.show', $laporan->terlapor_id) }}" class="mt-2 inline-block text-xs text-neutral-600 hover:underline">
                {{ __('app.akun_buka_profil') }} →
            </a>
        @endif
    </div>

    <div class="flex flex-wrap items-center gap-2 pt-1">
        @foreach (['diabaikan' => __('app.abaikan'), 'ditindak' => __('app.tandai_ditindak'), 'menunggu' => __('app.tinjau_ulang')] as $nilai => $teks)
            @if ($laporan->status !== $nilai)
                <form method="POST" action="{{ route('admin.laporan-akun.update', $laporan->id) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ $nilai }}">
                    <button type="submit"
                        class="rounded-full border border-neutral-300 px-3 py-1 text-xs font-semibold text-neutral-700 hover:border-neutral-900">
                        {{ $teks }}
                    </button>
                </form>
            @endif
        @endforeach

        @if ($laporan->terlapor)
            <a href="{{ route('admin.pengguna.show', $laporan->terlapor_id) }}"
                class="ml-auto rounded-full bg-neutral-900 px-3 py-1 text-xs font-semibold text-white hover:bg-neutral-700">
                {{ __('app.kelola_pengguna') }}
            </a>
        @endif
    </div>
</article>
