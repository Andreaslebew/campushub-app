<?php

namespace Database\Seeders\Support;

use DateTimeImmutable;

/**
 * Sumber teks dan angka untuk data contoh. Semuanya disusun secara lokal dari pola dan pilihan acak,
 * jadi tidak memakai layanan berbayar dan hasilnya bisa dibuat ulang.
 */
class BankKonten
{
    private const MATKUL = [
        'Algoritma dan Struktur Data', 'Basis Data', 'Pemrograman Web', 'Statistik Bisnis', 'Kalkulus',
        'Pancasila', 'Akuntansi Dasar', 'Hukum Perdata', 'Psikologi Sosial', 'Jaringan Komputer',
        'Sistem Operasi', 'Rekayasa Perangkat Lunak', 'Ekonomi Makro', 'Pemasaran Digital', 'Desain Komunikasi Visual',
    ];

    private const TOPIK = [
        'Kecerdasan Buatan', 'Data Science', 'UI/UX', 'Keuangan Pribadi', 'Kewirausahaan', 'Public Speaking',
        'Desain Grafis', 'Keamanan Siber', 'Jurnalisme Warga', 'Psikologi Remaja', 'Fotografi',
        'Pemasaran Digital', 'Pengembangan Aplikasi Mobile', 'Literasi Digital', 'Riset Kualitatif',
    ];

    private const ACARA = ['KRS', 'UAS', 'UTS', 'beasiswa', 'yudisium', 'KKN', 'pendaftaran wisuda'];
    private const UKM = ['UKM Musik', 'UKM Fotografi', 'UKM Jurnalistik', 'UKM Robotika', 'UKM Pecinta Alam', 'UKM Olahraga', 'Himpunan Mahasiswa'];
    private const TEMPAT = ['perpustakaan pusat', 'kantin fakultas', 'lab komputer', 'masjid kampus', 'co-working space kampus'];
    private const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
    private const URUSAN = ['mengisi KRS', 'mengajukan cuti', 'mengurus legalisir', 'daftar wisuda', 'mengajukan beasiswa'];
    private const BAGIAN = ['pembayaran', 'jadwal', 'syarat dokumen', 'bimbingan', 'pengumpulan tugas'];
    private const BAB = ['Bab 2', 'Bab 3', 'Bab 4'];

    private const AREA = [
        'Malang' => ['Dinoyo', 'Sigura-gura', 'Betek', 'Tlogomas', 'Veteran', 'Lowokwaru', 'Klojen', 'Sukun', 'Blimbing'],
        'Surabaya' => ['Keputih', 'Ketintang', 'Kenjeran', 'Gubeng', 'Wonokromo'],
        'Yogyakarta' => ['Sleman', 'Condongcatur', 'Demangan', 'Babarsari'],
        'Bandung' => ['Dago', 'Ciumbuleuit', 'Cibiru', 'Buahbatu'],
        'Jakarta' => ['Depok', 'Salemba', 'Kebayoran', 'Kemang'],
        'Semarang' => ['Tembalang', 'Sekaran', 'Banyumanik', 'Gajahmungkur'],
    ];

    private const POLA_POST_KAMPUS = [
        'Ada yang sudah ngerjain tugas {matkul} di {kampus}? Boleh bagi gambaran soal {topik} buat belajar bareng.',
        'Jadwal {acara} semester ini sudah keluar belum ya? Di portal saya belum kelihatan.',
        'Lagi cari teman kelompok untuk {matkul}, ada yang tertarik? Minimal bisa kumpul hari {hari}.',
        'Dosen {matkul} susah ditemui kalau mau konsultasi. Ada tips supaya bisa dapat jadwal bimbingan?',
        'Ada yang tahu cara {urusan} yang benar? Saya masih bingung di bagian {bagian}.',
        'Presentasi {matkul} hari {hari} depan, ada yang mau latihan bareng di {tempat}?',
        'Ada yang tahu {tempat} buka sampai jam berapa hari {hari} ini? Mau ngerjain tugas sampai malam.',
        'Info lomba karya tulis tingkat kampus dibuka sampai kapan ya? Persyaratannya apa saja?',
        'Ada yang mau sharing catatan {matkul} minggu lalu? Saya kelewatan dua pertemuan.',
        'Organisasi {ukm} di {kampus} lagi buka open recruitment, ada yang mau gabung bareng?',
        'Ruangan kelas {matkul} hari {hari} pindah ke mana ya? Di jadwal belum tertulis.',
        'Kantin fakultas hari ini penuh banget. Ada rekomendasi tempat makan dekat {kampus}?',
        'Skripsi saya sudah sampai {bab}, tapi masih bingung cara menulis bagian {topik}. Ada yang pernah mengalami?',
        'Ada info magang atau lowongan terkait {topik} yang legit untuk mahasiswa {kampus}?',
        'Baru pindah ke {kampus} semester ini. Ada rekomendasi tempat nongkrong yang enak buat ngerjain tugas?',
        'Kelas {matkul} hari ini batal atau tidak ya? Di grup belum ada kabar.',
        'Pembayaran {acara} hari ini masih bisa lewat bank atau harus lewat aplikasi?',
        'Mau tanya, {tempat} di {kampus} masih buka untuk umum atau khusus mahasiswa?',
    ];

