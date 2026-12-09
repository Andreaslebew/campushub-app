<?php

namespace Database\Seeders\Support;

use DateTimeImmutable;

/**
 * Sumber teks dan angka untuk data contoh. Teks postingan, komentar, dan balasan dibuat per utas,
 * sehingga isinya saling terhubung. Utas dari AI dipakai jika tersedia, dan pola lokal dipakai jika tidak.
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
    private const JENIS_LOMBA = ['Karya Tulis Ilmiah', 'Poster Ilmiah', 'Desain Poster', 'Pidato Bahasa Inggris', 'Coding', 'Debat Konstitusi', 'Fotografi'];
    private const OLAHRAGA = ['Futsal', 'Badminton', 'Basket', 'Voli', 'Catur', 'Tenis Meja'];
    private const TEMA_SOSIAL = ['Lingkungan', 'Pendidikan Anak', 'Literasi', 'Kesehatan Masyarakat'];
    private const KOMUNITAS = ['Pelari', 'Penulis', 'Pecinta Kopi', 'Fotografer Jalanan', 'Pegiat Lingkungan', 'Gamer'];
    private const PEMBICARA = ['praktisi dari industri', 'dosen tamu', 'alumni berprestasi', 'komunitas profesional'];
    private const BENEFIT = ['sertifikat', 'modul materi', 'doorprize menarik', 'konsumsi ringan', 'kesempatan jejaring', 'poin kegiatan kemahasiswaan'];
    private const WAKTU = ['08.00 - 12.00 WIB', '09.00 - 11.30 WIB', '13.00 - 16.00 WIB', '13.30 - 15.30 WIB', '19.00 - 21.30 WIB', 'Sepanjang hari', '09.00 - 17.00 WIB'];
    private const BIAYA = ['Gratis', 'Rp 10.000', 'Rp 25.000', 'Rp 50.000', 'Rp 75.000', 'Rp 100.000', 'Rp 150.000'];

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

    /**
     * Percakapan yang sesuai dengan setiap pola postingan kampus. Setiap pola punya dua percakapan,
     * dan setiap percakapan berisi komentar, balasan, lalu balasan lanjutan.
     */
    private const DIALOG_POST_KAMPUS = [
        [['Saya sudah selesai bagian {topik}-nya. Mau saya kirim contohnya?', 'Boleh banget, kirim ke DM ya, terima kasih!', 'Nanti saya kirim setelah makan siang.'], ['Materi {topik} di {matkul} paling sering keluar di UAS, jadi perhatikan itu.', 'Oh iya, berarti saya fokus di situ dulu.', 'Betul, latihan soal tahun lalu juga membantu.']],
        [['Belum kelihatan juga di portal saya, kemarin masih kosong.', 'Coba cek lagi sore ini, biasanya diumumkan setelah jam kerja.', 'Sip, nanti saya cek lagi dan kabari di sini.'], ['Jadwal {acara} katanya diumumkan lewat pengumuman di {tempat}.', 'Makasih infonya, berarti perlu datang langsung ya?', 'Iya, sekalian tanya bagian administrasinya.']],
        [['Saya tertarik! Saya bisa bagian presentasi atau laporannya.', 'Mantap, kita kumpul hari {hari} di {tempat} ya?', 'Oke, nanti saya bikin grup chat-nya.'], ['Saya juga mau ikut, tapi hari {hari} saya ada kuliah sampai sore.', 'Tidak apa, kita bisa atur sesi online dulu.', 'Siap, nanti dibagi jadwalnya.']],
        [['Coba datang langsung pas jam istirahat, biasanya beliau lebih santai.', 'Kalau lewat email juga bisa, tapi judulnya harus jelas.', 'Makasih tipsnya, saya coba dua-duanya.'], ['Saya pernah bimbingan lewat asisten dosen, responsnya lumayan cepat.', 'Berarti tanya asistennya dulu ya?', 'Iya, asistennya biasanya bisa bantu soal {bagian}.']],
        [['Caranya lewat portal dulu, lalu bawa berkas ke {tempat}.', 'Berkasnya apa saja ya? Saya belum pernah.', 'Biasanya fotokopi KTM dan formulir yang sudah ditandatangani.'], ['Saya juga bingung soal {bagian}, sudah tanya ke bagian akademik?', 'Belum, nanti saya coba ke sana besok.', 'Coba datang pagi, antreannya lebih sebentar.']],
        [['Saya mau! Jam berapa rencananya?', 'Sore saja, setelah kelas selesai.', 'Oke, saya bawa slide yang sudah jadi.'], ['Latihan bareng sangat membantu, terutama untuk mengatur waktu presentasi.', 'Betul, kita bisa simulasi tanya jawab juga.', 'Setuju, saya juga minta teman kelas jadi penonton.']],
        [['Biasanya tutup jam 9 malam, tapi bisa berubah saat ujian.', 'Oh, berarti cukup untuk ngerjain tugas sebentar.', 'Iya, datang sebelum jam 8 lebih aman.'], ['Saya kemarin pulang jam 8, belum ada pengumuman perubahan.', 'Berarti sebaiknya cek grup kampus dulu.', 'Betul, infonya biasanya ada di sana.']],
        [['Pendaftarannya sampai akhir bulan, kalau tidak salah.', 'Persyaratannya apa saja? Makalah atau abstrak dulu?', 'Abstrak dulu, lalu makalah lengkap setelah lolos seleksi.'], ['Saya mau ikut, tapi takut tidak sempat kalau deadline-nya dekat.', 'Coba mulai dari abstrak, itu tidak terlalu berat kok.', 'Makasih sarannya, saya coba mulai minggu ini.']],
        [['Saya punya catatannya, lengkap untuk {matkul}.', 'Boleh banget, kirim fotonya ke grup ya.', 'Siap, nanti saya kirim malam ini.'], ['Saya juga kelewatan pertemuan itu, catatannya sangat membantu.', 'Sama-sama, nanti kita diskusi bareng.', 'Setuju, besok kita ketemu di perpustakaan.']],
        [['Berapa lama masa seleksinya? Saya belum pernah ikut.', 'Biasanya dua tahap: berkas lalu wawancara.', 'Makasih infonya, saya coba daftar.'], ['Saya sudah pernah ikut, kegiatannya seru dan banyak belajar.', 'Berarti tidak sulit untuk pemula ya?', 'Tidak, yang penting aktif dan mau belajar.']],
        [['Kemarin di gedung sebelah, lantai dua.', 'Berarti sekarang di gedung yang sama juga?', 'Sepertinya iya, coba cek papan pengumuman di lobi.'], ['Saya juga bingung, di jadwal masih tertulis ruang lama.', 'Coba tanya dosennya lewat grup kelas.', 'Ide bagus, nanti saya kabari.']],
        [['Coba ke kantin belakang, biasanya masih ada tempat duduk.', 'Menunya di sana apa saja ya?', 'Ada nasi goreng dan soto, harganya terjangkau.'], ['Saya biasanya makan di kafe dekat gerbang, tidak terlalu ramai.', 'Berapa lama jalan kakinya?', 'Sekitar sepuluh menit, lumayan dekat.']],
        [['Saya juga pernah stuck di {bab}, dosen pembimbing memberi contoh yang jelas.', 'Boleh tahu contohnya seperti apa?', 'Biasanya ada tabel perbandingan dan kutipan pendukung.'], ['Coba bahas dulu ke pembimbing, jangan menunggu sampai semua selesai.', 'Iya, dicicil saja tiap minggu.', 'Betul, progres kecil lebih terasa.']],
        [['Ada program magang di perusahaan startup dekat kampus, daftarnya lewat portal karier.', 'Persyaratannya apa ya?', 'Biasanya CV dan portofolio sederhana sudah cukup.'], ['Saya juga cari magang di bidang yang sama, bagi infonya ya.', 'Nanti saya kirim tautannya.', 'Makasih, sangat membantu.']],
        [['Coba perpustakaan lantai tiga, sepi dan nyaman buat ngerjain tugas.', 'Ada colokan listriknya tidak?', 'Ada, cukup banyak di dekat jendela.'], ['Selamat datang di kampus! Kalau butuh teman ngerjain tugas, bilang saja.', 'Terima kasih, saya mau coba hari ini.', 'Sama-sama, semoga betah ya.']],
        [['Saya dapat info dari dosen kemarin, kelasnya dipindah ke minggu depan.', 'Oh, berarti kelas hari ini memang batal ya?', 'Iya, konfirmasi lagi di grup supaya pasti.'], ['Saya sudah sampai kampus dan kelasnya ternyata kosong.', 'Sayang sekali, lain kali cek grup dulu.', 'Betul, saya juga harus lebih teliti.']],
        [['Bisa lewat bank dan aplikasi, asal kode pembayarannya benar.', 'Kode pembayaran dari portal mahasiswa ya?', 'Betul, cek di menu tagihan.'], ['Saya kemarin bayar lewat bank, prosesnya lancar.', 'Berarti aman untuk hari ini juga?', 'Aman, tapi simpan bukti pembayarannya.']],
        [['Untuk umum boleh, cuma harus tunjukkan KTP di pintu masuk.', 'Biaya masuknya berapa ya?', 'Gratis untuk pengunjung biasa.'], ['Saya pernah ke sana bareng teman dari kampus lain, tidak ada masalah.', 'Makasih, berarti boleh ajak teman ya.', 'Boleh, asal sopan dan jaga kebersihan.']],
    ];

    /** Percakapan yang sesuai dengan setiap pola postingan kota. */
    private const DIALOG_POST_KOTA = [
        [['Coba kafe dekat pasar, Wi-Fi-nya cepat dan tidak ramai.', 'Jam bukanya sampai malam?', 'Biasanya tutup jam 10, cukup untuk ngerjain tugas.'], ['Saya suka yang dekat {area}, kopinya enak dan tempatnya nyaman.', 'Harganya kira-kira berapa?', 'Sekitar belasan ribu per gelas, masih wajar.']],
        [['Dari {area} naik angkot warna biru, lalu turun di depan kampus.', 'Berapa lama perjalanannya?', 'Sekitar dua puluh menit kalau tidak macet.'], ['Saya biasanya naik ojek online dari sana, lebih cepat.', 'Biayanya berapa?', 'Kurang lebih sepuluh ribu, tergantung jam.']],
        [['Di {area} banyak kos putra dan putri, coba cek grup info kos.', 'Kisarannya berapa ya?', 'Kamar kecil dengan kamar mandi dalam sekitar satu juta sampai satu setengah juta.'], ['Saya pernah tinggal di sana, listriknya sudah termasuk.', 'Air juga sudah termasuk?', 'Sepertinya termasuk, tapi tanya dulu ke pemilik kosnya.']],
        [['Ada, biasanya di pusat kota sampai jam 10 pagi.', 'Lokasinya di jalan utama ya?', 'Iya, dekat alun-alun.'], ['Saya mau ikut bareng teman lari pagi, ajak sekalian yuk.', 'Boleh, kita ketemu di depan alun-alun.', 'Siap, sampai ketemu hari Minggu.']],
        [['Coba laundry dekat gang masuk {area}, selesai dalam sehari.', 'Harga per kilonya berapa?', 'Sekitar enam ribu per kilo, cukup murah.'], ['Saya pernah pakai, bersih dan wangi.', 'Ada layanan antar jemput?', 'Ada, tapi harus pesan sehari sebelumnya.']],
        [['Ada komunitas lari setiap Minggu pagi di taman kota.', 'Pemula boleh ikut?', 'Boleh banget, ada grup khusus pemula.'], ['Saya baru pindah juga, ikut dong!', 'Nanti saya masukkan ke grupnya.', 'Makasih, semoga bisa ikut minggu ini.']],
        [['Buka dari subuh sampai sekitar jam 10 pagi.', 'Sayurannya masih segar di jam segitu?', 'Masih segar, tapi lebih ramai pagi-pagi.'], ['Saya biasanya beli ikan di sana, harganya lebih murah.', 'Berarti bisa beli untuk seminggu ya?', 'Bisa, tapi simpan di kulkas supaya awet.']],
        [['Coba bengkel dekat simpang {area}, mekaniknya terbuka soal biaya.', 'Ganti oli berapa ya kira-kira?', 'Sekitar lima puluh ribu dengan oli standar.'], ['Saya pernah servis di sana, tidak ada biaya tambahan yang aneh.', 'Bagus, saya mau coba minggu ini.', 'Boleh, bilang saja dari rekomendasi teman.']],
        [['Ada di dekat gerbang {area}, buka sampai jam 11 malam.', 'Bisa print dari flashdisk juga?', 'Bisa, tapi lebih baik bawa file dalam format PDF.'], ['Saya pernah fotokopi skripsi di sana, hasilnya rapi.', 'Harga per lembarnya berapa?', 'Sekitar dua ratus rupiah untuk hitam putih.']],
        [['Ada diskon sepatu di lantai dua sampai akhir pekan ini.', 'Diskonnya berapa persen?', 'Sekitar 30 persen untuk beberapa merek.'], ['Saya mau cari sepatu kuliah, sudah lihat yang mana?', 'Coba yang tipe kanvas, nyaman untuk jalan jauh.', 'Makasih rekomendasinya, nanti saya cek.']],
        [['Coba lewat jalan belakang pasar, biasanya lebih lancar.', 'Jalannya sempit tidak?', 'Agak sempit, tapi motor bisa lewat.'], ['Saya tadi juga kena macet di sana, sekitar satu jam.', 'Wah, lain kali coba jalur itu.', 'Iya, lebih baik berangkat sebelum jam empat.']],
        [['Enak, sambalnya pas dan porsinya besar.', 'Buka jam berapa ya?', 'Buka dari siang sampai malam.'], ['Saya suka nasi campurnya, murah dan mengenyangkan.', 'Harganya berapa?', 'Sekitar sepuluh ribu sampai lima belas ribu.']],
    ];

    /** Percakapan untuk setiap kategori event. */
    private const DIALOG_EVENT = [
        'Seminar' => [['Ada sertifikatnya tidak untuk peserta?', 'Ada, dikirim lewat email setelah acara.', 'Makasih, berarti penting ikut sampai selesai.'], ['Pembicaranya dari industri ya? Siapa saja?', 'Biasanya praktisi dan dosen tamu, nanti diumumkan.', 'Oke, saya tunggu pengumumannya.']],
        'Lomba' => [['Apakah boleh tim beranggotakan dua orang?', 'Boleh, asal semua anggota mahasiswa aktif.', 'Berarti saya cari satu teman dulu.'], ['Biayanya sudah termasuk konsumsi?', 'Tidak, tapi ada snack di sesi pertama.', 'Oke, saya siap bawa bekal.']],
        'Workshop' => [['Kamera pinjamannya tipe apa ya?', 'Kamera mirrorless untuk pemula, sudah termasuk baterai.', 'Perlu bawa memory card sendiri tidak?'], ['Perlu bawa memory card sendiri, panitia tidak menyediakan.', 'Oke, nanti saya siapkan.', 'Sampai jumpa di workshop.']],
        'Webinar' => [['Webinarnya lewat Zoom atau platform lain?', 'Lewat Zoom, tautannya dikirim H-1.', 'Makasih, nanti saya cek emailnya.'], ['Ada sesi tanya jawab tidak?', 'Ada, di akhir acara lewat kolom chat.', 'Bagus, saya mau tanya soal karier.']],
        'Pameran' => [['Pamerannya buka untuk umum juga?', 'Buka untuk umum, masuknya gratis.', 'Mantap, saya ajak teman.'], ['Karya yang dipamerkan dari jurusan apa saja?', 'Dari berbagai UKM dan jurusan.', 'Wah, saya mau lihat karya fotografinya.']],
        'Olahraga' => [['Pendaftarannya per tim atau individu?', 'Per tim, minimal lima orang.', 'Berarti saya cari teman satu tim.'], ['Ada hadiah untuk juara?', 'Ada piala dan uang pembinaan.', 'Semangat, saya ikut kalau dapat tim.']],
        'Sosial' => [['Kegiatannya perlu bawa apa saja?', 'Bawa sarung tangan dan masker, sisanya disediakan.', 'Oke, saya siapkan.'], ['Apakah boleh ikut tanpa daftar dulu?', 'Sebaiknya daftar supaya panitia bisa atur tim.', 'Baik, saya daftar lewat formulir.']],
        'Musik' => [['Tiketnya sudah dijual belum?', 'Sudah, bisa dibeli di sekretariat UKM.', 'Harganya berapa ya?'], ['Penampilnya band dari kampus juga?', 'Iya, dan ada tamu dari luar.', 'Seru, saya ajak teman satu jurusan.']],
        'Karier' => [['Perusahaan apa saja yang ikut?', 'Ada beberapa startup dan perusahaan besar.', 'Saya mau bawa CV yang sudah diperbarui.'], ['Apakah perlu daftar online dulu?', 'Ya, daftar di portal karier sebelum acara.', 'Oke, saya daftar malam ini.']],
        'Diskusi' => [['Bukunya harus dibaca dulu?', 'Sebaiknya iya, supaya diskusinya nyambung.', 'Buku apa yang dibahas?'], ['Bisa ikut tanpa membaca bukunya?', 'Bisa, tapi lebih seru kalau sudah membaca.', 'Baik, saya coba baca dulu.']],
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

    private const SITUASI_POST = [
        'tanya cara mengatasi masalah saat {urusan} di portal, sudah dicoba tapi tetap gagal',
        'cari satu teman kelompok untuk {matkul} karena anggota lain mundur',
        'bingung karena jadwal {acara} belum keluar, minta info dari yang sudah tahu',
        'mencari tempat belajar di {tempat} karena biasanya penuh, minta alternatif',
        'bertanya materi {topik} yang sering keluar saat ujian {matkul}',
        'menawarkan berbagi catatan {matkul} untuk teman yang tertinggal beberapa pertemuan',
        'kelas {matkul} batal mendadak dan belum ada pengumuman resmi',
        'bertanya rekomendasi bengkel atau servis motor di sekitar {area}',
        'cari kos dekat {area} dengan harga terjangkau, minta info dari yang pernah tinggal di sana',
        'curhat susah dapat jadwal bimbingan skripsi di {bab}',
        'mengumumkan open recruitment {ukm} dan bertanya syarat pendaftarannya',
        'bertanya apakah pembayaran {acara} bisa lewat aplikasi atau harus ke bank',
        'mencari info lomba {topik} yang punya hadiah, minta syarat dan deadline',
        'macet parah di sekitar {area} sore hari, minta jalur alternatif',
        'bertanya laundry atau fotokopi yang cepat dan murah di sekitar {area}',
        'rekomendasi tempat nongkrong yang tenang untuk ngerjain tugas di {area}',
        'mahasiswa baru bertanya cara mengurus {urusan} karena belum pernah',
        'bertanya soal diskon atau promo di {area} untuk kebutuhan kuliah',
    ];

    private const SITUASI_EVENT = [
        'seminar tentang {topik} dengan pembicara praktisi, penanya bertanya soal sertifikat dan lokasi',
        'lomba {jenis}, penanya bertanya soal syarat tim dan apakah boleh individu',
        'workshop {topik} untuk pemula, penanya bertanya soal perlengkapan yang harus dibawa',
        'turnamen {olahraga} antar fakultas, penanya bertanya soal pendaftaran tim dan biaya',
        'kegiatan bakti sosial bertema {tema}, penanya bertanya jadwal dan apa yang harus disiapkan',
        'konser atau malam musik dari {ukm}, penanya bertanya soal tiket dan jam mulai',
        'job fair atau bursa kerja, penanya bertanya perusahaan apa saja yang ikut dan cara daftar',
        'diskusi buku tentang {topik}, penanya bertanya apakah harus membaca bukunya dulu',
        'webinar daring lewat Zoom, penanya bertanya soal tautan dan sesi tanya jawab',
        'event berbayar, penanya bertanya soal biaya dan apakah konsumsi sudah termasuk',
        'pameran karya dari {ukm}, penanya bertanya apakah umum boleh datang dan gratis atau tidak',
    ];

    /** Data utas dari database/seeders/data/konten.json, dibuat oleh `php artisan konten:ai`. */
    private static ?array $dataAi = null;

    /** Antrean utas AI yang belum dipakai, per jenis. */
    private static array $antrean = [];

    /**
     * Postingan beserta komentarnya. Pola postingan dan percakapannya dipilih bersama,
     * sehingga komentar selalu membahas isi postingan itu.
     *
     * @return array{konten: string, komentar: array<int, array<string, mixed>>}
     */
    public static function utasPost(string $scope, string $kota, string $kampus): array
    {
        $ai = self::ambilUtasAi('utas_post');

        if (is_array($ai) && isset($ai['konten']) && is_string($ai['konten'])) {
            return [
                'konten' => self::isiData(mb_substr(trim($ai['konten']), 0, 500), $kampus, $kota),
                'komentar' => self::isiDataNodes(self::normalisasi($ai['komentar'] ?? []), $kampus, $kota),
            ];
        }

        $v = self::variabel() + ['area' => self::area($kota), 'kota' => $kota, 'kampus' => $kampus];
        $daftarPola = $scope === 'Kampus' ? self::POLA_POST_KAMPUS : self::POLA_POST_KOTA;
        $indeks = random_int(0, count($daftarPola) - 1);
        $dialog = $scope === 'Kampus' ? self::DIALOG_POST_KAMPUS : self::DIALOG_POST_KOTA;

        return [
            'konten' => self::kontenPost($scope, $kota, $kampus, $v, $indeks),
            'komentar' => self::strukturDialog($dialog[$indeks] ?? [], $v, self::jumlahKomentarUtama(false)),
        ];
    }

    /**
     * Atribut event beserta komentarnya. Kategori menentukan percakapan, sehingga komentar sesuai event.
     * Kunci 'komentar' harus dipisahkan sebelum atribut dipakai untuk membuat model Event.
     *
     * @return array<string, mixed>
     */
    public static function utasEvent(string $kampus, string $kota): array
    {
        $ai = self::ambilUtasAi('utas_event');
        $adaAi = is_array($ai) && isset($ai['judul'], $ai['deskripsi']) && is_string($ai['judul']) && is_string($ai['deskripsi']);

        $v = self::variabel() + ['area' => self::area($kota), 'kota' => $kota, 'kampus' => $kampus];

        if ($adaAi && isset($ai['kategori']) && array_key_exists($ai['kategori'], self::JUDUL_EVENT)) {
            $v['kategori'] = $ai['kategori'];
        }

        if (! $adaAi) {
            $v['kategori'] = self::pilih(array_keys(self::JUDUL_EVENT));
        }

        $atribut = self::atributEvent(
            $kampus,
            $kota,
            $adaAi ? self::isiData(mb_substr(trim($ai['judul']), 0, 150), $kampus, $kota) : null,
            $adaAi ? self::isiData(mb_substr(trim($ai['deskripsi']), 0, 1000), $kampus, $kota) : null,
            $v,
        );

        $atribut['komentar'] = $adaAi
            ? self::isiDataNodes(self::normalisasi($ai['komentar'] ?? []), $kampus, $kota)
            : self::strukturDialog(self::DIALOG_EVENT[$v['kategori']] ?? [], $v, self::jumlahKomentarUtama(true));

        return $atribut;
    }

    /** Teks postingan saja, untuk factory. Kota dan kampus punya nilai cadangan. */
    public static function kontenPost(string $scope, ?string $kota = null, ?string $kampus = null, array $v = [], ?int $indeks = null): string
    {
        $kota ??= 'Malang';
        $kampus ??= 'Universitas Brawijaya';
        $v = $v + self::variabel();

        $daftarPola = $scope === 'Kampus' ? self::POLA_POST_KAMPUS : self::POLA_POST_KOTA;
        $pola = $daftarPola[$indeks ?? random_int(0, count($daftarPola) - 1)];

        $teks = strtr($pola, [
            '{matkul}' => $v['matkul'],
            '{topik}' => mb_strtolower($v['topik']),
            '{acara}' => $v['acara'],
            '{ukm}' => $v['ukm'],
            '{tempat}' => $v['tempat'],
            '{hari}' => $v['hari'],
            '{urusan}' => $v['urusan'],
            '{bagian}' => $v['bagian'],
            '{bab}' => $v['bab'],
            '{kampus}' => $kampus,
            '{kota}' => $kota,
            '{area}' => $v['area'] ?? self::area($kota),
        ]);

        $pembuka = self::pilih(['', 'Halo kak, ', 'Teman-teman, ', 'Mau tanya nih, ', 'Sekadar info, ', 'Maaf tanya, ']);
        $penutup = self::pilih(['', ' Terima kasih sebelumnya.', ' Mohon bantuannya ya.', ' Kalau ada yang tahu, kabari ya.', ' Thanks sebelumnya!']);

        return mb_substr($pembuka.($pembuka === '' ? $teks : lcfirst($teks)).$penutup, 0, 500);
    }

    /**
     * Mengubah satu percakapan (komentar, balasan, balasan lanjutan) menjadi node komentar.
     * Setiap percakapan dipakai sebagai satu komentar utama dengan rantai balasannya.
     *
     * @param  array<int, array<int, string>>  $dialog
     * @return array<int, array{isi: string, balasan: array}>
     */
    private static function strukturDialog(array $dialog, array $v, int $jumlah): array
    {
        if ($jumlah <= 0 || $dialog === []) {
            return [];
        }

        shuffle($dialog);
        $hasil = [];

        foreach (array_slice($dialog, 0, min($jumlah, count($dialog))) as $baris) {
            $hasil = array_merge($hasil, self::rantai($baris, $v, 0));
        }

        return $hasil;
    }

    /** @return array<int, array{isi: string, balasan: array}> */
    private static function rantai(array $baris, array $v, int $i): array
    {
        if (! isset($baris[$i])) {
            return [];
        }

        return [[
            'isi' => self::isiDialog($baris[$i], $v),
            'balasan' => self::rantai($baris, $v, $i + 1),
        ]];
    }

    private static function isiDialog(string $teks, array $v): string
    {
        return strtr($teks, [
            '{topik}' => mb_strtolower($v['topik']),
            '{matkul}' => $v['matkul'],
            '{tempat}' => $v['tempat'],
            '{ukm}' => $v['ukm'],
            '{bagian}' => $v['bagian'],
            '{hari}' => $v['hari'],
            '{acara}' => $v['acara'],
            '{bab}' => $v['bab'],
            '{urusan}' => $v['urusan'],
            '{kota}' => $v['kota'] ?? 'Malang',
            '{kampus}' => $v['kampus'] ?? 'kampus',
            '{area}' => $v['area'] ?? 'sekitar sini',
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
     * Atribut event. Judul, deskripsi, dan kategori memakai topik yang sama. Bila judul dan deskripsi
     * dari AI tersedia, keduanya dipakai.
     *
     * @return array<string, mixed>
     */
    public static function atributEvent(string $kampus, string $kota, ?string $judulAi = null, ?string $deskripsiAi = null, array $v = []): array
    {
        $v = $v + self::variabel() + ['area' => self::area($kota)];

        $kategori = $v['kategori'] ?? self::pilih(array_keys(self::JUDUL_EVENT));
        $scope = random_int(1, 100) <= 60 ? 'Kampus' : 'Umum';

        $judul = $judulAi ?? strtr(self::pilih(self::JUDUL_EVENT[$kategori]), [
            '{topik}' => $v['topik'],
            '{jenis}' => $v['jenis'],
            '{olahraga}' => $v['olahraga'],
            '{tema}' => $v['tema'],
            '{ukm}' => $v['ukm'],
            '{kampus}' => $kampus,
            '{kota}' => $kota,
            '{area}' => $v['area'],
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

        if ($deskripsiAi !== null) {
            $deskripsi = $deskripsiAi;
        } else {
            $audiens = $scope === 'Kampus' ? 'mahasiswa '.$kampus : 'mahasiswa dan umum di '.$kota;
            $deskripsi = strtr(self::pilih(self::POLA_DESKRIPSI), [
                '{kategori}' => mb_strtolower($kategori),
                '{audiens}' => $audiens,
                '{benefit}' => self::pilih(self::BENEFIT),
                '{pembicara}' => self::pilih(self::PEMBICARA),
                '{topik}' => mb_strtolower($v['topik']),
            ]).' '.self::pilih(self::POLA_DESKRIPSI_TAMBAHAN);
            $deskripsi = mb_substr($deskripsi, 0, 1000);
        }

        return [
            'judul' => $judul,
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
            'deskripsi' => $deskripsi,
            'status' => $status,
        ];
    }

    /**
     * Membuang node yang tidak valid dari data AI dan membatasi panjang serta kedalamannya.
     *
     * @return array<int, array{isi: string, balasan: array}>
     */
    public static function normalisasi(mixed $nodes, int $kedalaman = 0): array
    {
        if (! is_array($nodes) || $kedalaman > 4) {
            return [];
        }

        $hasil = [];

        foreach (array_slice($nodes, 0, 12) as $node) {
            if (! is_array($node) || ! isset($node['isi']) || ! is_string($node['isi']) || trim($node['isi']) === '') {
                continue;
            }

            $hasil[] = [
                'isi' => mb_substr(trim($node['isi']), 0, 500),
                'balasan' => self::normalisasi($node['balasan'] ?? [], $kedalaman + 1),
            ];
        }

        return $hasil;
    }

    /**
     * Satu situasi percakapan acak, untuk diberikan ke AI agar setiap utas berbeda topiknya.
     * Situasi dibuat dari daftar yang sudah ada, dengan topik yang juga dipilih acak.
     */
    public static function petunjuk(bool $event): string
    {
        $v = self::variabel();
        $daftar = $event ? self::SITUASI_EVENT : self::SITUASI_POST;

        return strtr(self::pilih($daftar), [
            '{matkul}' => $v['matkul'],
            '{topik}' => mb_strtolower($v['topik']),
            '{acara}' => $v['acara'],
            '{ukm}' => $v['ukm'],
            '{tempat}' => $v['tempat'],
            '{urusan}' => $v['urusan'],
            '{bagian}' => $v['bagian'],
            '{bab}' => $v['bab'],
            '{area}' => self::area('Malang'),
            '{jenis}' => $v['jenis'],
            '{olahraga}' => mb_strtolower($v['olahraga']),
            '{tema}' => mb_strtolower($v['tema']),
        ]);
    }

    /** Mengganti {kampus} dan {kota} dengan nama kampus dan kota penulis. */
    public static function isiData(string $teks, string $kampus, string $kota): string
    {
        return strtr($teks, ['{kampus}' => $kampus, '{kota}' => $kota]);
    }

    /**
     * @param  array<int, array{isi: string, balasan: array}>  $nodes
     * @return array<int, array{isi: string, balasan: array}>
     */
    public static function isiDataNodes(array $nodes, string $kampus, string $kota): array
    {
        return array_map(fn (array $node) => [
            'isi' => self::isiData($node['isi'], $kampus, $kota),
            'balasan' => self::isiDataNodes($node['balasan'], $kampus, $kota),
        ], $nodes);
    }

    /** Ambil satu utas dari hasil AI yang belum dipakai, atau null jika sudah habis. */
    private static function ambilUtasAi(string $jenis): ?array
    {
        if (! isset(self::$antrean[$jenis])) {
            $antrean = self::dataAi()[$jenis] ?? [];
            shuffle($antrean);
            self::$antrean[$jenis] = $antrean;
        }

        $utas = array_shift(self::$antrean[$jenis]);

        return is_array($utas) ? $utas : null;
    }

    /** @return array<string, mixed> */
    private static function dataAi(): array
    {
        if (self::$dataAi === null) {
            $berkas = __DIR__.'/../data/konten.json';
            self::$dataAi = is_file($berkas) ? (json_decode((string) file_get_contents($berkas), true) ?: []) : [];
        }

        return self::$dataAi;
    }

    /** Topik yang dipilih sekali untuk satu utas, lalu dipakai di postingan, komentar, dan balasannya. */
    private static function variabel(): array
    {
        return [
            'matkul' => self::pilih(self::MATKUL),
            'topik' => self::pilih(self::TOPIK),
            'acara' => self::pilih(self::ACARA),
            'ukm' => self::pilih(self::UKM),
            'tempat' => self::pilih(self::TEMPAT),
            'hari' => self::pilih(self::HARI),
            'urusan' => self::pilih(self::URUSAN),
            'bagian' => self::pilih(self::BAGIAN),
            'bab' => self::pilih(self::BAB),
            'jenis' => self::pilih(self::JENIS_LOMBA),
            'olahraga' => self::pilih(self::OLAHRAGA),
            'tema' => self::pilih(self::TEMA_SOSIAL),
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
