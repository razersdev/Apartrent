# ApartRent — Apartment Rental Management System

Repositori: `https://github.com/razersdev/Apartrent`

Sistem manajemen sewa apartemen berbasis PHP 8 (PDO + MySQL) dengan tiga peran pengguna:
**Administrator**, **Pengelola**, dan **Penyewa**. Pembayaran mendukung pencatatan manual
(Tunai/Transfer) oleh Pengelola dan pembayaran online melalui **Midtrans Snap** untuk Penyewa.

## Teknologi

- PHP 8.0+ (disarankan 8.2/8.3) dengan PDO MySQL
- MySQL 8 / MariaDB
- Composer: `midtrans/midtrans-php`, `dompdf/dompdf`
- HTML, CSS, dan JavaScript vanilla (tanpa framework)

## Fitur Utama

| Peran | Fitur |
|---|---|
| Publik | Landing page, daftar & detail unit (Reguler/VIP), pengajuan sewa, login, registrasi penyewa |
| Penyewa | Dashboard, jelajahi unit, ajukan sewa, kontrak saya, tagihan & invoice saya, pembayaran manual/Midtrans, perawatan (keluhan), profil |
| Pengelola | Dashboard, data unit & penyewa, kelola kontrak, tagihan, catat pembayaran manual, riwayat pembayaran, perawatan, laporan + export PDF |
| Administrator | Dashboard, manajemen pengguna, profil apartemen, manajemen unit, laporan + export PDF |

## Struktur Folder

```
apartrent/
├── app/
│   ├── Core/            # Auth, Database (PDO singleton), Session (termasuk CSRF)
│   ├── controllers/     # Menangani request & otorisasi
│   ├── repositories/    # Akses data (query PDO prepared statement)
│   ├── services/        # Logika bisnis (validasi, transaksi, Midtrans)
│   └── views/           # Template halaman
├── config/              # konfigurasi Midtrans
├── database/            # db_apartemen.sql (skema + data dummy) + migrations/
├── public_html/         # DOCUMENT ROOT (index.php front controller, css, js, images)
├── storage/             # Berkas runtime DOMPDF
├── vendor/              # Dependency Composer
├── .env.example         # Contoh konfigurasi environment
├── .htaccess
└── composer.json
```

## Data Dummy

File `database/db_apartemen.sql` sudah berisi skema sekaligus data dummy, sehingga aplikasi
langsung bisa dicoba setelah diimpor:

- 1 apartemen, 8 unit (Reguler & VIP), 8 pengguna, 5 penyewa
- 8 kontrak, 8 tagihan, 12 pembayaran, 3 perawatan, 1 log aktivitas

Seluruh data di file SQL (nama, email, NIK, nomor telepon, alamat) adalah data dummy.

Tiga akun utama untuk demo tiap peran (sudah terverifikasi dapat login di hosting
`https://apartrent.hostp.my.id/`):

| Peran | Email | Kata Sandi Dummy |
|---|---|---|
| Administrator | `admin.testing@apartment.local` | `Admin123!` |
| Pengelola | `pengelola.testing@apart.local` | `Pengelola123!` |
| Penyewa | `penyewa.testing@example.com` | `PenyewaTesting123!` |

Akun dummy tambahan yang tersedia di `database/db_apartemen.sql` setelah file diimpor
(akun demo utama juga tercatat di SQL pada ID 1, 4, dan 9):

| ID | Nama | Email | Peran | Kata Sandi Dummy |
|---:|---|---|---|---|
| 2 | Penyewa | `penyewa.testing@apartment.local` | Penyewa | `PenyewaDummy123!` |
| 5 | Pengelola Testing | `pengelola.testing@examp.com` | Pengelola | `PengelolaDummy123!` |
| 6 | Penyewa Tiga | `penyewa3.dummy@example.com` | Penyewa | `PenyewaDummy123!` |
| 7 | Penyewa Empat | `penyewa4.dummy@example.com` | Penyewa | `PenyewaDummy123!` |
| 8 | Penyewa Lima | `penyewa5.dummy@example.com` | Penyewa | `PenyewaDummy123!` |

> Kata sandi di database disimpan sebagai hash bcrypt (`$2y$10$...`), bukan teks biasa.
> Ganti kata sandi akun dummy sebelum aplikasi dipakai di lingkungan nyata.

## Cara Menjalankan di Lokal (XAMPP/Laragon)

