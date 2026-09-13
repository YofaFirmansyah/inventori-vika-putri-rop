<?= $this->extend('layout/main_supplier') ?>

<?= $this->section('styles') ?>
<!-- DataTables -->
<link rel="stylesheet" href="<?= base_url('adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('adminlte/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Riwayat Transaksi (PO Selesai)</h3>
    </div>
    <div class="card-body">
        <table id="historyTable" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>No PO</th>
                    <th>Tanggal</th>
                    <th>Bahan Baku</th>
                    <th>Qty</th>
                    <th>No Resi</th>
                    <th width="15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($po_list as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($row->no_po) ?></td>
                    <td><?= date('d/m/Y', strtotime($row->tanggal)) ?></td>
                    <td><?= esc($row->nama_barang) ?></td>
                    <td><?= esc($row->jumlah) ?> <?= esc($row->satuan) ?></td>
                    <td><?= esc($row->no_resi) ?: '-' ?></td>
                    <td>
                        <a href="<?= base_url('supplier-portal/po/detail/' . $row->id) ?>" class="btn btn-sm btn-info" title="Detail">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="<?= base_url('supplier-portal/history/cetak/' . $row->id) ?>" target="_blank" class="btn btn-sm btn-secondary" title="Cetak PO">
                            <i class="fas fa-print"></i> Cetak
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- DataTables  & Plugins -->
<script src="<?= base_url('adminlte/plugins/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('adminlte/plugins/datatables-responsive/js/dataTables.responsive.min.js') ?>"></script>
<script src="<?= base_url('adminlte/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') ?>"></script>
<script>
    $(function () {
        $('#historyTable').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
            }
        });
    });
</script>
<?= $this->endSection() ?>
