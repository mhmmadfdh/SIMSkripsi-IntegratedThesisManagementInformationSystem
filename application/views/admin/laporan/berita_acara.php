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
        .title { text-align: center; text-decoration: underline; font-weight: bold; margin-bottom: 10px; }
        .subtitle { text-align: center; margin-bottom: 20px; }
        .details { margin: 20px 0; }
        .details table { width: 100%; border: none; }
        .details td { padding: 5px 0; vertical-align: top; }
        .details td:first-child { width: 180px; }
        .grid-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .grid-table th, .grid-table td { border: 1px solid #000; padding: 10px; text-align: center; }
        .footer { margin-top: 50px; }
        .footer-table { width: 100%; }
        .footer-table td { width: 33%; text-align: center; vertical-align: top; font-size: 14px; }
        .signature-space { height: 60px; }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="background: #f0f0f0; padding: 10px; text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer;">Cetak Berita Acara</button>
    </div>

    <div class="header">
        <h1>KEMENTERIAN PENDIDIKAN, KEBUDAYAAN, RISET, DAN TEKNOLOGI</h1>
        <h1>UNIVERSITAS IPDB</h1>
        <h1>FAKULTAS ILMU KOMPUTER</h1>
        <p>Jl. Kampus Terpadu No. 123, Kota Informatika</p>
    </div>

    <div class="content">
        <div class="title">BERITA ACARA <?= strtoupper($u->jenis); ?></div>
        <div class="subtitle">Nomor: ..... / UN / FIKOM / <?= date('Y'); ?></div>
        
        <p>Pada hari ini .................... tanggal <?= date('d F Y'); ?>, telah dilaksanakan <?= $u->jenis; ?> Skripsi bagi mahasiswa:</p>
        
        <div class="details">
            <table>
                <tr>
                    <td>Nama Mahasiswa</td>
                    <td>: <?= $u->nama; ?></td>
                </tr>
                <tr>
                    <td>NIM</td>
                    <td>: <?= $u->nim; ?></td>
                </tr>
                <tr>
                    <td>Program Studi</td>
                    <td>: <?= $u->prodi; ?></td>
                </tr>
                <tr>
                    <td>Judul Skripsi</td>
                    <td>: <b><?= $u->judul_skripsi; ?></b></td>
                </tr>
            </table>
        </div>

        <p>Berdasarkan hasil penilaian Dewan Penguji, mahasiswa tersebut dinyatakan:</p>
        <div style="text-align: center; margin: 20px 0;">
            <span style="border: 2px solid #000; padding: 10px 40px; font-weight: bold; font-size: 18px;">
                LULUS / TIDAK LULUS
            </span>
        </div>

        <p>Dengan Nilai Akhir: .......... ( Angka ) / .......... ( Huruf )</p>

        <p>Dewan Penguji:</p>
        <table class="grid-table">
            <tr>
                <th>No</th>
                <th>Jabatan</th>
                <th>Nama Dosen</th>
                <th>Tanda Tangan</th>
            </tr>
            <tr>
                <td>1</td>
                <td>Ketua Penguji</td>
                <td>........................................</td>
                <td>1. ............</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Anggota Penguji I</td>
                <td>........................................</td>
                <td>2. ............</td>
            </tr>
            <tr>
                <td>3</td>
                <td>Anggota Penguji II</td>
                <td>........................................</td>
                <td>3. ............</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <table class="footer-table">
            <tr>
                <td>
                    <p>Pembimbing I</p>
                    <div class="signature-space"></div>
                    <p>( ......................... )</p>
                </td>
                <td>
                    <p>Pembimbing II</p>
                    <div class="signature-space"></div>
                    <p>( ......................... )</p>
                </td>
                <td>
                    <p>Ketua Program Studi</p>
                    <div class="signature-space"></div>
                    <p>( ......................... )</p>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
