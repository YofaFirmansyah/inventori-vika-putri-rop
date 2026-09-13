<?php $role = session()->get('role'); ?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?= base_url() ?>" class="brand-link text-center" style="padding: 10px;">
        <img src="<?= base_url('adminlte/dist/img/vp2.png') ?>" alt="Logo Vika Putri" style="max-height: 50px; opacity: .8">
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
            <div class="image">
                <?php 
                $foto = session()->get('foto_profile') ?? 'default.png'; 
                $fotoPath = base_url('uploads/profile/' . $foto);
                ?>
                <img src="<?= $fotoPath ?>" class="img-circle elevation-2" alt="User Image" style="height: 35px; width: 35px; object-fit: cover; background-color: white;">
            </div>
            <div class="info">
                <a href="<?= base_url('profile') ?>" class="d-block text-light"><?= session()->get('username') ?? 'User' ?></a>
                <small class="text-muted">
                    <?php
                    switch($role) {
                        case 'admin_gudang': echo '<span class="badge badge-success">Admin Gudang</span>'; break;
                        case 'produksi':     echo '<span class="badge badge-info">Produksi</span>'; break;
                        case 'pemilik':      echo '<span class="badge badge-warning">Pemilik</span>'; break;
                        default:             echo '<span class="badge badge-secondary">User</span>';
                    }
                    ?>
                </small>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                
                <!-- Dashboard — all roles -->
                <li class="nav-item">
                    <a href="<?= base_url('/') ?>" class="nav-link <?= (url_is('/') || url_is('dashboard')) ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- ===== DATA MASTER ===== -->
                <?php if($role !== 'produksi' || $role === 'admin_gudang' || $role === 'pemilik'): ?>
                <li class="nav-header">DATA MASTER</li>
                <?php endif; ?>

                <!-- Kelola Data User — admin_gudang ONLY -->
                <?php if($role === 'admin_gudang'): ?>
                <li class="nav-item">
                    <a href="<?= base_url('users') ?>" class="nav-link <?= url_is('users*') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-users-cog"></i>
                        <p>Kelola Data User</p>
                    </a>
                </li>
                <?php endif; ?>

                <!-- Kelola Supplier — admin_gudang: full, pemilik: read-only, produksi: HIDDEN -->
                <?php if($role !== 'produksi'): ?>
                <li class="nav-item">
                    <a href="<?= base_url('supplier') ?>" class="nav-link <?= url_is('supplier*') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-truck"></i>
                        <p>Kelola Supplier
                            <?php if($role === 'pemilik'): ?>
                                <span class="badge badge-secondary right">View</span>
                            <?php endif; ?>
                        </p>
                    </a>
                </li>
                <?php endif; ?>

                <!-- Kelola Bahan Baku — admin_gudang: full CRUD, produksi: read-only, pemilik: read-only -->
                <li class="nav-item">
                    <a href="<?= base_url('bahanbaku') ?>" class="nav-link <?= url_is('bahanbaku*') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-box"></i>
                        <p>Kelola Bahan Baku
                            <?php if($role === 'pemilik' || $role === 'produksi'): ?>
                                <span class="badge badge-secondary right">View</span>
                            <?php endif; ?>
                        </p>
                    </a>
                </li>

                

                

                <!-- ===== TRANSAKSI ===== -->
                <li class="nav-header">TRANSAKSI</li>

                <!-- Stok Masuk — admin_gudang: full, pemilik: read-only, produksi: HIDDEN -->
                <?php if($role !== 'produksi'): ?>
                <li class="nav-item">
                    <a href="<?= base_url('stokmasuk') ?>" class="nav-link <?= url_is('stokmasuk*') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-arrow-circle-down text-success"></i>
                        <p>Pembelian Bahan / Stok Masuk
                            <?php if($role === 'pemilik'): ?>
                                <span class="badge badge-secondary right">View</span>
                            <?php endif; ?>
                        </p>
                    </a>
                </li>
                <?php endif; ?>

                <!-- Purchase Order — admin_gudang ONLY -->
                <?php if($role === 'admin_gudang'): ?>
                <li class="nav-item">
                    <a href="<?= base_url('purchaseorder') ?>" class="nav-link <?= url_is('purchaseorder*') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-file-invoice"></i>
                        <p>Purchase Order
                            <?php
                            $db = \Config\Database::connect();
                            $poPending = $db->table('purchase_orders')->where('status', 'pending')->countAllResults();
                            if ($poPending > 0):
                            ?>
                            <span class="badge badge-warning right"><?= $poPending ?></span>
                            <?php endif; ?>
                        </p>
                    </a>
                </li>
                <?php endif; ?>

                <!-- Stok Keluar — all roles can see, produksi can create, pemilik read-only -->
                <li class="nav-item">
                    <a href="<?= base_url('stokkeluar') ?>" class="nav-link <?= url_is('stokkeluar*') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-arrow-circle-up text-danger"></i>
                        <p>Pemakaian Produksi / Stok Keluar
                            <?php if($role === 'pemilik'): ?>
                                <span class="badge badge-secondary right">View</span>
                            <?php endif; ?>
                        </p>
                    </a>
                </li>

                <!-- ===== SISTEM ===== -->
                <!-- Laporan — admin_gudang & pemilik only, produksi: HIDDEN -->
                <?php if($role !== 'produksi'): ?>
                <li class="nav-header">SISTEM</li>
                <li class="nav-item <?= url_is('laporan*') ? 'menu-open' : '' ?>">
                    <a href="#" class="nav-link <?= url_is('laporan*') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-file-alt"></i>
                        <p>
                            Laporan
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('laporan/stok') ?>" class="nav-link <?= url_is('laporan/stok') ? 'active' : '' ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Stok Bahan Baku</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url('laporan/transaksi') ?>" class="nav-link <?= url_is('laporan/transaksi') ? 'active' : '' ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Laporan Produksi</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Log Aktivitas — admin_gudang & pemilik -->
                <li class="nav-item">
                    <a href="<?= base_url('log') ?>" class="nav-link <?= url_is('log*') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-history"></i>
                        <p>Log Aktivitas</p>
                    </a>
                </li>
                <?php endif; ?>

                <!-- Pengaturan Notifikasi — admin_gudang ONLY -->
                <?php if($role === 'admin_gudang'): ?>
                <li class="nav-item">
                    <a href="<?= base_url('pengaturan/notifikasi') ?>" class="nav-link <?= url_is('pengaturan*') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-bell"></i>
                        <p>Pengaturan Notifikasi</p>
                    </a>
                </li>
                <?php endif; ?>


                <!-- Inbox Bantuan — admin_gudang ONLY -->
                <?php if($role === 'admin_gudang'): ?>
                <li class="nav-item">
                    <a href="<?= base_url('inbox') ?>" class="nav-link <?= url_is('inbox*') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-inbox"></i>
                        <p>Inbox Bantuan
                            <?php
                            $db = \Config\Database::connect();
                            $unreadCount = $db->table('inbox_bantuan')->where('status', 'unread')->countAllResults();
                            if ($unreadCount > 0):
                            ?>
                            <span class="badge badge-danger right"><?= $unreadCount ?></span>
                            <?php endif; ?>
                        </p>
                    </a>
                </li>
                <?php endif; ?>

                <!-- Logout -->
                <li class="nav-header">AKUN</li>
                <li class="nav-item">
                    <a href="<?= base_url('logout') ?>" class="nav-link">
                        <i class="nav-icon fas fa-sign-out-alt text-danger"></i>
                        <p>Logout</p>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
