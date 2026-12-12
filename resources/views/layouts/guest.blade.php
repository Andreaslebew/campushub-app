<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Campushub') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=ibm-plex-sans:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen flex flex-col items-center justify-center px-4 py-8 font-sans text-neutral-900 antialiased">

        <a href="{{ url('/') }}" class="flex items-center gap-2">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg border-2 border-neutral-900 text-sm font-bold">C</span>
            <span class="text-lg font-bold tracking-tight">{{ __('app.campushub') }}</span>
        </a>

        <div class="mt-6 w-full sm:max-w-md rounded-2xl border border-neutral-200 bg-white p-6 sm:p-7">
            {{ $slot }}
        </div>
    @include('komponen.validasi-indonesia')
    </body>
</html>