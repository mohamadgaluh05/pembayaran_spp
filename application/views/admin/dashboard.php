<style>
    .stat-card-modern {
        border-radius: 16px;
        padding: 24px;
        color: white;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        border: none;
        box-shadow: 0 10px 20px -5px rgba(0,0,0,0.1);
        min-height: 140px;
    }
    .stat-card-modern:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px -5px rgba(0,0,0,0.15);
    }
    
    .stat-card-blue { background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); }
    .stat-card-cyan { background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%); }
    .stat-card-success { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
    .stat-card-warning { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
    .stat-card-danger { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); }
    
    .stat-icon {
        position: absolute;
        right: -10px;
        bottom: -20px;
        font-size: 100px;
        opacity: 0.15;
        transform: rotate(-15deg);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .stat-card-modern:hover .stat-icon {
        transform: rotate(0) scale(1.1);
        opacity: 0.25;
    }

    .chart-container {
        position: relative;
        height: 300px;
        width: 100%;
    }
    
    .table-avatar {
        width: 36px;
        height: 36px;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 14px;
        box-shadow: 0 4px 10px rgba(2, 132, 199, 0.2);
    }
</style>

<div class="row g-4 mb-4">
    <!-- Total Pemasukan -->
    <div class="col-xl-4 col-md-6">
        <div class="stat-card-modern stat-card-blue animate__animated animate__fadeInUp">
            <i class="fas fa-wallet stat-icon"></i>
            <h6 class="mb-2 opacity-75 fw-normal text-uppercase" style="letter-spacing: 1px; font-size: 12px;">Total Pemasukan Bulan Ini</h6>
            <h2 class="mb-1 fw-bold fs-3">Rp <?= number_format($total_pemasukan, 0, ',', '.') ?></h2>
            <div class="d-flex align-items-center mt-3" style="font-size: 13px;">
                <span class="badge bg-white text-dark bg-opacity-25 me-2"><i class="fas fa-arrow-up text-success"></i> 12.4%</span>
                <span class="opacity-75">Dari bulan lalu</span>
            </div>
        </div>
    </div>

    <!-- Total Siswa -->
    <div class="col-xl-2 col-md-6">
        <div class="stat-card-modern stat-card-cyan animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
            <i class="fas fa-users stat-icon"></i>
            <h6 class="mb-2 opacity-75 fw-normal text-uppercase" style="letter-spacing: 1px; font-size: 12px;">Total Siswa</h6>
            <h2 class="mb-1 fw-bold"><?= $total_siswa ?></h2>
            <div class="mt-3" style="font-size: 13px;">
                <span class="opacity-75">Siswa Aktif</span>
            </div>
        </div>
    </div>

    <!-- Pembayaran Lunas -->
    <div class="col-xl-2 col-md-4">
        <div class="stat-card-modern stat-card-success animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
            <i class="fas fa-check-circle stat-icon"></i>
            <h6 class="mb-2 opacity-75 fw-normal text-uppercase" style="letter-spacing: 1px; font-size: 12px;">Lunas</h6>
            <h2 class="mb-1 fw-bold"><?= $pembayaran_lunas ?></h2>
            <div class="mt-3" style="font-size: 13px;">
                <span class="opacity-75">Transaksi</span>
            </div>
        </div>
    </div>

    <!-- Belum Lunas -->
    <div class="col-xl-2 col-md-4">
        <div class="stat-card-modern stat-card-warning animate__animated animate__fadeInUp" style="animation-delay: 0.3s;">
            <i class="fas fa-hourglass-half stat-icon"></i>
            <h6 class="mb-2 opacity-75 fw-normal text-uppercase" style="letter-spacing: 1px; font-size: 12px;">Pending</h6>
            <h2 class="mb-1 fw-bold"><?= $belum_lunas ?></h2>
            <div class="mt-3" style="font-size: 13px;">
                <span class="opacity-75">Tagihan</span>
            </div>
        </div>
    </div>

    <!-- Tunggakan -->
    <div class="col-xl-2 col-md-4">
        <div class="stat-card-modern stat-card-danger animate__animated animate__fadeInUp" style="animation-delay: 0.4s;">
            <i class="fas fa-exclamation-triangle stat-icon"></i>
            <h6 class="mb-2 opacity-75 fw-normal text-uppercase" style="letter-spacing: 1px; font-size: 12px;">Tunggakan</h6>
            <h2 class="mb-1 fw-bold"><?= $tunggakan ?></h2>
            <div class="mt-3" style="font-size: 13px;">
                <span class="opacity-75">Tagihan</span>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Grafik Pemasukan -->
    <div class="col-lg-8">
        <div class="card animate__animated animate__fadeInUp" style="animation-delay: 0.5s;">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 text-primary"><i class="fas fa-chart-bar me-2"></i> Grafik Pemasukan Bulanan</h6>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="grafik"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Pembayaran Pie Chart -->
    <div class="col-lg-4">
        <div class="card animate__animated animate__fadeInUp" style="animation-delay: 0.6s;">
            <div class="card-header">
                <h6 class="mb-0 text-primary"><i class="fas fa-chart-pie me-2"></i> Status SPP Bulan Ini</h6>
            </div>
            <div class="card-body">
                <div class="chart-container" style="height: 220px;">
                    <canvas id="pieChart"></canvas>
                </div>
                <div class="mt-4 pt-3 border-top">
                    <div class="row g-2 text-center">
                        <div class="col-4">
                            <div class="fs-5 fw-bold text-success"><?= $pembayaran_lunas ?></div>
                            <small class="text-muted fw-semibold" style="font-size: 11px; text-transform: uppercase;">Lunas</small>
                        </div>
                        <div class="col-4 border-start border-end">
                            <div class="fs-5 fw-bold text-warning"><?= $belum_lunas ?></div>
                            <small class="text-muted fw-semibold" style="font-size: 11px; text-transform: uppercase;">Pending</small>
                        </div>
                        <div class="col-4">
                            <div class="fs-5 fw-bold text-danger"><?= $tunggakan ?></div>
                            <small class="text-muted fw-semibold" style="font-size: 11px; text-transform: uppercase;">Tunggakan</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="card animate__animated animate__fadeInUp" style="animation-delay: 0.7s;">
            <div class="card-header d-flex justify-content-between align-items-center bg-transparent">
                <h6 class="mb-0 text-primary"><i class="fas fa-clock me-2"></i> Transaksi Terbaru</h6>
                <a href="<?= base_url('index.php/admin/pembayaran') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive m-3 mt-4 mb-4">
                    <table class="table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Siswa</th>
                                <th>Periode</th>
                                <th>Nominal</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($pembayaran_terbaru)): ?>
                                <?php $no = 1; foreach($pembayaran_terbaru as $p): ?>
                                    <tr>
                                        <td class="text-muted fw-semibold"><?= $no++ ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="table-avatar me-3">
                                                    <?= strtoupper(substr($p->nama, 0, 1)) ?>
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-dark"><?= htmlspecialchars(substr($p->nama ?? '-', 0, 20), ENT_QUOTES) ?></div>
                                                    <div class="text-muted" style="font-size: 12px;"><?= htmlspecialchars($p->nisn ?? '-', ENT_QUOTES) ?> &bull; <?= htmlspecialchars($p->kelas ?? '-', ENT_QUOTES) ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark"><?= htmlspecialchars($p->bulan_dibayar ?? '-', ENT_QUOTES) ?></div>
                                            <div class="text-muted" style="font-size: 12px;"><?= htmlspecialchars($p->tahun_dibayar ?? '', ENT_QUOTES) ?></div>
                                        </td>
                                        <td class="fw-bold text-dark">Rp <?= number_format($p->jumlah_bayar ?? 0, 0, ',', '.') ?></td>
                                        <td>
                                            <?php
                                                $metode = strtoupper($p->metode_pembayaran ?? '-');
                                                $badgeClass = 'bg-dark';
                                                $icon = 'fa-money-bill';
                                                if ($metode == 'QRIS') { $badgeClass = 'bg-primary'; $icon = 'fa-qrcode'; }
                                                elseif ($metode == 'TRANSFER') { $badgeClass = 'bg-warning'; $icon = 'fa-exchange-alt'; $metode = 'Transfer'; }
                                                elseif ($metode == 'VA') { $badgeClass = 'bg-success'; $icon = 'fa-university'; }
                                            ?>
                                            <span class="badge <?= $badgeClass ?> bg-opacity-10 text-dark border"><i class="fas <?= $icon ?> me-1"></i> <?= $metode ?></span>
                                        </td>
                                        <td>
                                            <?php
                                                $status = strtolower($p->status ?? 'pending');
                                                $sClass = 'warning'; $sIcon = 'fa-clock';
                                                if ($status === 'lunas') { $sClass = 'success'; $sIcon = 'fa-check-circle'; }
                                                elseif ($status === 'gagal') { $sClass = 'danger'; $sIcon = 'fa-times-circle'; }
                                            ?>
                                            <span class="badge bg-<?= $sClass ?> rounded-pill px-3 py-2"><i class="fas <?= $sIcon ?> me-1"></i> <?= ucfirst($status) ?></span>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?= base_url('index.php/admin/pembayaran') ?>" class="btn btn-action btn-light border text-primary" title="Lihat Detail">
                                                <i class="fas fa-search"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                            <i class="fas fa-inbox fa-2x text-secondary"></i>
                                        </div>
                                        <h6 class="fw-bold text-dark mb-1">Belum Ada Transaksi</h6>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Chart Defaults
Chart.defaults.font.family = "'Inter', sans-serif";
Chart.defaults.color = '#64748b';

// Bar Chart
new Chart(document.getElementById('grafik'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($bulan) ?>,
        datasets: [{
            label: 'Pemasukan (Rp)',
            data: <?= json_encode($total) ?>,
            backgroundColor: 'rgba(2, 132, 199, 0.8)', // Primary color
            borderColor: '#0284c7',
            borderWidth: 0,
            borderRadius: 8,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#1e293b',
                padding: 12,
                titleFont: { size: 13, weight: 'bold' },
                bodyFont: { size: 14 },
                callbacks: {
                    label: function(context) {
                        return ' Rp ' + context.raw.toLocaleString('id-ID');
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: '#f1f5f9',
                    drawBorder: false,
                },
                ticks: {
                    callback: function(value) {
                        if (value >= 1000000) {
                            return 'Rp ' + (value / 1000000).toLocaleString('id-ID', {maximumFractionDigits: 1}) + ' Jt';
                        } else if (value >= 1000) {
                            return 'Rp ' + (value / 1000).toLocaleString('id-ID', {maximumFractionDigits: 1}) + ' Rb';
                        }
                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                }
            },
            x: {
                grid: { display: false, drawBorder: false }
            }
        }
    }
});

// Pie Chart
new Chart(document.getElementById('pieChart'), {
    type: 'doughnut',
    data: {
        labels: ['Lunas', 'Pending', 'Tunggakan'],
        datasets: [{
            data: [<?= $pembayaran_lunas ?>, <?= $belum_lunas ?>, <?= $tunggakan ?>],
            backgroundColor: ['#10b981', '#f59e0b', '#ef4444'],
            borderWidth: 0,
            hoverOffset: 4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '75%',
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#1e293b',
                padding: 12,
                bodyFont: { size: 14 }
            }
        }
    }
});
</script>