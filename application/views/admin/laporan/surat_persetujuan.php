<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title; ?></title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; color: #000; padding: 40px; line-height: 1.5; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 3px double #000; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 18px; text-transform: uppercase; }
        .header p { margin: 2px 0; font-size: 14px; }
        .content { margin-top: 30px; text-align: justify; }
        .title { text-align: center; text-decoration: underline; font-weight: bold; margin-bottom: 20px; }
        .details { margin: 20px 0; }
        .details table { width: 100%; border: none; }
        .details td { padding: 5px 0; vertical-align: top; }
        .details td:first-child { width: 180px; }
        .footer { margin-top: 50px; }
        .footer-table { width: 100%; }
        .footer-table td { width: 50%; text-align: center; vertical-align: top; }
        .signature-space { height: 80px; }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="background: #f0f0f0; padding: 10px; text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer;">Cetak Dokumen</button>
    </div>

    <div class="header">
        <h1>KEMENTERIAN PENDIDIKAN, KEBUDAYAAN, RISET, DAN TEKNOLOGI</h1>
        <h1>UNIVERSITAS IPDB</h1>
        <h1>FAKULTAS ILMU KOMPUTER</h1>
        <p>Jl. Kampus Terpadu No. 123, Kota Informatika</p>
        <p>Telepon: (021) 1234567 | Website: https://ipdb.ac.id</p>
    </div>

    <div class="content">
        <div class="title">SURAT PERSETUJUAN JUDUL SKRIPSI</div>
        <p>Yang bertanda tangan di bawah ini, Koordinator Program Studi Sistem Informasi Fakultas Ilmu Komputer Universitas IPDB, menerangkan bahwa judul skripsi berikut ini:</p>
        
        <div class="details">
            <table>
                <tr>
                    <td>Judul Skripsi</td>
                    <td>: <b><?= $p->judul; ?></b></td>
                </tr>
                <tr>
                    <td>Diusulkan Oleh</td>
                    <td>: <?= $p->nama; ?></td>
                </tr>
                <tr>
                    <td>NIM</td>
                    <td>: <?= $p->nim; ?></td>
                </tr>
                <tr>
                    <td>Program Studi</td>
                    <td>: <?= $p->prodi; ?></td>
                </tr>
            </table>
        </div>

        <p>Telah dinyatakan <b>DISETUJUI</b> untuk dilanjutkan ke tahap penelitian dan penulisan skripsi dengan susunan dosen pembimbing sebagai berikut:</p>
        
        <div class="details">
            <table>
                <tr>
                    <td>Dosen Pembimbing I</td>
                    <td>: <?= $p->dosbing1; ?></td>
                </tr>
                <tr>
                    <td>Dosen Pembimbing II</td>
                    <td>: <?= $p->dosbing2 ?: '-'; ?></td>
                </tr>
            </table>
        </div>

        <p>Demikian surat persetujuan ini dibuat untuk dapat dipergunakan sebagaimana mestinya.</p>
    </div>

    <div class="footer">
        <table class="footer-table">
            <tr>
                <td></td>
                <td>
                    <p>Kota Informatika, <?= date('d F Y'); ?></p>
                    <p>Mengetahui,</p>
                    <p>Ketua Program Studi</p>
                    <div class="signature-space"></div>
                    <p><b>( ......................................... )</b></p>
                    <p>NIDN. .........................</p>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
