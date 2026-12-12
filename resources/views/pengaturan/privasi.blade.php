@extends('layouts.app')

@section('content')
<div class="space-y-5">
    @include('pengaturan._judul', ['judul' => __('app.privasi_akun'), 'kembali' => route('pengaturan.index')])

    <form method="POST" action="{{ route('pengaturan.privasi.update') }}"
        class="overflow-hidden rounded-2xl border border-neutral-200 bg-white">
        @csrf
        @method('PATCH')

        <label class="flex cursor-pointer items-center justify-between gap-4 border-b border-neutral-100 px-5 py-4">
            <span class="min-w-0">
                <span class="block text-sm font-semibold text-neutral-900">{{ __('app.tampilkan_detail') }}</span>
                <span class="block text-xs text-neutral-500">{{ __('app.tampilkan_detail_deskripsi') }}</span>
            </span>
            <input type="checkbox" name="tampilkan_detail_profil" value="1"
                @checked(auth()->user()->nilaiPengaturan('tampilkan_detail_profil'))
                class="h-5 w-5 shrink-0 rounded accent-neutral-900">
        </label>

        <div class="px-5 py-4">
            <p class="mb-4 text-xs text-neutral-500">{{ __('app.privasi_catatan') }}</p>
            <button type="submit"
                class="rounded-full bg-neutral-900 px-5 py-2 text-sm font-semibold text-white hover:bg-neutral-700">
                {{ __('app.simpan') }}
            </button>
        </div>
    </form>
</div>
@endsection