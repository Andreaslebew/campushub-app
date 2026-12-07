@auth
    @if (auth()->id() === ($post['user_id'] ?? null))
        <form method="POST" action="{{ route('post.destroy', $post['id']) }}"
            onsubmit="return confirm('Hapus postingan ini secara permanen? Balasan di dalamnya juga ikut terhapus.')"
            class="flex justify-end">
            @csrf
            @method('DELETE')
            <button type="submit"
                class="rounded-full border border-rose-200 px-4 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-600 hover:text-white">
                Hapus postingan
            </button>
        </form>
    @endif
@endauth