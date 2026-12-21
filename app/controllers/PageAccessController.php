
<?php

class PageAccessController
{
    public function authorize(string $requestUri): void
    {
        $roles = [

            // ==========================================
            // ADMINISTRATOR
            // ==========================================

            '/dashboard/admin' => 'Administrator',
            '/pengguna' => 'Administrator',
            '/admin/apartemen' => 'Administrator',
            '/admin/unit' => 'Administrator',
            '/admin/laporan' => 'Administrator',
            '/admin/laporan/pdf' => 'Administrator',

            // ==========================================
            // PENGELOLA
            // ==========================================

            '/dashboard/pengelola' => 'Pengelola',
            '/pengelola/unit' => 'Pengelola',
            '/pengelola/penyewa' => 'Pengelola',
            '/pengelola/kontrak' => 'Pengelola',
            '/pengelola/tagihan' => 'Pengelola',
            '/pengelola/tagihan/bayar' => 'Pengelola',
            '/pengelola/pembayaran' => 'Pengelola',
            '/pengelola/perawatan' => 'Pengelola',
            '/pengelola/laporan' => 'Pengelola',
            '/pengelola/laporan/pdf' => 'Pengelola',

            // ==========================================
            // PENYEWA
            // ==========================================

            '/dashboard/penyewa' => 'Penyewa',
            '/penyewa/kontrak' => 'Penyewa',
            '/penyewa/profil' => 'Penyewa',
            '/penyewa/unit' => 'Penyewa',
            '/penyewa/unit/reguler' => 'Penyewa',
            '/penyewa/unit/vip' => 'Penyewa',
            '/penyewa/penyewaan' => 'Penyewa',
            '/penyewa/pengajuan-berhasil' => 'Penyewa',
            '/tagihan-saya' => 'Penyewa',
            '/invoice-saya' => 'Penyewa',
            '/pembayaran-saya' => 'Penyewa',
        ];

        if (isset($roles[$requestUri])) {
            Auth::requireRole($roles[$requestUri]);
        }
    }
}
