<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Campushub') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        {{-- Tema ikut pengaturan pengguna; tamu mengikuti sistem perangkat --}}
        <script>
            (function () {
                var media = window.matchMedia('(prefers-color-scheme: dark)');
                var pilihan = 'sistem';
                function terapkan() {
                    var tema = pilihan === 'sistem' ? (media.matches ? 'gelap' : 'terang') : pilihan;
                    document.documentElement.dataset.aktif = tema;
                }
                terapkan();
                if (pilihan === 'sistem' && media.addEventListener) {
                    media.addEventListener('change', terapkan);
                }
            })();
        </script>
    </head>

    <body class="flex min-h-screen flex-col items-center justify-center px-4 py-10 font-sans text-neutral-900 antialiased">

        <a href="{{ url('/') }}" class="mb-6 flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-neutral-900 text-base font-extrabold text-white">C</span>
            <span class="text-lg font-extrabold tracking-tight">{{ __('app.campushub') }}</span>
        </a>

        <div class="kk-kartu w-full p-6 sm:max-w-md sm:p-8">
            {{ $slot }}
        </div>

        @include('komponen.validasi-indonesia')
    </body>
</html>
