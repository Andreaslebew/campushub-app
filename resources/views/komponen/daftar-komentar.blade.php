@forelse ($komentar as $k)
    @include('komponen.kartu-komentar', ['komentar' => $k, 'postId' => $postId])
@empty
    <div class="rounded-2xl border border-dashed border-neutral-300 bg-white p-6 text-center text-sm text-neutral-500">
        Belum ada balasan. Jadilah yang pertama membalas.
    </div>
@endforelse