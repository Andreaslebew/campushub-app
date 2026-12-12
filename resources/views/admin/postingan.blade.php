@extends('layouts.app')

@section('content')
<div class="space-y-5">
    <h1 class="text-xl font-bold text-neutral-900">{{ __('app.panel_admin') }}</h1>
    @include('admin._menu')

    <form method="GET" action="{{ route('admin.postingan') }}">
        <input type="search" name="q" value="{{ $q }}" placeholder="{{ __('app.cari_isi_penulis') }}"
            class="w-full rounded-xl border-neutral-300 text-sm placeholder:text-neutral-400 focus:border-neutral-900 focus:ring-0">
    </form>

    <div class="space-y-3">
        @forelse ($posts as $post)
            <article class="flex items-start justify-between gap-3 rounded-2xl border border-neutral-200 bg-white p-4">
                <div class="min-w-0">
                    <p class="text-sm font-bold text-neutral-900">
                        @if ($post->user_id)
                            <a href="{{ route('pengguna.show', $post->user_id) }}" class="hover:underline">{{ $post->penulis }}</a>
                        @else
                            {{ $post->penulis }}
                        @endif
                        <span class="font-normal text-neutral-500">· {{ $post->kampus ?? '-' }} · {{ $post->created_at->diffForHumans() }}</span>
                    </p>
                    <p class="mt-1 whitespace-pre-line text-sm text-neutral-800">{{ $post->konten }}</p>
                    <p class="mt-2 text-xs text-neutral-500">
                        {{ __('app.laporan_jumlah', ['jumlah' => $post->laporan_count]) }} ·
                        <a href="{{ route('post.show', $post->id) }}" class="hover:underline">{{ __('app.buka_postingan') }}</a>
                    </p>
                </div>

                <form method="POST" action="{{ route('admin.postingan.destroy', $post->id) }}"
                    onsubmit="return confirm('{{ __('app.hapus_postingan_konfirmasi_banding') }}')"
                    class="shrink-0 w-48 space-y-2">
                    @csrf
                    @method('DELETE')
                    <input type="text" name="alasan" required maxlength="500" placeholder="{{ __('app.alasan_penghapusan') }}"
                        class="w-full rounded-xl border-neutral-300 text-xs placeholder:text-neutral-400 focus:border-neutral-900 focus:ring-0">
                    <button type="submit"
                        class="w-full rounded-full border border-rose-200 px-3 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-600 hover:text-white">
                        {{ __('app.hapus') }}
                    </button>
                </form>            
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-neutral-300 bg-white p-6 text-center text-sm text-neutral-500">
                {{ __('app.postingan_tidak_ditemukan') }}
            </div>
        @endforelse
    </div>

    {{ $posts->links() }}
</div>
@endsection