<?= $this->extend('layout/main_supplier') ?>

<?= $this->section('styles') ?>
<!-- DataTables -->
<link rel="stylesheet" href="<?= base_url('adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('adminlte/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Purchase Order (PO) Masuk</h3>
        <div class="card-tools">
            <form action="<?= base_url('supplier-portal/po') ?>" method="get" class="form-inline">
                <select name="status" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="pending" <?= $status_filter == 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="diterima" <?= $status_filter == 'diterima' ? 'selected' : '' ?>>Diterima</option>
                    <option value="diproses" <?= $status_filter == 'diproses' ? 'selected' : '' ?>>Diproses</option>
                    <option value="dikirim" <?= $status_filter == 'dikirim' ? 'selected' : '' ?>>Dikirim</option>
                </select>
            </form>
        </div>
    </div>
    <div class="card-body">
        <table id="poTable" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>No PO</th>
                    <th>Tanggal</th>
                    <th>Bahan Baku</th>
                    <th>Qty/Satuan</th>
                    <th>Status</th>
                    <th width="15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($po_list as $row): 
                    if ($row->status == 'selesai' && empty($status_filter)) continue; // by default hide selesai in PO list, show in history
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($row->no_po) ?></td>
                    <td><?= date('d/m/Y', strtotime($row->tanggal)) ?></td>
                    <td><?= esc($row->nama_barang) ?></td>
                    <td><?= esc($row->jumlah) ?> <?= esc($row->satuan) ?></td>
                    <td>
                        <?php
                            $badge = 'secondary';
                            if ($row->status == 'diterima') $badge = 'info';
                            elseif ($row->status == 'diproses') $badge = 'primary';
                            elseif ($row->status == 'dikirim') $badge = 'warning';
                            elseif ($row->status == 'selesai') $badge = 'success';
                        ?>
                        <span class="badge badge-<?= $badge ?>"><?= strtoupper(esc($row->status)) ?></span>
                    </td>
                    <td>
                        <a href="<?= base_url('supplier-portal/po/detail/' . $row->id) ?>" class="btn btn-sm btn-info" title="Detail">
                            <i class="fas fa-eye"></i> Detail
                        </a>
                        <?php if($row->status != 'selesai'): ?>
                        <a href="<?= base_url('supplier-portal/po/detail/' . $row->id) ?>" class="btn btn-sm btn-primary" title="Ubah Status">
                            <i class="fas fa-edit"></i> Ubah Status
                        </a>
                        <?php endif; ?>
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
        $('#poTable').DataTable({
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
