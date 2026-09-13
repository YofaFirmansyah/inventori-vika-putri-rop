<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-bell"></i> Pengaturan Notifikasi Stok Minimum</h3>
            </div>
            <form action="<?= base_url('pengaturan/notifikasi/save') ?>" method="post">
                <div class="card-body">
                    <?php if(session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            <i class="icon fas fa-check"></i> <?= session()->getFlashdata('success') ?>
                        </div>
                    <?php endif; ?>

                    <div class="callout callout-info">
                        <h5><i class="fas fa-info-circle"></i> Informasi</h5>
                        <p>Tentukan kontak tujuan notifikasi ketika stok bahan baku mencapai titik <b>Reorder Point (ROP)</b>. Sistem akan mengirim peringatan otomatis melalui <b>Email</b> dan <b>WhatsApp</b> ke kontak yang telah ditentukan di bawah ini.</p>
                    </div>

                    <div class="form-group">
                        <label for="sender_name"><i class="fas fa-user-tag"></i> Nama Pengirim (Sender Name)</label>
                        <input type="text" name="sender_name" class="form-control" id="sender_name"
                            value="<?= esc($sender_name) ?>" required>
                        <small class="form-text text-muted">Nama yang muncul sebagai pengirim pada email dan pesan WhatsApp.</small>
                    </div>

                    <hr>

                    <h5><i class="fas fa-envelope text-primary"></i> Pengaturan Email (SMTP)</h5>
                    <div class="form-group">
                        <label for="target_email">Alamat Email Tujuan</label>
                        <input type="email" name="target_email" class="form-control" id="target_email"
                            value="<?= esc($target_email) ?>" placeholder="admin@vikaputri.com" required>
                        <small class="form-text text-muted">Email Admin atau Kepala Gudang yang menerima notifikasi darurat stok.</small>
                    </div>

                    <hr>

                    <h5><i class="fab fa-whatsapp text-success"></i> Pengaturan WhatsApp API</h5>
                    <div class="form-group">
                        <label for="target_whatsapp">Nomor WhatsApp Tujuan</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fab fa-whatsapp"></i></span>
                            </div>
                            <input type="text" name="target_whatsapp" class="form-control" id="target_whatsapp"
                                value="<?= esc($target_whatsapp) ?>" placeholder="6282128928895" required>
                        </div>
                        <small class="form-text text-muted">Nomor WhatsApp penerima peringatan stok kekurangan stok. Format: 08xxx atau 628xxx.</small>
                    </div>

                    

                </div>
                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Pengaturan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
