@props([
    'name',
    'id' => null,
    'opsi' => [],
    'nilai' => '',
    'peta' => null,
    'induk' => null,
    'nilaiInduk' => '',
    'placeholder' => null,
    'labels' => [],
    'hanyaPilih' => false,
    'kosongkan' => null,
])

<div class="relative" data-wadah-input
    x-data="comboBox(@js(['nama' => $name, 'id' => $id ?? $name, 'opsi' => $opsi, 'nilai' => $nilai, 'peta' => $peta, 'induk' => $induk, 'nilaiInduk' => $nilaiInduk, 'hanyaPilih' => $hanyaPilih, 'kosongkan' => $kosongkan, 'labels' => $labels]))"
    @combo-berubah.window="dengarInduk($event.detail)"
    @combo-atur.window="aturDariLuar($event.detail)"
    @click.outside="tutup()">

    <input type="text" id="{{ $id ?? $name }}" role="combobox" autocomplete="off"
        data-combo-input
        :data-combo-nilai="nilai"
        :data-combo-cocok="hasil.length > 0 ? '1' : '0'"
        @if ($hanyaPilih)
            readonly inputmode="none" :value="tampilan"
        @else
            x-model="cari"
        @endif
        :aria-expanded="terbuka.toString()"
        :disabled="nonaktif || (peta && opsi.length === 0)"
        placeholder="{{ $placeholder ?? __('app.ketik_untuk_mencari') }}"
        @focus="bukaSemua()"
        @click="hanyaPilih && (terbuka ? tutup() : bukaSemua())"
        @input="terbuka = true; sorot = 0"
        @keydown.down.prevent="turun()"
        @keydown.up.prevent="naik()"
        @keydown.enter.prevent="pilihSorotan()"
        @keydown.escape="tutup()"
        {{ $attributes->merge(['class' => 'block w-full rounded-xl border-neutral-300 bg-white px-4 py-2.5 text-xs sm:text-sm text-neutral-900 placeholder:text-neutral-400 focus:border-neutral-900 focus:ring-0 disabled:bg-neutral-100']) }}>

    {{-- Nilai yang benar-benar dikirim ke server --}}
    <input type="hidden" name="{{ $name }}" :value="nilai" :disabled="nonaktif">

    <ul x-show="terbuka" x-cloak
        class="absolute z-20 mt-1 max-h-56 w-full overflow-auto rounded-xl border border-neutral-200 bg-white py-1 shadow-lg">
        <template x-for="(item, i) in hasil" :key="item">
            <li x-text="labelDari(item)"
                @mousedown.prevent="pilih(item)"
                :class="i === sorot ? 'bg-neutral-100 text-neutral-900' : 'text-neutral-700'"
                class="cursor-pointer px-4 py-2 text-xs sm:text-sm"></li>
        </template>
        <li x-show="hasil.length === 0" class="px-4 py-2 text-xs text-neutral-500">{{ __('app.tidak_ada_hasil') }}</li>
    </ul>
</div>