1. Letakkan folder project di `htdocs`/`www` (misal `C:\laragon\www\apartrent`).
2. Salin `.env.example` menjadi `.env`, lalu isi:
   - `DB_HOST=127.0.0.1`, `DB_NAME=db_apartemen`, `DB_USER=root`, `DB_PASS=` (sesuaikan).
   - `MIDTRANS_ENVIRONMENT=sandbox` beserta `MIDTRANS_CLIENT_KEY` dan `MIDTRANS_SERVER_KEY` (opsional untuk demo pembayaran online).
3. Dependency tersedia di folder `vendor/` (sudah dibundel di arsip zip); jika tidak ada, jalankan `composer install`.
4. Buat database lalu impor:
   ```sql
   CREATE DATABASE db_apartemen CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
   ```
   Import `database/db_apartemen.sql`. (Jika memakai database lama, jalankan juga `database/migrations/20261224_fix_pembayaran_midtrans.sql`.)
5. Arahkan **document root** ke folder `public_html/` (aplikasi menghitung `BASE_URL` dari lokasi `index.php`, jadi harus berjalan dari root domain/virtual host):
   - **Laragon**: buat virtual host, misal `apartrent.test` dengan document root `C:\laragon\www\apartrent\public_html`, lalu buka `http://apartrent.test/`.
   - **XAMPP**: tambahkan VirtualHost di `httpd-vhosts.conf`:
     ```apache
     <VirtualHost *:80>
         DocumentRoot "C:/xampp/htdocs/apartrent/public_html"
         ServerName apartrent.test
     </VirtualHost>
     ```
     lalu tambahkan `127.0.0.1 apartrent.test` di `C:\Windows\System32\drivers\etc\hosts` dan buka `http://apartrent.test/`.

Kode dan tampilan di lokal sama dengan yang berjalan di hosting `https://apartrent.hostp.my.id/`;
data dummy mengikuti `database/db_apartemen.sql`.

## Daftar Route Utama

- Publik: `/`, `/tentang`, `/unit`, `/unit/reguler`, `/unit/vip`
- Auth: `/masuk` (`/login`), `/daftar` (`/register`), `/logout`
- Administrator: `/dashboard/admin`, `/pengguna`, `/admin/apartemen`, `/admin/unit`, `/admin/laporan`, `/admin/laporan/pdf`
- Pengelola: `/dashboard/pengelola`, `/pengelola/unit`, `/pengelola/penyewa`, `/pengelola/kontrak`, `/pengelola/tagihan`, `/pengelola/tagihan/bayar`, `/pengelola/pembayaran`, `/pengelola/perawatan`, `/pengelola/laporan`, `/pengelola/laporan/pdf`
- Penyewa: `/dashboard/penyewa`, `/penyewa/unit`, `/penyewa/penyewaan`, `/penyewa/kontrak`, `/penyewa/profil`, `/tagihan-saya`, `/invoice-saya`, `/pembayaran-saya`
- Endpoint Midtrans: `POST /pembayaran/midtrans/create`, `/pembayaran/midtrans/cancel`, `/pembayaran/midtrans/check`, `POST /midtrans/notification` (webhook)

## Deployment ke Hosting

1. Arahkan document root domain ke isi folder `public_html/`.
2. Unggah ke direktori di luar document root: `app/`, `config/`, `database/`, `storage/`, `vendor/`, `composer.json`, `composer.lock`.
3. Buat `.env` di server hosting dengan kredensial database dan Midtrans produksi/sandbox.
4. Import `database/db_apartemen.sql` di database hosting.
5. Atur URL notifikasi Midtrans ke `https://<domain>/midtrans/notification`.

## Catatan Keamanan

- Semua query memakai PDO prepared statement (`ATTR_EMULATE_PREPARES = false`).
- Form POST dilindungi token CSRF (`Session::csrfToken()` / `Session::verifyCsrf()`).
- Password di-hash dengan `password_hash()`; sesi diregenerasi saat login.
- Akses halaman per peran divalidasi terpusat di `PageAccessController` dan di tiap controller.
- `config/midtrans.php` mengatur Server Key dari environment (`MIDTRANS_SERVER_KEY`) dengan mode sandbox (`isProduction = false`).
- File `.env` tidak boleh ikut dibagikan/di-commit; jangan pernah mengunggah `.env` lokal menimpa `.env` hosting.
