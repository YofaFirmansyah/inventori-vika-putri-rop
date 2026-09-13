<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('adminlte/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Purchase Order</h3>
                <div class="card-tools">
                    <form action="<?= base_url('purchaseorder') ?>" method="get" class="form-inline">
                        <select name="status" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
                            <option value="All" <?= $status_filter === 'All' ? 'selected' : '' ?>>Semua Status</option>
                            <option value="pending" <?= strtolower($status_filter) === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="diterima" <?= strtolower($status_filter) === 'diterima' ? 'selected' : '' ?>>Diterima</option>
                            <option value="diproses" <?= strtolower($status_filter) === 'diproses' ? 'selected' : '' ?>>Diproses</option>
                            <option value="dikirim" <?= strtolower($status_filter) === 'dikirim' ? 'selected' : '' ?>>Dikirim</option>
                            <option value="selesai" <?= strtolower($status_filter) === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                        </select>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <?php if(session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>
                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>
                
                <table id="tabelPO" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No PO</th>
                            <th>Tanggal</th>
                            <th>Bahan Baku</th>
                            <th>Supplier</th>
                            <th>Qty</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach($items as $item): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $item->no_po ?></td>
                            <td><?= date('d/m/Y', strtotime($item->tanggal)) ?></td>
                            <td><?= $item->nama_barang ?></td>
                            <td><?= $item->nama_supplier ?></td>
                            <td><?= $item->jumlah ?> <?= $item->satuan ?></td>
                            <td>
                                <?php
                                $badgeClass = 'secondary';
                                if($item->status === 'diterima') $badgeClass = 'info';
                                if($item->status === 'diproses') $badgeClass = 'primary';
                                if($item->status === 'dikirim') $badgeClass = 'warning';
                                if($item->status === 'selesai') $badgeClass = 'success';
                                ?>
                                <span class="badge badge-<?= $badgeClass ?>"><?= ucfirst($item->status) ?></span>
                            </td>
                            <td>
                                <a href="<?= base_url('purchaseorder/show/' . $item->id) ?>" class="btn btn-info btn-xs"><i class="fas fa-eye"></i> Detail</a>
                                
                                <?php if(session()->get('role') === 'admin_gudang'): ?>
                                    <?php if($item->status === 'pending'): ?>
                                    <a href="<?= base_url('purchaseorder/wa/' . $item->id) ?>" class="btn btn-success btn-xs" target="_blank"><i class="fab fa-whatsapp"></i> Kirim WA</a>
                                    <?php endif; ?>
                                    
                                    <?php if($item->status === 'dikirim'): ?>
                                    <button class="btn btn-primary btn-xs btn-selesai" data-id="<?= $item->id ?>" data-no="<?= $item->no_po ?>"><i class="fas fa-check"></i> Tandai Selesai</button>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('adminlte/plugins/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('adminlte/plugins/sweetalert2/sweetalert2.min.js') ?>"></script>
<script>
$(function () {
    $('#tabelPO').DataTable({
        "paging": true,
        "lengthChange": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
        "language": {
            "search": "Cari:",
            "lengthMenu": "Tampilkan _MENU_ data",
            "info": "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            "paginate": { "first": "Awal", "last": "Akhir", "next": "›", "previous": "‹" },
            "emptyTable": "Tidak ada data tersedia"
        }
    });

    $(document).on('click', '.btn-selesai', function () {
        var id = $(this).data('id');
        var no = $(this).data('no');
        Swal.fire({
            title: 'Tandai Selesai?',
            text: "PO " + no + " akan diselesaikan dan stok akan ditambahkan secara otomatis.",
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Tandai Selesai!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= base_url('purchaseorder/markSelesai/') ?>' + id;
            }
        });
    });
});
</script>
<?= $this->endSection() ?>
