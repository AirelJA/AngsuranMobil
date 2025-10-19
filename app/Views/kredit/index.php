<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daftar Kontrak</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>

    <h1>Daftar Kontrak</h1>

    <h3>KONTRAK</h3>
    <table>
        <thead>
            <tr>
                <th>KONTRAK_NO</th>
                <th>CLIENT NAME</th>
                <th>OTR</th>
                <th>AKSI</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($kontrak)): ?>
                <?php foreach ($kontrak as $k): ?>
                <tr>
                    <td><?= esc($k['KONTRAK_NO']) ?></td>
                    <td><?= esc($k['CLIENT_NAME']) ?></td>
                    <td>Rp <?= number_format($k['OTR'], 0, ',', '.') ?></td>
                    <td>
                        <a href="<?= site_url('kredit/show/' . $k['KONTRAK_NO']) ?>" class="btn-view">View Detail</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4">Tidak ada data kontrak.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>
