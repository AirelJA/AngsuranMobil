<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Detail Kontrak <?= esc($kontrak['KONTRAK_NO']) ?></title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>

    <h1>Detail Kontrak</h1>

    <!-- Bagian Jadwal Angsuran -->
    <h2>Jadwal Angsuran</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Angsuran Ke</th>
                <th>Per Bulan</th>
                <th>Tanggal Jatuh Tempo</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php foreach ($jadwal as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= esc($row['ANGSURAN_KE']) ?></td>
                <td>Rp <?= number_format($row['ANGSURAN_PER_BULAN'], 0, ',', '.') ?></td>
                <td><?= esc($row['TANGGAL_JATUH_TEMPO']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Bagian Total Angsuran Jatuh Tempo -->
    <h2>2. Total Angsuran Jatuh Tempo</h2>
    <table>
        <thead>
            <tr>
                <th>KONTRAK NO</th>
                <th>CLIENT NAME</th>
                <th>TOTAL ANGSURAN JATUH TEMPO</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?= esc($kontrak['KONTRAK_NO']) ?></td>
                <td><?= esc($kontrak['CLIENT_NAME']) ?></td>
                <td>Rp <?= number_format($totalJatuhTempo, 0, ',', '.') ?></td>
            </tr>
        </tbody>
    </table>

    <!-- Bagian Denda Keterlambatan -->
    <h2>3. Denda Keterlambatan per Periode</h2>

    <table>
        <thead>
            <tr>
                <th>KONTRAK NO</th>
                <th>CLIENT NAME</th>
                <th>INSTALLMENT NO</th>
                <th>HARI KETERLAMBATAN</th>
                <th>TOTAL DENDA</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($dendaRows as $d): ?>
            <tr>
                <td><?= esc($kontrak['KONTRAK_NO']) ?></td>
                <td><?= esc($kontrak['CLIENT_NAME']) ?></td>
                <td><?= esc($d['INSTALLMENT_NO']) ?></td>
                <td><?= esc($d['HARI_KETERLAMBATAN']) ?></td>
                <td>Rp <?= number_format($d['TOTAL_DENDA'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <th colspan="4">TOTAL DENDA</th>
                <th>Rp <?= number_format($totalDenda, 0, ',', '.') ?></th>
            </tr>
        </tbody>
    </table>

    <a href="<?= site_url('/kredit') ?>" class="btn-back">← Kembali ke Daftar Kontrak</a>

</body>
</html>
