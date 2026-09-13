<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title">Detail Transaksi Stok Masuk (Pembelian)</h3>
            </div>
            <div class="card-body">
                <table class="table table-striped table-bordered">
                    <tr>
                        <th style="width: 220px;">ID Transaksi Sistem</th>
                        <td>#<?= $item->id ?></td>
                    </tr>
                    <tr>
                        <th>Tanggal Pembelian</th>
                        <td><?= date('d F Y', strtotime($item->tanggal)) ?></td>
                    </tr>
                    <tr>
                        <th>Nomor Transaksi</th>
                        <td><span class="badge badge-success"><?= $item->no_transaksi ?></span></td>
                    </tr>
                    <tr>
                        <th>Jenis Transaksi</th>
                        <td><span class="badge badge-primary">Pembelian / Stok Masuk</span></td>
                    </tr>
                    <tr>
                        <th>Supplier</th>
                        <td><?= $item->supplier_nama ?? '<span class="text-muted">- Tidak dicatat -</span>' ?></td>
                    </tr>
                    <tr>
                        <th>Material Bahan Baku</th>
                        <td><b><?= $item->nama_barang ?></b></td>
                    </tr>
                    <tr>
                        <th>Jumlah Pembelian</th>
                        <td><b class="text-success">+<?= $item->jumlah ?> <?= $item->satuan ?></b></td>
                    </tr>
                    <tr>
                        <th>Keterangan</th>
                        <td><?= $item->keterangan ?: '-' ?></td>
                    </tr>
                    <tr>
                        <th>Waktu Direkam</th>
                        <td><?= $item->created_at ?></td>
                    </tr>
                </table>
            </div>
            <div class="card-footer">
                <a href="<?= base_url('stokmasuk') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali ke Daftar</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
