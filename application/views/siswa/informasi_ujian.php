<?php // views/siswa/informasi_ujian.php ?>
<style>
    .ujian-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        margin-bottom: 20px;
    }
    .ujian-card:hover {
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transform: translateY(-3px);
    }
    .ujian-badge {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }
    .ujian-badge-uts { background: rgba(79,70,229,0.12); color: #4f46e5; }
    .ujian-badge-uas { background: rgba(239,68,68,0.12); color: #ef4444; }
    .ujian-badge-harian { background: rgba(14,165,233,0.12); color: #0ea5e9; }
    .ujian-badge-remedial { background: rgba(245,158,11,0.12); color: #d97706; }
    .ujian-badge-sumatif { background: rgba(16,185,129,0.12); color: #059669; }
    .ujian-badge-default { background: rgba(100,116,139,0.12); color: #64748b; }

    .ujian-date-box {
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
        color: white;
        border-radius: 14px;
        padding: 14px 18px;
        text-align: center;
        min-width: 80px;
    }
    .ujian-date-box .day {
        font-size: 28px;
        font-weight: 800;
        line-height: 1;
    }
    .ujian-date-box .month {
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        opacity: 0.9;
    }
    .ujian-date-box .year {
        font-size: 11px;
        opacity: 0.7;
    }

    .ujian-info-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 8px 0;
    }
    .ujian-info-item i {
        width: 18px;
        text-align: center;
        margin-top: 2px;
        color: var(--primary-color);
    }
    .ujian-info-item .label {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-muted);
        font-weight: 600;
    }
    .ujian-info-item .value {
        font-size: 14px;
        color: var(--text-dark);
        font-weight: 500;
    }

    .materi-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        margin-top: 12px;
    }
    .materi-box pre {
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        color: var(--text-dark);
        white-space: pre-wrap;
        word-wrap: break-word;
        margin: 0;
    }

    .countdown-badge {
        font-size: 12px;
        font-weight: 600;
        padding: 5px 12px;
        border-radius: 20px;
    }
    .countdown-upcoming { background: rgba(245,158,11,0.12); color: #d97706; }
    .countdown-today { background: rgba(239,68,68,0.15); color: #ef4444; animation: pulse-soft 2s infinite; }
    .countdown-ongoing { background: rgba(16,185,129,0.12); color: #059669; }
    .countdown-done { background: rgba(100,116,139,0.1); color: #94a3b8; }

    @keyframes pulse-soft {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.7; }
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }
    .empty-state .icon-wrapper {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, rgba(79,70,229,0.1), rgba(124,58,237,0.1));
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
    }
    .empty-state .icon-wrapper i {
        font-size: 40px;
        color: #7c3aed;
    }
</style>

<div class="animate__animated animate__fadeInUp">
    <!-- Header -->
    <div class="mb-4">
        <h4 class="fw-bold mb-1" style="color: var(--text-dark);">
            <i class="fas fa-clipboard-list me-2" style="color: var(--primary-color);"></i>Informasi Ujian
        </h4>
        <p class="text-muted mb-0" style="font-size:13px;">Jadwal dan informasi ujian yang berlaku untuk kelasmu.</p>
    </div>

    <?php if (!empty($ujian)): ?>
        <?php
        $today = date('Y-m-d');
        $bulan_indo = [1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'Mei',6=>'Jun',7=>'Jul',8=>'Ags',9=>'Sep',10=>'Okt',11=>'Nov',12=>'Des'];
        ?>
        <?php foreach ($ujian as $u): ?>
            <?php
            // Determine status label
            $tgl_mulai = $u->tanggal_mulai;
            $tgl_selesai = $u->tanggal_selesai;

            if ($tgl_selesai && $tgl_selesai < $today) {
                $status_label = 'Selesai';
                $status_class = 'countdown-done';
                $status_icon  = 'fa-check-circle';
            } elseif ($tgl_mulai && $tgl_mulai == $today) {
                $status_label = 'Hari Ini!';
                $status_class = 'countdown-today';
                $status_icon  = 'fa-exclamation-circle';
            } elseif ($tgl_mulai && $tgl_mulai <= $today && (!$tgl_selesai || $tgl_selesai >= $today)) {
                $status_label = 'Sedang Berlangsung';
                $status_class = 'countdown-ongoing';
                $status_icon  = 'fa-play-circle';
            } elseif ($tgl_mulai && $tgl_mulai > $today) {
                $diff = (strtotime($tgl_mulai) - strtotime($today)) / 86400;
                $status_label = (int)$diff . ' hari lagi';
                $status_class = 'countdown-upcoming';
                $status_icon  = 'fa-clock';
            } else {
                $status_label = 'Terjadwal';
                $status_class = 'countdown-upcoming';
                $status_icon  = 'fa-calendar';
            }

            // Badge class for jenis
            $badge_map = [
                'UTS' => 'ujian-badge-uts',
                'UAS' => 'ujian-badge-uas',
                'Ulangan Harian' => 'ujian-badge-harian',
                'Remedial' => 'ujian-badge-remedial',
                'Sumatif' => 'ujian-badge-sumatif',
            ];
            $badge_cls = $badge_map[$u->jenis_ujian] ?? 'ujian-badge-default';

            // Date display
            $day   = $tgl_mulai ? date('d', strtotime($tgl_mulai)) : '--';
            $month = $tgl_mulai ? $bulan_indo[(int)date('m', strtotime($tgl_mulai))] : '';
            $year  = $tgl_mulai ? date('Y', strtotime($tgl_mulai)) : '';
            ?>

            <div class="card ujian-card">
                <div class="card-body p-4">
                    <div class="d-flex gap-4">
                        <!-- Date Box -->
                        <div class="d-none d-md-block">
                            <div class="ujian-date-box">
                                <div class="day"><?= $day ?></div>
                                <div class="month"><?= $month ?></div>
                                <div class="year"><?= $year ?></div>
                            </div>
                        </div>

                        <!-- Main Content -->
                        <div class="flex-grow-1">
                            <!-- Top: Title + badges -->
                            <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-2">
                                <div>
                                    <h5 class="fw-bold mb-1" style="color: var(--text-dark);"><?= htmlspecialchars($u->judul, ENT_QUOTES) ?></h5>
                                    <div class="d-flex flex-wrap gap-2 align-items-center">
                                        <?php if ($u->jenis_ujian): ?>
                                            <span class="ujian-badge <?= $badge_cls ?>"><?= htmlspecialchars($u->jenis_ujian, ENT_QUOTES) ?></span>
                                        <?php endif; ?>
                                        <span class="countdown-badge <?= $status_class ?>">
                                            <i class="fas <?= $status_icon ?> me-1"></i><?= $status_label ?>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <?php if ($u->deskripsi): ?>
                                <p class="text-muted mb-3" style="font-size:13px;"><?= htmlspecialchars($u->deskripsi, ENT_QUOTES) ?></p>
                            <?php endif; ?>

                            <!-- Info Grid -->
                            <div class="row g-0">
                                <?php if ($u->mata_pelajaran): ?>
                                <div class="col-sm-6 col-lg-4">
                                    <div class="ujian-info-item">
                                        <i class="fas fa-book"></i>
                                        <div>
                                            <div class="label">Mata Pelajaran</div>
                                            <div class="value"><?= htmlspecialchars($u->mata_pelajaran, ENT_QUOTES) ?></div>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <div class="col-sm-6 col-lg-4">
                                    <div class="ujian-info-item">
                                        <i class="fas fa-calendar-alt"></i>
                                        <div>
                                            <div class="label">Tanggal</div>
                                            <div class="value">
                                                <?php if ($tgl_mulai): ?>
                                                    <?= date('d M Y', strtotime($tgl_mulai)) ?>
                                                    <?php if ($tgl_selesai && $tgl_selesai != $tgl_mulai): ?>
                                                        <span class="text-muted">s/d</span> <?= date('d M Y', strtotime($tgl_selesai)) ?>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span class="text-muted">Belum ditentukan</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <?php if ($u->jam_mulai): ?>
                                <div class="col-sm-6 col-lg-4">
                                    <div class="ujian-info-item">
                                        <i class="fas fa-clock"></i>
                                        <div>
                                            <div class="label">Waktu</div>
                                            <div class="value">
                                                <?= substr($u->jam_mulai, 0, 5) ?>
                                                <?php if ($u->jam_selesai): ?>
                                                    - <?= substr($u->jam_selesai, 0, 5) ?> WIB
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <?php if ($u->lokasi): ?>
                                <div class="col-sm-6 col-lg-4">
                                    <div class="ujian-info-item">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <div>
                                            <div class="label">Lokasi</div>
                                            <div class="value"><?= htmlspecialchars($u->lokasi, ENT_QUOTES) ?></div>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <div class="col-sm-6 col-lg-4">
                                    <div class="ujian-info-item">
                                        <i class="fas fa-users"></i>
                                        <div>
                                            <div class="label">Kelas</div>
                                            <div class="value"><?= htmlspecialchars($u->kelas_target ?? 'Semua Kelas', ENT_QUOTES) ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Materi -->
                            <?php if ($u->materi): ?>
                                <div class="materi-box">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <i class="fas fa-book-open" style="color: var(--primary-color);"></i>
                                        <span class="fw-bold" style="font-size:13px; color: var(--text-dark);">Materi yang Diujikan</span>
                                    </div>
                                    <pre><?= htmlspecialchars($u->materi, ENT_QUOTES) ?></pre>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <!-- Empty State -->
        <div class="card">
            <div class="card-body">
                <div class="empty-state">
                    <div class="icon-wrapper">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: var(--text-dark);">Belum Ada Informasi Ujian</h5>
                    <p class="text-muted mb-0" style="font-size:14px;">Saat ini belum ada jadwal ujian untuk kelasmu.<br>Informasi ujian akan muncul otomatis saat admin menambahkannya.</p>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
