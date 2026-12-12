@extends('layouts.app')

@section('content')
<div class="space-y-5">
    @include('pengaturan._judul', ['judul' => __('app.tema_tampilan'), 'kembali' => route('pengaturan.index')])

    <form method="POST" action="{{ route('pengaturan.tema.update') }}"
        class="overflow-hidden rounded-2xl border border-neutral-200 bg-white">
        @csrf
        @method('PATCH')

        @php
            $opsiTema = [
                ['nilai' => 'terang', 'label' => __('app.tema_terang'), 'deskripsi' => __('app.tema_terang_deskripsi')],
                ['nilai' => 'gelap', 'label' => __('app.tema_gelap'), 'deskripsi' => __('app.tema_gelap_deskripsi')],
                ['nilai' => 'sistem', 'label' => __('app.tema_sistem'), 'deskripsi' => __('app.tema_sistem_deskripsi')],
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
                {{ __('app.simpan') }}
            </button>
        </div>
    </form>
</div>
@endsection