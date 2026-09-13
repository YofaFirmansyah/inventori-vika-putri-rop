<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white">
                <h3 class="card-title mt-1">Detail Purchase Order: <b><?= $po->no_po ?></b></h3>
                <div class="card-tools">
                    <?php
                    $badgeClass = 'secondary';
                    if($po->status === 'diterima') $badgeClass = 'info';
                    if($po->status === 'diproses') $badgeClass = 'primary';
                    if($po->status === 'dikirim') $badgeClass = 'warning';
                    if($po->status === 'selesai') $badgeClass = 'success';
                    ?>
                    <span class="badge badge-<?= $badgeClass ?> p-2" style="font-size: 14px;"><?= ucfirst($po->status) ?></span>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Kolom Kiri: Info PO -->
                    <div class="col-md-6">
                        <p class="lead">Informasi Pesanan</p>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <th style="width: 35%">Tanggal PO</th>
                                <td>: <?= date('d F Y', strtotime($po->tanggal)) ?></td>
                            </tr>
                            <tr>
                                <th>Admin Pembuat</th>
                                <td>: <?= $po->username ?></td>
                            </tr>
                            <tr>
                                <th>Bahan Baku</th>
                                <td>: <?= $po->nama_barang ?> (<?= $po->kode_barang ?>)</td>
                            </tr>
                            <tr>
                                <th>Jumlah Pesanan</th>
                                <td>: <b><?= $po->jumlah ?> <?= $po->satuan_barang ?></b></td>
                            </tr>
                            <?php if(!empty($po->no_resi)): ?>
                            <tr>
                                <th>No. Resi Pengiriman</th>
                                <td>: <span class="text-primary font-weight-bold"><?= $po->no_resi ?></span></td>
                            </tr>
                            <?php endif; ?>
                        </table>
                    </div>
                    
                    <!-- Kolom Kanan: Info Supplier -->
                    <div class="col-md-6">
                        <p class="lead">Informasi Supplier</p>
                        <div class="border p-3 rounded" style="background-color: #f8f9fa;">
                            <strong><?= $po->nama_supplier ?></strong><br>
                            <?= $po->supplier_alamat ?><br>
                            Telepon: <?= $po->supplier_telp ?: '-' ?><br>
                            WhatsApp: <?= $po->supplier_wa ?: '-' ?><br>
                            Email: <?= $po->supplier_email ?: '-' ?>
                        </div>
                    </div>
                </div>

                <hr>
                
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="text-muted">Catatan Admin (Instruksi)</label>
                            <div class="p-3 border rounded <?= empty($po->catatan_admin) ? 'text-center text-muted' : '' ?>" style="min-height: 80px; background-color: #fff;">
                                <?= empty($po->catatan_admin) ? '<i>Tidak ada catatan</i>' : nl2br(esc($po->catatan_admin)) ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="text-muted">Catatan Supplier (Balasan)</label>
                            <div class="p-3 border rounded <?= empty($po->catatan_supplier) ? 'text-center text-muted' : '' ?>" style="min-height: 80px; background-color: #f4f6f9;">
                                <?= empty($po->catatan_supplier) ? '<i>Belum ada catatan dari supplier</i>' : nl2br(esc($po->catatan_supplier)) ?>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="card-footer bg-white text-right">
                <a href="<?= base_url('purchaseorder') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
                <button type="button" class="btn btn-default" onclick="window.print()"><i class="fas fa-print"></i> Cetak</button>
                
                <?php if(session()->get('role') === 'admin_gudang' && $po->status === 'pending'): ?>
                <a href="<?= base_url('purchaseorder/wa/' . $po->id) ?>" class="btn btn-success" target="_blank">
                    <i class="fab fa-whatsapp"></i> Kirim Ulang WA
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
