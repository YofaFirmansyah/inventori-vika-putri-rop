<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem Inventori | PT Vika Putri Bag Collection</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="<?= base_url('adminlte/plugins/fontawesome-free/css/all.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('adminlte/dist/css/adminlte.min.css') ?>">
  <style>
    :root {
        --soft-pink: #fcebf3;
        --deep-purple: #6a1b51;
        --lavender-blush: #fff0f5;
        --pink-accent: #f1a1e3;
        --muted-pink: #e19bb0;
        --white: #ffffff;
        --text-dark: #333333;
    }
    body {
        font-family: 'Source Sans Pro', sans-serif;
        background-color: var(--soft-pink);
        color: var(--text-dark);
        overflow-x: hidden;
    }
    
    /* Navbar */
    .navbar-pink {
        background-color: var(--lavender-blush);
        padding: 15px 0;
        transition: all 0.3s ease;
        border-bottom: 2px solid var(--muted-pink);
    }
    .navbar-pink .navbar-brand {
        color: var(--deep-purple) !important;
        font-weight: 700;
        font-size: 1.5rem;
        display: flex;
        align-items: center;
    }
    .navbar-pink .navbar-brand img {
        height: 40px;
        margin-right: 15px;
    }
    .navbar-pink .nav-link {
        color: var(--deep-purple) !important;
        font-weight: 600;
        margin: 0 10px;
        transition: color 0.3s;
    }
    .navbar-pink .nav-link:hover {
        color: var(--pink-accent) !important;
    }
    .btn-login-nav {
        background-color: transparent;
        color: var(--deep-purple) !important;
        border: 2px solid var(--deep-purple);
        border-radius: 20px;
        padding: 6px 20px !important;
        font-weight: bold;
        transition: all 0.3s ease;
    }
    .btn-login-nav:hover {
        background-color: var(--deep-purple);
        color: var(--white) !important;
    }

    /* Hero Section */
    .hero-section {
        background-color: var(--soft-pink);
        padding: 120px 0 80px;
    }
    .hero-title {
        color: var(--deep-purple);
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 20px;
        line-height: 1.2;
    }
    .hero-subtitle {
        font-size: 1.2rem;
        color: #555;
        margin-bottom: 30px;
        line-height: 1.6;
    }

    /* Section Utilities */
    .section-padding {
        padding: 80px 0;
    }
    .section-title {
        color: var(--deep-purple);
        font-weight: 800;
        text-align: center;
        margin-bottom: 50px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .section-title::after {
        content: '';
        display: block;
        width: 60px;
        height: 4px;
        background-color: var(--pink-accent);
        margin: 15px auto 0;
        border-radius: 2px;
    }

    /* Tentang Kami */
    .tentang-text {
        font-size: 1.15rem;
        line-height: 1.8;
        color: #444;
        text-align: justify;
    }
    
    /* Layanan Cards (Fitur Sistem) */
    .layanan-section {
        background-color: var(--white);
    }
    .service-card {
        background-color: var(--lavender-blush);
        border: 1px solid var(--muted-pink);
        border-radius: 12px;
        text-align: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        height: 100%;
    }
    .service-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(106, 27, 81, 0.15);
        border-color: var(--pink-accent);
    }
    .service-title {
        color: var(--deep-purple);
        font-weight: 700;
        margin-bottom: 15px;
        font-size: 1.25rem;
    }
    .service-desc {
        color: #555;
    }
    .service-icon-wrapper {
        height: 80px;
        width: 80px;
        background-color: var(--soft-pink);
        color: var(--deep-purple);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        margin: 0 auto 20px;
        border: 2px dashed var(--muted-pink);
        transition: all 0.3s ease;
    }
    .service-card:hover .service-icon-wrapper {
        background-color: var(--deep-purple);
        color: var(--white);
        border-color: var(--deep-purple);
        border-style: solid;
        transform: scale(1.1);
    }

    /* Visi Misi */
    .vimi-box {
        background-color: var(--lavender-blush);
        border-radius: 10px;
        padding: 40px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        height: 100%;
        border-top: 5px solid var(--deep-purple);
    }
    .vimi-title {
        color: var(--deep-purple);
        font-weight: 700;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
    }
    .vimi-title i {
        color: var(--pink-accent);
        margin-right: 15px;
        font-size: 1.5rem;
    }
    .vimi-list {
        list-style: none;
        padding: 0;
    }
    .vimi-list li {
        margin-bottom: 15px;
        padding-left: 30px;
        position: relative;
        color: #444;
        line-height: 1.6;
    }
    .vimi-list li::before {
        content: '\f00c';
        font-family: 'Font Awesome 5 Free';
        font-weight: 900;
        color: var(--deep-purple);
        position: absolute;
        left: 0;
        top: 2px;
    }

    /* Footer */
    .footer-pink {
        background-color: var(--deep-purple);
        color: var(--lavender-blush);
        padding: 30px 0;
        text-align: center;
    }

    /* Modal Login */
    .modal-login .modal-content {
        border: none;
        border-radius: 12px;
        overflow: hidden;
    }
    .modal-login .modal-header {
        background-color: var(--deep-purple);
        color: var(--white);
        border-bottom: none;
        padding: 25px 30px;
    }
    .modal-login .modal-body {
        padding: 30px;
        background-color: var(--lavender-blush);
    }
    .btn-primary-custom {
        background-color: var(--deep-purple);
        border-color: var(--deep-purple);
        color: #fff;
    }
    .btn-primary-custom:hover {
        background-color: #412a3f;
        color: #fff;
    }
  </style>
