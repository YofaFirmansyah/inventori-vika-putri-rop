<?= $this->extend(session()->get('role') === 'supplier' ? 'layout/main_supplier' : 'layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <!-- Profile Image -->
        <div class="card card-primary card-outline">
            <div class="card-body box-profile">
                <div class="text-center">
                    <?php 
                    $foto = $user->foto_profile ?? 'default.png';
                    $fotoPath = base_url('uploads/profile/' . $foto);
                    ?>
                    <img class="profile-user-img img-fluid img-circle"
                         src="<?= $fotoPath ?>"
                         alt="User profile picture" style="height: 100px; width: 100px; object-fit: cover;">
                </div>
                <h3 class="profile-username text-center"><?= esc($user->username) ?></h3>
                <p class="text-muted text-center">
                    <?php
                    switch($user->role) {
                        case 'admin_gudang': echo 'Admin Gudang'; break;
                        case 'produksi':     echo 'Produksi'; break;
                        case 'pemilik':      echo 'Pemilik'; break;
                        case 'supplier':     echo 'Supplier'; break;
                    }
                    ?>
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-9">
        <div class="card">
            <div class="card-header bg-primary">
                <h3 class="card-title">Edit Profile</h3>
            </div>
            <div class="card-body">
                <?php if(session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>
                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>

                <form action="<?= base_url('profile/update') ?>" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Username <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" name="username" class="form-control" value="<?= esc($user->username) ?>" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Email <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="email" name="email" class="form-control" value="<?= esc($user->email ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">No. Telepon</label>
                        <div class="col-sm-9">
                            <input type="text" name="no_telp" class="form-control" value="<?= esc($user->no_telp ?? '') ?>" placeholder="Misal: 08123456789">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Foto Profile</label>
                        <div class="col-sm-9">
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="foto_profile" name="foto_profile" accept="image/png, image/jpeg, image/jpg">
                                <label class="custom-file-label" for="foto_profile">Pilih file... (Max 2MB)</label>
                            </div>
                            <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengubah foto.</small>
                        </div>
                    </div>
                    <hr>
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Password Baru</label>
                        <div class="col-sm-9">
                            <input type="password" name="password_baru" class="form-control" placeholder="Masukkan password baru...">
                            <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengubah password.</small>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="offset-sm-3 col-sm-9">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('adminlte/plugins/bs-custom-file-input/bs-custom-file-input.min.js') ?>"></script>
<script>
$(function () {
  bsCustomFileInput.init();
});
</script>
<?= $this->endSection() ?>
