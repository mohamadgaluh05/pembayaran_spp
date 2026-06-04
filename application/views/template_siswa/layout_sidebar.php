<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title : 'Siswa' ?> - Sistem SPP</title>
    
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
            --primary-color: #4f46e5;
            --primary-hover: #4338ca;
            --secondary-color: #7c3aed;
            --bg-color: #f8fafc;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
            --sidebar-bg: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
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
            background-color: rgba(255, 255, 255, 0.8);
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
            box-shadow: 0 4px 10px rgba(79, 70, 229, 0.3);
        }
        
        /* CONTENT AREA */
        .content-wrapper {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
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
        
        .card-header h5 {
            margin: 0;
            font-weight: 700;
            font-size: 18px;
        }

        .card-body {
            padding: 24px;
        }
        
        /* TABLES */
        .table {
            margin-bottom: 0;
            color: var(--text-dark);
        }
        
        .table > :not(caption) > * > * {
            padding: 16px 24px;
            border-bottom-color: #f1f5f9;
        }

        .table thead th {
            background-color: #f8fafc;
            color: var(--text-muted);
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: none;
        }
        
        .table tbody tr {
            transition: all 0.2s ease;
        }

        .table tbody tr:hover {
            background-color: #f8fafc;
            transform: scale(1.001);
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
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-hover), #6d28d9);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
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
        
        .btn-sm {
            padding: 6px 14px;
            font-size: 13px;
            border-radius: 8px;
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
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
            color: var(--text-dark);
            margin-bottom: 8px;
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
        }
    </style>
</head>
<body>
    <!-- SIDEBAR -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h4><div class="icon"><i class="fas fa-graduation-cap text-white"></i></div> SISWA</h4>
        </div>
        
        <ul class="sidebar-menu">
            <li><a href="<?= base_url('index.php/siswa/index') ?>" class="<?php if($this->uri->segment(1) == 'siswa' && ($this->uri->segment(2) == '' || $this->uri->segment(2) == 'index')) echo 'active'; ?>"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="<?= base_url('index.php/siswa/bayar') ?>" class="<?php if($this->uri->segment(2) == 'bayar') echo 'active'; ?>"><i class="fas fa-credit-card"></i> Bayar SPP</a></li>
            <li><a href="<?= base_url('index.php/siswa/kegiatan') ?>" class="<?php if(in_array($this->uri->segment(2), ['kegiatan','bayar_kegiatan'])) echo 'active'; ?>"><i class="fas fa-flag-checkered"></i> Kegiatan</a></li>
            <li><a href="<?= base_url('index.php/siswa/informasi_ujian') ?>" class="<?php if($this->uri->segment(2) == 'informasi_ujian') echo 'active'; ?>"><i class="fas fa-clipboard-list"></i> Informasi Ujian</a></li>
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
                <h5 class="page-title"><?= isset($page_title) ? $page_title : 'Dashboard' ?></h5>
                <div class="page-breadcrumb">
                    Sistem Pembayaran SPP / <span class="text-muted"><?= isset($page_title) ? $page_title : 'Dashboard' ?></span>
                </div>
            </div>
            <div class="user-info cursor-pointer" onclick="window.location.href='<?= base_url('index.php/siswa/profile') ?>'" style="cursor: pointer;">
                <span><?= $this->session->userdata('nama_siswa') ?? $this->session->userdata('username') ?></span>
                <div class="user-avatar"><?= strtoupper(substr($this->session->userdata('username') ?? 'S', 0, 1)) ?></div>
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
