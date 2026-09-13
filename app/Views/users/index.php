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
                <h3 class="card-title">Daftar User Sistem</h3>
            </div>
            <div class="card-body">
                <?php if(session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>
                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>
                <table id="tabelUsers" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>No Telp</th>
                            <th>Role</th>
                            <th>Status Verifikasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach($users as $user): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($user->username) ?></td>
                            <td><?= esc($user->email ?? '-') ?></td>
                            <td><?= esc($user->no_telp ?? '-') ?></td>
                            <td>
                                <?php
                                switch($user->role) {
                                    case 'admin_gudang': echo '<span class="badge badge-success">Admin Gudang</span>'; break;
                                    case 'produksi':     echo '<span class="badge badge-info">Produksi</span>'; break;
                                    case 'pemilik':      echo '<span class="badge badge-warning">Pemilik</span>'; break;
                                    case 'supplier':     echo '<span class="badge badge-primary">Supplier</span>'; break;
                                    default:             echo '<span class="badge badge-secondary">User</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <?php if($user->role == 'supplier'): ?>
                                    <?php if(isset($user->is_verified) && $user->is_verified == 1): ?>
                                        <span class="badge badge-success">Terverifikasi</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Menunggu Verifikasi</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    - 
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($user->role == 'supplier'): ?>
                                    <form action="<?= base_url('users/verify/' . $user->id) ?>" method="post" class="d-inline">
                                        <button type="submit" class="btn btn-<?= (isset($user->is_verified) && $user->is_verified == 1) ? 'secondary' : 'success' ?> btn-xs">
                                            <i class="fas fa-<?= (isset($user->is_verified) && $user->is_verified == 1) ? 'times' : 'check' ?>"></i>
                                            <?= (isset($user->is_verified) && $user->is_verified == 1) ? 'Batal Verifikasi' : 'Verifikasi' ?>
                                        </button>
                                    </form>
                                <?php endif; ?>
                                <button class="btn btn-warning btn-xs" data-toggle="modal" data-target="#modalEdit<?= $user->id ?>"><i class="fas fa-edit"></i> Edit</button>
                                <?php if($user->id != session()->get('user_id')): ?>
                                <button class="btn btn-danger btn-xs btn-hapus" data-id="<?= $user->id ?>" data-nama="<?= esc($user->username) ?>"><i class="fas fa-trash"></i></button>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <!-- Modal Edit per user -->
                        <div class="modal fade" id="modalEdit<?= $user->id ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="<?= base_url('users/update/' . $user->id) ?>" method="post">
                                        <div class="modal-header bg-warning">
                                            <h5 class="modal-title">Edit User: <?= esc($user->username) ?></h5>
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label>Username <span class="text-danger">*</span></label>
                                                <input type="text" name="username" class="form-control" value="<?= esc($user->username) ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Email <span class="text-danger">*</span></label>
                                                <input type="email" name="email" class="form-control" value="<?= esc($user->email ?? '') ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label>No Telp</label>
                                                <input type="text" name="no_telp" class="form-control" value="<?= esc($user->no_telp ?? '') ?>">
                                            </div>
                                            <div class="form-group">
                                                <label>Role <span class="text-danger">*</span></label>
                                                <select name="role" class="form-control" required>
                                                    <option value="admin_gudang" <?= $user->role == 'admin_gudang' ? 'selected' : '' ?>>Admin Gudang</option>
                                                    <option value="produksi" <?= $user->role == 'produksi' ? 'selected' : '' ?>>Produksi</option>
                                                    <option value="pemilik" <?= $user->role == 'pemilik' ? 'selected' : '' ?>>Pemilik</option>
                                                    <option value="supplier" <?= $user->role == 'supplier' ? 'selected' : '' ?>>Supplier</option>
                                                </select>
                                            </div>
                                            <hr>
                                            <div class="form-group">
                                                <label>Password Baru <small class="text-muted">(Kosongkan jika tidak ingin mengubah password)</small></label>
                                                <input type="password" name="password_baru" class="form-control" placeholder="Masukkan password baru...">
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
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('adminlte/plugins/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('adminlte/plugins/sweetalert2/sweetalert2.min.js') ?>"></script>
<script>
$(function () {
    $('#tabelUsers').DataTable({
        "paging": true, "searching": true, "ordering": true, "autoWidth": false, "responsive": true,
        "language": {
            "search": "Cari:", "lengthMenu": "Tampilkan _MENU_ data",
            "info": "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            "paginate": { "first": "Awal", "last": "Akhir", "next": "›", "previous": "‹" },
            "emptyTable": "Tidak ada data tersedia"
        }
    });

    $(document).on('click', '.btn-hapus', function () {
        var id = $(this).data('id');
        var nama = $(this).data('nama');
        Swal.fire({
            title: 'Hapus User?',
            html: 'Anda yakin ingin menghapus user <b>' + nama + '</b>?<br><small class="text-danger">Tindakan ini tidak dapat dibatalkan!</small>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= base_url('users/delete/') ?>' + id;
            }
        });
    });
});
</script>
<?= $this->endSection() ?>
