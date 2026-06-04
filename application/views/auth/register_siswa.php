<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Siswa - Sistem SPP</title>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Animate CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        :root {
            --primary: #4f46e5;     /* Indigo 600 - Sesuai warna dashboard siswa */
            --secondary: #7c3aed;   /* Violet 600 - Sesuai warna dashboard siswa */
            --text-dark: #1e293b;
            --text-muted: #64748b;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            min-height: 100vh;
            margin: 0;
            overflow-x: hidden;
            overflow-y: auto;
            position: relative;
        }

        /* Dekorasi Lingkaran Latar Belakang */
        .bg-shape {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            z-index: 0;
        }
        .shape-1 { width: 600px; height: 600px; top: -200px; left: -150px; }
        .shape-2 { width: 400px; height: 400px; bottom: -100px; right: -50px; }
        .shape-3 { width: 200px; height: 200px; top: 30%; right: 10%; background: rgba(255, 255, 255, 0.05); }

        .register-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 540px; /* Lebar lebih besar dari login karena ada dua kolom input */
            padding: 2rem;
        }

        .white-card {
            background: #ffffff;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            position: relative;
        }

        .icon-circle {
            width: 64px;
            height: 64px;
            background: rgba(79, 70, 229, 0.1);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin: 0 auto 24px;
            color: var(--primary);
            transform: rotate(-5deg);
        }
        
        .icon-circle i {
            transform: rotate(5deg);
        }

        .text-center h2 {
            font-weight: 800;
            font-size: 26px;
            margin-bottom: 6px;
            color: var(--text-dark);
            letter-spacing: -0.5px;
        }

        .text-center p {
            color: var(--text-muted);
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 30px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 6px;
        }

        .form-control, .form-select {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            color: var(--text-dark);
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            background-color: #ffffff;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.15);
        }

        .form-text {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 6px;
        }

        .btn-register {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-size: 16px;
            font-weight: 700;
            width: 100%;
            margin-top: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px -5px rgba(79, 70, 229, 0.4);
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px -5px rgba(79, 70, 229, 0.5);
            color: white;
        }

        .alert-custom {
            border-radius: 12px;
            font-size: 13px;
            padding: 12px 16px;
            margin-bottom: 24px;
            font-weight: 500;
        }

        .links {
            margin-top: 25px;
            text-align: center;
            font-size: 14px;
            color: var(--text-muted);
            border-top: 1px solid #f1f5f9;
            padding-top: 20px;
        }

        .links a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.2s;
        }

        .links a:hover {
            color: var(--secondary);
            text-decoration: underline;
        }
        
        .footer-text {
            text-align: center;
            margin-top: 20px;
            color: rgba(255, 255, 255, 0.8);
            font-size: 13px;
            font-weight: 500;
        }
        
        .row-gap {
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
    <div class="min-vh-100 d-flex flex-column justify-content-center align-items-center w-100 position-relative py-5">
        <!-- Animasi Lingkaran Latar Belakang -->
        <div class="bg-shape shape-1"></div>
        <div class="bg-shape shape-2"></div>
        <div class="bg-shape shape-3"></div>

        <div class="register-container animate__animated animate__fadeInUp" style="animation-duration: 0.6s;">
            <div class="white-card">
                
                <div class="icon-circle">
                    <i class="fas fa-user-plus"></i>
                </div>
                
                <div class="text-center">
                    <h2>Daftar Akun Baru</h2>
                    <p>Buat akun untuk akses Portal Siswa</p>
                </div>

                <?php if(isset($error) && !empty($error)): ?>
                    <div class="alert alert-danger alert-custom d-flex align-items-center bg-danger bg-opacity-10 text-danger border-0">
                        <i class="fas fa-exclamation-triangle me-2 fs-5"></i> <?= $error ?>
                    </div>
                <?php endif; ?>

                <?php if(isset($success) && !empty($success)): ?>
                    <div class="alert alert-success alert-custom d-flex align-items-center bg-success bg-opacity-10 text-success border-0">
                        <i class="fas fa-check-circle me-2 fs-5"></i> <?= $success ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= base_url('index.php/auth/register') ?>" id="registerForm">
                    
                    <!-- Membagi NISN dan NIS menjadi 2 kolom agar form tidak terlalu panjang ke bawah -->
                    <div class="row">
                        <div class="col-md-6 row-gap">
                            <label class="form-label">NISN</label>
                            <input type="text" class="form-control" id="nisn" name="nisn" placeholder="Nomor Induk Siswa" required maxlength="20">
                            <div class="form-text">Nomor dari sekolah Anda</div>
                        </div>
                        <div class="col-md-6 row-gap">
                            <label class="form-label">NIS / NIK</label>
                            <input type="text" class="form-control" id="nis" name="nis" placeholder="Username login" required maxlength="20">
                            <div class="form-text">Digunakan untuk login</div>
                        </div>
                    </div>

                    <div class="row-gap">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama lengkap Anda" required maxlength="100">
                    </div>

                    <div class="row-gap">
                        <label class="form-label">Kelas</label>
                        <select class="form-select" id="id_kelas" name="id_kelas" required>
                            <option value="" selected disabled>-- Pilih Kelas --</option>
                            <?php if(!empty($kelas_list)): ?>
                                <?php foreach($kelas_list as $k): ?>
                                    <option value="<?= $k->id_kelas ?>"><?= $k->nama_kelas ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 row-gap">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Buat password" required minlength="6" maxlength="50">
                        </div>
                        <div class="col-md-6 row-gap">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" class="form-control" id="password_confirm" name="password_confirm" placeholder="Ketik ulang" required minlength="6" maxlength="50">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-register">
                        Daftar Sekarang <i class="fas fa-user-check ms-2"></i>
                    </button>

                </form>

                <div class="links">
                    Sudah punya akun? <a href="<?= base_url('index.php/auth/login/siswa') ?>">Login di sini</a>
                </div>
                
            </div>
            
            <div class="footer-text">
                &copy; <?= date('Y') ?> Sistem Manajemen Pembayaran SPP
            </div>
        </div>
    </div>

    <!-- Script Validation -->
    <script>
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirm = document.getElementById('password_confirm').value;
            
            if(password !== confirm) {
                e.preventDefault();
                alert('Konfirmasi Password tidak cocok!');
                document.getElementById('password_confirm').focus();
            }
        });
    </script>
</body>
</html>
