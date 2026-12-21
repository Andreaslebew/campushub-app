@extends('layouts.app')

@section('content')
<div class="space-y-5">


    {{-- Kartu profil --}}
    <div class="relative rounded-2xl border border-neutral-200 bg-white p-5 sm:p-6">
        {{-- Tombol pengaturan (pojok kanan atas) --}}
        <a href="{{ route('pengaturan.index') }}"
            aria-label="{{ __('app.pengaturan') }}"
            title="{{ __('app.pengaturan') }}"
            class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-full border border-neutral-300 text-neutral-600 transition hover:border-neutral-900 hover:text-neutral-900">
            <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <circle cx="12" cy="12" r="3" />
            </svg>
        </a>

        <div class="flex items-center gap-4 pr-12">
            @include('komponen.avatar', ['foto' => $user->foto_profil, 'inisial' => mb_strtoupper(mb_substr($user->name, 0, 1)), 'kelas' => 'avatar-besar'])

            <div class="min-w-0 flex-1">
                <h1 class="truncate text-lg font-bold text-neutral-900">{{ $user->name }}</h1>
                <p class="truncate text-sm text-neutral-500">{{ $user->email }}</p>
                <p class="mt-0.5 truncate text-xs text-neutral-500">
                    {{ $user->nim ?? '-' }} · {{ $user->prodi ?? '-' }}
                </p>
                <p class="truncate text-xs text-neutral-500">
                    {{ $user->kampus ?? '-' }} · {{ $user->kota ?? '-' }}
                </p>
            </div>
        </div>

        <div class="mt-4 border-t border-neutral-100 pt-4">
            <p class="text-sm text-neutral-600">
                <span class="font-semibold text-neutral-900">{{ count($postingan) }}</span> {{ __('app.postingan') }} ·
                <span class="font-semibold text-neutral-900">{{ count($disukaiList) }}</span> {{ __('app.disukai') }}
            </p>
        </div>
    </div>

    {{-- Tab --}}
    <div class="grid grid-cols-3 border-b border-neutral-200" data-geser-tab>
        <a href="{{ route('akun.index', ['tab' => 'postingan']) }}"
            aria-current="{{ $tab === 'postingan' ? 'page' : 'false' }}"
            class="relative py-3 text-center text-sm transition
            {{ $tab === 'postingan' ? 'font-bold text-neutral-900' : 'text-neutral-500 hover:text-neutral-900' }}">
            {{ __('app.postingan_saya') }}
            @if ($tab === 'postingan')
                <span data-indikator-tab class="absolute inset-x-0 bottom-0 h-[3px] rounded-full bg-neutral-900"></span>
            @endif
        </a>

        <a href="{{ route('akun.index', ['tab' => 'disukai']) }}"
            aria-current="{{ $tab === 'disukai' ? 'page' : 'false' }}"
            class="relative py-3 text-center text-sm transition
            {{ $tab === 'disukai' ? 'font-bold text-neutral-900' : 'text-neutral-500 hover:text-neutral-900' }}">
            {{ __('app.disukai') }}
            @if ($tab === 'disukai')
                <span data-indikator-tab class="absolute inset-x-0 bottom-0 h-[3px] rounded-full bg-neutral-900"></span>
            @endif
        </a>
        <a href="{{ route('akun.index', ['tab' => 'tersimpan']) }}"
            aria-current="{{ $tab === 'tersimpan' ? 'page' : 'false' }}"
            class="relative py-3 text-center text-sm transition
            {{ $tab === 'tersimpan' ? 'font-bold text-neutral-900' : 'text-neutral-500 hover:text-neutral-900' }}">
            {{ __('app.tab_tersimpan') }}
            @if ($tab === 'tersimpan')
                <span data-indikator-tab class="absolute inset-x-0 bottom-0 h-[3px] rounded-full bg-neutral-900"></span>
            @endif
        </a>
    </div>

    {{-- Daftar --}}
    <div data-panel-geser class="space-y-3">
        @forelse ($daftar as $item)
            @if ($item['tipe'] === 'event')
                @include('komponen.kartu-event', ['event' => $item['data'], 'bisaEdit' => ($tab === 'postingan')])
            @else
                @include('komponen.kartu-post', ['post' => $item['data'], 'bisaEdit' => ($tab === 'postingan')])
            @endif
        @empty
            <div class="rounded-2xl border border-dashed border-neutral-300 bg-white p-8 text-center text-sm text-neutral-500">
                @if ($tab === 'disukai')
                    {{ __('app.belum_postingan_disukai') }}
                @elseif ($tab === 'tersimpan')
                    {{ __('app.belum_tersimpan') }}
                @else
                    {{ __('app.belum_postingan_event') }}
                @endif
            </div>
        @endforelse
    </div>
</div>
@endsection