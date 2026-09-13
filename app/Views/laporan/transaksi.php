<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <!-- Filter Form -->
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Filter Laporan Transaksi</h3>
            </div>
            <div class="card-body">
                <form action="<?= base_url('laporan/transaksi') ?>" method="GET">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Tanggal Mulai</label>
                                <input type="date" class="form-control" name="tanggal_mulai" value="<?= esc($filter_tgl_mulai) ?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Tanggal Selesai</label>
                                <input type="date" class="form-control" name="tanggal_selesai" value="<?= esc($filter_tgl_selesai) ?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Bahan Baku</label>
                                <select class="form-control" name="bahan_baku_id">
                                    <option value="">-- Semua Bahan --</option>
                                    <?php foreach ($bahan_baku as $bb) : ?>
                                        <option value="<?= $bb->id ?>" <?= $filter_bb == $bb->id ? 'selected' : '' ?>><?= $bb->nama_barang ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Tipe Transaksi</label>
                                <select class="form-control" name="tipe">
                                    <option value="">-- Semua --</option>
                                    <option value="Masuk" <?= $filter_tipe === 'Masuk' ? 'selected' : '' ?>>Stok Masuk</option>
                                    <option value="Keluar" <?= $filter_tipe === 'Keluar' ? 'selected' : '' ?>>Stok Keluar</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Tampilkan</button>
                            <a href="<?= base_url('laporan/transaksi') ?>" class="btn btn-default">Reset</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tabelTransaksi" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>No. Transaksi</th>
                                <th>Tipe</th>
                                <th>Bahan Baku</th>
                                <th>Jumlah</th>
                                <th>Pihak Terkait</th>
                                <th>Admin/User</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($transaksi as $tr) : ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= date('d/m/Y', strtotime($tr->tanggal)) ?></td>
                                    <td><?= esc($tr->no_transaksi) ?></td>
                                    <td>
                                        <?php if ($tr->tipe === 'Masuk') : ?>
                                            <span class="badge badge-success">Masuk</span>
                                        <?php else : ?>
                                            <span class="badge badge-danger">Keluar</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= esc($tr->nama_barang) ?></td>
                                    <td><?= esc($tr->jumlah) ?> <?= esc($tr->satuan) ?></td>
                                    <td><?= esc($tr->pihak) ?></td>
                                    <td><?= esc($tr->username) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('adminlte/plugins/datatables/jquery.dataTables.min.css') ?>"></script>
<script src="<?= base_url('adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
<script>
    $(documentfunction () {
        $('#tabelTransaksi').DataTable({
            "responsive": true,
            "autoWidth": false,
        });
    });
</script>
<?= $this->endSection() ?>