</head>
<body data-spy="scroll" data-target="#mainNavbar" data-offset="80">

<!-- Navbar -->
<nav id="mainNavbar" class="navbar navbar-expand-lg navbar-light navbar-pink fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <img src="<?= base_url('adminlte/dist/img/vp2.png') ?>" alt="Logo" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0MCIgaGVpZ2h0PSI0MCI+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgZmlsbD0iIzZhMWI1MSIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTYiIGZpbGw9IiNmZmYiIGR5PSIuM2VtIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5WUDwvdGV4dD48L3N2Zz4=';"> 
            PT. Vika Putri
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navLinks">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navLinks">
            <ul class="navbar-nav ml-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="#beranda">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#profil">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link" href="#fitur">Fitur Sistem</a></li>
                <li class="nav-item"><a class="nav-link" href="#visi-misi">Visi Misi</a></li>
                <li class="nav-item ml-lg-3 mt-3 mt-lg-0">
                    <a href="#" class="nav-link btn-login-nav px-4" data-toggle="modal" data-target="#loginModal">Masuk Sistem</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section id="beranda" class="hero-section">
    <div class="container mt-4">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <h1 class="hero-title">Sistem Otomatisasi Inventori & Kendali Mutu Bahan Baku Konveksi</h1>
                <p class="hero-subtitle">Platform tata kelola logistik produksi terintegrasi untuk PT Vika Putri Bag Collection—mengoptimalkan ketersediaan material tas secara real-time berbasis data.</p>
                <button class="btn btn-primary-custom btn-lg px-4 rounded-pill font-weight-bold" data-toggle="modal" data-target="#loginModal">
                    <i class="fas fa-desktop mr-2"></i> Akses Dashboard Karyawan
                </button>
            </div>
            <div class="col-lg-6">
                <img src="<?= base_url('adminlte/dist/img/bahan_baku.png') ?>" class="img-fluid rounded shadow-lg" alt="Workshop">
            </div>
        </div>
    </div>
</section>

<!-- Alerts (If any from auth) -->
<div class="container mt-4">
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger text-center shadow-sm"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success text-center shadow-sm"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
</div>

