<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Data Pembelian Bahan / Stok Masuk</h3>
                <div class="card-tools">
                    <?php if(session()->get('role') === 'admin_gudang'): ?>
                    <a href="<?= base_url('stokmasuk/create') ?>" class="btn btn-success btn-sm"><i class="fas fa-plus"></i> Input Pembelian Baru</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <?php if(session()->getFlashdata('success')): ?>
                    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>No Transaksi</th>
                            <th>Supplier</th>
                            <th>Bahan Baku</th>
                            <th>Jumlah Masuk</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach($transaksi as $tr): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= date('d M Y', strtotime($tr->tanggal)) ?></td>
                            <td><?= $tr->no_transaksi ?></td>
                            <td><?= $tr->supplier_nama ?? '-' ?></td>
                            <td><?= $tr->nama_barang ?></td>
                            <td><b><?= $tr->jumlah ?> <?= $tr->satuan ?></b></td>
                            <td><?= $tr->keterangan ?></td>
                            <td>
                                <a href="<?= base_url('stokmasuk/show/'.$tr->id) ?>" class="btn btn-info btn-sm"><i class="fas fa-eye"></i> Detail</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($transaksi)): ?>
                        <tr><td colspan="8" class="text-center">Belum ada transaksi pembelian</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
