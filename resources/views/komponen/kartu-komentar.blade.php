@php
    $idKomentar = $komentar['id'] ?? 0;
    $idBalas = $komentar['id'] ?? ($komentar['uid'] ?? 0);
    $aksiBalas = $aksiBalas ?? (isset($postId) && $postId ? route('post.komentar', $postId) : null);
    $batasIsi = $batasIsi ?? 1000;
    $kedalaman = $kedalaman ?? 0;
    $balasan = $komentar['balasan'] ?? [];
    $jumlahBalasan = count($balasan);
    $bukaEdit = $idKomentar && $errors->getBag('edit_'.$idKomentar)->any();
    $adminLogin = auth()->check() && auth()->user()->isAdmin() && $idKomentar > 0;
    $jawabanTerbantu = $idKomentar > 0 && (int) ($jawabanTerbaikId ?? 0) === (int) $idKomentar;
    $bisaTandaiJawaban = ($bisaTandai ?? false) && $idKomentar > 0 && ! empty($postId);
@endphp

<div class="space-y-3">
<div id="komentar-{{ $idBalas }}" class="scroll-mt-24 rounded-2xl border p-4 {{ $jawabanTerbantu ? 'border-emerald-300 bg-emerald-50/60' : 'border-neutral-200 bg-white' }}">
    <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
        <div class="flex flex-wrap items-center gap-2">
            <span class="font-bold text-neutral-900">{{ $komentar['penulis'] }}</span>
            <span class="text-neutral-500">· {{ $komentar['waktu'] }}{{ !empty($komentar['diedit']) ? ' · '.__('app.diedit') : '' }}</span>
            @if ($jawabanTerbantu)
                <span class="rounded-full bg-emerald-600 px-2.5 py-0.5 text-xs font-semibold text-white">✓ {{ __('app.tj_jawaban_terbantu') }}</span>
            @endif
        </div>

        <div class="flex items-center gap-3 text-xs font-semibold">
            @if ($bisaTandaiJawaban)
                <form method="POST" action="{{ route('post.jawaban', [$postId, $idKomentar]) }}">
                    @csrf
                    @if (request('from'))
                        <input type="hidden" name="from" value="{{ request('from') }}">
                    @endif
                    <button type="submit" class="{{ $jawabanTerbantu ? 'text-neutral-500 hover:text-neutral-900' : 'text-emerald-700 hover:text-emerald-900' }}">
                        {{ $jawabanTerbantu ? __('app.tj_lepas_tanda') : __('app.tj_tandai') }}
                    </button>
                </form>
            @endif

            @if (!empty($komentar['milik_saya']))
                <button type="button" data-toggle="form-edit-{{ $idKomentar }}" title="{{ __('app.edit') }}" aria-label="{{ __('app.edit') }}"
                    class="ikon-aksi ikon-aksi-tombol">
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
                </button>

                <form method="POST" action="{{ route('post.komentar.destroy', [$postId, $idKomentar]) }}"
                    onsubmit="return confirm('{{ __('app.hapus_komentar_konfirmasi') }}')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" title="{{ __('app.hapus') }}" aria-label="{{ __('app.hapus') }}"
                        class="ikon-aksi ikon-aksi-tombol">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                </svg>
                    </button>
                </form>
            @endif

            @if ($adminLogin)
                <button type="button" data-toggle="form-admin-{{ $idKomentar }}" title="{{ __('app.hapus_admin') }}" aria-label="{{ __('app.hapus_admin') }}"
                    class="ikon-aksi ikon-aksi-tombol">
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                </svg>
                </button>
            @endif
        </div>
    </div>

    @if (!empty($komentar['milik_saya']))
        <form id="form-edit-{{ $idKomentar }}" method="POST"
            action="{{ route('post.komentar.update', [$postId, $idKomentar]) }}"
            class="mt-2 space-y-2 {{ $bukaEdit ? '' : 'hidden' }}">
            @csrf
            @method('PATCH')

            <textarea name="isi" rows="3" maxlength="1000" required
                class="w-full rounded-xl border-neutral-300 text-sm focus:border-neutral-900 focus:ring-0">{{ $bukaEdit ? old('isi') : $komentar['isi'] }}</textarea>

            @error('isi', 'edit_'.$idKomentar)
                <p class="text-xs text-rose-600">{{ $message }}</p>
            @enderror

            <div class="flex gap-2">
                <button type="submit"
                    class="rounded-full bg-neutral-900 px-4 py-1.5 text-xs font-semibold text-white hover:bg-neutral-700">
                    {{ __('app.simpan') }}
                </button>
                <button type="button" data-toggle="form-edit-{{ $idKomentar }}"
                    class="rounded-full border border-neutral-300 px-4 py-1.5 text-xs font-semibold text-neutral-700 hover:border-neutral-900">
                    {{ __('app.batal') }}
                </button>
            </div>
        </form>
    @endif

    @if ($adminLogin)
        <form id="form-admin-{{ $idKomentar }}" method="POST"
            action="{{ route('admin.komentar.destroy', $idKomentar) }}"
            onsubmit="return confirm('{{ __('app.hapus_balasan_admin_konfirmasi') }}')"
            class="mt-2 hidden space-y-2 rounded-xl bg-rose-50 p-3">
            @csrf
            @method('DELETE')
            <input type="text" name="alasan" required maxlength="500" placeholder="{{ __('app.alasan_penghapusan') }}"
                class="w-full rounded-xl border-rose-200 text-xs placeholder:text-neutral-400 focus:border-rose-500 focus:ring-0">
            <button type="submit"
                class="rounded-full bg-rose-600 px-4 py-1.5 text-xs font-semibold text-white hover:bg-rose-700">
                {{ __('app.hapus_balasan') }}
            </button>
        </form>
    @endif

    @if (!empty($komentar['isi']))
        <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-neutral-800">{{ $komentar['isi'] }}</p>
    @endif

    {{-- Lampiran Foto --}}
    @if (!empty($komentar['foto']))
        <div class="mt-2.5 overflow-hidden rounded-xl border border-neutral-200 bg-neutral-100">
            <img src="{{ asset($komentar['foto']) }}" alt="{{ __('app.foto_komentar') }}" class="max-h-72 w-full object-cover">
        </div>
    @endif

    {{-- Lampiran Video --}}
    @if (!empty($komentar['video']))
        <div class="mt-2.5 overflow-hidden rounded-xl border border-neutral-200 bg-black">
            <video src="{{ asset($komentar['video']) }}" controls class="max-h-72 w-full"></video>
        </div>
    @endif

    {{-- Lampiran Lokasi Google Maps --}}
    @if (!empty($komentar['lokasi']))
        <div class="mt-2.5">
            <a href="{{ $komentar['lokasi'] }}" target="_blank" rel="noopener noreferrer"
                class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-800 transition hover:bg-emerald-100">
                <svg class="h-3.5 w-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-5.5-7-11a7 7 0 1114 0c0 5.5-7 11-7 11z" />
                    <circle cx="12" cy="10" r="2.5" />
                </svg>
                <span class="truncate max-w-[220px]">{{ $komentar['lokasi_nama'] ?? __('app.lihat_lokasi_maps') }}</span>
                <svg class="h-3 w-3 opacity-60 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
            </a>
        </div>
    @endif

    @if ($aksiBalas && auth()->check())
        <div class="mt-3">
            <button type="button" data-toggle="form-balas-{{ $idBalas }}"
                class="text-xs font-semibold text-neutral-500 hover:text-neutral-900">{{ __('app.balas') }}</button>
        </div>

        <form id="form-balas-{{ $idBalas }}" method="POST" action="{{ $aksiBalas }}" class="mt-2 hidden space-y-2">
            @csrf
            <input type="hidden" name="balas_ke" value="{{ $idBalas }}">
            <textarea name="isi" rows="2" maxlength="{{ $batasIsi }}" required
                placeholder="{{ __('app.balas_ke', ['nama' => $komentar['penulis']]) }}"
                class="w-full rounded-xl border-neutral-300 text-sm placeholder:text-neutral-400 focus:border-neutral-900 focus:ring-0"></textarea>
            <div class="flex gap-2">
                <button type="submit"
                    class="rounded-full bg-neutral-900 px-4 py-1.5 text-xs font-semibold text-white hover:bg-neutral-700">
                    {{ __('app.kirim') }}
                </button>
                <button type="button" data-toggle="form-balas-{{ $idBalas }}"
                    class="rounded-full border border-neutral-300 px-4 py-1.5 text-xs font-semibold text-neutral-700 hover:border-neutral-900">
                    {{ __('app.batal') }}
                </button>
            </div>
        </form>
    @endif
