<?= $this->extend('layout/main_supplier') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-6">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Detail PO: <?= esc($po->no_po) ?></h3>
                <div class="card-tools">
                    <?php
                        $badge = 'secondary';
                        if ($po->status == 'diterima') $badge = 'info';
                        elseif ($po->status == 'diproses') $badge = 'primary';
                        elseif ($po->status == 'dikirim') $badge = 'warning';
                        elseif ($po->status == 'selesai') $badge = 'success';
                    ?>
                    <span class="badge badge-<?= $badge ?>"><?= strtoupper(esc($po->status)) ?></span>
                </div>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Tanggal</dt>
                    <dd class="col-sm-8"><?= date('d F Y', strtotime($po->tanggal)) ?></dd>

                    <dt class="col-sm-4">Bahan Baku</dt>
                    <dd class="col-sm-8"><?= esc($po->nama_barang) ?> (<?= esc($po->kode_barang) ?>)</dd>

                    <dt class="col-sm-4">Jumlah</dt>
                    <dd class="col-sm-8"><?= esc($po->jumlah) ?> <?= esc($po->satuan_barang) ?></dd>

                    <dt class="col-sm-4">Catatan Admin</dt>
                    <dd class="col-sm-8"><?= nl2br(esc($po->catatan_admin ?: '-')) ?></dd>
                </dl>
            </div>
        </div>

        <?php if($po->status != 'selesai'): ?>
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">Perbarui Status PO</h3>
            </div>
            <form action="<?= base_url('supplier-portal/po/update-status/' . $po->id) ?>" method="post">
                <?= csrf_field() ?>
                <div class="card-body">
                    <div class="form-group">
                        <label for="new_status">Update Status Menjadi</label>
                        <select name="new_status" id="new_status" class="form-control" required>
                            <option value="">-- Pilih Status Selanjutnya --</option>
                            <?php if($po->status == 'pending'): ?>
                                <option value="diterima">Diterima</option>
                            <?php elseif($po->status == 'diterima'): ?>
                                <option value="diproses">Diproses</option>
                            <?php elseif($po->status == 'diproses'): ?>
                                <option value="dikirim">Dikirim</option>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="form-group" id="resi_group" style="display:none;">
                        <label for="no_resi">Nomor Resi / Bukti Pengiriman</label>
                        <input type="text" name="no_resi" id="no_resi" class="form-control" placeholder="Masukkan nomor resi...">
                    </div>

                    <div class="form-group">
                        <label for="catatan_supplier">Catatan Tambahan (Opsional)</label>
                        <textarea name="catatan_supplier" id="catatan_supplier" rows="3" class="form-control"><?= esc($po->catatan_supplier) ?></textarea>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan Pembaruan</button>
                    <a href="<?= base_url('supplier-portal/po') ?>" class="btn btn-default float-right">Kembali</a>
                </div>
            </form>
        </div>
        <?php endif; ?>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Progress Status</h3>
            </div>
            <div class="card-body">
                <div class="timeline timeline-inverse">
                    
                    <div class="time-label">
                        <span class="bg-secondary">Status Saat Ini</span>
                    </div>

                    <!-- Timeline Item -->
                    <div>
                        <i class="fas fa-clock bg-secondary"></i>
                        <div class="timeline-item">
                            <h3 class="timeline-header font-weight-bold">Pending</h3>
                            <?php if($po->status == 'pending'): ?>
                            <div class="timeline-body">
                                Menunggu konfirmasi dari Anda (Supplier).
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div>
                        <i class="fas fa-clipboard-check <?= in_array($po->status, ['diterima','diproses','dikirim','selesai']) ? 'bg-info' : 'bg-gray' ?>"></i>
                        <div class="timeline-item">
                            <h3 class="timeline-header font-weight-bold">Diterima</h3>
                            <?php if($po->status == 'diterima'): ?>
                            <div class="timeline-body">
                                PO telah diterima dan akan segera diproses.
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div>
                        <i class="fas fa-cogs <?= in_array($po->status, ['diproses','dikirim','selesai']) ? 'bg-primary' : 'bg-gray' ?>"></i>
                        <div class="timeline-item">
                            <h3 class="timeline-header font-weight-bold">Diproses</h3>
                            <?php if($po->status == 'diproses'): ?>
                            <div class="timeline-body">
                                Barang sedang dipersiapkan/diproduksi.
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div>
                        <i class="fas fa-truck <?= in_array($po->status, ['dikirim','selesai']) ? 'bg-warning' : 'bg-gray' ?>"></i>
                        <div class="timeline-item">
                            <h3 class="timeline-header font-weight-bold">Dikirim</h3>
                            <?php if($po->status == 'dikirim'): ?>
                            <div class="timeline-body">
                                Barang sedang dalam perjalanan. <br>
                                <strong>No Resi:</strong> <?= esc($po->no_resi) ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div>
                        <i class="fas fa-check-circle <?= $po->status == 'selesai' ? 'bg-success' : 'bg-gray' ?>"></i>
                        <div class="timeline-item">
                            <h3 class="timeline-header font-weight-bold">Selesai</h3>
                            <?php if($po->status == 'selesai'): ?>
                            <div class="timeline-body">
                                PO telah selesai dan barang telah diterima oleh gudang.
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div>
                        <i class="fas fa-flag-checkered bg-gray"></i>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(document).ready(function() {
        $('#new_status').change(function() {
            if ($(this).val() == 'dikirim') {
                $('#resi_group').slideDown();
                $('#no_resi').attr('required', true);
            } else {
                $('#resi_group').slideUp();
                $('#no_resi').attr('required', false);
            }
        });
    });
</script>
<?= $this->endSection() ?>
