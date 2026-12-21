@extends('layouts.app')

@section('content')
@php
    $asalKembali = request('from') ?: url()->previous();
    if (! $asalKembali || $asalKembali === url()->current()) {
        $asalKembali = url('/');
    }

    $tabPengguna = [
        ['url' => route('pengguna.show', ['id' => $pengguna->id, 'tab' => 'postingan']), 'label' => __('app.postingan'), 'aktif' => $tab === 'postingan'],
        ['url' => route('pengguna.show', ['id' => $pengguna->id, 'tab' => 'disukai']), 'label' => __('app.disukai'), 'aktif' => $tab === 'disukai'],
    ];
@endphp

<div class="space-y-5">
    @include('komponen.tombol-kembali', ['asal' => $asalKembali])

    <x-profil-kepala
        :nama="$pengguna->name"
        :foto="$pengguna->foto_profil"
        :inisial="mb_strtoupper(mb_substr($pengguna->name, 0, 1))"
        :baris="$pengguna->nilaiPengaturan('tampilkan_detail_profil') ? [$pengguna->prodi ?? '-', ($pengguna->kampus ?? '-').' · '.($pengguna->kota ?? '-')] : []"
        :statistik="[
            ['label' => ucfirst(__('app.postingan')), 'nilai' => count($postingan)],
            ['label' => ucfirst(__('app.disukai')), 'nilai' => count($postinganDisukai)],
            ['label' => ucfirst(__('app.pengikut')), 'nilai' => $jumlahPengikut],
            ['label' => ucfirst(__('app.mengikuti_label')), 'nilai' => $jumlahMengikuti],
        ]">
        @auth
            @if (! $pengguna->isAdmin())
                <form method="POST" action="{{ route('pengguna.ikuti', $pengguna->id) }}">
                    @csrf
                    <button type="submit" class="{{ $sudahDiikuti ? 'kk-tombol-garis' : 'kk-tombol-utama' }} px-4 py-2 text-sm">
                        {{ $sudahDiikuti ? __('app.berhenti_ikuti') : __('app.ikuti') }}
                    </button>
                </form>

                @php
                    $labelAlasanAkun = collect(\App\Models\LaporanAkun::ALASAN)->mapWithKeys(fn ($alasan) => [$alasan => \App\Support\Terjemahan::alasanLaporan($alasan)])->all();
                @endphp
                <details class="relative">
                    <summary title="{{ __('app.laporkan_akun') }}" aria-label="{{ __('app.laporkan_akun') }}" class="kk-ikon-bulat list-none cursor-pointer">
                        <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v1.5M3 21v-6m0 0l2.77-.693a9 9 0 016.208.682l.108.054a9 9 0 006.086.71l3.114-.732a48.524 48.524 0 01-.005-10.499l-3.11.732a9 9 0 01-6.085-.711l-.108-.054a9 9 0 00-6.208-.682L3 4.5M3 15V4.5" />
                        </svg>
                    </summary>

                    <form method="POST" action="{{ route('pengguna.lapor', $pengguna->id) }}"
                        class="kk-kartu absolute right-0 z-20 mt-2 w-64 max-w-[calc(100vw-2rem)] space-y-2 p-3 shadow-lg">
                        @csrf
                        <x-combo-box id="alasan-laporan-akun-{{ $pengguna->id }}" name="alasan" :opsi="\App\Models\LaporanAkun::ALASAN"
                            :labels="$labelAlasanAkun" :hanya-pilih="true" :kosongkan="__('app.pilih_alasan')" required class="text-xs" />
                        <textarea name="keterangan" rows="2" maxlength="500" placeholder="{{ __('app.keterangan_opsional') }}"
                            class="w-full rounded-lg border-neutral-300 text-xs placeholder:text-neutral-400 focus:border-neutral-900 focus:ring-0"></textarea>
                        <button type="submit"
                            class="w-full rounded-full bg-rose-600 py-1.5 text-xs font-semibold text-white hover:bg-rose-700">
                            {{ __('app.kirim_laporan') }}
                        </button>
                    </form>
                </details>
            @endif
        @endauth
    </x-profil-kepala>

    {{-- Lencana keahlian: jawaban terbantu yang sudah mencapai ambang per topik --}}
    @if (count($lencana) > 0)
        <section class="kk-kartu p-4 sm:p-5">
            <h2 class="kk-judul-bagian">{{ __('app.lencana_judul') }}</h2>
            <ul class="mt-3 flex flex-wrap gap-2">
                @foreach ($lencana as $item)
                    <li class="kk-pill kk-pill-lencana px-3 py-1.5 text-xs">
                        🏅 {{ __('app.lencana_ahli', ['topik' => __('app.tj_topik_'.$item['topik'])]) }}
                        <span class="font-medium opacity-80">· {{ __('app.lencana_jumlah', ['jumlah' => $item['jumlah']]) }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    @include('komponen.tab-profil', ['tabs' => $tabPengguna])

    <div data-panel-geser class="space-y-3">
        @forelse ($daftar as $post)
            @include('komponen.kartu-post', ['post' => $post])
        @empty
            <div class="rounded-3xl border border-dashed border-neutral-300 p-8 text-center text-sm kk-teks-redup">
                @if ($tab === 'disukai')
                    {{ __('app.belum_suka_postingan', ['nama' => $pengguna->name]) }}
                @else
                    {{ __('app.belum_buat_postingan', ['nama' => $pengguna->name]) }}
                @endif
            </div>
        @endforelse
    </div>
</div>
@endsection
