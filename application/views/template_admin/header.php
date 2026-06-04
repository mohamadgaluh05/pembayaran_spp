<!DOCTYPE html>
<html>
<head>
    <title>Admin - Sistem SPP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Font Awesome (icon keren) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        .sidebar-submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            background: rgba(0,0,0,0.1);
        }
        .sidebar-submenu.show {
            max-height: 500px;
        }
        .sidebar-toggle {
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .sidebar-toggle:hover {
            background: rgba(255,255,255,0.1);
        }
        .sidebar-submenu a {
            padding-left: 3rem !important;
            font-size: 14px;
        }
    </style>
</head>



<body style="background:#f4f6f9;">

<div class="d-flex">

    <!-- SIDEBAR ADMIN -->
    <div style="width:220px; height:100vh; background:#343a40; color:white; position:fixed; overflow-y: auto;">
        <h4 class="p-3">ADMIN</h4>

        <ul class="nav flex-column px-2">
            <li><a href="<?= base_url('index.php/admin') ?>" class="nav-link text-white">Dashboard</a></li>
            
            <li><a href="<?= base_url('index.php/admin/siswa') ?>" class="nav-link text-white">Data Siswa</a></li>
            <li><a href="<?= base_url('index.php/admin/pembayaran') ?>" class="nav-link text-white">Data Pembayaran</a></li>
            <li><a href="<?= base_url('index.php/admin/pengaturan_biaya_spp') ?>" class="nav-link text-white">⚙️ Biaya SPP</a></li>

            <!-- Data Kelas dengan Dropdown -->
            <li>
                <a class="nav-link text-white sidebar-toggle" onclick="toggleKelasMenu()">
                    <span>Data Kelas</span>
                    <i class="fas fa-chevron-down" id="iconToggle"></i>
                </a>
                <div class="sidebar-submenu" id="kelasMenu">
                    <div id="kelasLoading">
                        <a class="nav-link text-white" style="padding-left: 3rem; font-size: 12px;">
                            <i class="fas fa-spinner fa-spin"></i> Memuat...
                        </a>
                    </div>
                </div>
            </li>

            <li class="mt-3"><a href="<?= base_url('index.php/auth/logout') ?>" class="nav-link text-danger">Logout</a></li>
        </ul>
    </div>

    <div style="margin-left:220px; width:100%;" class="p-4">