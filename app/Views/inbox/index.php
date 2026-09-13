<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-inbox"></i> Inbox Bantuan</h3>
            </div>
            <div class="card-body">
                <?php if(empty($messages)): ?>
                    <div class="alert alert-info text-center">Belum ada pesan bantuan masuk.</div>
                <?php else: ?>
                <table id="tabelInbox" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama</th>
                            <th>Email / WhatsApp</th>
                            <th>Pesan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach($messages as $msg): ?>
                        <tr class="<?= $msg->status === 'unread' ? 'font-weight-bold' : '' ?>">
                            <td><?= $no++ ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($msg->created_at)) ?></td>
                            <td><?= esc($msg->nama) ?></td>
                            <td><?= esc($msg->email_whatsapp) ?></td>
                            <td><?= esc(mb_substr($msg->pesan, 0, 50)) ?><?= mb_strlen($msg->pesan) > 50 ? '...' : '' ?></td>
                            <td>
                                <?php if($msg->status === 'unread'): ?>
                                    <span class="badge badge-danger"><i class="fas fa-envelope"></i> Belum Dibaca</span>
                                <?php else: ?>
                                    <span class="badge badge-success"><i class="fas fa-envelope-open"></i> Dibaca</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-info btn-xs btn-lihat"
                                        data-id="<?= $msg->id ?>"
                                        data-nama="<?= esc($msg->nama) ?>"
                                        data-kontak="<?= esc($msg->email_whatsapp) ?>"
                                        data-pesan="<?= esc($msg->pesan) ?>"
                                        data-tanggal="<?= date('d/m/Y H:i', strtotime($msg->created_at)) ?>"
                                        data-toggle="modal" data-target="#modalDetail">
                                    <i class="fas fa-eye"></i> Lihat
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Pesan -->
<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title"><i class="fas fa-envelope-open-text"></i> Detail Pesan Bantuan</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <dl class="row">
                    <dt class="col-sm-4">Dari</dt>
                    <dd class="col-sm-8" id="detailNama"></dd>
                    <dt class="col-sm-4">Kontak</dt>
                    <dd class="col-sm-8" id="detailKontak"></dd>
                    <dt class="col-sm-4">Tanggal</dt>
                    <dd class="col-sm-8" id="detailTanggal"></dd>
                    <dt class="col-sm-4">Pesan</dt>
                    <dd class="col-sm-8">
                        <div class="p-2 bg-light rounded" id="detailPesan" style="white-space: pre-wrap;"></div>
                    </dd>
                </dl>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('adminlte/plugins/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
<script>
$(function () {
    $('#tabelInbox').DataTable({
        "paging": true, "searching": true, "ordering": true, "autoWidth": false, "responsive": true,
        "order": [[1, "desc"]],
        "language": {
            "search": "Cari:", "lengthMenu": "Tampilkan _MENU_ data",
            "info": "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            "paginate": { "first": "Awal", "last": "Akhir", "next": "›", "previous": "‹" },
            "emptyTable": "Tidak ada pesan"
        }
    });

    // Auto-mark as read when viewing detail
    $(document).on('click', '.btn-lihat', function () {
        var id = $(this).data('id');
        $('#detailNama').text($(this).data('nama'));
        $('#detailKontak').text($(this).data('kontak'));
        $('#detailPesan').text($(this).data('pesan'));
        $('#detailTanggal').text($(this).data('tanggal'));

        // Send AJAX to mark as read
        $.post('<?= base_url('inbox/markread/') ?>' + id).done(function() {
            // Reload page after modal closes to reflect status change
            $('#modalDetail').on('hidden.bs.modal', function () {
                location.reload();
            });
        });
    });
});
</script>
<?= $this->endSection() ?>
