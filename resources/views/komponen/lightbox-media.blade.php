<div id="lightbox-media" class="fixed inset-0 z-[80] hidden items-center justify-center bg-black/90 p-3 sm:p-6" role="dialog" aria-modal="true" aria-label="{{ __('app.pratinjau_media') }}">
    <button type="button" id="lightbox-tutup" aria-label="{{ __('app.tutup') }}" class="absolute right-3 top-3 rounded-full bg-white/10 px-3 py-1 text-2xl leading-none text-white hover:bg-white/20">&times;</button>
    <img id="lightbox-gambar" alt="" class="hidden max-h-[90vh] max-w-full object-contain">
    <video id="lightbox-video" controls class="hidden max-h-[90vh] max-w-full object-contain"></video>
</div>

<script>
    (function () {
        const lightbox = document.getElementById('lightbox-media');
        if (!lightbox) {
            return;
        }

        const gambar = document.getElementById('lightbox-gambar');
        const video = document.getElementById('lightbox-video');

        function buka(tipe, sumber) {
            if (tipe === 'video') {
                gambar.classList.add('hidden');
                gambar.removeAttribute('src');
                video.src = sumber;
                video.classList.remove('hidden');
                video.play().catch(function () {});
            } else {
                video.pause();
                video.removeAttribute('src');
                video.load();
                video.classList.add('hidden');
                gambar.src = sumber;
                gambar.classList.remove('hidden');
            }

            lightbox.classList.remove('hidden');
            lightbox.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function tutup() {
            video.pause();
            video.removeAttribute('src');
            video.load();
            gambar.removeAttribute('src');

            lightbox.classList.add('hidden');
            lightbox.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        document.addEventListener('click', function (e) {
            const pemicu = e.target.closest('[data-lightbox]');
            if (!pemicu) {
                return;
            }

            e.preventDefault();
            buka(pemicu.dataset.lightbox, pemicu.dataset.src);
        });

        lightbox.addEventListener('click', function (e) {
            if (e.target === lightbox || e.target.closest('#lightbox-tutup')) {
                tutup();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !lightbox.classList.contains('hidden')) {
                tutup();
            }
        });
    })();
</script>
