import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Mengatur dropdown combo dari luar (mis. jadwal event): kirim id dan perubahan yang diinginkan.
// Perubahan yang bisa diatur: opsi (daftar pilihan), nilai, dan nonaktif.
window.aturCombo = (id, perubahan) => {
    window.dispatchEvent(new CustomEvent('combo-atur', { detail: { id, ...perubahan } }));
};

// Dropdown yang bisa diketik untuk mencari. Jika ada "peta" dan "induk",
// daftar pilihan otomatis berganti saat nilai di field induk berubah.
Alpine.data('comboBox', (konfig) => ({
    nama: konfig.nama,
    id: konfig.id ?? konfig.nama,
    nonaktif: false,
    peta: konfig.peta,
    induk: konfig.induk,
    opsi: konfig.peta && konfig.induk
        ? (konfig.peta[konfig.nilaiInduk] ?? [])
        : (konfig.opsi ?? []),
    nilai: konfig.nilai ?? '',
    cari: konfig.nilai ?? '',
    labels: konfig.labels ?? {},
    hanyaPilih: konfig.hanyaPilih ?? false,
    kosongkan: konfig.kosongkan ?? null,
    terbuka: false,
    sorot: 0,

    labelDari(item) {
        return this.labels[item] ?? item;
    },

    get tampilan() {
        return this.labelDari(this.nilai) || this.kosongkan || '';
    },

    get hasil() {
        if (this.hanyaPilih) {
            return this.kosongkan ? [this.kosongkan, ...this.opsi] : [...this.opsi];
        }

        const kata = this.cari.trim().toLowerCase();

        return this.opsi.filter((item) => this.labelDari(item).toLowerCase().includes(kata));
    },

    bukaSemua() {
        this.terbuka = true;
        this.sorot = 0;
        this.cari = '';
    },

    tutup() {
        this.terbuka = false;
        this.cari = this.nilai;
        this.sorot = 0;

        this.validasiInput();
    },

    pilih(item) {
        this.nilai = item === this.kosongkan ? '' : item;
        this.cari = this.nilai;
        this.terbuka = false;
        this.sorot = 0;

        this.$dispatch('combo-berubah', { nama: this.nama, id: this.id, nilai: this.nilai });
        this.validasiInput();
    },

    validasiInput() {
        this.$nextTick(() => {
            const input = this.$el.querySelector('[data-combo-input]');
            if (input) {
                input.dispatchEvent(new CustomEvent('combo-validasi', { bubbles: true }));
            }
        });
    },

    pilihSorotan() {
        if (this.hasil[this.sorot] !== undefined) {
            this.pilih(this.hasil[this.sorot]);
        }
    },

    turun() {
        this.terbuka = true;
        this.sorot = Math.min(this.sorot + 1, this.hasil.length - 1);
    },

    naik() {
        this.sorot = Math.max(this.sorot - 1, 0);
    },

    aturDariLuar(detail) {
        if (detail.id !== this.id) {
            return;
        }

        if (detail.opsi !== undefined) {
            this.opsi = detail.opsi;
        }

        if (detail.nilai !== undefined) {
            this.nilai = detail.nilai;
            this.cari = detail.nilai;
        }

        if (detail.nonaktif !== undefined) {
            this.nonaktif = detail.nonaktif;
        }
    },

    dengarInduk(detail) {
        if (!this.peta || detail.nama !== this.induk) {
            return;
        }

        this.opsi = this.peta[detail.nilai] ?? [];

        if (!this.opsi.includes(this.nilai)) {
            this.nilai = '';
            this.cari = '';
        }
    },
}));