    private const POLA_POST_KOTA = [
        'Rekomendasi kafe yang tenang di {area} buat ngerjain tugas apa ya?',
        'Ada yang tahu rute angkot dari {area} ke kampus sekarang lewat mana?',
        'Lagi cari kos dekat {area} dengan harga yang masuk akal. Ada info dari teman-teman?',
        'Hari Minggu ini ada car free day di {kota} nggak sih? Lokasinya di mana?',
        'Ada yang tahu laundry kiloan yang cepat dan murah di sekitar {area}?',
        'Ada komunitas lari pagi di {kota}? Saya baru pindah dan cari teman olahraga.',
        'Pasar tradisional di {area} buka jam berapa ya? Mau belanja bahan masak untuk akhir pekan.',
        'Ada rekomendasi bengkel motor di {area} yang jujur dan tidak terlalu mahal?',
        'Tempat fotokopi yang buka malam di {area} ada di mana saja?',
        'Lagi ada diskon di mall {kota} nih? Mau cari sepatu untuk kuliah.',
        'Macetnya di sekitar {area} sore ini parah banget. Ada jalur alternatif yang lancar?',
        'Ada yang pernah makan di warung dekat {area}? Katanya enak tapi saya belum pernah coba.',
    ];

    private const KOMENTAR_UTAMA = [
        'Saya bisa ikut, sudah pernah {topik} sebelumnya.',
        'Ini online atau offline ya? Lokasinya di mana?',
        'Boleh tahu jadwal lengkapnya di {tempat} kapan?',
        'Info dari {ukm} biasanya paling cepat, coba cek di sana.',
        'Saya juga penasaran soal {bagian}. Ada yang sudah tanya ke admin?',
        'Wah menarik! Biasanya prosesnya berapa lama?',
        'Kalau akhir pekan biasanya ramai sekali, jadi datang lebih pagi saja.',
        'Saya sudah pernah ikut yang tahun lalu, materinya cukup bagus.',
        'Ada yang tahu kontak panitianya?',
        'Semoga ada info tambahan dari kakak tingkat juga.',
        'Terima kasih sudah share, bermanfaat banget.',
    ];

    private const BALASAN = [
        'Setuju banget!',
        'Coba cek {tempat} dulu, biasanya info lengkapnya ada di sana.',
        'Saya bantu share catatannya nanti malam ya.',
        'Maaf baru lihat, kalau masih butuh saya bisa bantu.',
        'Infonya saya cek di portal jam 9 nanti.',
        'Sama, saya juga bingung soal {bagian}.',
        'Terima kasih infonya, sangat membantu!',
        'Boleh, DM saya ya.',
        'Kayaknya minggu depan masih ada slot, coba tanya langsung ke admin.',
        'Hahaha iya juga sih.',
        'Saya sudah coba dan hasilnya lumayan.',
        'Ikut dong!',
        'Info lanjutannya dong.',
        'Wah menarik, boleh tahu lebih lanjut?',
        'Kalau {matkul} saya dulu pakai catatan dari {ukm}, lumayan membantu.',
        'Betul, itu juga yang saya alami kemarin.',
        'Makasih sudah nanya, saya jadi ikut tahu.',
        'Kalau sempat saya datang juga deh.',
    ];

    /** Peluang (persen) punya balasan dan jumlah maksimal balasan, per kedalaman thread. */
    private const PELUANG_BALASAN = [
        0 => [50, 4],
        1 => [35, 3],
        2 => [25, 2],
        3 => [15, 1],
        4 => [5, 1],
    ];

