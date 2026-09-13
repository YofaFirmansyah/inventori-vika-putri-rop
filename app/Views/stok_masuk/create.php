<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card card-success">
            <div class="card-header">
                <h3 class="card-title">Form Input Pembelian Bahan / Stok Masuk</h3>
            </div>
            <form action="<?= base_url('stokmasuk/store') ?>" method="post">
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
                        <input type="text" name="no_transaksi" class="form-control" id="no_transaksi" value="TRM-<?= date('YmdHis') ?>" required readonly>
                        <small class="text-muted">Kode transaksi dibuat otomatis dan tidak dapat diubah.</small>
                    </div>
                    <div class="form-group">
                        <label for="supplier_id">Supplier</label>
                        <select name="supplier_id" class="form-control" id="supplier_id">
                            <option value="">-- Pilih Supplier (Opsional) --</option>
                            <?php foreach($suppliers as $sup): ?>
                            <option value="<?= $sup->id ?>"><?= $sup->nama_supplier ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="bahan_baku_id">Bahan Baku</label>
                        <select name="bahan_baku_id" class="form-control" id="bahan_baku_id" required>
                            <option value="">-- Pilih Bahan Baku --</option>
                            <?php foreach($bahan_baku as $bb): ?>
                                <?php $warningTag = ($bb->stok_tersedia <= $bb->rop) ? ' [⚠️ Kekurangan Stok]' : ''; ?>
                                <option value="<?= $bb->id ?>"><?= $bb->nama_barang ?> (Stok: <?= $bb->stok_tersedia ?> <?= $bb->satuan ?>)<?= $warningTag ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="jumlah">Jumlah Pembelian</label>
                        <input type="number" name="jumlah" class="form-control" id="jumlah" placeholder="Masukkan jumlah barang masuk" min="1" required>
                    </div>
                    <div class="form-group">
                        <label for="keterangan">Keterangan <span class="text-danger">*</span></label>
                        <textarea name="keterangan" class="form-control" id="keterangan" rows="2" placeholder="Contoh: Pembelian rutin bulanan dari supplier" required></textarea>
                    </div>
                </div>
                <div class="card-footer text-right">
                    <a href="<?= base_url('stokmasuk') ?>" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan Pembelian</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
