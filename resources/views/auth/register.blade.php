<x-guest-layout>
    <h1 class="text-lg font-bold text-neutral-900">{{ __('app.daftar_judul') }}</h1>
    <p class="mt-0.5 mb-5 text-xs sm:text-sm text-neutral-500">{{ __('app.daftar_deskripsi') }}</p>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div class="space-y-1.5">
            <x-input-label for="name" value="{{ __('app.nama_lengkap') }}" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" maxlength="255" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="space-y-1.5">
                <x-input-label for="nim" value="{{ __('app.nim') }}" />
                <x-text-input id="nim" type="text" name="nim" :value="old('nim')" required inputmode="numeric" pattern="[0-9]+" maxlength="20" data-pesan-pola="{{ __('app.nim_hanya_angka') }}" />
                <x-input-error :messages="$errors->get('nim')" />
            </div>

            <div class="space-y-1.5">
                <x-input-label for="prodi" value="{{ __('app.program_studi') }}" />
                <x-combo-box name="prodi" :opsi="$daftarProdi" :nilai="old('prodi', '')" placeholder="{{ __('app.ketik_cari_prodi') }}" required />
                <x-input-error :messages="$errors->get('prodi')" />
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="space-y-1.5">
                <x-input-label for="kota" value="{{ __('app.kota') }}" />
                <x-combo-box name="kota" :opsi="$daftarKota" :nilai="old('kota', '')" placeholder="{{ __('app.ketik_cari_kota') }}" required />
                <x-input-error :messages="$errors->get('kota')" />
            </div>

            <div class="space-y-1.5">
                <x-input-label for="kampus" value="{{ __('app.kampus') }}" />
                <x-combo-box name="kampus" :peta="$kampusPerKota" induk="kota" :nilai-induk="old('kota', '')" :nilai="old('kampus', '')" placeholder="{{ __('app.pilih_kota_dulu') }}" required />
                <x-input-error :messages="$errors->get('kampus')" />
            </div>
        </div>

        <div class="space-y-1.5">
            <x-input-label for="email" value="{{ __('app.email') }}" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" maxlength="255" placeholder="{{ __('app.contoh_email') }}" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="space-y-1.5">
            <x-input-label for="password" value="{{ __('app.kata_sandi') }}" />
            <x-password-input id="password" name="password" autocomplete="new-password" minlength="8" required />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="space-y-1.5">
            <x-input-label for="password_confirmation" value="{{ __('app.konfirmasi_kata_sandi') }}" />
            <x-password-input id="password_confirmation" name="password_confirmation" autocomplete="new-password" minlength="8" data-cocok-dengan="password" required />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full">{{ __('app.daftar_judul') }}</x-primary-button>
        </div>
    </form>

    <p class="mt-6 text-center text-xs sm:text-sm text-neutral-500">
        {{ __('app.sudah_punya_akun') }}
        <a href="{{ route('login') }}" class="font-semibold text-neutral-900 hover:underline">{{ __('app.masuk_judul') }}</a>
    </p>
</x-guest-layout>