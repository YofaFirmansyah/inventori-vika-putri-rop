<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Form Tambah Supplier</h3>
            </div>
            <form action="#" method="post">
                <div class="card-body">
                    <div class="form-group">
                        <label for="kode_supplier">Kode Supplier</label>
                        <input type="text" class="form-control" id="kode_supplier" placeholder="Masukkan Kode Supplier">
                    </div>
                    <div class="form-group">
                        <label for="nama_supplier">Nama Supplier</label>
                        <input type="text" class="form-control" id="nama_supplier" placeholder="Masukkan Nama Supplier">
                    </div>
                    <div class="form-group">
                        <label for="alamat">Alamat Lengkap</label>
                        <textarea class="form-control" id="alamat" rows="3" placeholder="Masukkan Alamat Supplier"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="telepon">Nomor Telepon</label>
                        <input type="text" class="form-control" id="telepon" placeholder="Masukkan Nomor Telepon/WhatsApp">
                    </div>
                </div>
                <div class="card-footer text-right">
                    <a href="<?= base_url('supplier') ?>" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
