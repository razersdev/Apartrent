# ApartRent – Refaktor Controller (Tahap 2)

## Fokus tahap ini
Memindahkan persiapan data dashboard penyewa dan logika form pengajuan penyewaan dari view ke `PenyewaController`.

## Perubahan
- Menambahkan `app/controllers/PenyewaController.php`.
- Memindahkan pengambilan data dashboard penyewa, perhitungan ringkasan, dan helper format ke `getDashboardData()`.
- Memindahkan pengambilan profil penyewa, daftar unit tersedia, validasi POST pengajuan, penyimpanan data pengajuan ke session, dan redirect ke `getRentalFormData()`.
- `public/index.php` memanggil controller untuk route `/dashboard/penyewa`, `/penyewaan`, dan `/penyewa/penyewaan`, lalu meneruskan data ke view.
- Mengurangi `app/views/dashboard/penyewa.php` dan `app/views/pages/penyewaan.php` menjadi file presentasi.
- Tidak mengubah skema database, alur session pengajuan, aturan validasi, nama route, atau tampilan HTML/CSS.

## Catatan yang masih perlu tahap berikutnya
- `app/views/pages/kontrak.php` masih memproses POST dan memanggil `KontrakService` secara langsung. Bagian ini belum dipindahkan agar perubahan tahap ini tetap terfokus.
- Persiapan data GET untuk halaman lain masih berada di `public/index.php`.
- Pengujian runtime dengan database belum dilakukan di lingkungan ini karena membutuhkan `.env` lokal dan database Laragon milik pengguna.

## Pemeriksaan
- Seluruh file PHP di luar `vendor/` lolos `php -l` (78 file).
- Pemeriksaan statis menemukan tidak ada lagi pemanggilan `Database::getConnection()`, pembuatan Repository, atau pembuatan Service di dalam view.
- Form penyewaan masih membaca nilai `$_POST` untuk mempertahankan input yang dikirim ketika validasi gagal; pemrosesan dan validasinya sudah berada di controller.

## Cara mencoba
1. Backup project lokal.
2. Extract ZIP ke folder terpisah.
3. Salin `.env` dari project lokal secara manual. File rahasia sengaja tidak disertakan.
4. Jalankan `composer install` jika diperlukan.
5. Jalankan melalui Laragon dan uji dashboard penyewa, form pengajuan dari route publik dan route penyewa, validasi deposit minimum, validasi tanggal, pemilihan unit, serta redirect ke halaman berhasil.
6. Jika hasilnya sesuai, baru jadikan versi ini basis pengembangan berikutnya.
