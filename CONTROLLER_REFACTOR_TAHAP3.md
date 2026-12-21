# ApartRent – Refaktor Controller (Tahap 3)

## Fokus tahap ini
Memindahkan persiapan data halaman GET yang sebelumnya berada di `public/index.php` ke controller sesuai tanggung jawab fitur.

## Perubahan
- Menambahkan `AdminController.php` untuk dashboard administrator, daftar pengguna, unit, otorisasi halaman apartemen, dan laporan administrator.
- Menambahkan `PengelolaController.php` untuk otorisasi dashboard pengelola, data unit, penyewa, kontrak, dan laporan pengelola.
- Menambahkan `TagihanController.php` untuk daftar tagihan pengelola, form pembayaran tagihan, dan tagihan milik penyewa.
- Menambahkan method data halaman pada `PembayaranController.php` untuk riwayat pembayaran.
- Menambahkan method data halaman pada `PerawatanController.php` untuk daftar perawatan dan kontrak aktif.
- Memindahkan pemanggilan Repository/Service dan persiapan data GET dari blok route `public/index.php` ke controller-controller tersebut.
- Variabel yang disediakan ke view dipertahankan agar view yang ada tetap kompatibel.
- Route, skema database, aturan bisnis service, dan struktur tabel tidak diubah.

## Kondisi setelah tahap ini
- `public/index.php` masih menjadi front controller: membaca URL, memuat dependency, menjalankan handler POST, memilih route, memanggil controller, dan memuat view.
- `public/index.php` tetap membuat koneksi database lalu meneruskannya ke controller.
- `app/views/` tidak lagi membuat Repository/Service atau membuka koneksi database berdasarkan pemeriksaan statis.
- `app/views/pages/kontrak.php` masih memiliki pemrosesan POST langsung; pemindahannya menjadi pekerjaan tahap berikutnya.
- Autentikasi/otorisasi yang masih tertulis di beberapa view belum seluruhnya dipindahkan.

## Pemeriksaan
- `php -l` berhasil untuk 81 file PHP di luar `vendor/`.
- Pemeriksaan statis pada `app/views/` tidak menemukan pembuatan Repository/Service, koneksi Database, atau query SQL langsung.
- Pemeriksaan runtime dengan database Laragon belum dilakukan. Karena itu, kelulusan sintaks tidak boleh dianggap sebagai bukti semua alur aplikasi sudah berjalan.

## Cara mencoba
1. Backup project lokal terlebih dahulu.
2. Extract ZIP ini ke folder terpisah, jangan langsung menimpa project utama.
3. Salin `.env` dari project lokal secara manual; file rahasia tidak disertakan.
4. Jalankan `composer install` jika dependency belum tersedia.
5. Uji login tiap role, dashboard, pengguna, unit, kontrak, tagihan, riwayat pembayaran, perawatan, laporan, dan dashboard/form penyewaan.
6. Jika ada error, catat URL dan pesan error lengkap sebelum mengganti project utama.