// Atur foto profil: foto asli ditampilkan, lingkaran terang menandai area crop.
// Desktop memakai tombol + dan -, HP memakai cubit dua jari. Hasil: JPEG 512px.
Alpine.data('cropFotoProfil', (konfig) => {
    let gambar = null;
    const MIN_ZOOM = 1;
    const MAKS_ZOOM = 4;
    const KELUARAN = 512;
    const RASIO_LINGKARAN = 0.86;
    const penunjuk = new Map();
    let jarakCubit = 0;

    return {
        terbuka: false,
        galat: '',
        pesanGalat: konfig.galat,
        sumber: null,
        S: 240,        // lebar panggung (px)
        D: 206,        // diameter lingkaran crop (px)
        lebar: 0,
        tinggi: 0,
        dasar: 1,
        skala: 1,
        zoom: 1,
        x: 0,
        y: 0,

        get gayaGambar() {
            return {
                width: this.lebar + 'px',
                height: this.tinggi + 'px',
                transformOrigin: '0 0',
                transform: `translate(${this.x}px, ${this.y}px) scale(${this.skala})`,
            };
        },

        // Lingkaran terang: ukuran dan posisi ditulis sebagai objek agar tidak bergantung pada parsing string.
        get gayaLingkaran() {
            return {
                width: this.D + 'px',
                height: this.D + 'px',
                transform: 'translate(-50%, -50%)',
            };
        },

        // Lapisan gelap: transparan di dalam lingkaran, gelap di luarnya.
        get gayaRedup() {
            const r = this.D / 2;
            return {
                background: `radial-gradient(circle at 50% 50%, rgba(0,0,0,0) ${r}px, rgba(0,0,0,0.55) ${r + 1}px)`,
            };
        },

        get persenZoom() {
            return Math.round(this.zoom * 100) + '%';
        },

        buka(event) {
            const berkas = event.target.files?.[0];
            event.target.value = '';
            if (!berkas) return;

            const url = URL.createObjectURL(berkas);
            const img = new Image();
            img.onload = () => {
                gambar = img;
                this.sumber = url;
                this.lebar = img.naturalWidth;
                this.tinggi = img.naturalHeight;
                this.galat = '';
                this.terbuka = true;
                this.tungguTampil();
            };
            img.onerror = () => {
                URL.revokeObjectURL(url);
                this.galat = this.pesanGalat;
            };
            img.src = url;
        },

        // Menunggu modal benar-benar tampil; jika ukuran panggung masih 0, cek lagi di frame berikutnya.
        tungguTampil() {
            const cek = () => {
                if (!this.terbuka) return;
                if (this.$refs.panggung.clientWidth > 0) {
                    this.aturAwal();
                } else {
                    requestAnimationFrame(cek);
                }
            };
            requestAnimationFrame(cek);
        },

        aturAwal() {
            this.S = this.$refs.panggung.clientWidth;
            this.D = this.S * RASIO_LINGKARAN;
            // Skala awal: lingkaran tepat terisi, foto tetap terlihat di luar lingkaran.
            this.dasar = Math.max(this.D / this.lebar, this.D / this.tinggi);
            this.zoom = MIN_ZOOM;
            this.skala = this.dasar;
            this.x = this.S / 2 - (this.lebar * this.skala) / 2;
            this.y = this.S / 2 - (this.tinggi * this.skala) / 2;
            this.jepit();
        },

        // Mengatur zoom dengan titik pusat (fx, fy) dalam koordinat panggung.
        atur(z, fx, fy) {
            const z2 = Math.min(MAKS_ZOOM, Math.max(MIN_ZOOM, z));
            const ix = (fx - this.x) / this.skala;
            const iy = (fy - this.y) / this.skala;
            this.zoom = z2;
            this.skala = this.dasar * z2;
            this.x = fx - ix * this.skala;
            this.y = fy - iy * this.skala;
            this.jepit();
        },

        zoomMasuk() {
            this.atur(this.zoom + 0.25, this.S / 2, this.S / 2);
        },

        zoomKeluar() {
            this.atur(this.zoom - 0.25, this.S / 2, this.S / 2);
        },

        // Gambar harus selalu menutupi seluruh lingkaran crop.
        jepit() {
            const kiri = this.S / 2 - this.D / 2;
            const kanan = this.S / 2 + this.D / 2;
            const atas = this.S / 2 - this.D / 2;
            const bawah = this.S / 2 + this.D / 2;
            this.x = Math.min(kiri, Math.max(kanan - this.lebar * this.skala, this.x));
            this.y = Math.min(atas, Math.max(bawah - this.tinggi * this.skala, this.y));
        },

        jarakCubitHitung() {
            const [a, b] = Array.from(penunjuk.values());
            return Math.hypot(a.x - b.x, a.y - b.y);
        },

        titikTengahCubit() {
            const [a, b] = Array.from(penunjuk.values());
            const rect = this.$refs.panggung.getBoundingClientRect();
            return {
                x: (a.x + b.x) / 2 - rect.left,
                y: (a.y + b.y) / 2 - rect.top,
            };
        },

        tekan(e) {
            if (!gambar) return;
            e.currentTarget.setPointerCapture(e.pointerId);
            penunjuk.set(e.pointerId, { x: e.clientX, y: e.clientY });
            if (penunjuk.size === 2) {
                jarakCubit = this.jarakCubitHitung();
            }
        },

        geser(e) {
            if (!penunjuk.has(e.pointerId)) return;
            const sebelum = penunjuk.get(e.pointerId);
            penunjuk.set(e.pointerId, { x: e.clientX, y: e.clientY });

            if (penunjuk.size === 1) {
                this.x += e.clientX - sebelum.x;
                this.y += e.clientY - sebelum.y;
                this.jepit();
            } else if (penunjuk.size === 2) {
                const jarakBaru = this.jarakCubitHitung();
                if (jarakCubit > 0) {
                    const pusat = this.titikTengahCubit();
                    this.atur(this.zoom * (jarakBaru / jarakCubit), pusat.x, pusat.y);
                }
                jarakCubit = jarakBaru;
            }
        },

        lepas(e) {
            penunjuk.delete(e.pointerId);
            if (penunjuk.size < 2) {
                jarakCubit = 0;
            }
        },

        async simpan() {
            if (!gambar) return;

            const kanvas = document.createElement('canvas');
            kanvas.width = KELUARAN;
            kanvas.height = KELUARAN;
            const ctx = kanvas.getContext('2d');
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, KELUARAN, KELUARAN);

            // Area lingkaran dihitung ulang ke koordinat gambar asli.
            const kiri = this.S / 2 - this.D / 2;
            const atas = this.S / 2 - this.D / 2;
            const sx = (kiri - this.x) / this.skala;
            const sy = (atas - this.y) / this.skala;
            const sisi = this.D / this.skala;
            ctx.drawImage(gambar, sx, sy, sisi, sisi, 0, 0, KELUARAN, KELUARAN);

            const blob = await new Promise((resolve) => kanvas.toBlob(resolve, 'image/jpeg', 0.92));
            const dt = new DataTransfer();
            dt.items.add(new File([blob], 'foto-profil.jpg', { type: 'image/jpeg' }));
            this.$refs.fileHasil.files = dt.files;

            this.tutup();
            this.$refs.formFoto.requestSubmit();
        },

        batal() {
            this.tutup();
        },

        tutup() {
            this.terbuka = false;
            if (this.sumber) {
                URL.revokeObjectURL(this.sumber);
                this.sumber = null;
            }
            gambar = null;
            penunjuk.clear();
            jarakCubit = 0;
        },
    };
});

Alpine.start();