    private const JUDUL_EVENT = [
        'Seminar' => ['Seminar Nasional {topik}', 'Seminar {topik} untuk Mahasiswa', 'Talkshow {topik} bersama Praktisi'],
        'Lomba' => ['Lomba {jenis} {topik}', 'Kompetisi {jenis} Tingkat Kampus', 'Lomba {jenis} Antar Kampus'],
        'Workshop' => ['Workshop {topik} Dasar', 'Workshop {topik} untuk Pemula', 'Pelatihan {topik} Intensif'],
        'Webinar' => ['Webinar {topik}: Tips dan Strategi', 'Webinar Karier di Bidang {topik}'],
        'Pameran' => ['Pameran Karya {ukm}', 'Pameran {topik} Mahasiswa'],
        'Olahraga' => ['Turnamen {olahraga} Antar Fakultas', 'Turnamen {olahraga} Terbuka', 'Fun Run {kota}'],
        'Sosial' => ['Bakti Sosial {tema}', 'Donor Darah {kampus}', 'Kerja Bakti {area}'],
        'Musik' => ['Konser Akustik {ukm}', 'Malam Musik Mahasiswa {kampus}', 'Jam Session {ukm}'],
        'Karier' => ['Job Fair {kampus}', 'Bursa Kerja {kota}', 'Open Recruitment {ukm}'],
        'Diskusi' => ['Diskusi Buku {topik}', 'Bedah Film {topik}', 'Ngobrol Santai soal {topik}'],
    ];

    private const JENIS_LOMBA = ['Karya Tulis Ilmiah', 'Poster Ilmiah', 'Desain Poster', 'Pidato Bahasa Inggris', 'Coding', 'Debat Konstitusi', 'Fotografi'];
    private const OLAHRAGA = ['Futsal', 'Badminton', 'Basket', 'Voli', 'Catur', 'Tenis Meja'];
    private const TEMA_SOSIAL = ['Lingkungan', 'Pendidikan Anak', 'Literasi', 'Kesehatan Masyarakat'];
    private const KOMUNITAS = ['Pelari', 'Penulis', 'Pecinta Kopi', 'Fotografer Jalanan', 'Pegiat Lingkungan', 'Gamer'];
    private const PEMBICARA = ['praktisi dari industri', 'dosen tamu', 'alumni berprestasi', 'komunitas profesional'];
    private const BENEFIT = ['sertifikat', 'modul materi', 'doorprize menarik', 'konsumsi ringan', 'kesempatan jejaring', 'poin kegiatan kemahasiswaan'];
    private const WAKTU = ['08.00 - 12.00 WIB', '09.00 - 11.30 WIB', '13.00 - 16.00 WIB', '13.30 - 15.30 WIB', '19.00 - 21.30 WIB', 'Sepanjang hari', '09.00 - 17.00 WIB'];
    private const BIAYA = ['Gratis', 'Rp 10.000', 'Rp 25.000', 'Rp 50.000', 'Rp 75.000', 'Rp 100.000', 'Rp 150.000'];

    private const POLA_DESKRIPSI = [
        'Acara {kategori} ini terbuka untuk {audiens}. Peserta akan mendapatkan {benefit} dan kesempatan berdiskusi dengan {pembicara}.',
        'Kegiatan {kategori} tentang {topik} ini dikemas santai dan interaktif, cocok untuk kamu yang ingin menambah wawasan.',
        'Program ini dibuka untuk {audiens} dengan kuota terbatas. Daftar lebih awal supaya tidak kehabisan slot.',
    ];

    private const POLA_DESKRIPSI_TAMBAHAN = [
        'Ada sesi tanya jawab di akhir acara.',
        'Jangan lupa bawa perlengkapan tulis dan laptop jika diperlukan.',
        'Panitia akan membagikan detail pendaftaran di grup resmi.',
        'Acara ini juga bisa jadi bahan portofolio untuk mahasiswa.',
    ];

    /**
     * Pool teks hasil AI dari database/seeders/data/konten.json (dibuat oleh `php artisan konten:ai`).
     * Kosong jika file belum ada, sehingga seeder tetap memakai pola lokal.
     *
     * @return array<int, string>
     */
    private static function poolAi(string $jenis): array
    {
        static $data = null;

        if ($data === null) {
            $berkas = __DIR__.'/../data/konten.json';
            $data = is_file($berkas) ? (json_decode((string) file_get_contents($berkas), true) ?: []) : [];
        }

        return $data[$jenis] ?? [];
    }