</div>

@php
    $tampakLangsung = ($kedalaman === 0 && $jumlahBalasan > 0) ? [$balasan[0]] : [];
    $disembunyikan = $kedalaman === 0 ? array_slice($balasan, 1) : $balasan;
    $jumlahDisembunyikan = count($disembunyikan);
    $teksBuka = $kedalaman === 0
        ? __('app.lihat_balasan_lainnya', ['jumlah' => $jumlahDisembunyikan])
        : __('app.lihat_balasan', ['jumlah' => $jumlahDisembunyikan]);
@endphp

@foreach ($tampakLangsung as $anak)
    <div class="ml-3 mt-3 border-l-2 border-neutral-200 pl-3 sm:ml-6 sm:pl-4">
        @include('komponen.kartu-komentar', ['komentar' => $anak, 'postId' => $postId ?? null, 'aksiBalas' => $aksiBalas, 'batasIsi' => $batasIsi, 'kedalaman' => $kedalaman + 1])
    </div>
@endforeach

@if ($jumlahDisembunyikan > 0)
    <div class="ml-3 mt-3 sm:ml-6">
        <button type="button" data-toggle="balasan-{{ $idBalas }}" data-teks-buka="{{ $teksBuka }}" data-teks-tutup="{{ __('app.sembunyikan_balasan') }}"
            class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">{{ $teksBuka }}</button>

        <div id="balasan-{{ $idBalas }}" class="hidden mt-3 space-y-3 border-l-2 border-neutral-200 pl-3 sm:pl-4">
            @foreach ($disembunyikan as $anak)
                @include('komponen.kartu-komentar', ['komentar' => $anak, 'postId' => $postId ?? null, 'aksiBalas' => $aksiBalas, 'batasIsi' => $batasIsi, 'kedalaman' => $kedalaman + 1])
            @endforeach
        </div>
    </div>