<!-- Tentang Kami -->
<section id="profil" class="section-padding" style="background-color: var(--white);">
    <div class="container">
        <h2 class="section-title">Tentang Kami</h2>
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0 pr-lg-5">
                <p class="tentang-text">
                    <strong>PT Vika Putri Bag Collection</strong> didirikan pada tahun 2018 di Kampung Kadugenep Pasir, Kabupaten Serang, Banten, sebagai home industry yang memberdayakan pengrajin tas lokal. Di tahun 2023, perusahaan resmi bertransformasi menjadi Perseroan Terbatas (PT) guna memperluas jangkauan pasar dan profesionalitas kerja.
                </p>
                <p class="tentang-text">
                    Untuk mendukung kapasitas produksi massal tas pria, wanita, ransel, hingga dompet, sistem inventori ini diimplementasikan sebagai pusat kendali aliran material gudang.
                </p>
            </div>
            <div class="col-lg-6">
                <img src="<?= base_url('adminlte/dist/img/tenteng.jpeg') ?>" class="img-fluid rounded shadow-lg" alt="Workshop">
            </div>
        </div>
    </div>
</section>

<!-- Fitur Utama Sistem -->
<section id="fitur" class="section-padding">
    <div class="container">
        <h2 class="section-title">Fitur Utama Sistem</h2>
        <div class="row">
            <!-- Card 1 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="service-card p-4">
                    <div class="service-icon-wrapper">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <h4 class="service-title">Manajemen Bahan Baku & Kode Otomatis</h4>
                    <p class="service-desc mb-0">Pengelompokan cerdas untuk kain, benang, resleting, dan aksesoris tas dengan <strong>generasi Kode Barang Otomatis</strong> berdasarkan inisial kategori (KN, BN, RS, AK).</p>
                </div>
            </div>
            <!-- Card 2 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="service-card p-4">
                    <div class="service-icon-wrapper">
                        <i class="fas fa-calculator"></i>
                    </div>
                    <h4 class="service-title">Kalkulasi Safety Stock & Reorder Point</h4>
                    <p class="service-desc mb-0">Pencegahan kehabisan stok bahan baku menggunakan formula otomatis <strong>Safety Stock (d × L)</strong> dan indikator visual <code>[⚠️ Kekurangan Stok]</code> pada lembar transaksi masuk/keluar.</p>
                </div>
            </div>
            <!-- Card 3 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="service-card p-4">
                    <div class="service-icon-wrapper">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <h4 class="service-title">Notifikasi Email & WhatsApp</h4>
                    <p class="service-desc mb-0">Fitur peringatan dini visual serta otomatisasi <strong>notifikasi Email & WhatsApp</strong> untuk sinyal proaktif stok kritis demi menghindari risiko stockout maupun overstock.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Visi dan Misi -->
<section id="visi-misi" class="section-padding" style="background-color: var(--white);">
    <div class="container">
        <h2 class="section-title">Visi & Misi</h2>
        <div class="row">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="vimi-box">
                    <h4 class="vimi-title"><i class="fas fa-eye"></i> VISI</h4>
                    <ul class="vimi-list">
                        <li>Menjadi perusahaan konveksi tas yang unggul dalam kualitas produk serta profesional dalam ketepatan waktu operasional dan kepuasan pelanggan.</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="vimi-box">
                    <h4 class="vimi-title"><i class="fas fa-bullseye"></i> MISI</h4>
                    <ul class="vimi-list">
                        <li>Menghasilkan produk terstandar secara konsisten, mengoptimalkan tata kelola digital logistik bahan baku, dan memberdayakan potensi tenaga kerja lokal Banten.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer-pink">
    <div class="container">
        <p class="mb-0">© 2026 PT Vika Putri Bag Collection - Inventory & Safety Stock System. All Rights Reserved.</p>
    </div>
</footer>

