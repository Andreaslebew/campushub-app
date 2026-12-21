@extends('layouts.app')

@section('content')
@php
    $tabAkun = [
        ['url' => route('akun.index', ['tab' => 'postingan']), 'label' => __('app.postingan_saya'), 'aktif' => $tab === 'postingan'],
        ['url' => route('akun.index', ['tab' => 'disukai']), 'label' => __('app.disukai'), 'aktif' => $tab === 'disukai'],
        ['url' => route('akun.index', ['tab' => 'tersimpan']), 'label' => __('app.tab_tersimpan'), 'aktif' => $tab === 'tersimpan'],
    ];
@endphp

<div class="space-y-5">
    <x-profil-kepala
        :nama="$user->name"
        :foto="$user->foto_profil"
        :inisial="mb_strtoupper(mb_substr($user->name, 0, 1))"
        :baris="[$user->email, ($user->nim ?? '-').' · '.($user->prodi ?? '-'), ($user->kampus ?? '-').' · '.($user->kota ?? '-')]"
        :statistik="[
            ['label' => ucfirst(__('app.postingan')), 'nilai' => count($postingan)],
            ['label' => ucfirst(__('app.disukai')), 'nilai' => count($disukaiList)],
            ['label' => ucfirst(__('app.pengikut')), 'nilai' => $user->pengikut()->count()],
            ['label' => ucfirst(__('app.mengikuti_label')), 'nilai' => $user->mengikuti()->count()],
        ]">
        <a href="{{ route('pengaturan.index') }}" aria-label="{{ __('app.pengaturan') }}" title="{{ __('app.pengaturan') }}" class="kk-ikon-bulat">
            <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <circle cx="12" cy="12" r="3" />
            </svg>
        </a>
    </x-profil-kepala>

    @include('komponen.tab-profil', ['tabs' => $tabAkun])

    <div data-panel-geser class="space-y-3">
        @forelse ($daftar as $item)
            @if ($item['tipe'] === 'event')
                @include('komponen.kartu-event', ['event' => $item['data'], 'bisaEdit' => ($tab === 'postingan')])
            @else
                @include('komponen.kartu-post', ['post' => $item['data'], 'bisaEdit' => ($tab === 'postingan')])
            @endif
        @empty
            <div class="rounded-3xl border border-dashed border-neutral-300 p-8 text-center text-sm kk-teks-redup">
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