    /** Teks postingan sesuai lingkup forum (Kampus atau Kota). Maksimal 500 karakter. */
    public static function kontenPost(string $scope, ?string $kota = null, ?string $kampus = null): string
    {
        $kota ??= 'Malang';
        $kampus ??= 'Universitas Brawijaya';

        $ai = self::poolAi('post');
        if ($ai && random_int(1, 100) <= 70) {
            return mb_substr(self::pilih($ai), 0, 500);
        }

        $pola = $scope === 'Kampus' ? self::POLA_POST_KAMPUS : self::POLA_POST_KOTA;

        $teks = strtr(self::pilih($pola), [
            '{matkul}' => self::pilih(self::MATKUL),
            '{topik}' => mb_strtolower(self::pilih(self::TOPIK)),
            '{acara}' => self::pilih(self::ACARA),
            '{ukm}' => self::pilih(self::UKM),
            '{tempat}' => self::pilih(self::TEMPAT),
            '{hari}' => self::pilih(self::HARI),
            '{urusan}' => self::pilih(self::URUSAN),
            '{bagian}' => self::pilih(self::BAGIAN),
            '{bab}' => self::pilih(self::BAB),
            '{kampus}' => $kampus,
            '{kota}' => $kota,
            '{area}' => self::area($kota),
        ]);

        $pembuka = self::pilih(['', 'Halo kak, ', 'Teman-teman, ', 'Mau tanya nih, ', 'Sekadar info, ', 'Maaf tanya, ']);
        $penutup = self::pilih(['', ' Terima kasih sebelumnya.', ' Mohon bantuannya ya.', ' Kalau ada yang tahu, kabari ya.', ' Thanks sebelumnya!']);

        return mb_substr($pembuka.($pembuka === '' ? $teks : lcfirst($teks)).$penutup, 0, 500);
    }

    /** Teks komentar utama atau balasan. */
    public static function komentar(bool $balasan): string
    {
        $ai = self::poolAi('komentar');
        if ($ai && random_int(1, 100) <= 60) {
            return mb_substr(self::pilih($ai), 0, 500);
        }

        $pola = $balasan ? self::BALASAN : self::KOMENTAR_UTAMA;

        return strtr(self::pilih($pola), [
            '{topik}' => mb_strtolower(self::pilih(self::TOPIK)),
            '{tempat}' => self::pilih(self::TEMPAT),
            '{ukm}' => self::pilih(self::UKM),
            '{bagian}' => self::pilih(self::BAGIAN),
            '{matkul}' => self::pilih(self::MATKUL),
        ]);
    }

    /** Lokasi postingan: sekitar 30% postingan punya lokasi. Mengembalikan [url, nama] atau [null, null]. */
    public static function lokasiPost(string $kota, string $kampus): array
    {
        if (random_int(1, 100) <= 70) {
            return [null, null];
        }

        $nama = self::pilih([
            'Perpustakaan '.$kampus,
            'Kantin '.$kampus,
            'Kafe dekat '.$kampus,
            'Taman '.self::area($kota),
            'Alun-alun Kota '.$kota,
        ]);

        return [self::urlPeta($nama), $nama];
    }

    /**
     * Jumlah balasan untuk komentar pada kedalaman tertentu. Semakin dalam, semakin jarang.
     */
    public static function jumlahBalasan(int $kedalaman): int
    {
        if (! isset(self::PELUANG_BALASAN[$kedalaman])) {
            return 0;
        }

        [$peluang, $maks] = self::PELUANG_BALASAN[$kedalaman];

        return random_int(1, 100) <= $peluang ? random_int(1, $maks) : 0;
    }

    /** Jumlah komentar utama. Postingan dan event punya sebaran yang sedikit berbeda. */
    public static function jumlahKomentarUtama(bool $event): int
    {
        $acak = random_int(1, 100);

        if ($event) {
            return match (true) {
                $acak <= 40 => 0,
                $acak <= 75 => random_int(1, 3),
                default => random_int(4, 6),
            };
        }

        return match (true) {
            $acak <= 35 => 0,
            $acak <= 65 => random_int(1, 3),
            $acak <= 85 => random_int(4, 7),
            default => random_int(8, 12),
        };
    }

    /** Jumlah suka: sebagian besar sedikit, sebagian kecil sangat ramai. */
    public static function jumlahLike(int $jumlahPengguna): int
    {
        $maks = max(0, $jumlahPengguna);
        $acak = random_int(1, 100);

        if ($maks === 0 || $acak <= 30) {
            return 0;
        }
        if ($acak <= 70) {
            return random_int(1, min(10, $maks));
        }
        if ($acak <= 95) {
            return random_int(min(11, $maks), min(35, $maks));
        }

        return random_int(min(36, $maks), min(70, $maks));
    }

