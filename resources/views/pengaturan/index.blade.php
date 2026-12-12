@extends('layouts.app')

@section('content')
<div class="space-y-5">
    @include('pengaturan._judul', ['judul' => __('app.pengaturan'), 'kembali' => route('akun.index')])

    <div class="overflow-hidden rounded-2xl border border-neutral-200 bg-white">
        @php
            $daftarPengaturan = [
                ['label' => __('app.edit_akun'), 'deskripsi' => __('app.edit_akun_deskripsi'), 'url' => route('profile.edit'), 'ikon' => 'M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z'],
                ['label' => __('app.notifikasi'), 'deskripsi' => __('app.notifikasi_deskripsi'), 'url' => route('pengaturan.notifikasi'), 'ikon' => 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9'],
                ['label' => __('app.tema_tampilan'), 'deskripsi' => __('app.tema_tampilan_deskripsi'), 'url' => route('pengaturan.tema'), 'ikon' => 'M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.043-.025a15.994 15.994 0 011.622-3.395m3.42 3.42a15.995 15.995 0 004.764-4.648l3.876-5.814a1.151 1.151 0 00-1.597-1.597L14.146 6.32a15.996 15.996 0 00-4.649 4.763m3.42 3.42a6.776 6.776 0 00-3.42-3.42'],
                ['label' => __('app.bahasa'), 'deskripsi' => __('app.bahasa_deskripsi'), 'url' => route('pengaturan.bahasa'), 'ikon' => 'M12 21a9 9 0 100-18 9 9 0 000 18zm0 0c2.5-2.5 3.75-5.5 3.75-9S14.5 5.5 12 3m0 18c-2.5-2.5-3.75-5.5-3.75-9S9.5 5.5 12 3m-8.25 9h16.5'],
                ['label' => __('app.privasi_akun'), 'deskripsi' => __('app.privasi_akun_deskripsi'), 'url' => route('pengaturan.privasi'), 'ikon' => 'M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z'],
            ];
        @endphp

        @foreach ($daftarPengaturan as $item)
            <a href="{{ $item['url'] }}"
                class="flex w-full items-center gap-4 border-b border-neutral-100 px-5 py-4 text-left transition hover:bg-neutral-50 active:bg-neutral-100">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-neutral-100 text-neutral-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['ikon'] }}" />
                    </svg>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block text-sm font-semibold text-neutral-900">{{ $item['label'] }}</span>
                    <span class="block truncate text-xs text-neutral-500">{{ $item['deskripsi'] }}</span>
                </span>
                <svg class="h-4 w-4 shrink-0 text-neutral-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        @endforeach

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="flex w-full items-center gap-4 px-5 py-4 text-left transition hover:bg-rose-50 active:bg-rose-100">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-rose-50 text-rose-500">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                    </svg>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block text-sm font-semibold text-rose-600">{{ __('app.keluar') }}</span>
                    <span class="block truncate text-xs text-neutral-500">{{ __('app.keluar_deskripsi') }}</span>
                </span>
            </button>
        </form>
    </div>
</div>
@endsection