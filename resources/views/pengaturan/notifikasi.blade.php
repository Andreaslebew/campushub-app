@extends('layouts.app')

@section('content')
<div class="space-y-5">
    @include('pengaturan._judul', ['judul' => 'Notifikasi', 'kembali' => route('pengaturan.index')])

    <p class="text-sm text-neutral-500">
        Pilih jenis notifikasi yang ingin kamu terima. Notifikasi yang dimatikan tidak akan muncul di halaman Notifikasi.
    </p>

    <form method="POST" action="{{ route('pengaturan.notifikasi.update') }}"
        class="overflow-hidden rounded-2xl border border-neutral-200 bg-white">
        @csrf
        @method('PATCH')

        @php
            $opsi = [
                ['nama' => 'notif_suka', 'label' => 'Suka pada postingan', 'deskripsi' => 'Saat ada yang menyukai postingan kamu'],
                ['nama' => 'notif_balasan', 'label' => 'Balasan komentar', 'deskripsi' => 'Saat ada yang membalas komentar kamu'],
            ];
        @endphp

        @foreach ($opsi as $item)
            <label class="flex cursor-pointer items-center justify-between gap-4 border-b border-neutral-100 px-5 py-4">
                <span class="min-w-0">
                    <span class="block text-sm font-semibold text-neutral-900">{{ $item['label'] }}</span>
                    <span class="block text-xs text-neutral-500">{{ $item['deskripsi'] }}</span>
                </span>
                <input type="checkbox" name="{{ $item['nama'] }}" value="1"
                    @checked(auth()->user()->nilaiPengaturan($item['nama']))
                    class="h-5 w-5 shrink-0 rounded accent-neutral-900">
            </label>
        @endforeach

        <div class="px-5 py-4">
            <button type="submit"
                class="rounded-full bg-neutral-900 px-5 py-2 text-sm font-semibold text-white hover:bg-neutral-700">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection