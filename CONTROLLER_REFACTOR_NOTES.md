# ApartRent – Refaktor Controller (Tahap 1)

## Perubahan
- Menambahkan `AuthController`, `PenggunaController`, `UnitController`, `PembayaranController`, dan `PerawatanController`.
- Memindahkan handler POST yang sebelumnya berada di `public/index.php` ke controller terkait tanpa mengubah isi alur bisnisnya.
- `public/index.php` sekarang memanggil controller tersebut sebelum proses routing halaman.
- Menyamakan kapitalisasi path include `app/repositories` dan `app/services` dengan nama folder aktual agar kompatibel dengan sistem operasi case-sensitive (mis. Linux).

## Yang sengaja belum diubah
- Persiapan data halaman GET masih berada di `public/index.php`.
- `app/views/dashboard/penyewa.php` dan `app/views/pages/penyewaan.php` masih memiliki pengambilan data database. Pemindahan bagian ini perlu tahap lanjutan dengan pengujian variabel yang dipakai view agar tampilan dan alur pengajuan tidak berubah.
- Tidak ada perubahan skema database atau integrasi Midtrans.

## Pemeriksaan
- Semua file PHP di luar `vendor/` diperiksa dengan `php -l`.
- Pengujian runtime terhadap database belum dapat dilakukan di lingkungan ini karena kredensial `.env` lokal tidak disertakan.

## Cara mencoba
1. Backup folder ApartRent lokal terlebih dahulu.
2. Extract ZIP ini ke folder terpisah.
3. Salin `.env` dari project lokal secara manual (jangan membagikannya).
4. Jalankan melalui Laragon dan uji login, registrasi, CRUD pengguna/unit, pencatatan pembayaran, dan perawatan.
5. Jika semua lulus, baru jadikan versi ini sebagai basis pengembangan berikutnya.
