<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Supplier - PT. Vika Putri</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #fcebf3;
            color: #6a1b51;
            font-family: 'Source Sans Pro', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .register-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 30px;
            width: 100%;
            max-width: 800px;
            border-top: 5px solid #f1a1e3;
        }
        .btn-custom {
            background-color: #6a1b51;
            color: #fff;
            border: none;
        }
        .btn-custom:hover {
            background-color: #521440;
            color: #fff;
        }
        .text-custom {
            color: #6a1b51;
        }
    </style>
</head>
<body>
    <div class="register-card">
        <div class="text-center mb-4">
            <h3 class="font-weight-bold">Registrasi Akun Supplier</h3>
            <p class="text-muted">Daftarkan perusahaan Anda sebagai supplier PT. Vika Putri</p>
        </div>

        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <form action="<?= base_url('register/supplier/process') ?>" method="post">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Nama Supplier <span class="text-danger">*</span></label>
                        <input type="text" name="nama_supplier" class="form-control" value="<?= old('nama_supplier') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Alamat <span class="text-danger">*</span></label>
                        <textarea name="alamat" class="form-control" rows="3" required><?= old('alamat') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>No. Telepon <span class="text-danger">*</span></label>
                        <input type="text" name="telepon" class="form-control" value="<?= old('telepon') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>No. WhatsApp <span class="text-danger">*</span></label>
                        <input type="text" name="whatsapp" class="form-control" value="<?= old('whatsapp') ?>" placeholder="628xxx" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Email <span class="text-danger">*</span></label>
                        <input type="email" name="email_supplier" class="form-control" value="<?= old('email_supplier') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" class="form-control" value="<?= old('username') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirm" class="form-control" required>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn btn-custom btn-block mt-3">Daftar Sekarang</button>
        </form>
        
        <div class="text-center mt-3">
            <a href="<?= base_url('login') ?>" class="text-custom">Sudah punya akun? Masuk di sini</a>
        </div>
    </div>
</body>
</html>
