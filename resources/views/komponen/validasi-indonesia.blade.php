<script>
    (function () {
        function pesanValidasi(el) {
            var v = el.validity;
            var tipe = (el.getAttribute('type') || '').toLowerCase();

            if (v.valueMissing) {
                if (el.tagName === 'SELECT') {
                    return 'Silakan pilih salah satu pilihan.';
                }
                if (tipe === 'file') {
                    return 'Silakan pilih berkas terlebih dahulu.';
                }
                if (tipe === 'checkbox') {
                    return 'Centang kotak ini untuk melanjutkan.';
                }
                return 'Kolom ini wajib diisi.';
            }
            if (v.typeMismatch) {
                if (tipe === 'email') {
                    return 'Masukkan alamat email yang valid, contoh: nama@email.com.';
                }
                if (tipe === 'url') {
                    return 'Masukkan tautan (URL) yang valid, contoh: https://contoh.com.';
                }
                if (tipe === 'file') {
                    return 'Jenis berkas yang dipilih tidak diizinkan.';
                }
                return 'Format isian tidak sesuai.';
            }
            if (v.tooShort) {
                return 'Isian minimal ' + el.minLength + ' karakter.';
            }
            if (v.tooLong) {
                return 'Isian maksimal ' + el.maxLength + ' karakter.';
            }
            if (v.rangeUnderflow) {
                return 'Nilai minimal adalah ' + el.min + '.';
            }
            if (v.rangeOverflow) {
                return 'Nilai maksimal adalah ' + el.max + '.';
            }
            if (v.stepMismatch) {
                return 'Nilai yang dimasukkan tidak sesuai aturan.';
            }
            if (v.patternMismatch) {
                return el.getAttribute('title') || 'Format isian tidak sesuai.';
            }
            if (v.badInput) {
                return 'Isian yang dimasukkan tidak valid.';
            }
            return 'Isian belum sesuai.';
        }

        document.addEventListener('invalid', function (e) {
            if (!e.target.setCustomValidity) {
                return;
            }
            e.target.setCustomValidity(pesanValidasi(e.target));
        }, true);

        function hapusPesan(e) {
            if (e.target.setCustomValidity) {
                e.target.setCustomValidity('');
            }
        }

        document.addEventListener('input', hapusPesan, true);
        document.addEventListener('change', hapusPesan, true);
    })();
</script>
