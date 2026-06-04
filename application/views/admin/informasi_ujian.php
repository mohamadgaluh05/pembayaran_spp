<?php
// views/admin/informasi_ujian.php
?>
<div class="animate__animated animate__fadeInUp">

    <!-- Flash Messages -->
    <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeIn" role="alert">
            <i class="fas fa-check-circle me-2"></i><?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show animate__animated animate__fadeIn" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i><?= $this->session->flashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: var(--text-dark);">
                <i class="fas fa-clipboard-list me-2 text-primary"></i>Informasi Ujian
            </h4>
            <p class="text-muted mb-0" style="font-size:13px;">Kelola jadwal dan informasi ujian siswa. Data otomatis tampil ke siswa.</p>
        </div>
        <a href="<?= base_url('index.php/admin/tambah_ujian') ?>" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Tambah Ujian
        </a>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <?php
        $total   = count($ujian);
        $aktif   = 0;
        $nonaktif = 0;
        $akan_datang = 0;
        $selesai = 0;
        $today   = date('Y-m-d');
        foreach ($ujian as $u) {
            if ($u->status == 'aktif') $aktif++;
            else $nonaktif++;
            if ($u->tanggal_mulai && $u->tanggal_mulai > $today) $akan_datang++;
            if ($u->tanggal_selesai && $u->tanggal_selesai < $today) $selesai++;
        }
        ?>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 h-100" style="background: linear-gradient(135deg, #0284c7, #06b6d4); border-radius: 16px;">
                <div class="card-body text-white p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="mb-1 opacity-75" style="font-size:12px; text-transform:uppercase; letter-spacing:1px;">Total Ujian</p>
                            <h3 class="fw-bold mb-0"><?= $total ?></h3>
                        </div>
                        <div style="width:50px; height:50px; background:rgba(255,255,255,0.2); border-radius:14px;" class="d-flex align-items-center justify-content-center">
                            <i class="fas fa-clipboard-list fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 h-100" style="background: linear-gradient(135deg, #10b981, #059669); border-radius: 16px;">
                <div class="card-body text-white p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="mb-1 opacity-75" style="font-size:12px; text-transform:uppercase; letter-spacing:1px;">Aktif</p>
                            <h3 class="fw-bold mb-0"><?= $aktif ?></h3>
                        </div>
                        <div style="width:50px; height:50px; background:rgba(255,255,255,0.2); border-radius:14px;" class="d-flex align-items-center justify-content-center">
                            <i class="fas fa-check-circle fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 h-100" style="background: linear-gradient(135deg, #f59e0b, #d97706); border-radius: 16px;">
                <div class="card-body text-white p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="mb-1 opacity-75" style="font-size:12px; text-transform:uppercase; letter-spacing:1px;">Akan Datang</p>
                            <h3 class="fw-bold mb-0"><?= $akan_datang ?></h3>
                        </div>
                        <div style="width:50px; height:50px; background:rgba(255,255,255,0.2); border-radius:14px;" class="d-flex align-items-center justify-content-center">
                            <i class="fas fa-calendar-alt fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 h-100" style="background: linear-gradient(135deg, #8b5cf6, #6d28d9); border-radius: 16px;">
                <div class="card-body text-white p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="mb-1 opacity-75" style="font-size:12px; text-transform:uppercase; letter-spacing:1px;">Nonaktif</p>
                            <h3 class="fw-bold mb-0"><?= $nonaktif ?></h3>
                        </div>
                        <div style="width:50px; height:50px; background:rgba(255,255,255,0.2); border-radius:14px;" class="d-flex align-items-center justify-content-center">
                            <i class="fas fa-pause-circle fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card">
        <div class="card-header d-flex align-items-center gap-2 bg-transparent border-bottom py-3">
            <i class="fas fa-table text-primary"></i>
            <span class="fw-bold">Daftar Informasi Ujian</span>
            <span class="ms-auto badge bg-primary rounded-pill"><?= $total ?> ujian</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive" style="border-radius:0 0 16px 16px; border:none;">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th width="4%">#</th>
                            <th width="22%">Judul Ujian</th>
                            <th width="12%">Jenis</th>
                            <th width="12%">Kelas Target</th>
                            <th width="18%">Tanggal</th>
                            <th width="10%">Waktu</th>
                            <th width="10%">Status</th>
                            <th width="12%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($ujian)): ?>
                            <?php foreach ($ujian as $i => $u): ?>
                                <?php
                                    $tgl_mulai   = $u->tanggal_mulai   ? date('d M Y', strtotime($u->tanggal_mulai))   : '-';
                                    $tgl_selesai = $u->tanggal_selesai ? date('d M Y', strtotime($u->tanggal_selesai)) : '-';
                                    $is_selesai  = $u->tanggal_selesai && $u->tanggal_selesai < $today;
                                    $is_berlangsung = $u->tanggal_mulai && $u->tanggal_mulai <= $today && (!$u->tanggal_selesai || $u->tanggal_selesai >= $today);
                                ?>
                                <tr>
                                    <td class="text-muted fw-semibold"><?= $i + 1 ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($u->judul, ENT_QUOTES) ?></div>
                                        <?php if ($u->mata_pelajaran): ?>
                                            <small class="text-muted" style="font-size:11px;"><i class="fas fa-book me-1"></i><?= htmlspecialchars($u->mata_pelajaran, ENT_QUOTES) ?></small>
                                        <?php endif; ?>
                                        <?php if ($u->lokasi): ?>
                                            <small class="text-muted d-block" style="font-size:11px;"><i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($u->lokasi, ENT_QUOTES) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($u->jenis_ujian): ?>
                                            <?php
                                                $jenis_color = [
                                                    'UTS' => 'bg-primary',
                                                    'UAS' => 'bg-danger',
                                                    'Ulangan Harian' => 'bg-info',
                                                    'Remedial' => 'bg-warning',
                                                    'Sumatif' => 'bg-success',
                                                ];
                                                $badge_class = $jenis_color[$u->jenis_ujian] ?? 'bg-secondary';
                                            ?>
                                            <span class="badge <?= $badge_class ?>"><?= htmlspecialchars($u->jenis_ujian, ENT_QUOTES) ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border" style="font-size:11px;">
                                            <i class="fas fa-users me-1 text-primary"></i>
                                            <?= htmlspecialchars($u->kelas_target ?? 'Semua Kelas', ENT_QUOTES) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <small class="text-muted" style="font-size:11px; text-transform:uppercase; letter-spacing:0.5px;">Mulai</small>
                                            <span style="font-size:13px;"><?= $tgl_mulai ?></span>
                                            <?php if ($u->tanggal_selesai): ?>
                                                <small class="text-muted mt-1" style="font-size:11px; text-transform:uppercase; letter-spacing:0.5px;">Selesai</small>
                                                <span style="font-size:13px;"><?= $tgl_selesai ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($u->jam_mulai): ?>
                                            <span style="font-size:13px; font-weight:600;"><?= substr($u->jam_mulai, 0, 5) ?></span>
                                            <?php if ($u->jam_selesai): ?>
                                                <span class="text-muted"> - <?= substr($u->jam_selesai, 0, 5) ?></span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($u->status == 'aktif'): ?>
                                            <?php if ($is_selesai): ?>
                                                <span class="badge bg-secondary"><i class="fas fa-circle me-1" style="font-size:8px;"></i>Selesai</span>
                                            <?php elseif ($is_berlangsung): ?>
                                                <span class="badge bg-success"><i class="fas fa-circle me-1" style="font-size:8px;"></i>Berlangsung</span>
                                            <?php else: ?>
                                                <span class="badge bg-info"><i class="fas fa-circle me-1" style="font-size:8px;"></i>Aktif</span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark"><i class="fas fa-circle me-1" style="font-size:8px;"></i>Nonaktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="<?= base_url('index.php/admin/edit_ujian/' . $u->id_ujian) ?>" class="btn btn-action btn-light text-warning border" title="Edit">
                                                <i class="fas fa-pen"></i>
                                            </a>
                                            <a href="<?= base_url('index.php/admin/hapus_ujian/' . $u->id_ujian) ?>"
                                               class="btn btn-action btn-light text-danger border" title="Hapus"
                                               onclick="return confirm('Yakin ingin menghapus informasi ujian ini?')">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:80px; height:80px;">
                                        <i class="fas fa-clipboard-list fa-2x text-secondary"></i>
                                    </div>
                                    <h6 class="fw-bold text-dark mb-1">Belum Ada Informasi Ujian</h6>
                                    <p class="mb-3" style="font-size:13px;">Tambahkan jadwal ujian untuk ditampilkan ke siswa.</p>
                                    <a href="<?= base_url('index.php/admin/tambah_ujian') ?>" class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus me-1"></i>Tambah Ujian
                                    </a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
