<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Audit Log / Riwayat Aktivitas Sistem</h3>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Tanggal & Waktu</th>
                    <th>Admin (User)</th>
                    <th>Aktivitas</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($logs)): ?>
                <tr><td colspan="3" class="text-center">Belum ada aktivitas terekam.</td></tr>
                <?php endif; ?>
                
                <?php foreach($logs as $log): ?>
                <tr>
                    <td><?= $log->tanggal ?></td>
                    <td><?= $log->username ?></td>
                    <td><?= $log->aktivitas ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
