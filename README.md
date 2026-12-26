# ApartRent

Sistem Manajemen Sewa Apartemen berbasis web untuk mengelola apartemen, unit, penyewa, kontrak sewa, tagihan, pembayaran, perawatan, dan laporan.

## Fitur

- Autentikasi dan hak akses pengguna
- Pengelolaan apartemen dan unit
- Pengelolaan data penyewa
- Pemesanan dan kontrak sewa
- Tagihan dan pencatatan pembayaran
- Integrasi pembayaran Midtrans
- Permintaan perawatan unit
- Dashboard dan laporan PDF

## Teknologi

- PHP 8.2+
- MySQL 8+
- Apache
- Composer
- HTML, CSS, dan JavaScript
- Midtrans
- Dompdf

## Struktur Folder

```text
app/          Kode aplikasi: controller, service, repository, dan view
config/       Konfigurasi database dan Midtrans
database/     Skrip database
public/       Document root dan aset web
vendor/       Dependency Composer
```

## Instalasi Lokal dengan Laragon

### 1. Clone repository

```bash
git clone https://github.com/razersdev/Apartrent.git
cd Apartrent
```

Atau letakkan folder project di:

```text
C:\laragon\www\ApartRent-Final
```

### 2. Install dependency

```bash
composer install
```

### 3. Buat database

Buat database MySQL bernama:

```text
db_apartemen
```

Kemudian import file:

```text
database/schema.sql
```

### 4. Buat file environment

Salin `.env.example` menjadi `.env`, lalu sesuaikan nilainya:

```env
DB_HOST=127.0.0.1
DB_NAME=db_apartemen
DB_USER=root
DB_PASS=

MIDTRANS_ENVIRONMENT=sandbox
MIDTRANS_CLIENT_KEY=your_midtrans_client_key
MIDTRANS_SERVER_KEY=your_midtrans_server_key
```

Jangan mengunggah `.env` ke GitHub karena berisi kredensial.

### 5. Jalankan aplikasi

Nyalakan Apache dan MySQL di Laragon, lalu buka:

```text
http://localhost/ApartRent-Final/
```

## Deployment ke Hosting

Hosting harus mendukung PHP 8.2+, MySQL, Apache, dan `.htaccess`.

1. Upload atau clone repository ke server.
2. Jalankan:

   ```bash
   composer install --no-dev --optimize-autoloader
   ```

3. Buat database hosting.
4. Import `database/schema.sql`.
   Jika database sudah berjalan dari versi lama, import juga
   `database/migrations/2026_12_24_add_midtrans_columns_to_pembayaran.sql`.
5. Buat `.env` di server berdasarkan `.env.example`.
6. Arahkan document root domain ke folder `public/`.
7. Aktifkan HTTPS.
8. Pastikan folder `storage/dompdf/` dapat ditulis oleh PHP agar laporan PDF
   dapat memakai cache font dan folder sementara tanpa bergantung pada `/tmp`.

## Catatan Keamanan

- Jangan mengunggah `.env`.
- Jangan memakai password database default pada production.
- Gunakan HTTPS.
- Gunakan Midtrans production key hanya ketika aplikasi sudah live.
- Batasi akses ke file konfigurasi dan database.

## Lisensi

Project ini dibuat untuk keperluan pembelajaran dan pengembangan Sistem Manajemen Sewa Apartemen.
