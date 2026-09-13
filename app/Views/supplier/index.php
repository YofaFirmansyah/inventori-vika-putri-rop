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
                <h3 class="card-title">Daftar Supplier</h3>
                <div class="card-tools">
                    <?php if(session()->get('role') === 'admin_gudang'): ?>
                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambah">
                        <i class="fas fa-plus"></i> Tambah Supplier
                    </button>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <?php if(session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>
                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>
                <table id="tabelSupplier" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Supplier</th>
                            <th>Telepon</th>
                            <th>WhatsApp</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach($suppliers as $sup): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $sup->kode_supplier ?></td>
                            <td><?= $sup->nama_supplier ?></td>
                            <td><?= $sup->telepon ?></td>
                            <td><?= $sup->whatsapp ?: '-' ?></td>
                            <td><?= $sup->email ?: '-' ?></td>
                            <td><?= $sup->alamat ?: '-' ?></td>
                            <td>
                                <?php if(session()->get('role') === 'admin_gudang'): ?>
                                <button class="btn btn-warning btn-xs" data-toggle="modal" data-target="#modalEdit<?= $sup->id ?>"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-danger btn-xs btn-hapus" data-id="<?= $sup->id ?>" data-nama="<?= $sup->nama_supplier ?>"><i class="fas fa-trash"></i></button>
                                <?php else: ?>
                                <span class="badge badge-secondary">Read Only</span>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <!-- Modal Edit per supplier -->
                        <div class="modal fade" id="modalEdit<?= $sup->id ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="<?= base_url('supplier/update/' . $sup->id) ?>" method="post">
                                        <div class="modal-header bg-warning">
                                            <h5 class="modal-title">Edit Supplier: <?= $sup->nama_supplier ?></h5>
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label>Kode Supplier</label>
                                                <input type="text" class="form-control" value="<?= $sup->kode_supplier ?>" disabled>
                                            </div>
                                            <div class="form-group">
                                                <label>Nama Supplier <span class="text-danger">*</span></label>
                                                <input type="text" name="nama_supplier" class="form-control" value="<?= $sup->nama_supplier ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label>No Telepon <span class="text-danger">*</span></label>
                                                <input type="text" name="telepon" class="form-control" value="<?= $sup->telepon ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label>No WhatsApp</label>
                                                <input type="text" name="whatsapp" class="form-control" value="<?= $sup->whatsapp ?>" placeholder="628xxxxxxxxxx">
                                                <small class="text-muted">Format: 628xxx (untuk PO via WA)</small>
                                            </div>
                                            <div class="form-group">
                                                <label>Email</label>
                                                <input type="email" name="email" class="form-control" value="<?= $sup->email ?>" placeholder="supplier@email.com">
                                            </div>
                                            <div class="form-group">
                                                <label>Alamat</label>
                                                <textarea name="alamat" class="form-control" rows="2"><?= $sup->alamat ?></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('supplier/store') ?>" method="post">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title"><i class="fas fa-plus"></i> Tambah Supplier Baru</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kode Supplier</label>
                        <input type="text" class="form-control" placeholder="Akan dibuat otomatis" disabled>
                    </div>
                    <div class="form-group">
                        <label>Nama Supplier <span class="text-danger">*</span></label>
                        <input type="text" name="nama_supplier" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>No Telepon <span class="text-danger">*</span></label>
                        <input type="text" name="telepon" class="form-control" placeholder="08xx-xxxx-xxxx" required>
                    </div>
                    <div class="form-group">
                        <label>No WhatsApp</label>
                        <input type="text" name="whatsapp" class="form-control" placeholder="628xxxxxxxxxx">
                        <small class="text-muted">Format: 628xxx (untuk PO via WA)</small>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" placeholder="supplier@email.com">
                    </div>
                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap supplier"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                </div>
            </form>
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
    $('#tabelSupplier').DataTable({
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

    // SweetAlert Delete
    $(document).on('click', '.btn-hapus', function () {
        var id = $(this).data('id');
        var nama = $(this).data('nama');
        Swal.fire({
            title: 'Hapus Supplier?',
            html: 'Anda yakin ingin menghapus <b>' + nama + '</b>?<br><small class="text-danger">Data yang sudah dihapus tidak bisa dikembalikan!</small>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= base_url('supplier/delete/') ?>' + id;
            }
        });
    });
});
</script>
<?= $this->endSection() ?>
