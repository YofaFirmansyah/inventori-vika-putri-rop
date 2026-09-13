<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?? 'Dashboard' ?> | PT Vika Putri</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= base_url('adminlte/plugins/fontawesome-free/css/all.min.css') ?>">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?= base_url('adminlte/dist/css/adminlte.min.css') ?>">
    <!-- Custom Theme style -->
    <link rel="stylesheet" href="<?= base_url('css/custom-theme.css') ?>">
    <!-- Print CSS -->
    <style>
        @media print {
            .main-sidebar,
            .main-header,
            .main-footer,
            .content-header,
            .card-tools,
            .btn,
            .no-print {
                display: none !important;
            }
            .content-wrapper {
                margin-left: 0 !important;
                padding: 0 !important;
            }
            .card {
                border: none !important;
                box-shadow: none !important;
            }
        }
    </style>
    <?= $this->renderSection('styles') ?>
</head>
<body class="hold-transition sidebar-mini">
<!-- Dark Mode Init Script to prevent flash -->
<script>
    if (localStorage.getItem('theme') === 'dark') {
        document.body.classList.add('dark-mode');
    }
</script>
<div class="wrapper">

    <!-- Navbar -->
    <?= $this->include('layout/header') ?>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <?= $this->include('layout/sidebar') ?>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1><?= $title ?? 'Halaman' ?></h1>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <?= $this->renderSection('content') ?>
            </div>
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <!-- Footer -->
    <?= $this->include('layout/footer') ?>

</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="<?= base_url('adminlte/plugins/jquery/jquery.min.js') ?>"></script>
<!-- Bootstrap 4 -->
<script src="<?= base_url('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<!-- AdminLTE App -->
<script src="<?= base_url('adminlte/dist/js/adminlte.min.js') ?>"></script>

<!-- Dark Mode Toggle Script -->
<script>
$(document).ready(function() {
    const $body = $('body');
    const $navbar = $('.main-header');
    const $icon = $('#darkModeToggle i');

    function enableDarkMode() {
        $body.addClass('dark-mode');
        $navbar.removeClass('navbar-white navbar-light').addClass('navbar-dark');
        $icon.removeClass('fa-moon').addClass('fa-sun');
        localStorage.setItem('theme', 'dark');
    }

    function disableDarkMode() {
        $body.removeClass('dark-mode');
        $navbar.removeClass('navbar-dark').addClass('navbar-white navbar-light');
        $icon.removeClass('fa-sun').addClass('fa-moon');
        localStorage.setItem('theme', 'light');
    }

    // Apply classes if already dark (body class added by head script, but we need to update navbar and icon)
    if (localStorage.getItem('theme') === 'dark') {
        $navbar.removeClass('navbar-white navbar-light').addClass('navbar-dark');
        $icon.removeClass('fa-moon').addClass('fa-sun');
    }

    $('#darkModeToggle').on('click', function(e) {
        e.preventDefault();
        if ($body.hasClass('dark-mode')) {
            disableDarkMode();
        } else {
            enableDarkMode();
        }
    });
});
</script>

<?= $this->renderSection('scripts') ?>
</body>
</html>
