<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?? 'Laporan' ?> | PT Vika Putri</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; color: #333; padding: 20px; }
        
        /* Kop Surat */
        .kop-surat {
            display: flex;
            align-items: center;
            padding-bottom: 10px;
            border-bottom: 3px solid #333;
            margin-bottom: 5px;
        }
        .kop-logo {
            width: 80px;
            height: 80px;
            border: 2px dashed #999;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 9pt;
            color: #999;
            margin-right: 20px;
            flex-shrink: 0;
        }
        .kop-detail {
            flex: 1;
            text-align: center;
        }
        .kop-detail h1 {
            font-size: 22pt;
            font-weight: bold;
            margin-bottom: 2px;
            letter-spacing: 2px;
        }
        .kop-detail h2 {
            font-size: 11pt;
            font-weight: normal;
            margin-bottom: 2px;
        }
        .kop-detail p {
            font-size: 10pt;
            margin: 1px 0;
        }
        .kop-line2 {
            border-bottom: 1px solid #333;
            margin-bottom: 20px;
        }

        /* Metadata Laporan */
        .report-meta {
            margin-bottom: 15px;
        }
        .report-meta h3 {
            font-size: 14pt;
            text-align: center;
            text-decoration: underline;
            margin-bottom: 10px;
        }
        .report-meta table {
            font-size: 10pt;
        }
        .report-meta table td {
            padding: 2px 8px 2px 0;
        }

        /* Table */
        table.report-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10pt;
            margin-top: 10px;
        }
        table.report-table th, table.report-table td {
            border: 1px solid #333;
            padding: 6px 8px;
            text-align: left;
        }
        table.report-table thead th {
            background-color: #e9ecef;
            font-weight: bold;
            text-align: center;
        }
        table.report-table tbody td.center {
            text-align: center;
        }
        table.report-table tbody td.right {
            text-align: right;
        }
        .badge-print {
            padding: 2px 8px;
            border-radius: 3px;
            font-size: 9pt;
            font-weight: bold;
        }
        .badge-danger { background: #f8d7da; color: #721c24; }
        .badge-warning { background: #fff3cd; color: #856404; }
        .badge-success { background: #d4edda; color: #155724; }

        /* Tanda Tangan */
        .ttd-section {
            margin-top: 40px;
            display: flex;
            justify-content: flex-end;
        }
        .ttd-box {
            text-align: center;
            width: 200px;
        }
        .ttd-box .ttd-space {
            height: 60px;
        }
        .ttd-box p {
            font-size: 10pt;
        }

        /* Print button */
        .no-print {
            text-align: center;
            margin-bottom: 20px;
        }
        .no-print button {
            padding: 10px 30px;
            font-size: 12pt;
            cursor: pointer;
            border: none;
            border-radius: 4px;
            margin: 0 5px;
        }
        .btn-print { background: #007bff; color: #fff; }
        .btn-close-tab { background: #6c757d; color: #fff; }

        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button class="btn-print" onclick="window.print()"><b>🖨️ Cetak Sekarang</b></button>
        <button class="btn-close-tab" onclick="window.close()">Tutup</button>
    </div>

    <!-- Kop Surat -->
    <div class="kop-surat">
        <div><img src="<?= base_url('adminlte/dist/img/vp2.png') ?>" alt="Logo Vika Putri" style="max-height: 50px; opacity: .8"></div>
        <div class="kop-detail">
            <h1>PT. VIKA PUTRI</h1>
            <h2>Produsen Tas & Aksesoris Berkualitas</h2>
            <p>Alamat: Kadugenep, Kec. Petir, Kabupaten Serang, Banten 42172</p>
            <p>Telp: (0253) 123-4567 | WA: 0812-3456-7890 | Email: info@vikaputri.com</p>
        </div>
    </div>
    <div class="kop-line2"></div>

    <!-- Report Metadata -->
    <div class="report-meta">
        <h3><?= $reportTitle ?? 'Laporan' ?></h3>
        <table>
            <tr>
                <td><b>Periode</b></td>
                <td>: <?= $periode ?? 'Semua Periode' ?></td>
            </tr>
            <tr>
                <td><b>Tanggal Cetak</b></td>
                <td>: <?= date('d F Y, H:i') ?> WIB</td>
            </tr>
        </table>
    </div>

    <!-- Konten Tabel Laporan -->
    <?= $this->renderSection('print_content') ?>

    <!-- Tanda Tangan -->
    <div class="ttd-section">
        <div class="ttd-box">
            <p>Serang, <?= date('d F Y') ?></p>
            <p><b>Mengetahui,</b></p>
            <div class="ttd-space"></div>
            <p><b>____________________</b></p>
            <p>Admin Gudang</p>
        </div>
    </div>

</body>
</html>
