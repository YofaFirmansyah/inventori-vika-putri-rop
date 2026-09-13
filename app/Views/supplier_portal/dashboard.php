<?= $this->extend('layout/main_supplier') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h4 class="mb-0">Selamat datang, <?= esc($supplier->nama_supplier ?? 'Supplier') ?>!</h4>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-secondary">
            <div class="inner">
                <h3><?= $pending_count ?></h3>
                <p>PO Pending</p>
            </div>
            <div class="icon">
                <i class="fas fa-clock"></i>
            </div>
            <a href="<?= base_url('supplier-portal/po?status=pending') ?>" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3><?= $diproses_count ?></h3>
                <p>PO Diproses</p>
            </div>
            <div class="icon">
                <i class="fas fa-cogs"></i>
            </div>
            <a href="<?= base_url('supplier-portal/po?status=diproses') ?>" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3><?= $dikirim_count ?></h3>
                <p>PO Dalam Pengiriman</p>
            </div>
            <div class="icon">
                <i class="fas fa-truck"></i>
            </div>
            <a href="<?= base_url('supplier-portal/po?status=dikirim') ?>" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3><?= $selesai_count ?></h3>
                <p>PO Selesai</p>
            </div>
            <div class="icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <a href="<?= base_url('supplier-portal/history') ?>" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">PO Terbaru (Membutuhkan Tindakan)</h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped table-valign-middle">
                    <thead>
                        <tr>
                            <th>No PO</th>
                            <th>Tanggal</th>
                            <th>Bahan Baku</th>
                            <th>Qty</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recent_pos)): ?>
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada PO terbaru.</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($recent_pos as $po): 
                                if ($po->status == 'selesai') continue;    
                            ?>
                            <tr>
                                <td><?= esc($po->no_po) ?></td>
                                <td><?= date('d/m/Y', strtotime($po->tanggal)) ?></td>
                                <td><?= esc($po->nama_barang) ?></td>
                                <td><?= esc($po->jumlah) ?> <?= esc($po->satuan) ?></td>
                                <td>
                                    <?php
                                        $badge = 'secondary';
                                        if ($po->status == 'diterima') $badge = 'info';
                                        elseif ($po->status == 'diproses') $badge = 'primary';
                                        elseif ($po->status == 'dikirim') $badge = 'warning';
                                        elseif ($po->status == 'selesai') $badge = 'success';
                                    ?>
                                    <span class="badge badge-<?= $badge ?>"><?= strtoupper(esc($po->status)) ?></span>
                                </td>
                                <td>
                                    <a href="<?= base_url('supplier-portal/po/detail/' . $po->id) ?>" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
