@extends('layouts.app')

@section('content')
<div class="space-y-5">
    @include('pengaturan._judul', ['judul' => 'Edit akun', 'kembali' => route('pengaturan.index')])

    @if (session('status') === 'profile-updated')
        <div class="rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            Perubahan akun berhasil disimpan.
        </div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}"
        class="space-y-4 rounded-2xl border border-neutral-200 bg-white p-5 sm:p-6">
        @csrf
        @method('PATCH')

        @php
            $kolom = [
                ['nama' => 'name', 'label' => 'Nama', 'tipe' => 'text', 'atribut' => 'required maxlength="255"'],
                ['nama' => 'email', 'label' => 'Email', 'tipe' => 'email', 'atribut' => 'required maxlength="255"'],
                ['nama' => 'nim', 'label' => 'NIM', 'tipe' => 'text', 'atribut' => 'inputmode="numeric" pattern="[0-9]+" maxlength="20" data-pesan-pola="NIM hanya boleh berisi angka."'],
                ['nama' => 'prodi', 'label' => 'Prodi', 'tipe' => 'text', 'atribut' => 'maxlength="255"'],
                ['nama' => 'kampus', 'label' => 'Kampus', 'tipe' => 'text', 'atribut' => 'maxlength="255"'],
                ['nama' => 'kota', 'label' => 'Kota', 'tipe' => 'text', 'atribut' => 'maxlength="255"'],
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

        <div class="pt-2">
            <button type="submit"
                class="rounded-full bg-neutral-900 px-5 py-2 text-sm font-semibold text-white hover:bg-neutral-700">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection