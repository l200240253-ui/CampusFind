# CampusFind

Aplikasi barang hilang dan temuan di Universitas Muhammadiyah Surakarta. Dibangun dengan Laravel 12, PHP 8.2+, Laravel Breeze untuk autentikasi, Blade, Bootstrap 5.3.8 dan MySQL melalui PDO. Zona waktu aplikasi adalah Asia/Jakarta.

## Menjalankan proyek dari GitHub

Gunakan PHP 8.2 atau lebih baru, Composer 2 dan MySQL di XAMPP. Pada Windows, aktifkan layanan MySQL lalu buka CMD di folder tempat menyimpan proyek. Jalankan perintah berikut satu per satu. Jika sudah mengunduh dan mengekstrak ZIP dari GitHub, buka CMD di folder berisi `artisan` lalu mulai dari `composer install`.

```sh
git clone https://github.com/l200240253-ui/CampusFind.git
cd CampusFind
composer install
php siapkan-demo.php
php artisan serve
```

Buka [CampusFind di komputer ini](http://127.0.0.1:8000). Biarkan terminal terbuka selama demo. Gunakan **Ctrl+C** untuk berhenti. Pada peluncuran berikutnya, cukup aktifkan MySQL lalu jalankan `php artisan serve` dari folder proyek.

Repositori menyertakan `composer.lock`. Folder `vendor` dibuat oleh Composer. Bootstrap, ikon, gambar contoh dan font sudah tersedia di `public/assets`. Proyek ini tidak memerlukan npm. Jangan menaruh seluruh folder proyek di dalam web root Apache.

Saat pertama dijalankan, skrip membuat `.env` dan kunci aplikasi acak, menyiapkan database `campusfind`, menjalankan migrasi, lalu mengisi database kosong. Di peluncuran berikutnya, data yang tersimpan tetap digunakan. Jika ada database lain bernama sama, gunakan nama baru di `.env` sebelum menjalankan demo. Skrip akan berhenti bila tabel yang ada tidak dikenali.

### Akun untuk latihan lokal

| Peran | Email | Kata sandi |
| --- | --- | --- |
| Admin | admin@campusfind.test | Kampus!2026 |
| Mahasiswa pemilik | mahasiswa@campusfind.test | Kampus!2026 |
| Mahasiswa penemu | raka@campusfind.test | Kampus!2026 |

Semua akun, nomor HP, laporan, dan foto contoh adalah data simulasi. Gunakan akun demo hanya di komputer sendiri. Untuk penggunaan bersama, buat instalasi bersih dan akun admin baru.

## Skenario presentasi

1. Buka beranda tanpa masuk. Cari **Earbuds**, gunakan status **Ditemukan**, dan coba filter lokasi **Perpustakaan**. Lihat detail. Kontak penemu dan lokasi penyimpanan tidak ditampilkan kepada publik.
2. Masuk sebagai mahasiswa pemilik. Pada **Earbuds Putih**, klik **Ajukan klaim**. Beri ciri khusus minimal sepuluh karakter atau foto bukti. Simpan lalu buka **Klaim saya**. Klaim berstatus **Menunggu** masih bisa diubah atau dibatalkan.
3. Masuk sebagai admin di jendela privat lain. Buka **Verifikasi klaim**. Periksa bukti, nomor pengaju dan kontak penemu. Gunakan **Tolak** disertai alasan bila bukti belum cukup. Mahasiswa dapat mengajukan kembali.
4. Setelah simulasi serah terima, pilih **Setujui klaim**. Barang berubah menjadi **Dikembalikan**. Muat ulang halaman mahasiswa dan cek riwayat. Klaim lain yang masih menunggu untuk barang ini otomatis ditolak.
5. Coba **Buat Laporan** dari akun mahasiswa untuk membuat laporan hilang dan temuan. Laporan kehilangan dapat ditutup dengan **Barang sudah kembali**. Admin dapat mencatat barang temuan, mengelola kategori, dan menambah atau mengubah akun.

Ada 12 laporan, 8 kategori dan 2 klaim bawaan. Klaim atas **Ransel Biru Dongker** siap diperiksa. **Payung Lipat Biru** memperlihatkan hasil setelah klaim disetujui.

## Instalasi manual

Gunakan PHP 8.2 atau lebih baru dengan PDO MySQL, OpenSSL, Mbstring, Fileinfo, DOM, XML, Ctype dan Tokenizer. Jalankan perintah dari folder yang berisi `artisan`. Bila PHP belum terdaftar di PATH Windows, gunakan `C:\xampp\php\php.exe` sebagai pengganti `php`.

Jalankan `composer install` untuk memasang dependensi dari berkas kunci. Untuk demo lokal dari terminal, lanjutkan dengan dua perintah berikut.

```sh
php siapkan-demo.php
php artisan serve
```

### Instalasi tanpa data simulasi

1. Gunakan folder instalasi dan database baru yang kosong. Contoh pembuatan database melalui tab **SQL** di phpMyAdmin.

```sql
CREATE DATABASE campusfind_baru CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Salin `.env.example` menjadi `.env`. Di Windows CMD gunakan `copy .env.example .env`. Isi koneksi sesuai MySQL lokal. Contoh untuk pengaturan bawaan XAMPP di komputer pribadi.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=campusfind_baru
DB_USERNAME=root
DB_PASSWORD=
```

3. Siapkan aplikasi, kategori awal dan akun admin. Jalankan pembuatan kunci hanya pada instalasi baru. Perintah admin meminta nama, email, HP, dan kata sandi lewat terminal.

```sh
php artisan key:generate
php artisan migrate --seed
php artisan campusfind:admin
php artisan serve
```

Jika mahasiswa akan mendaftar sendiri, gunakan menu **Masuk** lalu **Daftar**. Registrasi umum selalu membuat peran mahasiswa. NIM dan email disimpan secara unik. Integrasi SSO kampus dan verifikasi identitas ke sistem akademik belum tersedia.

## Aturan aplikasi dan lokasi kode

| Kebutuhan | Implementasi |
| --- | --- |
| Registrasi, login, logout dan sesi | Controller dan LoginRequest dari Laravel Breeze, tampilan Blade Bootstrap, middleware auth dan role |
| Laporan hilang | Tabel lost_reports, model LostReport, ReportController, lokasi terakhir, tanggal, jam opsional, foto dan persetujuan berbagi kontak |
| Barang temuan | Tabel found_items, model FoundItem, ReportController, lokasi penemuan dan penyimpanan terpisah |
| Pencarian katalog | CatalogController, pencarian kata kunci, kategori, lokasi, tanggal, status, urutan dan paginasi |
| Klaim kepemilikan | Tabel claims dan ClaimController, keterangan atau foto bukti, perubahan dan pembatalan selama menunggu |
| Verifikasi | Middleware admin, keputusan, waktu, petugas, catatan dan transaksi database dengan penguncian baris |
| Data master | CategoryController dan UserController untuk operasi tambah, lihat, ubah dan hapus |
| Dashboard dan riwayat | Ringkasan untuk setiap peran, tabel activities mencatat tindakan beserta waktu dan pelaksana |

- Rute tersedia di `routes/web.php` dan `routes/auth.php`. Tampilan ada di `resources/views`, aset di `public/assets`, skema dan contoh di `database/migrations` serta `database/seeders`.
- Foto unggahan dibatasi 2 MB per file dalam format JPG, PNG atau WebP. File laporan dan bukti klaim berada di `storage/app/private` dan disajikan lewat controller. Hanya pengaju dan admin dapat membuka bukti. Perintah `storage:link` tidak diperlukan.
- Pelapor hanya bisa mengubah miliknya. Admin dapat mengelola laporan. Laporan temuan dikunci selama verifikasi. Penemu tidak dapat mengklaim barang yang ia laporkan sendiri. Satu akun hanya bisa memiliki satu klaim aktif per barang.
- Laporan yang selesai dan klaim yang sudah diputuskan dipertahankan sebagai riwayat. Laporan yang punya riwayat klaim, kategori yang masih digunakan dan pengguna yang terkait laporan atau klaim tidak dapat dihapus. Admin tidak bisa menghapus atau menurunkan peran akunnya sendiri.
- Untuk laporan hilang, membagikan nomor HP kepada pengguna yang sudah masuk bersifat opsional. Untuk barang temuan, admin menghubungkan penemu dengan pengaju secara manual. Laporan hilang dan temuan tidak dipasangkan otomatis.

## Pengujian

Jalankan `php artisan test` dengan ekstensi `pdo_sqlite` aktif. Konfigurasi PHPUnit mengunci database pengujian ke SQLite di memori. Jangan arahkan pengujian ke database yang berisi data penting. Skenario di `tests/Feature/CampusFindTest.php` membuat dan membongkar tabel uji.

Untuk memeriksa rute gunakan `php artisan route:list --except-vendor`. Untuk memeriksa konfigurasi gunakan `php artisan about`. Untuk menghapus cache konfigurasi setelah penyuntingan `.env`, gunakan `php artisan config:clear`.

## Jika aplikasi belum terbuka

| Gejala | Tindakan |
| --- | --- |
| PHP tidak ditemukan atau terlalu lama | Periksa versi dengan `php -v` dan lokasi PHP di peluncur. Gunakan PHP 8.2 atau lebih baru. |
| MySQL gagal tersambung | Pastikan layanan aktif. Periksa port dan kata sandi di `.env`. Bila port XAMPP 3307, ubah DB_PORT menjadi 3307. |
| Port 8000 terpakai | Setelah penyiapan selesai, jalankan `php artisan serve --port=8001` dan buka alamat yang ditampilkan. |
| Ekstensi PHP tidak aktif | Periksa file aktif lewat `php --ini`, aktifkan ekstensi yang dibutuhkan, lalu jalankan ulang. |
| Gambar tidak masuk | Pastikan ukuran maksimal 2 MB, batas upload PHP mencukupi dan direktori storage dapat ditulis. |
| Data demo belum tersedia sesudah instalasi manual | Hanya pada database lokal yang tidak berisi pengguna, jalankan `php artisan db:seed --class=DemoSeeder`. |
| Konfigurasi lama masih digunakan | Jalankan `php artisan optimize:clear` lalu ulangi peluncuran. |

## Kerja kelompok dan penggunaan bersama

| Penanggung jawab | Bagian yang ditinjau dan diuji |
| --- | --- |
| Ilham | Penyiapan proyek dan basis data, barang temuan, unggah foto, pengajuan dan verifikasi klaim |
| Fernando (Nando) | Registrasi dan login, hak akses, laporan hilang, kategori, tampilan beranda, pencarian dan filter |
| Bersama | Manajemen pengguna, controller laporan, dashboard, riwayat, pengujian, dokumentasi dan tinjauan pull request |

Gunakan `feature/temuan-klaim` dan `feature/hilang-kategori` untuk masing-masing modul. Gabungkan pekerjaan ke `develop` melalui pull request dan gunakan `main` untuk versi stabil. Pembagian ini menyatakan tanggung jawab peninjauan dan integrasi. Lihat commit dan pull request untuk melihat perubahan yang benar-benar dilakukan setiap anggota.

Untuk server kampus, gunakan document root `public`, HTTPS, APP_DEBUG=false, APP_ENV=production, kredensial database khusus, akun admin baru, dan kebijakan retensi bukti. Server `artisan serve` dan akun contoh hanya untuk latihan lokal. Pastikan kebijakan kampus untuk verifikasi NIM dan kontak sudah ditentukan sebelum menggunakan data mahasiswa asli.

Aset lokal menggunakan Bootstrap, Lucide dan Plus Jakarta Sans. Lisensinya tersimpan di `public/assets/vendor`. Ilustrasi dan foto contoh dibuat untuk demonstrasi CampusFind.
