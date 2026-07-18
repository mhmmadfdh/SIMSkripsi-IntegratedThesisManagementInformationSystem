<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title; ?></title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 15px; }
        .header h1 { margin: 0; font-size: 24px; }
        .header p { margin: 5px 0 0; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        tr:nth-child(even) { background-color: #fafafa; }
        .footer { margin-top: 50px; text-align: right; }
        .signature { margin-top: 60px; display: inline-block; text-align: center; border-top: 1px solid #000; width: 200px; padding-top: 5px; }
        @media print {
            .no-print { display: none; }
            body { margin: 20px; }
            button { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="background: #eee; padding: 10px; margin-bottom: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer; background: #007bff; color: white; border: none; border-radius: 4px;">Cetak Sekarang (Print ke PDF)</button>
    </div>

    <div class="header">
        <h1>SISTEM INFORMASI MANAJEMEN SKRIPSI (SIMSKRIP)</h1>
        <p>UNIVERSITAS IPDB - PROGRAM STUDI SISTEM INFORMASI</p>
        <h2><?= $title; ?></h2>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tahun</th>
                <th>Penulis (Mahasiswa)</th>
                <th>Judul Skripsi</th>
                <th>Pembimbing 1</th>
                <th>Pembimbing 2</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; foreach($data as $a): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $a->tahun_lulus; ?></td>
                <td><?= $a->nama; ?> (<?= $a->nim; ?>)</td>
                <td><?= $a->judul; ?></td>
                <td><?= $a->dosen_pembimbing1; ?></td>
                <td><?= $a->dosen_pembimbing2; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: <?= date('d F Y H:i'); ?></p>
        <div class="signature">
            Kaprodi Sistem Informasi
        </div>
    </div>
</body>
</html>