    /**
     * Atribut acak sebuah event. Tanggal dihitung dari hari ini, sehingga ada event yang sudah lewat
     * (biasanya ditutup) dan event yang akan datang.
     *
     * @return array<string, mixed>
     */
    public static function eventAcak(string $kampus, string $kota): array
    {
        $kategori = self::pilih(array_keys(self::JUDUL_EVENT));
        $scope = random_int(1, 100) <= 60 ? 'Kampus' : 'Umum';
        $area = self::area($kota);

        $judul = strtr(self::pilih(self::JUDUL_EVENT[$kategori]), [
            '{topik}' => self::pilih(self::TOPIK),
            '{jenis}' => self::pilih(self::JENIS_LOMBA),
            '{olahraga}' => self::pilih(self::OLAHRAGA),
            '{tema}' => self::pilih(self::TEMA_SOSIAL),
            '{ukm}' => self::pilih(self::UKM),
            '{kampus}' => $kampus,
            '{kota}' => $kota,
            '{area}' => $area,
        ]);

        $hariIni = new DateTimeImmutable('today');
        $tanggal = $hariIni->modify(sprintf('%+d days', random_int(-60, 120)));
        $tanggalSelesai = random_int(1, 100) <= 25 ? $tanggal->modify('+'.random_int(1, 3).' days') : null;

        $status = $tanggal < $hariIni
            ? (random_int(1, 100) <= 90 ? 'Ditutup' : 'Dibuka')
            : (random_int(1, 100) <= 92 ? 'Dibuka' : 'Ditutup');

        if (random_int(1, 100) <= 20) {
            $lokasi = 'Daring melalui Zoom';
            $lokasiUrl = null;
        } else {
            $lokasi = $scope === 'Kampus'
                ? self::pilih(['Aula '.$kampus, 'Gedung Serbaguna '.$kampus, 'Ruang Seminar Lt. 3, '.$kampus, 'Lapangan Olahraga '.$kampus])
                : self::pilih(['Alun-alun Kota '.$kota, 'Gedung Serbaguna '.$kota, 'Taman Kota '.$kota]);
            $lokasiUrl = self::urlPeta($lokasi);
        }

        $audiens = $scope === 'Kampus' ? 'mahasiswa '.$kampus : 'mahasiswa dan umum di '.$kota;
        $aiDeskripsi = self::poolAi('deskripsi');
        $deskripsi = ($aiDeskripsi && random_int(1, 100) <= 70)
            ? self::pilih($aiDeskripsi)
            : strtr(self::pilih(self::POLA_DESKRIPSI), [
            '{kategori}' => mb_strtolower($kategori),
            '{audiens}' => $audiens,
            '{benefit}' => self::pilih(self::BENEFIT),
            '{pembicara}' => self::pilih(self::PEMBICARA),
            '{topik}' => mb_strtolower(self::pilih(self::TOPIK)),
        ]).' '.self::pilih(self::POLA_DESKRIPSI_TAMBAHAN);

        return [
            'judul' => mb_substr($judul, 0, 150),
            'penyelenggara' => self::penyelenggara($kampus, $kota),
            'kampus' => $kampus,
            'kota' => $kota,
            'kategori' => $kategori,
            'scope' => $scope,
            'tanggal' => $tanggal->format('Y-m-d'),
            'tanggal_selesai' => $tanggalSelesai?->format('Y-m-d'),
            'waktu' => self::pilih(self::WAKTU),
            'lokasi' => $lokasi,
            'lokasi_url' => $lokasiUrl,
            'biaya' => self::pilih(self::BIAYA),
            'deskripsi' => mb_substr($deskripsi, 0, 1000),
            'status' => $status,
        ];
    }

    private static function penyelenggara(string $kampus, string $kota): string
    {
        return self::pilih([
            'HMIF '.$kampus,
            'BEM '.$kampus,
            self::pilih(self::UKM).' '.$kampus,
            'Komunitas '.$kota.' '.self::pilih(self::KOMUNITAS),
        ]);
    }

    private static function area(string $kota): string
    {
        return self::pilih(self::AREA[$kota] ?? ['pusat kota']);
    }

    private static function urlPeta(string $teks): string
    {
        return 'https://www.google.com/maps/search/?api=1&query='.urlencode($teks);
    }

    /** @param  array<int, mixed>  $pilihan */
    private static function pilih(array $pilihan): mixed
    {
        return $pilihan[array_rand($pilihan)];
    }
}
