<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Purchase Order - <?= $po->no_po ?></title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #6a1b51;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #6a1b51;
            font-size: 18px;
            margin: 0;
        }
        .header h2 {
            color: #6a1b51;
            font-size: 22px;
            margin: 15px 0 5px;
            letter-spacing: 3px;
        }
        .header p {
            font-size: 11px;
            color: #666;
            margin: 2px 0;
        }
        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .info-table td {
            vertical-align: top;
            padding: 3px 5px;
        }
        .info-table .label {
            font-weight: bold;
            width: 140px;
            color: #6a1b51;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .items-table th {
            background-color: #6a1b51;
            color: #fff;
            padding: 8px 10px;
            text-align: left;
            font-size: 11px;
        }
        .items-table td {
            border: 1px solid #ddd;
            padding: 8px 10px;
        }
        .items-table tr:nth-child(even) {
            background-color: #fcebf3;
        }
        .notes-box {
            background-color: #fcebf3;
            border: 1px solid #e19bb0;
            padding: 10px 15px;
            margin-bottom: 25px;
            border-radius: 4px;
        }
        .notes-box h4 {
            color: #6a1b51;
            margin: 0 0 5px;
            font-size: 12px;
        }
        .signature-area {
            width: 100%;
            margin-top: 40px;
        }
        .signature-area td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding-top: 10px;
        }
        .signature-area .sig-line {
            border-top: 1px solid #333;
            width: 180px;
            margin: 60px auto 5px;
        }
        .status-badge {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: bold;
            color: #fff;
        }
        .status-pending { background-color: #6c757d; }
        .status-diterima { background-color: #17a2b8; }
        .status-diproses { background-color: #007bff; }
        .status-dikirim { background-color: #ffc107; color: #333; }
        .status-selesai { background-color: #28a745; }
        .footer-note {
            text-align: center;
            font-size: 10px;
            color: #999;
            margin-top: 30px;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>PT. VIKA PUTRI BAG COLLECTION</h1>
        <p>Konveksi & Manufaktur Tas Berkualitas</p>
        <p>Sistem Inventori & Pengendalian Bahan Baku</p>
        <h2>PURCHASE ORDER</h2>
    </div>

    <table class="info-table">
        <tr>
            <td>
                <table>
                    <tr><td class="label">No. PO</td><td>: <?= $po->no_po ?></td></tr>
                    <tr><td class="label">Tanggal</td><td>: <?= date('d F Y', strtotime($po->tanggal)) ?></td></tr>
                    <tr>
                        <td class="label">Status</td>
                        <td>: <span class="status-badge status-<?= $po->status ?>"><?= ucfirst($po->status) ?></span></td>
                    </tr>
                    <tr><td class="label">Dibuat Oleh</td><td>: <?= $po->username ?? 'System' ?></td></tr>
                </table>
            </td>
            <td>
                <table>
                    <tr><td class="label">Supplier</td><td>: <?= $po->nama_supplier ?></td></tr>
                    <tr><td class="label">Kode Supplier</td><td>: <?= $po->kode_supplier ?></td></tr>
                    <tr><td class="label">Telepon</td><td>: <?= $po->supplier_telp ?? '-' ?></td></tr>
                    <tr><td class="label">Alamat</td><td>: <?= $po->supplier_alamat ?? '-' ?></td></tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 40px;">No</th>
                <th>Kode Barang</th>
                <th>Nama Bahan Baku</th>
                <th style="text-align: right;">Jumlah</th>
                <th>Satuan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="text-align: center;">1</td>
                <td><?= $po->kode_barang ?></td>
                <td><?= $po->nama_barang ?></td>
                <td style="text-align: right; font-weight: bold;"><?= number_format($po->jumlah, 0, ',', '.') ?></td>
                <td><?= $po->satuan ?></td>
            </tr>
        </tbody>
    </table>

    <?php if (!empty($po->catatan_admin)): ?>
    <div class="notes-box">
        <h4>Catatan dari Admin:</h4>
        <p><?= nl2br(esc($po->catatan_admin)) ?></p>
    </div>
    <?php endif; ?>

    <?php if (!empty($po->catatan_supplier)): ?>
    <div class="notes-box">
        <h4>Catatan dari Supplier:</h4>
        <p><?= nl2br(esc($po->catatan_supplier)) ?></p>
    </div>
    <?php endif; ?>

    <?php if (!empty($po->no_resi)): ?>
    <div class="notes-box">
        <h4>Nomor Resi / Plat Kurir:</h4>
        <p style="font-weight: bold; font-size: 14px;"><?= esc($po->no_resi) ?></p>
    </div>
    <?php endif; ?>

    <table class="signature-area">
        <tr>
            <td>
                <p><strong>Dibuat oleh,</strong></p>
                <div class="sig-line"></div>
                <p><?= $po->username ?? 'Admin' ?></p>
                <p style="font-size: 10px; color: #999;">PT. Vika Putri</p>
            </td>
            <td>
                <p><strong>Diterima oleh,</strong></p>
                <div class="sig-line"></div>
                <p><?= $po->nama_supplier ?></p>
                <p style="font-size: 10px; color: #999;">Supplier</p>
            </td>
        </tr>
    </table>

    <div class="footer-note">
        Dokumen ini dibuat secara otomatis oleh Sistem Inventori PT Vika Putri pada <?= date('d/m/Y H:i') ?> WIB.
    </div>
</body>
</html>
