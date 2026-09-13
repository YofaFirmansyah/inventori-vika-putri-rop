<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card card-danger">
            <div class="card-header">
                <h3 class="card-title">Form Input Pemakaian Produksi / Stok Keluar</h3>
            </div>
            <form action="<?= base_url('stokkeluar/store') ?>" method="post">
                <div class="card-body">
                    <?php if(session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="tanggal">Tanggal Transaksi</label>
                        <input type="date" name="tanggal" class="form-control" id="tanggal" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="no_transaksi">No Transaksi</label>
                        <input type="text" name="no_transaksi" class="form-control" id="no_transaksi" value="TRK-<?= date('YmdHis') ?>" required readonly>
                        <small class="text-muted">Kode transaksi dibuat otomatis dan tidak dapat diubah.</small>
                    </div>
                    <div class="form-group">
                        <label for="bahan_baku">Bahan Baku</label>
                        <select name="bahan_baku_id" class="form-control" id="bahan_baku" required>
                            <option value="">Pilih Bahan Baku</option>
                            <?php foreach($bahan_baku as $bb): ?>
                                <?php $peringatan = ($bb->stok_tersedia <= $bb->rop) ? ' [⚠️ KRITIS]' : ''; ?>
                                <option value="<?= $bb->id ?>"><?= $bb->nama_barang ?> (Sisa <?= $bb->stok_tersedia ?> <?= $bb->satuan ?> | Batas ROP: <?= $bb->rop ?>)<?= $peringatan ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="jumlah">Jumlah Pemakaian Produksi</label>
                        <input type="number" name="jumlah" class="form-control" id="jumlah" placeholder="Masukkan Angka Penggunaan" required>
                    </div>
                    <div class="form-group">
                        <label for="keterangan">Keterangan / Tujuan Produksi <span class="text-danger">*</span></label>
                        <textarea name="keterangan" class="form-control" id="keterangan" rows="2" placeholder="Contoh: Produksi Tas Ransel Batch #103" required></textarea>
                    </div>
                </div>
                <div class="card-footer text-right">
                    <a href="<?= base_url('stokkeluar') ?>" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-danger">Simpan Transaksi & Cek ROP</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
