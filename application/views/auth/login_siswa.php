<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa - Sistem SPP</title>
    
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
            --primary: #4f46e5;     /* Indigo 600 - Sesuai warna dashboard */
            --secondary: #7c3aed;   /* Violet 600 - Sesuai warna dashboard */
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

        /* Dekorasi Lingkaran Latar Belakang Putih Transparan */
        .bg-shape {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            z-index: 0;
        }
        .shape-1 { width: 500px; height: 500px; top: -150px; left: -100px; }
        .shape-2 { width: 350px; height: 350px; bottom: -100px; right: -50px; }
        .shape-3 { width: 150px; height: 150px; top: 15%; right: 20%; background: rgba(255, 255, 255, 0.05); }

        .login-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 440px;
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
            font-size: 28px;
            margin: 0 auto 24px;
            color: var(--primary);
            transform: rotate(-5deg);
        }
        
        .icon-circle i {
            transform: rotate(5deg);
        }

        .text-center h2 {
            font-family: 'Inter', sans-serif;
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
            margin-bottom: 8px;
        }

        .form-control {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 16px;
            font-size: 14px;
            color: var(--text-dark);
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background-color: #ffffff;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.15);
        }

        .input-group-icon {
            position: absolute;
            right: 16px;
            top: 42px;
            color: var(--text-muted);
            cursor: pointer;
            z-index: 10;
            transition: color 0.3s ease;
            font-size: 14px;
        }

        .input-group-icon:hover {
            color: var(--primary);
        }

        .btn-login {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-size: 16px;
            font-weight: 700;
            width: 100%;
            margin-top: 20px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px -5px rgba(79, 70, 229, 0.4);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px -5px rgba(79, 70, 229, 0.5);
            color: white;
        }

        .alert-custom {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #ef4444;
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
    </style>
</head>
<body>
    <div class="min-vh-100 d-flex flex-column justify-content-center align-items-center w-100 position-relative py-5">
        <!-- Animasi Lingkaran Latar Belakang -->
        <div class="bg-shape shape-1"></div>
        <div class="bg-shape shape-2"></div>
        <div class="bg-shape shape-3"></div>

        <div class="login-container animate__animated animate__fadeInUp" style="animation-duration: 0.6s;">
            <div class="white-card">
                
                <div class="icon-circle">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                
                <div class="text-center">
                    <h2>Portal Siswa</h2>
                    <p>Masuk ke Sistem Informasi SPP</p>
                </div>

                <?php if(isset($error)): ?>
                    <div class="alert alert-custom d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle me-2 fs-5"></i> <?= $error ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= base_url('index.php/auth/login/siswa') ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">NISN / NIS</label>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan NISN atau NIS" required autofocus>
                    </div>

                    <div class="mb-4 position-relative">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                        <i class="fas fa-eye input-group-icon" id="togglePassword" title="Tampilkan Password"></i>
                    </div>

                    <button type="submit" class="btn btn-login">
                        Masuk <i class="fas fa-sign-in-alt ms-2"></i>
                    </button>
                </div>
                
            </div>
            
            <div class="footer-text">
                &copy; <?= date('Y') ?> Sistem Manajemen Pembayaran SPP
            </div>
        </div>
    </div>

    <!-- Script for Toggle Password -->
    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordInput = document.getElementById('password');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                this.classList.remove('fa-eye');
                this.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                this.classList.remove('fa-eye-slash');
                this.classList.add('fa-eye');
            }
        });
    </script>
</body>
</html>
