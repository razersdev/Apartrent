# Perbaikan Alur Pemesanan ApartRent

## Perubahan
- Pengajuan kamar dari akun Penyewa sekarang disimpan permanen ke tabel `kontrak` dengan status `Draf`.
- Tidak ada tabel database baru dan tidak ada perubahan struktur schema.
- `id_pengguna` pada record Draf mencatat akun yang membuat pengajuan. Untuk pengajuan Penyewa, nilainya adalah akun Penyewa tersebut.
- Harga sewa diambil dari data unit di database, bukan dari input browser.
- Pengelola dapat melihat pengajuan di halaman Manajemen Kontrak dan memilih **Setujui & Aktifkan**.
- Saat diaktifkan, alur lama tetap digunakan: kontrak menjadi `Aktif`, unit menjadi `Terisi`, dan tagihan pertama dibuat oleh repository yang sudah ada.
- Dashboard Penyewa mengambil pengajuan Draf dari database, bukan mengandalkan session sebagai sumber data utama.
- Form pengajuan memakai token CSRF session.

## Cara uji
1. Backup database dan folder project terlebih dahulu.
2. Ekstrak ZIP ke folder kerja Laragon (jangan menimpa project lama sebelum backup).
3. Pastikan `.env` dan koneksi database mengarah ke database ApartRent milikmu.
4. Login sebagai Penyewa, ajukan satu unit yang masih Tersedia.
5. Login sebagai Pengelola, buka **Manajemen Kontrak**. Pengajuan akan tampil sebagai **Pengajuan Penyewa** dengan status **Draf**.
6. Klik **Setujui & Aktifkan** hanya setelah memeriksa data. Pastikan kontrak aktif, unit berubah menjadi Terisi, dan tagihan pertama muncul.

## Catatan pengujian
Semua 83 file PHP di luar folder `vendor` lolos `php -l` pada lingkungan pembuatan ZIP. Koneksi ke database Laragon milik pengguna tidak tersedia di sini, sehingga alur transaksi perlu diuji di lingkungan Laragon setelah ekstraksi.
