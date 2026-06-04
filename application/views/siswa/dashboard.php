<style>
    .welcome-card {
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.1) 0%, rgba(124, 58, 237, 0.05) 100%);
        border: 1px solid rgba(79, 70, 229, 0.1);
        position: relative;
        overflow: hidden;
    }
    .welcome-card::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(124,58,237,0.1) 0%, rgba(255,255,255,0) 70%);
        border-radius: 50%;
    }
    
    .stat-card-modern {
        border-radius: 16px;
        padding: 24px;
        color: white;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        border: none;
        box-shadow: 0 10px 20px -5px rgba(0,0,0,0.1);
    }
    .stat-card-modern:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px -5px rgba(0,0,0,0.15);
    }
    
    .stat-card-success { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
    .stat-card-primary { background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%); }
    .stat-card-warning { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
    
    .stat-icon {
        position: absolute;
        right: -10px;
        bottom: -20px;
        font-size: 100px;
        opacity: 0.15;
        transform: rotate(-15deg);
        transition: all 0.3s ease;
    }
    .stat-card-modern:hover .stat-icon {
        transform: rotate(0) scale(1.1);
        opacity: 0.2;
    }
    
    .profile-header-bg {
        height: 100px;
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        border-radius: 16px 16px 0 0;
        margin: -24px -24px 0 -24px;
    }
    
    .profile-avatar-wrapper {
        margin-top: -50px;
        margin-bottom: 15px;
        position: relative;
    }
    
    .profile-avatar-wrapper img {
        border: 4px solid white;
        background: white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .progress {
        background-color: rgba(79, 70, 229, 0.1);
        box-shadow: inset 0 1px 2px rgba(0,0,0,0.05);
    }
    .progress-bar {
        background: linear-gradient(90deg, #4f46e5, #7c3aed);
        position: relative;
        overflow: hidden;
    }
    .progress-bar::after {
        content: "";
        position: absolute;
        top: 0; left: 0; bottom: 0; right: 0;
        background: linear-gradient(45deg, rgba(255,255,255,0.2) 25%, transparent 25%, transparent 50%, rgba(255,255,255,0.2) 50%, rgba(255,255,255,0.2) 75%, transparent 75%, transparent);
        background-size: 1rem 1rem;
        animation: progress-animation 1s linear infinite;
    }

    @keyframes progress-animation {
        0% { background-position: 1rem 0; }
        100% { background-position: 0 0; }
    }
</style>

<div class="row gy-4">
    <div class="col-lg-12">
        <!-- WELCOME CARD -->
        <div class="card welcome-card animate__animated animate__fadeInUp">
            <div class="card-body p-4">
                <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
                    <div>
                        <h3 class="mb-2 fw-bold text-dark">Selamat datang, <?= htmlspecialchars($siswa_login->nama ?? 'Siswa', ENT_QUOTES) ?>! 👋</h3>
                        <p class="text-muted mb-0" style="font-size: 15px;">Pantau riwayat pembayaran dan status SPP kamu dengan mudah di sini.</p>
                    </div>
                    <div class="text-md-end bg-white p-3 rounded-4 shadow-sm border border-light" style="z-index: 1;">
                        <span class="text-muted d-block text-uppercase" style="font-size: 11px; font-weight: 600; letter-spacing: 1px;">Kelas</span>
                        <h5 class="fw-bold mb-1 text-primary"><?= htmlspecialchars($siswa_login->kelas ?? 'Tidak tersedia', ENT_QUOTES) ?></h5>
                        <span class="badge bg-light text-dark border mt-1">NISN: <?= htmlspecialchars($siswa_login->nisn ?? '-', ENT_QUOTES) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- STATS CARDS -->
        <div class="row g-4 mt-1">
            <div class="col-sm-4">
                <div class="stat-card-modern stat-card-success animate__animated animate__fadeInUp">
                    <i class="fas fa-check-circle stat-icon"></i>
                    <h6 class="mb-2 opacity-75 fw-normal">Pembayaran Sukses</h6>
                    <h2 class="mb-0 fw-bold"><?= $total_payments ?> <span class="fs-6 fw-normal opacity-75">Bulan</span></h2>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="stat-card-modern stat-card-primary animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                    <i class="fas fa-wallet stat-icon"></i>
                    <h6 class="mb-2 opacity-75 fw-normal">Total Terbayar</h6>
                    <h2 class="mb-0 fw-bold fs-3">Rp <?= number_format($total_paid, 0, ',', '.') ?></h2>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="stat-card-modern stat-card-warning animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                    <i class="fas fa-hourglass-half stat-icon"></i>
                    <h6 class="mb-2 opacity-75 fw-normal">Transaksi Pending</h6>
                    <h2 class="mb-0 fw-bold"><?= $pending_payments ?> <span class="fs-6 fw-normal opacity-75">Tagihan</span></h2>
                </div>
            </div>
        </div>

        <!-- PROGRESS CARD -->
        <div class="card mt-4 animate__animated animate__fadeInUp" style="animation-delay: 0.3s;">
            <div class="card-header bg-transparent border-0 pt-4 pb-0 d-flex align-items-center justify-content-between">
                <h5 class="mb-0 fw-bold"><i class="fas fa-chart-pie text-primary me-2"></i> Progress Pembayaran <?= date('Y') ?></h5>
                <span class="badge bg-<?= $payment_progress === 100 ? 'success' : 'primary' ?> fs-6 rounded-pill px-3"><?= $payment_progress ?>%</span>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted fw-medium">Penyelesaian SPP Tahunan</span>
                    <span class="text-dark fw-bold"><?= $paid_months_count ?> / 12 Bulan</span>
                </div>
                <div class="progress mb-3" style="height: 14px; border-radius: 99px;">
                    <div class="progress-bar" role="progressbar" style="width: <?= $payment_progress ?>%;" aria-valuenow="<?= $payment_progress ?>" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <div class="alert alert-light border-0 bg-light rounded-4 d-flex align-items-center mb-0">
                    <div class="bg-white p-2 rounded-circle shadow-sm me-3 text-primary">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div>
                        <p class="mb-0 text-muted" style="font-size: 13px;">Tagihan selanjutnya bulan:</p>
                        <p class="mb-0 fw-bold text-dark"><?= htmlspecialchars($next_due_month, ENT_QUOTES) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
