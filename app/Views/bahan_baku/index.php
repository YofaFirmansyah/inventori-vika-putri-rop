<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('adminlte/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Bahan Baku</h3>
                <div class="card-tools">
                    <?php if(session()->get('role') === 'admin_gudang'): ?>
                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambah">
                        <i class="fas fa-plus"></i> Tambah Bahan Baku
                    </button>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <?php if(session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>
                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>
                <table id="tabelBahanBaku" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Satuan</th>
                            <th>Stok</th>
                            <th>d / L / SS</th>
                            <th>ROP</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach($items as $item): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $item->kode_barang ?></td>
                            <td><?= $item->nama_barang ?></td>
                            <td><?= ucfirst($item->kategori) ?></td>
                            <td><?= $item->satuan ?></td>
                            <td><b><?= $item->stok_tersedia ?></b></td>
                            <td><small><?= $item->rata_rata_pemakaian ?> / <?= $item->lead_time ?> / <?= $item->safety_stock ?></small></td>
                            <td><b><?= $item->rop ?></b></td>
                            <td>
                                <?php if($item->status == 'Kekurangan Stok'): ?>
                                    <span class="badge badge-danger">Kekurangan Stok</span>
                                <?php elseif($item->status == 'Warning'): ?>
                                    <span class="badge badge-warning">Warning</span>
                                <?php else: ?>
                                    <span class="badge badge-success">Aman</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if(session()->get('role') === 'admin_gudang'): ?>
                                <?php if($item->status == 'Warning' || $item->status == 'Kekurangan Stok'): ?>
                                <button class="btn btn-info btn-xs mb-1" data-toggle="modal" data-target="#modalPO<?= $item->id ?>" title="Buat PO">📱 Buat PO</button>
                                <?php endif; ?>
                                <button class="btn btn-warning btn-xs mb-1" data-toggle="modal" data-target="#modalEdit<?= $item->id ?>"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-danger btn-xs mb-1 btn-hapus" data-id="<?= $item->id ?>" data-nama="<?= $item->nama_barang ?>"><i class="fas fa-trash"></i></button>
                                <?php else: ?>
                                <span class="badge badge-secondary">Read Only</span>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <!-- Modal Edit per item -->
                        <div class="modal fade" id="modalEdit<?= $item->id ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <form action="<?= base_url('bahanbaku/update/' . $item->id) ?>" method="post">
                                        <div class="modal-header bg-warning">
                                            <h5 class="modal-title">Edit Bahan Baku: <?= $item->nama_barang ?></h5>
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-6 form-group">
                                                    <label>Kode Barang</label>
                                                    <input type="text" class="form-control" value="<?= $item->kode_barang ?>" disabled>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <label>Nama Barang <span class="text-danger">*</span></label>
                                                    <input type="text" name="nama_barang" class="form-control" value="<?= $item->nama_barang ?>" required>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 form-group">
                                                    <label>Kategori <span class="text-danger">*</span></label>
                                                    <select name="kategori" class="form-control" required>
                                                        <option value="kain" <?= $item->kategori == 'kain' ? 'selected' : '' ?>>Kain</option>
                                                        <option value="benang" <?= $item->kategori == 'benang' ? 'selected' : '' ?>>Benang</option>
                                                        <option value="resleting" <?= $item->kategori == 'resleting' ? 'selected' : '' ?>>Resleting</option>
                                                        <option value="aksesoris" <?= $item->kategori == 'aksesoris' ? 'selected' : '' ?>>Aksesoris</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <label>Satuan <span class="text-danger">*</span></label>
                                                    <select name="satuan" class="form-control" required>
                                                        <option value="Meter" <?= $item->satuan == 'Meter' ? 'selected' : '' ?>>Meter</option>
                                                        <option value="Roll" <?= $item->satuan == 'Roll' ? 'selected' : '' ?>>Roll</option>
                                                        <option value="Pcs" <?= $item->satuan == 'Pcs' ? 'selected' : '' ?>>Pcs</option>
                                                        <option value="Cones" <?= $item->satuan == 'Cones' ? 'selected' : '' ?>>Cones</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-3 form-group">
                                                    <label>Stok Tersedia <span class="text-danger">*</span></label>
                                                    <!-- [BUG FIX] Dibuat disabled agar admin tidak bisa manipulasi stok manual -->
                                                    <input type="number" class="form-control" value="<?= $item->stok_tersedia ?>" min="0" disabled>
                                                    <small class="text-muted">Diubah via transaksi</small>
                                                </div>
                                                <div class="col-md-3 form-group">
                                                    <label>Pemakaian Harian (d) <span class="text-danger">*</span></label>
                                                    <input type="number" name="rata_rata_pemakaian" class="form-control" value="<?= $item->rata_rata_pemakaian ?>" step="0.01" min="0" required>
                                                </div>
                                                <div class="col-md-3 form-group">
                                                    <label>Lead Time (L) <span class="text-danger">*</span></label>
                                                    <input type="number" name="lead_time" class="form-control" value="<?= $item->lead_time ?>" min="0" required>
                                                    <small class="text-muted">Dalam hari</small>
                                                </div>
                                                <div class="col-md-3 form-group">
                                                    <label>Safety Stock (SS)</label>
                                                    <input type="text" class="form-control" value="<?= $item->safety_stock ?> (Otomatis)" disabled>
                                                </div>
                                            </div>
                                            <div class="callout callout-info">
                                                <small><b>ROP = (d × L) + SS = (<?= $item->rata_rata_pemakaian ?> × <?= $item->lead_time ?>) + <?= $item->safety_stock ?> = <?= $item->rop ?></b></small>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Modal PO per item -->
                        <div class="modal fade" id="modalPO<?= $item->id ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="<?= base_url('purchaseorder/store') ?>" method="post">
                                        <div class="modal-header bg-info">
                                            <h5 class="modal-title">Buat Purchase Order</h5>
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label>Bahan Baku</label>
                                                <input type="text" class="form-control" value="<?= $item->nama_barang ?>" readonly>
                                                <input type="hidden" name="bahan_baku_id" value="<?= $item->id ?>">
                                            </div>
                                            <div class="form-group">
                                                <label>Jumlah Pesanan <span class="text-danger">*</span></label>
                                                <?php
                                                $defQty = $item->rop - $item->stok_tersedia + $item->safety_stock;
                                                $defQty = $defQty > 0 ? $defQty : 0;
                                                ?>
                                                <input type="number" name="jumlah" class="form-control" value="<?= $defQty ?>" min="1" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Pilih Supplier <span class="text-danger">*</span></label>
                                                <select name="supplier_id" class="form-control" required>
                                                    <option value="">-- Pilih Supplier --</option>
                                                    <?php foreach($suppliers as $sup): ?>
                                                    <option value="<?= $sup->id ?>"><?= $sup->nama_supplier ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>Catatan Admin</label>
                                                <textarea name="catatan_admin" class="form-control" rows="3" placeholder="Opsional..."></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-info"><i class="fas fa-paper-plane"></i> Buat & Kirim PO</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="<?= base_url('bahanbaku/store') ?>" method="post">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title"><i class="fas fa-plus"></i> Tambah Bahan Baku Baru</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Kode Barang</label>
                            <input type="text" class="form-control" placeholder="Akan dibuat otomatis" disabled>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" name="nama_barang" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Kategori <span class="text-danger">*</span></label>
                            <select name="kategori" class="form-control" required>
                                <option value="">-- Pilih Kategori --</option>
                                <option value="kain">Kain</option>
                                <option value="benang">Benang</option>
                                <option value="resleting">Resleting</option>
                                <option value="aksesoris">Aksesoris</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Satuan <span class="text-danger">*</span></label>
                            <select name="satuan" class="form-control" required>
                                <option value="">-- Pilih Satuan --</option>
                                <option value="Meter">Meter</option>
                                <option value="Roll">Roll</option>
                                <option value="Pcs">Pcs</option>
                                <option value="Cones">Cones</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 form-group">
                            <label>Stok Awal <span class="text-danger">*</span></label>
                            <input type="number" name="stok_tersedia" class="form-control" placeholder="0" min="0" required>
                            <small class="text-muted">Akan masuk ke history</small>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Pemakaian Harian (d) <span class="text-danger">*</span></label>
                            <input type="number" name="rata_rata_pemakaian" class="form-control" placeholder="0" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Lead Time (L) <span class="text-danger">*</span></label>
                            <input type="number" name="lead_time" class="form-control" placeholder="0" min="0" required>
                            <small class="text-muted">Dalam hari</small>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Safety Stock (SS)</label>
                            <input type="text" class="form-control" placeholder="Otomatis" disabled>
                        </div>
                    </div>
                    <div class="callout callout-info">
                        <small><b>ROP akan otomatis dihitung: ROP = (d × L) + SS</b></small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('adminlte/plugins/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('adminlte/plugins/sweetalert2/sweetalert2.min.js') ?>"></script>
<script>
$(function () {
    $('#tabelBahanBaku').DataTable({
        "paging": true,
        "lengthChange": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
        "language": {
            "search": "Cari:",
            "lengthMenu": "Tampilkan _MENU_ data",
            "info": "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            "paginate": { "first": "Awal", "last": "Akhir", "next": "›", "previous": "‹" },
            "emptyTable": "Tidak ada data tersedia"
        }
    });

    // SweetAlert Delete
    $(document).on('click', '.btn-hapus', function () {
        var id = $(this).data('id');
        var nama = $(this).data('nama');
        Swal.fire({
            title: 'Hapus Bahan Baku?',
            html: 'Anda yakin ingin menghapus <b>' + nama + '</b>?<br><small class="text-danger">Data yang sudah dihapus tidak bisa dikembalikan!</small>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= base_url('bahanbaku/delete/') ?>' + id;
            }
        });
    });
});
</script>
<?= $this->endSection() ?>
