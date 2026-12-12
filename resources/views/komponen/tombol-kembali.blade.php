{{-- Tombol kembali (panah saja). Perilaku klik diatur di layouts/app.blade.php --}}
<a href="{{ $asal }}" data-tombol-kembali aria-label="{{ __('app.kembali') }}"
    class="flex h-9 w-9 items-center justify-center rounded-full border border-neutral-300 text-neutral-600 transition hover:border-neutral-900 hover:text-neutral-900">
    <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
    </svg>
</a>
