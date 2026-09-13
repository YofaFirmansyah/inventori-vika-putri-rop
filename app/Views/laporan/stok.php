<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Laporan Posisi Stok Bahan Baku (Reorder Point)</h3>
        <div class="card-tools">
            <a href="<?= base_url('laporan/cetak/stok') ?>" target="_blank" class="btn btn-secondary btn-sm"><i class="fas fa-print"></i> Cetak</a>
            <a href="<?= base_url('laporan/excel/stok') ?>" class="btn btn-success btn-sm"><i class="fas fa-file-excel"></i> Export Excel</a>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Sisa Stok</th>
                    <th>Safety Stock</th>
                    <th>Batas Minimum (ROP)</th>
                    <th>Status ROP</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($items as $item): ?>
                <tr>
                    <td><?= $item->kode_barang ?></td>
                    <td><?= $item->nama_barang ?></td>
                    <td><?= ucfirst($item->kategori) ?></td>
                    <td><b><?= $item->stok_tersedia ?> <?= $item->satuan ?></b></td>
                    <td><?= $item->safety_stock ?> <?= $item->satuan ?></td>
                    <td><?= $item->rop ?> <?= $item->satuan ?></td>
                    <td>
                        <?php if($item->status == 'Kekurangan Stok'): ?>
                            <span class="badge badge-danger">Kekurangan Stok (Perlu PO)</span>
                        <?php elseif($item->status == 'Warning'): ?>
                            <span class="badge badge-warning">Warning</span>
                        <?php else: ?>
                            <span class="badge badge-success">Aman</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
