# Campushub

Campushub adalah platform forum dan informasi kampus untuk mahasiswa. Pengguna dapat membagikan postingan, berdiskusi di forum kampus dan kota, mengikuti event, serta melaporkan konten yang melanggar aturan. Admin memiliki panel khusus untuk moderasi, pengelolaan pengguna, dan pengelolaan wilayah (kota dan kampus).

> **Status: Dalam pengembangan.** Sebagian fitur sudah berjalan dengan database, sedangkan sebagian halaman masih menampilkan data contoh. Lihat [Status Fitur](#status-fitur).

## Daftar Isi

- [Fitur](#fitur)
- [Status Fitur](#status-fitur)
- [Teknologi](#teknologi)
- [Persyaratan](#persyaratan)
- [Instalasi](#instalasi)
- [Konfigurasi](#konfigurasi)
- [Akun Admin](#akun-admin)
- [Menjalankan Test](#menjalankan-test)
- [Struktur Proyek](#struktur-proyek)
- [Kontribusi](#kontribusi)
- [Lisensi](#lisensi)

## Fitur

**Pengguna**

- Registrasi, login, verifikasi email, dan reset kata sandi
- Membuat, mengedit, dan menghapus postingan
- **Tanya-jawab kampus:** tandai postingan sebagai *Pertanyaan*, beri topik (akademik, beasiswa, UKT, kos, magang, dan lainnya), lalu tandai balasan yang paling membantu sebagai *Jawaban Terbantu*. Penjawab mendapat notifikasi, dan jawabannya diringkas di bagian atas halaman pertanyaan
- Filter feed berdasarkan topik, hanya pertanyaan, atau pertanyaan yang belum terjawab, sehingga mahasiswa yang ingin membantu mudah menemukannya
- Menyukai dan berkomentar pada postingan
- Forum berdasarkan kampus dan kota, dengan filter
- Melihat dan mengikuti event, termasuk menyukai dan berkomentar
- Pencarian konten, dengan riwayat pencarian terakhir yang tampil saat kolom pencarian kosong
- Melaporkan postingan yang melanggar aturan
- Mengajukan banding jika postingan dihapus atau akun dibekukan
- Notifikasi dalam aplikasi (balasan komentar dan peringatan admin), tanpa refresh halaman
- Profil dan pengaturan (notifikasi, tema, privasi)

**Admin**

- Dashboard ringkasan
- Moderasi postingan dan komentar
- Penanganan laporan dari pengguna
- Pengelolaan pengguna: membekukan, menghapus, dan mengaktifkan kembali akun
- Peninjauan dan keputusan banding
- Pengelolaan kota dan kampus
- Statistik

## Status Fitur

| Bagian | Status | Keterangan |
|---|---|---|
| Autentikasi | Berjalan | Menggunakan database |
| Profil dan pengaturan | Berjalan | Menggunakan database |
| Panel admin | Berjalan | Menggunakan database |
| Laporan dan banding | Berjalan | Menggunakan database |
| Tanya-jawab (pertanyaan, topik, jawaban terbantu) | Berjalan | Menggunakan database. Topik didefinisikan di `config/akademik.php`, labelnya di `lang/*/app.php` (awalan `tj_topik_`) |
| Notifikasi dalam aplikasi | Berjalan | Browser memeriksa notifikasi baru setiap 5 detik, memperbarui badge, dan menampilkan toast tanpa refresh halaman |
| Membuat dan mengedit postingan | Sebagian | Tersimpan ke database, tetapi halaman daftar dan detail masih memakai data contoh |
| Forum kampus dan kota | Data contoh | Menggunakan `app/Support/DummyData.php` |
| Event | Data contoh | Menggunakan `app/Support/DummyData.php` |
| Pencarian | Data contoh | Menggunakan `app/Support/DummyData.php` |
| Riwayat pencarian | Berjalan | Disimpan di `localStorage` browser, terpisah per akun dan tidak tersinkron antar perangkat |
| Halaman akun dan profil pengguna lain | Data contoh | Menggunakan `app/Support/DummyData.php` |

## Teknologi

- **Backend:** Laravel 13, PHP 8.4+
- **Frontend:** Blade, Tailwind CSS 4, Alpine.js, Vite
- **Database:** SQLite (bawaan), dapat diganti MySQL atau PostgreSQL
- **Testing:** Pest dan PHPUnit

## Persyaratan

- PHP 8.4 atau lebih baru, dengan ekstensi `pdo_sqlite`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, dan `curl`
- Composer
- Node.js dan npm

## Instalasi

1. Clone repositori dan masuk ke folder proyek.

   ```bash
   git clone https://github.com/Andreaslebew/campushub-app.git
   cd campushub-app
   ```

2. Instal dependensi PHP.

   ```bash
   composer install
   ```

3. Salin file konfigurasi lingkungan dan buat kunci aplikasi.

   ```bash
   cp .env.example .env          # Windows CMD: copy .env.example .env
   php artisan key:generate
   ```

4. Buat file database SQLite.

   ```bash
   touch database/database.sqlite   # Windows CMD: type nul > database\database.sqlite
   ```

5. Jalankan migrasi. Data contoh bersifat opsional.

   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. Instal dan build aset frontend.

   ```bash
   npm install --ignore-scripts
   npm run build
   ```

7. Jalankan server pengembangan.

   ```bash
   php artisan serve
   ```

   Buka `http://localhost:8000` di browser.

Untuk pengembangan dengan pembaruan otomatis pada CSS dan JavaScript, jalankan `npm run dev` di terminal terpisah. Jika aplikasi memakai unggahan file, jalankan juga `php artisan storage:link`.

## Konfigurasi

Variabel berikut dapat diatur di file `.env`.

| Variabel | Keterangan | Default |
|---|---|---|
| `ADMIN_EMAIL` | Email akun admin yang dibuat oleh migrasi | `admin@campushub.test` |
| `ADMIN_PASSWORD` | Kata sandi akun admin | `ganti-kata-sandi-ini` |
| `DB_CONNECTION` | Jenis database | `sqlite` |

Isi `ADMIN_EMAIL` dan `ADMIN_PASSWORD` sebelum menjalankan `php artisan migrate`. Akun admin hanya dibuat saat migrasi dijalankan, sehingga perubahan setelahnya tidak otomatis memperbarui akun yang sudah ada.

Tambahkan kedua variabel admin ke `.env.example` agar terlihat saat instalasi:

```env
ADMIN_EMAIL=admin@campushub.test
ADMIN_PASSWORD=ganti-kata-sandi-ini
```

## Akun Admin

Setelah login, admin dapat mengakses panel di `/admin`.

Akun admin dibuat oleh migrasi menggunakan `ADMIN_EMAIL` dan `ADMIN_PASSWORD` dari `.env`.

Akun contoh dari `php artisan db:seed` (akun mahasiswa biasa, bukan admin):

- Email: `demo@campushub.test`
- Kata sandi: `password`

**Jangan gunakan kata sandi default pada lingkungan yang dapat diakses publik.**

## Menjalankan Test

```bash
php artisan test
```

Test berada di `tests/Feature` dan mencakup autentikasi, profil, filter forum, moderasi admin, pengelolaan wilayah, dan statistik. Cakupan banding masih terbatas dan perlu ditambah.

## Struktur Proyek

```
app/
├── Http/Controllers/       Logika halaman pengguna dan admin
├── Http/Middleware/        AdminOnly, CekStatusAkun, AturBahasa
├── Models/                 Post, User, Kampus, Kota, LaporanPost, Notifikasi, dan lainnya
└── Support/DummyData.php   Data contoh sementara
config/akademik.php         Daftar program studi dan topik tanya-jawab
database/
├── migrations/             Struktur tabel dan akun admin
└── seeders/                Data contoh
resources/views/            Tampilan Blade, termasuk folder admin/
routes/web.php              Seluruh rute aplikasi
tests/Feature/              Test otomatis
```

## Kontribusi

Kontribusi diterima melalui *issue* dan *pull request*. Sebelum membuka *pull request*, pastikan `php artisan test` berjalan tanpa kegagalan.

## Lisensi

Proyek ini dilisensikan di bawah [PolyForm Noncommercial License 1.0.0](LICENSE).

Anda boleh menggunakan, menyalin, mengubah, dan membagikan kode ini untuk tujuan non-komersial, misalnya pembelajaran, penelitian, dan proyek pribadi. Penggunaan komersial memerlukan izin tertulis dari pemilik hak cipta.

Lisensi ini bukan lisensi open source menurut definisi OSI karena membatasi penggunaan komersial.

Required Notice: Copyright 2026 Andreas