@endif
</div>

@once
    <script>
        document.addEventListener('click', function (e) {
            var tombol = e.target.closest('[data-toggle]');
            if (!tombol) return;

            var target = document.getElementById(tombol.dataset.toggle);
            if (!target) return;

            target.classList.toggle('hidden');
            var terbuka = !target.classList.contains('hidden');

            if (tombol.dataset.teksBuka) {
                tombol.textContent = terbuka ? tombol.dataset.teksTutup : tombol.dataset.teksBuka;
            }

            if (terbuka && target.tagName === 'FORM') {
                var kotak = target.querySelector('textarea');
                if (kotak) kotak.focus();
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            var id = window.location.hash.slice(1);
            var komentar = id ? document.getElementById(id) : null;
            if (!komentar) return;

            var induk = komentar.parentElement;
            while (induk) {
                if (induk.id && induk.id.indexOf('balasan-') === 0 && induk.classList.contains('hidden')) {
                    induk.classList.remove('hidden');
                    var pemicu = document.querySelector('[data-toggle="' + induk.id + '"]');
                    if (pemicu && pemicu.dataset.teksTutup) pemicu.textContent = pemicu.dataset.teksTutup;
                }
                induk = induk.parentElement;
            }

            komentar.scrollIntoView({ block: 'center' });
        });
    </script>
@endonce