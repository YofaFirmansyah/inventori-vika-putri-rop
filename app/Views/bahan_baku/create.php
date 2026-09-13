<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Form Tambah Bahan Baku</h3>
            </div>
            <form action="#" method="post">
                <div class="card-body">
                    <div class="form-group">
                        <label for="kode_barang">Kode Barang</label>
                        <input type="text" class="form-control" id="kode_barang" placeholder="Masukkan Kode Barang">
                    </div>
                    <div class="form-group">
                        <label for="nama_barang">Nama Barang</label>
                        <input type="text" class="form-control" id="nama_barang" placeholder="Masukkan Nama Barang">
                    </div>
                    <div class="form-group">
                        <label for="kategori">Kategori</label>
                        <select class="form-control" id="kategori">
                            <option value="">Pilih Kategori</option>
                            <option value="Kain">Kain</option>
                            <option value="Benang">Benang</option>
                            <option value="Resleting">Resleting</option>
                            <option value="Aksesoris">Aksesoris</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="satuan">Satuan</label>
                        <input type="text" class="form-control" id="satuan" placeholder="Contoh: Roll, Meter, Pcs, Kg">
                    </div>
                    <div class="form-group">
                        <label for="lead_time">Lead Time (Hari)</label>
                        <input type="number" class="form-control" id="lead_time" placeholder="Masukkan Estimasi Waktu Pengiriman">
                    </div>
                </div>
                <div class="card-footer text-right">
                    <a href="<?= base_url('bahanbaku') ?>" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
