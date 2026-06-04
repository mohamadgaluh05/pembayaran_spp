<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title : 'Admin' ?> - Sistem SPP</title>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Animate CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root {
            --primary-color: #0284c7;    /* Sky 600 */
            --primary-hover: #0369a1;    /* Sky 700 */
            --secondary-color: #06b6d4;  /* Cyan 500 */
            --bg-color: #f8fafc;         /* Slate 50 */
            --text-dark: #1e293b;        /* Slate 800 */
            --text-muted: #64748b;       /* Slate 500 */
            --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
            --sidebar-bg: linear-gradient(135deg, #0284c7 0%, #06b6d4 100%);
            --sidebar-width: 260px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            min-height: 100vh;
            display: flex;
            color: var(--text-dark);
            overflow-x: hidden;
        }
        
        /* SIDEBAR STYLING */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            color: white;
            box-shadow: 4px 0 24px rgba(0, 0, 0, 0.05);
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        .sidebar-header {
            padding: 30px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }
        
        .sidebar-header h4 {
            margin: 0;
            font-weight: 700;
            font-size: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            letter-spacing: 0.5px;
        }
        
        .sidebar-header .icon {
            font-size: 24px;
            background: rgba(255,255,255,0.2);
            padding: 8px;
            border-radius: 10px;
            backdrop-filter: blur(5px);
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 20px 15px;
        }
        
        .sidebar-menu li {
            margin-bottom: 8px;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 14px 20px;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 15px;
            font-weight: 500;
            border-radius: 12px;
            cursor: pointer;
        }
        
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background-color: rgba(255, 255, 255, 0.15);
            color: white;
            transform: translateX(5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        
        .sidebar-menu i {
            width: 22px;
            text-align: center;
            font-size: 18px;
            transition: transform 0.3s ease;
        }

        .sidebar-menu a:hover i,
        .sidebar-menu a.active i {
            transform: scale(1.1);
        }
        
        .sidebar-footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            padding: 20px 15px;
            background: rgba(0, 0, 0, 0.05);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-footer a {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 12px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        
        .sidebar-footer a:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }
        
        /* MAIN CONTENT */
        .main-content {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }
        
        /* HEADER */
        .top-navbar {
            background-color: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding: 15px 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 99;
            border-bottom: 1px solid rgba(255,255,255,0.5);
        }
        
        .page-title {
            font-size: 22px;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0;
            letter-spacing: -0.5px;
        }
        
        .page-breadcrumb {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 4px;
        }
        
        .page-breadcrumb a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
            background: white;
            padding: 6px 15px 6px 6px;
            border-radius: 50px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
            border: 1px solid #f1f5f9;
        }
        
        .user-info span {
            font-weight: 600;
            font-size: 14px;
            color: var(--text-dark);
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            background: var(--primary-color);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 16px;
            box-shadow: 0 4px 10px rgba(2, 132, 199, 0.3);
        }
        
        /* CONTENT AREA */
        .content-wrapper {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
        }
        
        /* PAGE SECTION */
        .page-section {
            margin-bottom: 25px;
        }
        
        .section-title {
            font-size: 13px;
            font-weight: 700;
            color: var(--primary-color);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        /* CARDS */
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            margin-bottom: 24px;
            background-color: #ffffff;
            overflow: hidden;
        }
        
        .card:hover {
            box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.08);
        }
        
        .card-header {
            background-color: transparent;
            color: var(--text-dark);
            border-bottom: 1px solid #f1f5f9;
            padding: 20px 24px;
        }
        
        .card-header h5, .card-header h6 {
            margin: 0;
            font-weight: 700;
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-body {
            padding: 24px;
        }
        
        /* TABLES */
        .table {
            margin-bottom: 0;
            color: var(--text-dark);
            border-collapse: separate;
            border-spacing: 0;
        }
        
        .table > :not(caption) > * > * {
            padding: 16px 24px;
            border-bottom-color: #f1f5f9;
            vertical-align: middle;
        }

        .table thead th {
            background-color: #f8fafc;
            color: var(--text-muted);
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .table tbody tr {
            transition: all 0.2s ease;
        }

        .table tbody tr:hover {
            background-color: #f8fafc;
        }

        .table-responsive {
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            margin-bottom: 15px;
        }
        
        /* BADGES */
        .badge {
            padding: 8px 12px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 8px;
            letter-spacing: 0.3px;
        }
        
        .badge.bg-success { background-color: #10b981 !important; color: white !important;}
        .badge.bg-danger { background-color: #ef4444 !important; color: white !important;}
        .badge.bg-warning { background-color: #f59e0b !important; color: white !important;}
        .badge.bg-primary { background-color: var(--primary-color) !important; color: white !important;}
        .badge.bg-info { background-color: #0ea5e9 !important; color: white !important;}
        .badge.bg-dark { background-color: #334155 !important; color: white !important;}
        
        /* BUTTONS */
        .btn {
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            box-shadow: 0 4px 15px rgba(2, 132, 199, 0.3);
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-hover), #0891b2);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(2, 132, 199, 0.4);
        }

        .btn-outline-primary {
            background: transparent;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
        }

        .btn-outline-primary:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-2px);
        }

        .btn-success { background-color: #10b981; color: white; }
        .btn-success:hover { background-color: #059669; color: white; transform: translateY(-2px); box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3); }

        .btn-danger { background-color: #ef4444; color: white; }
        .btn-danger:hover { background-color: #dc2626; color: white; transform: translateY(-2px); box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3); }

        .btn-warning { background-color: #f59e0b; color: white; }
        .btn-warning:hover { background-color: #d97706; color: white; transform: translateY(-2px); box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3); }

        .btn-info { background-color: #0ea5e9; color: white; }
        .btn-info:hover { background-color: #0284c7; color: white; transform: translateY(-2px); box-shadow: 0 4px 15px rgba(14, 165, 233, 0.3); }
        
        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
            border-radius: 8px;
        }

        .btn-action {
            width: 32px;
            height: 32px;
            padding: 0;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        /* FORMS */
        .form-control,
        .form-select {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 14px;
            transition: all 0.3s ease;
            background-color: #f8fafc;
        }
        
        .form-control:focus,
        .form-select:focus {
            background-color: #ffffff;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.1);
        }

        .form-label {
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            margin-bottom: 8px;
        }
        
        /* ALERT */
        .alert {
            border-radius: 12px;
            border: none;
            margin-bottom: 24px;
        }
        
        /* SCROLLBAR */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* CUSTOM UTILITIES */
        .text-primary { color: var(--primary-color) !important; }
        .text-success { color: #10b981 !important; }
        .text-warning { color: #f59e0b !important; }
        .text-danger { color: #ef4444 !important; }
        .text-muted { color: var(--text-muted) !important; }
        
        /* RESPONSIVE */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
                width: 100%;
            }
        }
        
        @media (max-width: 576px) {
            .content-wrapper {
                padding: 15px;
            }
            .top-navbar {
                padding: 15px;
            }
            .card-body {
                padding: 15px;
            }
            .page-title {
                font-size: 18px;
            }
            .page-breadcrumb {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- SIDEBAR -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h4><div class="icon"><i class="fas fa-shield-alt text-white"></i></div> ADMIN</h4>
        </div>
        
        <ul class="sidebar-menu">
            <li><a href="<?= base_url('index.php/admin/index') ?>" class="<?php if($this->uri->segment(1) == 'admin' && ($this->uri->segment(2) == '' || $this->uri->segment(2) == 'index')) echo 'active'; ?>"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="<?= base_url('index.php/admin/siswa') ?>" class="<?php if($this->uri->segment(2) == 'siswa') echo 'active'; ?>"><i class="fas fa-users"></i> Data Siswa</a></li>
            <li><a href="<?= base_url('index.php/admin/pembayaran') ?>" class="<?php if($this->uri->segment(2) == 'pembayaran') echo 'active'; ?>"><i class="fas fa-receipt"></i> Data Pembayaran</a></li>
            <li><a href="<?= base_url('index.php/admin/laporan_pembayaran_bulanan') ?>" class="<?php if($this->uri->segment(2) == 'laporan_pembayaran_bulanan') echo 'active'; ?>"><i class="fas fa-file-invoice-dollar"></i> Laporan</a></li>
            <li><a href="<?= base_url('index.php/admin/kelas') ?>" class="<?php if($this->uri->segment(2) == 'kelas' && $this->uri->segment(3) != 'pembayaran') echo 'active'; ?>"><i class="fas fa-school"></i> Data Kelas</a></li>
            <li><a href="<?= base_url('index.php/admin/kegiatan') ?>" class="<?php if($this->uri->segment(2) == 'kegiatan' || in_array($this->uri->segment(2), ['tambah_kegiatan','edit_kegiatan','hapus_kegiatan','kegiatan_pembayaran','verifikasi_kegiatan'])) echo 'active'; ?>"><i class="fas fa-flag-checkered"></i> Kegiatan Siswa</a></li>
            <li><a href="<?= base_url('index.php/admin/informasi_ujian') ?>" class="<?php if(in_array($this->uri->segment(2), ['informasi_ujian','tambah_ujian','edit_ujian','hapus_ujian'])) echo 'active'; ?>"><i class="fas fa-clipboard-list"></i> Informasi Ujian</a></li>
            <li><a href="<?= base_url('index.php/admin/pengaturan_biaya_spp') ?>" class="<?php if($this->uri->segment(2) == 'pengaturan_biaya_spp') echo 'active'; ?>"><i class="fas fa-money-bill-wave"></i> Biaya SPP</a></li>
        </ul>
        
        <div class="sidebar-footer">
            <a href="<?= base_url('index.php/auth/logout') ?>"><i class="fas fa-sign-out-alt"></i> Keluar</a>
        </div>
    </div>
    
    <!-- MAIN CONTENT -->
    <div class="main-content">
        <!-- TOP NAVBAR -->
        <div class="top-navbar">
            <div>
                <h5 class="page-title"><?= isset($page_title) ? $page_title : 'Dashboard Admin' ?></h5>
                <div class="page-breadcrumb">
                    Admin Panel / <span class="text-muted"><?= isset($page_title) ? $page_title : 'Dashboard' ?></span>
                </div>
            </div>
            <div class="user-info">
                <span><?= $this->session->userdata('username') ?></span>
                <div class="user-avatar"><?= strtoupper(substr($this->session->userdata('username') ?? 'A', 0, 1)) ?></div>
            </div>
        </div>
        
        <!-- CONTENT AREA -->
        <div class="content-wrapper">
            <?= $content ?>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
