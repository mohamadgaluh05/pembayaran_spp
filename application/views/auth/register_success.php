<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Berhasil - Sistem SPP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }

        .success-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            padding: 40px;
            width: 100%;
            max-width: 500px;
        }

        .success-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .success-icon {
            font-size: 60px;
            color: #11998e;
            margin-bottom: 15px;
            animation: slideInDown 0.6s ease;
        }

        .success-header h2 {
            color: #11998e;
            font-weight: 700;
            margin-bottom: 10px;
            font-size: 28px;
        }

        .success-header p {
            color: #666;
            font-size: 15px;
        }

        .data-container {
            background: #f8f9fa;
            border-left: 4px solid #11998e;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 25px;
        }

        .data-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e0e0e0;
            font-size: 14px;
        }

        .data-row:last-child {
            border-bottom: none;
        }

        .data-label {
            color: #666;
            font-weight: 600;
            flex: 0 0 35%;
        }

        .data-value {
            color: #333;
            font-weight: 500;
            flex: 1;
            text-align: right;
        }

        .alert-info-custom {
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            border-radius: 5px;
            padding: 12px 15px;
            margin-bottom: 20px;
            color: #0c5460;
            font-size: 13px;
        }

        .button-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 15px;
        }

        .btn-action {
            padding: 11px;
            font-weight: 600;
            border-radius: 5px;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-login {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(17, 153, 142, 0.4);
            color: white;
            text-decoration: none;
        }

        .btn-back {
            background: #e0e0e0;
            color: #333;
        }

        .btn-back:hover {
            background: #d0d0d0;
            color: #333;
            text-decoration: none;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-header">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2>Registrasi Berhasil!</h2>
            <p>Data siswa Anda telah terdaftar di sistem</p>
        </div>

        <div class="alert-info-custom">
            <i class="fas fa-info-circle"></i> 
            Akun Anda sudah terdaftar di database admin. Silakan login dengan NIS dan password yang Anda buat.
        </div>

        <div class="data-container">
            <div class="data-row">
                <span class="data-label"><i class="fas fa-id-card"></i> NISN</span>
                <span class="data-value"><?= htmlspecialchars($siswa->nisn) ?></span>
            </div>
            <div class="data-row">
                <span class="data-label"><i class="fas fa-barcode"></i> NIS</span>
                <span class="data-value"><?= htmlspecialchars($siswa->nis) ?></span>
            </div>
            <div class="data-row">
                <span class="data-label"><i class="fas fa-user"></i> Nama</span>
                <span class="data-value"><?= htmlspecialchars($siswa->nama) ?></span>
            </div>
            <div class="data-row">
                <span class="data-label"><i class="fas fa-graduation-cap"></i> Kelas</span>
                <span class="data-value"><?= htmlspecialchars($siswa->kelas ?? '-') ?></span>
            </div>
        </div>

        <div class="button-group">
            <a href="<?= base_url('index.php/auth/login/siswa') ?>" class="btn-action btn-login">
                <i class="fas fa-sign-in-alt"></i> Login Sekarang
            </a>
            <a href="<?= base_url('index.php/auth/login/siswa') ?>" class="btn-action btn-back">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <div style="text-align: center; font-size: 13px; color: #999; padding-top: 15px; border-top: 1px solid #e0e0e0;">
            <p>Username login: <strong><?= htmlspecialchars($siswa->nis) ?></strong></p>
            <p>Password: <strong>Yang Anda buat saat registrasi</strong></p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
