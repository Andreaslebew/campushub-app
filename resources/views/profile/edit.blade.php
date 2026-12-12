@extends('layouts.app')

@section('content')
<div class="space-y-5">
    @include('pengaturan._judul', ['judul' => 'Edit akun', 'kembali' => route('pengaturan.index')])

    @if (session('status') === 'profile-updated')
        <div class="rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ __('app.perubahan_akun_disimpan') }}
        </div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}"
        class="space-y-4 rounded-2xl border border-neutral-200 bg-white p-5 sm:p-6">
        @csrf
        @method('PATCH')

        @php
            $kolom = [
                ['nama' => 'name', 'label' => __('app.nama'), 'tipe' => 'text', 'atribut' => 'required maxlength="255"'],
                ['nama' => 'email', 'label' => __('app.email'), 'tipe' => 'email', 'atribut' => 'required maxlength="255"'],
                ['nama' => 'nim', 'label' => __('app.nim'), 'tipe' => 'text', 'atribut' => 'inputmode="numeric" pattern="[0-9]+" maxlength="20" data-pesan-pola="' . __('app.nim_hanya_angka') . '"'],
            ];
        @endphp

        @foreach ($kolom as $field)
            <div>
                <label for="{{ $field['nama'] }}" class="block text-sm font-medium text-neutral-700">
                    {{ $field['label'] }}
                </label>
                <input id="{{ $field['nama'] }}" name="{{ $field['nama'] }}" type="{{ $field['tipe'] }}"
                    value="{{ old($field['nama'], $user->{$field['nama']}) }}"
                    {!! $field['atribut'] !!}
                    class="mt-1 block w-full rounded-xl border-neutral-300 text-sm focus:border-neutral-900 focus:ring-neutral-900">
                @error($field['nama'])
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        @endforeach

        <div>
            <label for="prodi" class="block text-sm font-medium text-neutral-700">{{ __('app.prodi') }}</label>
            <div class="mt-1">
                <x-combo-box name="prodi" :opsi="$daftarProdi" :nilai="old('prodi', $user->prodi ?? '')" placeholder="{{ __('app.ketik_cari_prodi') }}" />
            </div>
            @error('prodi')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="kota" class="block text-sm font-medium text-neutral-700">{{ __('app.kota') }}</label>
                <div class="mt-1">
                    <x-combo-box name="kota" :opsi="$daftarKota" :nilai="old('kota', $user->kota ?? '')" placeholder="{{ __('app.ketik_cari_kota') }}" />
                </div>
                @error('kota')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="kampus" class="block text-sm font-medium text-neutral-700">{{ __('app.kampus') }}</label>
                <div class="mt-1">
                    <x-combo-box name="kampus" :peta="$kampusPerKota" induk="kota" :nilai-induk="old('kota', $user->kota ?? '')" :nilai="old('kampus', $user->kampus ?? '')" placeholder="{{ __('app.pilih_kota_dulu') }}" />
                </div>
                @error('kampus')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="pt-2">
            <button type="submit"
                class="rounded-full bg-neutral-900 px-5 py-2 text-sm font-semibold text-white hover:bg-neutral-700">
                {{ __('app.simpan') }}
            </button>
        </div>
    </form>
</div>
@endsection