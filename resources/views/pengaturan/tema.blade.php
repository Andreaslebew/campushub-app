@extends('layouts.app')

@section('content')
<div class="space-y-5">
    @include('pengaturan._judul', ['judul' => 'Tema tampilan', 'kembali' => route('pengaturan.index')])

    <form method="POST" action="{{ route('pengaturan.tema.update') }}"
        class="overflow-hidden rounded-2xl border border-neutral-200 bg-white">
        @csrf
        @method('PATCH')

        @php
            $opsiTema = [
                ['nilai' => 'terang', 'label' => 'Terang', 'deskripsi' => 'Latar putih dengan teks gelap'],
                ['nilai' => 'gelap', 'label' => 'Gelap', 'deskripsi' => 'Latar gelap dengan teks terang'],
                ['nilai' => 'sistem', 'label' => 'Ikuti sistem', 'deskripsi' => 'Menyesuaikan pengaturan perangkatmu'],
            ];
        @endphp

        @foreach ($opsiTema as $item)
            <label class="flex cursor-pointer items-center justify-between gap-4 border-b border-neutral-100 px-5 py-4">
                <span class="min-w-0">
                    <span class="block text-sm font-semibold text-neutral-900">{{ $item['label'] }}</span>
                    <span class="block text-xs text-neutral-500">{{ $item['deskripsi'] }}</span>
                </span>
                <input type="radio" name="tema" value="{{ $item['nilai'] }}"
                    @checked(auth()->user()->nilaiPengaturan('tema') === $item['nilai'])
                    class="h-5 w-5 shrink-0 accent-neutral-900">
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