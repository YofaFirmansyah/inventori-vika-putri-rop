<?= $this->extend('layout/print') ?>

<?= $this->section('print_content') ?>
<table class="report-table">
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>No. Transaksi</th>
            <th>Nama Barang</th>
            <th>Supplier</th>
            <th>Jumlah Pembelian</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach($transaksi as $tr): ?>
        <tr>
            <td class="center"><?= $no++ ?></td>
            <td><?= date('d/m/Y', strtotime($tr->tanggal)) ?></td>
            <td><?= $tr->no_transaksi ?></td>
            <td><?= $tr->nama_barang ?></td>
            <td><?= $tr->supplier_nama ?? '-' ?></td>
            <td class="right"><b><?= $tr->jumlah ?> <?= $tr->satuan ?></b></td>
            <td><?= $tr->keterangan ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
