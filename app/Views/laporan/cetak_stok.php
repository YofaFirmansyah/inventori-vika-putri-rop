<?= $this->extend('layout/print') ?>

<?= $this->section('print_content') ?>
<table class="report-table">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Sisa Stok</th>
            <th>Safety Stock</th>
            <th>Batas Minimum (ROP)</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach($items as $item): ?>
        <tr>
            <td class="center"><?= $no++ ?></td>
            <td><?= $item->kode_barang ?></td>
            <td><?= $item->nama_barang ?></td>
            <td><?= ucfirst($item->kategori) ?></td>
            <td class="right"><b><?= $item->stok_tersedia ?> <?= $item->satuan ?></b></td>
            <td class="right"><?= $item->safety_stock ?> <?= $item->satuan ?></td>
            <td class="right"><?= $item->rop ?> <?= $item->satuan ?></td>
            <td class="center">
                <?php if($item->status == 'KEKURANGAN STOK'): ?>
                    <span class="badge-print badge-danger">KEKURANGAN STOK</span>
                <?php elseif($item->status == 'Warning'): ?>
                    <span class="badge-print badge-warning">WARNING</span>
                <?php else: ?>
                    <span class="badge-print badge-success">AMAN</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
