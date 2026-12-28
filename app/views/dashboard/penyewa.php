<?php

ob_start();

?>

<section class="tenant-dashboard">

    <!-- HEADER -->

    <header class="dashboard-header">

        <div>
            <h1>Dashboard Penyewa</h1>
            <p>Panel informasi penyewaan ApartRent</p>
        </div>

        <div class="admin-profile">
            <span>Penyewa</span>

            <strong>
                <?= $namaPenyewa ?>
            </strong>
        </div>

    </header>


    <!-- WELCOME -->

    <section class="dashboard-welcome">

        <h2>
            Selamat Datang, <?= $namaPenyewa ?>!
        </h2>

        <p>
            Pantau informasi kontrak, tagihan, dan
            perawatan apartemen kamu melalui dashboard.
        </p>

    </section>


    <!-- ========================================== -->
    <!-- PENGAJUAN PENYEWAAN -->
    <!-- ========================================== -->

    <?php if ($pengajuan): ?>

        <section class="dashboard-menu">

            <div class="dashboard-card">

                <h3>Pengajuan Penyewaan Saya</h3>

                <p>
                    Nomor Pengajuan:
                    <strong>
                        <?= htmlspecialchars(
                            $pengajuan['nomor'] ?? '-',
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </strong>
                </p>

                <p>
                    Unit:
                    <strong>
                        <?= htmlspecialchars(
                            $pengajuan['unit'] ?? '-',
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </strong>
                </p>

                <p>
                    Tipe:
                    <?= htmlspecialchars(
                        $pengajuan['tipe'] ?? '-',
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </p>

                <p>
                    Tanggal Mulai:
                    <?= $formatTanggal(
                        $pengajuan['tanggal_mulai'] ?? null
                    ) ?>
                </p>

                <p>
                    Tanggal Selesai:
                    <?= $formatTanggal(
                        $pengajuan['tanggal_selesai'] ?? null
                    ) ?>
                </p>

                <p>
                    Deposit:
                    <?= $formatRupiah(
                        $pengajuan['deposit'] ?? 0
                    ) ?>
                </p>

                <p>
                    Tanggal Pengajuan:
                    <?= htmlspecialchars(
                        $pengajuan['tanggal_pengajuan'] ?? '-',
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </p>

                <p>
                    Status:
                    <strong>
                        <?= htmlspecialchars(
                            $pengajuan['status'] ?? '-',
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </strong>
                </p>

            </div>

        </section>

    <?php endif; ?>


    <!-- ========================================== -->
    <!-- STATISTIK -->
    <!-- ========================================== -->

    <section class="dashboard-statistics">

        <div class="stat-card">
            <h3>Kontrak Aktif</h3>

            <p><?= $totalKontrakAktif ?></p>

            <span>Kontrak yang sedang berjalan</span>
        </div>


        <div class="stat-card">
            <h3>Tagihan Belum Lunas</h3>

            <p><?= $totalTagihanBelumLunas ?></p>

            <span>Tagihan yang perlu diselesaikan</span>
        </div>


        <div class="stat-card">
            <h3>Perawatan</h3>

            <p><?= $totalPerawatan ?></p>

            <span>Total laporan perawatan kamu</span>
        </div>


        <div class="stat-card">
            <h3>Unit Saya</h3>

            <p>
                <?= htmlspecialchars(
                    $unitAktif['no_unit'] ?? '-',
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </p>

            <span>Unit yang sedang disewa</span>
        </div>

    </section>


    <!-- ========================================== -->
    <!-- INFORMASI UNIT -->
    <!-- ========================================== -->

    <section class="dashboard-menu">

        <div class="dashboard-card">

            <h3>Informasi Unit</h3>

            <?php if ($unitAktif): ?>

                <p>
                    Nomor Unit:
                    <strong>
                        <?= htmlspecialchars(
                            $unitAktif['no_unit'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </strong>
                </p>

                <p>
                    Tipe:
                    <?= htmlspecialchars(
                        $unitAktif['tipe'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </p>

                <p>
                    Status:
                    <?= htmlspecialchars(
                        $unitAktif['status'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </p>

            <?php else: ?>

                <p>
                    Kamu belum memiliki kontrak aktif.
                </p>

            <?php endif; ?>

        </div>


        <a href="<?= BASE_URL ?>/unit"
           class="dashboard-card">

            <h3>Jelajahi Unit</h3>

            <p>
                Lihat informasi unit apartemen yang tersedia.
            </p>

        </a>


        <a href="<?= BASE_URL ?>/tagihan-saya"
           class="dashboard-card">

            <h3>Tagihan Saya</h3>

            <p>
                Lihat tagihan dan status pembayaran.
            </p>

        </a>


        <div class="dashboard-card">

            <h3>Perawatan</h3>

            <p>
                Lihat riwayat laporan perawatan apartemen.
            </p>

        </div>

    </section>


    <!-- ========================================== -->
    <!-- KONTRAK DAN TAGIHAN -->
    <!-- ========================================== -->

    <section class="dashboard-menu">

        <div class="dashboard-card">

            <h3>Kontrak Saya</h3>

            <?php if (!empty($kontrakList)): ?>

                <?php foreach ($kontrakList as $kontrak): ?>

                    <p>
                        Nomor:
                        <?= htmlspecialchars(
                            $kontrak['no_kontrak'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </p>

                    <p>
                        Periode:
                        <?= $formatTanggal($kontrak['tgl_mulai']) ?>
                        -
                        <?= $formatTanggal($kontrak['tgl_selesai']) ?>
                    </p>

                    <p>
                        Status:
                        <strong>
                            <?= htmlspecialchars(
                                $kontrak['status'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </strong>
                    </p>

                    <hr>

                <?php endforeach; ?>

            <?php else: ?>

                <p>Belum ada data kontrak.</p>

            <?php endif; ?>

        </div>


        <div class="dashboard-card">

            <h3>Tagihan Terbaru</h3>

            <?php if (!empty($tagihanList)): ?>

                <?php foreach (array_slice($tagihanList, 0, 3) as $tagihan): ?>

                    <p>
                        Periode:
                        <?= $formatTanggal($tagihan['periode']) ?>
                    </p>

                    <p>
                        Jumlah:
                        <?= $formatRupiah($tagihan['jumlah']) ?>
                    </p>

                    <p>
                        Status:
                        <?= htmlspecialchars(
                            $tagihan['status'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </p>

                    <hr>

                <?php endforeach; ?>

            <?php else: ?>

                <p>Belum ada tagihan.</p>

            <?php endif; ?>

        </div>

    </section>


    <!-- ========================================== -->
    <!-- PERAWATAN -->
    <!-- ========================================== -->

    <section class="dashboard-menu">

        <div class="dashboard-card">

            <h3>Riwayat Perawatan</h3>

            <?php if (!empty($perawatanList)): ?>

                <?php foreach (array_slice($perawatanList, 0, 3) as $perawatan): ?>

                    <p>
                        <?= htmlspecialchars(
                            $perawatan['judul'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </p>

                    <p>
                        Tanggal:
                        <?= $formatTanggal($perawatan['tgl_lapor']) ?>
                    </p>

                    <p>
                        Status:
                        <?= htmlspecialchars(
                            $perawatan['status'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </p>

                    <hr>

                <?php endforeach; ?>

            <?php else: ?>

                <p>Belum ada laporan perawatan.</p>

            <?php endif; ?>

        </div>

    </section>


    <!-- ========================================== -->
    <!-- LOGOUT -->
    <!-- ========================================== -->

    <div class="dashboard-logout">

        <a href="<?= BASE_URL ?>/logout">
            Keluar
        </a>

    </div>

</section>

<?php

$content = ob_get_clean();

require BASE_PATH . '/app/views/layouts/dashboard.php';

?>
