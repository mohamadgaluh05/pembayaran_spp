<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Login - Sistem SPP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            width: 100%;
            max-width: 420px;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="card-header text-center">
            <h4>Pilih Login</h4>
            <p>Silakan pilih role untuk masuk.</p>
        </div>
        <div class="card-body">
            <div class="d-grid gap-3">
                <a href="<?= base_url('index.php/auth/login/admin') ?>" class="btn btn-primary btn-lg">Login Admin</a>
                <a href="<?= base_url('index.php/auth/login/siswa') ?>" class="btn btn-success btn-lg">Login Siswa</a>
            </div>
        </div>
        <div class="card-footer text-muted text-center">
            Sistem Manajemen SPP
        </div>
    </div>
</body>
</html>