<!-- Integrated Login Modal -->
<div class="modal fade modal-login" id="loginModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-lock mr-2"></i> Portal Akses Internal</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="text-center mb-4" style="color: var(--deep-purple);">Silakan login untuk mengakses sistem manajemen inventori.</p>
                <form action="<?= base_url('auth/process') ?>" method="post">
                    <div class="input-group mb-3">
                        <input type="text" class="form-control form-control-lg" name="username" placeholder="Username / Email" required>
                        <div class="input-group-append">
                            <div class="input-group-text"><span class="fas fa-user" style="color: var(--muted-pink);"></span></div>
                        </div>
                    </div>
                    <div class="input-group mb-4">
                        <input type="password" class="form-control form-control-lg" name="password" id="password" placeholder="Password" required>
                        <div class="input-group-append">
                            <div class="input-group-text" id="togglePassword" style="cursor: pointer;" title="Tampilkan/Sembunyikan Sandi">
                                <span class="fas fa-eye" style="color: var(--muted-pink);"></span>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary-custom btn-lg btn-block font-weight-bold shadow-sm">Masuk Sistem</button>
                </form>
                
                <div class="text-center mt-3">
                    <a href="<?= base_url('register/supplier') ?>" style="color: var(--deep-purple); font-weight: 600;">
                        <i class="fas fa-truck mr-1"></i> Daftar sebagai Supplier Baru
                    </a>
                </div>
                
                <hr class="my-4" style="border-color: var(--muted-pink);">
                
                <!-- Help Desk Toggle -->
                <div class="text-center">
                    <a href="#" style="color: var(--deep-purple); font-weight: 600;" data-toggle="collapse" data-target="#helpDeskForm">
                        <i class="fas fa-question-circle mr-1"></i> Butuh Bantuan? Hubungi Admin
                    </a>
                </div>

                <div class="collapse mt-3" id="helpDeskForm">
                    <div class="card card-body border-0 shadow-sm" style="background-color: var(--white);">
                        <form action="<?= base_url('help/submit') ?>" method="post">
                            <div class="form-group">
                                <label class="small font-weight-bold" style="color: var(--deep-purple);">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control form-control-sm" required>
                            </div>
                            <div class="form-group">
                                <label class="small font-weight-bold" style="color: var(--deep-purple);">Email / No. WhatsApp</label>
                                <input type="text" name="email_whatsapp" class="form-control form-control-sm" required>
                            </div>
                            <div class="form-group">
                                <label class="small font-weight-bold" style="color: var(--deep-purple);">Pesan / Keluhan</label>
                                <textarea name="pesan" class="form-control form-control-sm" rows="2" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-outline-secondary btn-sm btn-block" style="color: var(--deep-purple); border-color: var(--deep-purple);">Kirim Pesan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?= base_url('adminlte/plugins/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script>
  $(document).ready(function() {
    // Password Toggle
    $('#togglePassword').on('click', function() {
      const passwordField = $('#password');
      const icon = $(this).find('span');
      
      if (passwordField.attr('type') === 'password') {
        passwordField.attr('type', 'text');
        icon.removeClass('fa-eye').addClass('fa-eye-slash');
      } else {
        passwordField.attr('type', 'password');
        icon.removeClass('fa-eye-slash').addClass('fa-eye');
      }
    });

    // Smooth Scrolling for Navbar Links
    $('a.nav-link').on('click', function(event) {
        if (this.hash !== "") {
            event.preventDefault();
            var hash = this.hash;
            $('html, body').animate({
                scrollTop: $(hash).offset().top - 70
            }, 800, function(){});
        }
    });

    // Change Navbar background on scroll
    $(window).scroll(function() {
        if ($(this).scrollTop() > 50) {
            $('.navbar-pink').css('box-shadow', '0 4px 10px rgba(0,0,0,0.1)');
        } else {
            $('.navbar-pink').css('box-shadow', 'none');
        }
    });
  });
</script>
</body>
</html>
