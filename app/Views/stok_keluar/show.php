<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title">Detail Transaksi Stok Keluar (Pemakaian Produksi)</h3>
            </div>
            <div class="card-body">
                <table class="table table-striped table-bordered">
                    <tr>
                        <th style="width: 220px;">ID Transaksi Sistem</th>
                        <td>#<?= $item->id ?></td>
                    </tr>
                    <tr>
                        <th>Tanggal Pengeluaran</th>
                        <td><?= date('d F Y', strtotime($item->tanggal)) ?></td>
                    </tr>
                    <tr>
                        <th>Nomor Transaksi</th>
                        <td><span class="badge badge-danger"><?= $item->no_transaksi ?></span></td>
                    </tr>
                    <tr>
                        <th>Jenis Transaksi</th>
                        <td><span class="badge badge-warning">Pemakaian Produksi / Stok Keluar</span></td>
                    </tr>
                    <tr>
                        <th>Material Bahan Baku</th>
                        <td><b><?= $item->nama_barang ?></b></td>
                    </tr>
                    <tr>
                        <th>Total Pemakaian</th>
                        <td><b class="text-danger">-<?= $item->jumlah ?> <?= $item->satuan ?></b></td>
                    </tr>
                    <tr>
                        <th>Keterangan / Tujuan Produksi</th>
                        <td><?= $item->keterangan ?: '-' ?></td>
                    </tr>
                    <tr>
                        <th>Admin Pelaksana</th>
                        <td><?= $item->admin_username ?? 'Admin' ?></td>
                    </tr>
                    <tr>
                        <th>Waktu Direkam</th>
                        <td><?= $item->created_at ?></td>
                    </tr>
                </table>
            </div>
            <div class="card-footer">
                <a href="<?= base_url('stokkeluar') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali ke Daftar</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
