<script>
    (function () {
        function adalahKontrolValidasi(el) {
            if (!el || !el.matches) {
                return false;
            }
            if (!el.matches('input, select, textarea') || el.disabled) {
                return false;
            }
            var tipe = (el.getAttribute('type') || '').toLowerCase();
            return !['hidden', 'submit', 'button', 'reset', 'image'].includes(tipe);
        }

        function terlihat(el) {
            return el.getClientRects().length > 0;
        }

        function evaluasiInput(el, opsi) {
            opsi = opsi || {};
            var sertakanWajib = Boolean(opsi.sertakanWajib);
            var sertakanFormatPenuh = Boolean(opsi.sertakanFormatPenuh);
            var sedangSalah = el.classList.contains('is-invalid');
            var tipe = (el.getAttribute('type') || '').toLowerCase();

            el.setCustomValidity('');

            if (el.hasAttribute('data-combo-input')) {
                var cocok = el.dataset.comboCocok !== '0';
                var nilaiCombo = el.dataset.comboNilai || '';

                if (!cocok && el.value.trim() !== '') {
                    return @json(__('app.v_pilihan_tidak_ada'));
                }
                if ((sertakanWajib || sertakanFormatPenuh || sedangSalah) && el.required && nilaiCombo === '') {
                    return @json(__('app.v_pilih_daftar'));
                }
                return '';
            }

            var v = el.validity;

            if (v.valueMissing) {
                if (!sertakanWajib) {
                    return '';
                }
                if (el.tagName === 'SELECT') {
                    return @json(__('app.v_pilih_satu'));
                }
                if (tipe === 'file') {
                    return @json(__('app.v_pilih_berkas'));
                }
                if (tipe === 'checkbox') {
                    return @json(__('app.v_centang'));
                }
                return @json(__('app.v_wajib'));
            }

            if (v.patternMismatch) {
                return el.getAttribute('data-pesan-pola') || el.getAttribute('title') || @json(__('app.format_tidak_sesuai'));
            }

            if (v.tooLong) {
                return @json(__('app.v_maks_karakter')).replace(':jumlah', el.maxLength);
            }

            if (v.rangeUnderflow) {
                return @json(__('app.v_min_nilai')).replace(':jumlah', el.min);
            }

            if (v.rangeOverflow) {
                return @json(__('app.v_maks_nilai')).replace(':jumlah', el.max);
            }

            if (v.stepMismatch) {
                return @json(__('app.v_nilai_tidak_sesuai'));
            }

            if (v.badInput) {
                return @json(__('app.v_tidak_valid'));
            }

            if (v.typeMismatch) {
                if (sertakanFormatPenuh || sedangSalah || (tipe === 'email' && /\s/.test(el.value))) {
                    if (tipe === 'email') {
                        return @json(__('app.v_email'));
                    }
                    if (tipe === 'url') {
                        return @json(__('app.v_url'));
                    }
                    if (tipe === 'file') {
                        return @json(__('app.v_jenis_berkas'));
                    }
                    return @json(__('app.format_tidak_sesuai'));
                }
                return '';
            }

            if (v.tooShort) {
                if (sertakanFormatPenuh || sedangSalah) {
                    return @json(__('app.v_min_karakter')).replace(':jumlah', el.minLength);
                }
                return '';
            }

            var targetId = el.getAttribute('data-cocok-dengan');
            if (targetId && el.value !== '') {
                var target = document.getElementById(targetId);
                if (target && el.value !== target.value) {
                    if (sertakanFormatPenuh || sedangSalah || !target.value.startsWith(el.value)) {
                        return @json(__('app.v_konfirmasi_sandi'));
                    }
                }
            }

            return '';
        }

        function cariWadahSisip(el) {
            var wadahInput = el.closest('[data-wadah-input]');
            var jangkar = wadahInput || el;
            var induk = jangkar.parentElement;

            if (induk && induk.classList.contains('flex') && !induk.classList.contains('flex-col')) {
                return induk;
            }

            return jangkar;
        }

        function tampilkanPeringatan(el, pesan) {
            var targetSisip = cariWadahSisip(el);
            var berikut = targetSisip.nextElementSibling;
            var elemenPeringatan = berikut && berikut.hasAttribute('data-peringatan-validasi') ? berikut : null;

            if (!pesan) {
                el.classList.remove('is-invalid');
                el.removeAttribute('aria-invalid');
                if (elemenPeringatan) {
                    elemenPeringatan.remove();
                }
                return;
            }

            el.classList.add('is-invalid');
            el.setAttribute('aria-invalid', 'true');

            if (!elemenPeringatan) {
                elemenPeringatan = document.createElement('p');
                elemenPeringatan.setAttribute('data-peringatan-validasi', '1');
                elemenPeringatan.setAttribute('role', 'alert');
                elemenPeringatan.className = 'mt-1.5 text-xs text-rose-600';
                targetSisip.insertAdjacentElement('afterend', elemenPeringatan);
            }

            elemenPeringatan.textContent = pesan;
        }

        function validasiDanTampilkan(el, opsi) {
            if (!adalahKontrolValidasi(el) || !terlihat(el)) {
                return true;
            }

            var pesan = evaluasiInput(el, opsi);
            tampilkanPeringatan(el, pesan);

            return pesan === '';
        }

        document.addEventListener('input', function (e) {
            var el = e.target;
            if (!adalahKontrolValidasi(el)) {
                return;
            }

            if (el.value !== '') {
                el.dataset.pernahDiisi = '1';
            }

            validasiDanTampilkan(el, {
                sertakanWajib: el.classList.contains('is-invalid'),
                sertakanFormatPenuh: false,
            });

            if (el.id) {
                document.querySelectorAll('[data-cocok-dengan="' + el.id + '"]').forEach(function (konfirmasi) {
                    if (konfirmasi.value !== '') {
                        validasiDanTampilkan(konfirmasi, {
                            sertakanWajib: false,
                            sertakanFormatPenuh: true,
                        });
                    }
                });
            }
        }, true);

        document.addEventListener('change', function (e) {
            var el = e.target;
            if (!adalahKontrolValidasi(el)) {
                return;
            }

            validasiDanTampilkan(el, {
                sertakanWajib: el.dataset.pernahDiisi === '1',
                sertakanFormatPenuh: true,
            });
        }, true);

        document.addEventListener('focusout', function (e) {
            var el = e.target;
            if (!adalahKontrolValidasi(el)) {
                return;
            }

            if (el.hasAttribute('data-combo-input')) {
                return;
            }

            validasiDanTampilkan(el, {
                sertakanWajib: el.dataset.pernahDiisi === '1',
                sertakanFormatPenuh: true,
            });
        }, true);

        document.addEventListener('combo-validasi', function (e) {
            var el = e.target;
            if (!adalahKontrolValidasi(el)) {
                return;
            }

            validasiDanTampilkan(el, {
                sertakanWajib: el.dataset.pernahDiisi === '1' || el.classList.contains('is-invalid'),
                sertakanFormatPenuh: true,
            });
        }, true);

        document.addEventListener('invalid', function (e) {
            var el = e.target;
            if (!adalahKontrolValidasi(el)) {
                return;
            }

            var pesan = evaluasiInput(el, {
                sertakanWajib: true,
                sertakanFormatPenuh: true,
            });

            if (pesan) {
                el.setCustomValidity(pesan);
                tampilkanPeringatan(el, pesan);
            }
        }, true);

        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (!form || form.tagName !== 'FORM' || form.hasAttribute('novalidate')) {
                return;
            }

            var pertamaTidakValid = null;

            Array.from(form.elements).forEach(function (el) {
                if (!adalahKontrolValidasi(el) || !terlihat(el)) {
                    return;
                }

                var pesan = evaluasiInput(el, {
                    sertakanWajib: true,
                    sertakanFormatPenuh: true,
                });

                tampilkanPeringatan(el, pesan);

                if (pesan) {
                    el.setCustomValidity(pesan);
                    if (!pertamaTidakValid) {
                        pertamaTidakValid = el;
                    }
                }
            });

            if (pertamaTidakValid) {
                e.preventDefault();
                pertamaTidakValid.focus();
                if (pertamaTidakValid.reportValidity) {
                    pertamaTidakValid.reportValidity();
                }
            }
        }, true);
    })();
</script>
