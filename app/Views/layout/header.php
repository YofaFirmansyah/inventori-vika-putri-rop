<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <a class="nav-link" href="#" id="darkModeToggle" role="button" title="Toggle Dark Mode">
                <i class="fas fa-moon"></i>
            </a>
        </li>
        <?php if(session()->get('role') === 'admin_gudang'): ?>
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('inbox') ?>">
                <i class="far fa-envelope"></i>
                <?php
                $db = \Config\Database::connect();
                $unreadCount = $db->table('inbox_bantuan')->where('status', 'unread')->countAllResults();
                if ($unreadCount > 0):
                ?>
                <span class="badge badge-danger navbar-badge"><?= $unreadCount ?></span>
                <?php endif; ?>
            </a>
        </li>
        <?php endif; ?>
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('profile') ?>">
                <?php 
                $foto = session()->get('foto_profile') ?? 'default.png'; 
                $fotoPath = base_url('uploads/profile/' . $foto);
                ?>
                <img src="<?= $fotoPath ?>" class="img-circle elevation-1" alt="User Image" style="height: 25px; width: 25px; margin-top: -3px; margin-right: 5px; object-fit: cover;">
                <?= session()->get('username') ?? 'Admin' ?>
            </a>
        </li>
    </ul>
</nav>
