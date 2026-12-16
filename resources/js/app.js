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

Alpine.start();