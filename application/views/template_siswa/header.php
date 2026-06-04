<!DOCTYPE html>
<html>
<head>
    <title>Siswa - Sistem SPP</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #eef2f7;
            font-family: 'Segoe UI';
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            position: fixed;
            background: linear-gradient(180deg,#0d6efd,#0a58ca);
            color: white;
        }

        .sidebar a {
            color: white;
            padding: 12px 20px;
            display: block;
            text-decoration: none;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.2);
            padding-left: 25px;
        }

        .topbar {
            margin-left: 240px;
            height: 60px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .content {
            margin-left: 240px;
            padding: 20px;
        }

        .card {
            border-radius: 12px;
            border: none;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <!-- PROFIL -->
    <div class="text-center p-3">

        <?php if(isset($siswa_login)){ ?>

            <img src="<?= base_url('assets/foto/'.($siswa_login->foto ?? 'default.png')) ?>" 
                 class="rounded-circle mb-2"
                 width="80" height="80">

            <h6><?= $siswa_login->nama ?></h6>
            <small><?= $siswa_login->nisn ?></small>

        <?php }else{ ?>

            <img src="<?= base_url('assets/foto/default.png') ?>" 
                 class="rounded-circle mb-2"
                 width="80" height="80">

            <h6>Nama Siswa</h6>
            <small>NISN</small>

        <?php } ?>

    </div>

    <hr style="color:white">

    <!-- MENU -->
    <a href="<?= base_url('index.php/siswa') ?>">
        <i class="fa fa-home"></i> Dashboard
    </a>

    <a href="<?= base_url('index.php/siswa/bayar') ?>">
        <i class="fa fa-money-bill"></i> Bayar SPP
    </a>

    <a href="<?= base_url('index.php/auth/logout') ?>">
        <i class="fa fa-sign-out-alt"></i> Logout
    </a>

</div>

<!-- TOPBAR -->
<div class="topbar">
    <h5>Dashboard Siswa</h5>

    <div class="d-flex align-items-center gap-3">
        <a href="<?= base_url('index.php/siswa/profile') ?>" class="btn btn-outline-primary btn-sm">
            <i class="fa fa-user-edit"></i> Edit Profil
        </a>
        <?php if(isset($siswa_login)){ ?>
            <span>Halo, <?= $siswa_login->nama ?> 👋</span>
        <?php }else{ ?>
            <span>Selamat datang 👋</span>
        <?php } ?>
    </div>

</div>

<!-- CONTENT -->
<div class="content">