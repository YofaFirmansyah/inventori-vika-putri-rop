<?= $this->extend('layout/print') ?>

<?= $this->section('print_content') ?>

<div style="margin-bottom: 20px;">
    <h2 style="text-align: center; text-decoration: underline; margin-bottom: 20px;">PURCHASE ORDER</h2>
    
    <table style="width: 100%; margin-bottom: 15px; font-size: 11pt;">
        <tr>
            <td style="width: 15%;"><b>No. PO</b></td>
            <td style="width: 2%;">:</td>
            <td style="width: 33%;"><?= esc($po->no_po) ?></td>
            
            <td style="width: 15%;"><b>Kepada</b></td>
            <td style="width: 2%;">:</td>
            <td style="width: 33%;"><b><?= esc($po->nama_supplier) ?></b></td>
        </tr>
        <tr>
            <td><b>Tanggal</b></td>
            <td>:</td>
            <td><?= date('d F Y', strtotime($po->tanggal)) ?></td>
            
            <td style="vertical-align: top;"><b>Alamat</b></td>
            <td style="vertical-align: top;">:</td>
            <td rowspan="2" style="vertical-align: top;"><?= esc($po->supplier_alamat) ?></td>
        </tr>
        <tr>
            <td><b>Status</b></td>
            <td>:</td>
            <td>
                <?php
                    $badge = 'secondary';
                    if ($po->status == 'diterima') $badge = 'info';
                    elseif ($po->status == 'diproses') $badge = 'primary';
                    elseif ($po->status == 'dikirim') $badge = 'warning';
                    elseif ($po->status == 'selesai') $badge = 'success';
                ?>
                <span style="font-weight: bold; text-transform: uppercase;">[<?= esc($po->status) ?>]</span>
            </td>
            <td></td>
            <td></td>
        </tr>
    </table>
</div>

<table class="report-table">
    <thead>
        <tr>
            <th width="5%">No</th>
            <th width="20%">Kode Barang</th>
            <th width="45%">Nama Bahan Baku</th>
            <th width="15%">Jumlah</th>
            <th width="15%">Satuan</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="center">1</td>
            <td class="center"><?= esc($po->kode_barang) ?></td>
            <td><?= esc($po->nama_barang) ?></td>
            <td class="right"><?= number_format($po->jumlah, 0, ',', '.') ?></td>
            <td class="center"><?= esc($po->satuan) ?></td>
        </tr>
    </tbody>
</table>

<div style="margin-top: 20px; padding: 10px; border: 1px dashed #999;">
    <b>Catatan:</b><br>
    <?= nl2br(esc($po->catatan_admin ?: 'Tidak ada catatan khusus.')) ?>
</div>

<div class="ttd-section">
    <div class="ttd-box" style="margin-right: 50px;">
        <p><b>Diterima Oleh,</b></p>
        <div class="ttd-space"></div>
        <p><b><?= esc($po->nama_supplier) ?></b></p>
        <p>Supplier</p>
    </div>

    <div class="ttd-box">
        <p><b>Dibuat Oleh,</b></p>
        <div class="ttd-space"></div>
        <p><b><?= esc($po->username ?: 'Admin') ?></b></p>
        <p>PT. Vika Putri</p>
    </div>
</div>

<?= $this->endSection() ?>
