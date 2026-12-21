@extends('layouts.app')

@section('content')
<div class="space-y-5">
    @include('pengaturan._judul', ['judul' => __('app.bahasa'), 'kembali' => route('pengaturan.index')])

    <form method="POST" action="{{ route('pengaturan.bahasa.update') }}"
        class="overflow-hidden kk-kartu">
        @csrf
        @method('PATCH')

        @php
            $opsiBahasa = [
                ['nilai' => 'otomatis', 'label' => __('app.bahasa_otomatis'), 'deskripsi' => __('app.bahasa_otomatis_deskripsi')],
                ['nilai' => 'id', 'label' => __('app.bahasa_indonesia'), 'deskripsi' => __('app.bahasa_indonesia_deskripsi')],
                ['nilai' => 'en', 'label' => __('app.bahasa_inggris'), 'deskripsi' => __('app.bahasa_inggris_deskripsi')],
            ];
        @endphp

        @foreach ($opsiBahasa as $item)
            <label class="flex cursor-pointer items-center justify-between gap-4 border-b border-neutral-100 px-5 py-4">
                <span class="min-w-0">
                    <span class="block text-sm font-semibold text-neutral-900">{{ $item['label'] }}</span>
                    <span class="block text-xs text-neutral-500">{{ $item['deskripsi'] }}</span>
                </span>
                <input type="radio" name="bahasa" value="{{ $item['nilai'] }}"
                    @checked(auth()->user()->nilaiPengaturan('bahasa') === $item['nilai'])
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
