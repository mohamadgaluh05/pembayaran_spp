<?php
// views/admin/kegiatan.php
?>
<div class="card animate__animated animate__fadeInUp">
    <div class="card-header d-flex justify-content-between align-items-center bg-transparent border-bottom-0 pb-0 pt-4">
        <div>
            <h5 class="mb-0 text-primary fw-bold"><i class="fas fa-flag-checkered me-2"></i>Kegiatan Siswa</h5>
            <p class="text-muted mb-0" style="font-size:13px;">Kelola kegiatan sekolah yang memerlukan pembayaran dari siswa.</p>
        </div>
        <a href="<?= base_url('index.php/admin/tambah_kegiatan') ?>" class="btn btn-primary rounded-pill px-3 shadow-sm">
            <i class="fas fa-plus me-1"></i> Tambah Kegiatan
        </a>
    </div>

    <div class="card-body">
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

        <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 h-100" style="background: linear-gradient(135deg, #0284c7, #06b6d4); border-radius: 16px;">
                <div class="card-body text-white p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="mb-1 opacity-75" style="font-size:12px; text-transform:uppercase; letter-spacing:1px;">Total Kegiatan</p>
                            <h3 class="fw-bold mb-0"><?= count($kegiatan) ?></h3>
                        </div>
                        <div style="width:50px; height:50px; background:rgba(255,255,255,0.2); border-radius:14px;" class="d-flex align-items-center justify-content-center">
                            <i class="fas fa-calendar-alt fa-lg"></i>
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
                            <h3 class="fw-bold mb-0"><?= array_reduce($kegiatan, function($carry, $k){ return $carry + ($k->status == 'aktif' ? 1 : 0); }, 0) ?></h3>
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
                            <p class="mb-1 opacity-75" style="font-size:12px; text-transform:uppercase; letter-spacing:1px;">Nonaktif</p>
                            <h3 class="fw-bold mb-0"><?= array_reduce($kegiatan, function($carry, $k){ return $carry + ($k->status == 'nonaktif' ? 1 : 0); }, 0) ?></h3>
                        </div>
                        <div style="width:50px; height:50px; background:rgba(255,255,255,0.2); border-radius:14px;" class="d-flex align-items-center justify-content-center">
                            <i class="fas fa-pause-circle fa-lg"></i>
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
                            <p class="mb-1 opacity-75" style="font-size:12px; text-transform:uppercase; letter-spacing:1px;">Total Biaya</p>
                            <h3 class="fw-bold mb-0" style="font-size:18px;">Rp <?= number_format(array_reduce($kegiatan, function($carry, $k){ return $carry + $k->biaya; }, 0), 0, ',', '.') ?></h3>
                        </div>
                        <div style="width:50px; height:50px; background:rgba(255,255,255,0.2); border-radius:14px;" class="d-flex align-items-center justify-content-center">
                            <i class="fas fa-coins fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card">
        <div class="card-header d-flex align-items-center gap-2 bg-transparent border-bottom py-3">
            <i class="fas fa-flag-checkered text-primary"></i>
            <span class="fw-bold">Daftar Kegiatan</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive" style="border-radius:0 0 16px 16px; border:none;">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="25%">Nama Kegiatan</th>
                            <th width="20%">Tanggal</th>
                            <th width="15%">Biaya</th>
                            <th width="15%">Status</th>
                            <th width="10%">Pembayaran</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($kegiatan)): ?>
                            <?php foreach($kegiatan as $i => $k): ?>
                                <tr>
                                    <td class="text-muted fw-semibold"><?= $i+1 ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($k->nama_kegiatan, ENT_QUOTES) ?></div>
                                        <?php if(!empty($k->deskripsi)): ?>
                                            <small class="text-muted" style="font-size:11px;"><?= htmlspecialchars(substr($k->deskripsi, 0, 60), ENT_QUOTES) ?><?= strlen($k->deskripsi) > 60 ? '...' : '' ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <?php if($k->tanggal_mulai): ?>
                                                <small class="text-muted" style="font-size:11px; text-transform:uppercase; letter-spacing:0.5px;">Mulai</small>
                                                <span style="font-size:13px;"><?= date('d M Y', strtotime($k->tanggal_mulai)) ?></span>
                                            <?php endif; ?>
                                            <?php if($k->tanggal_selesai): ?>
                                                <small class="text-muted" style="font-size:11px; text-transform:uppercase; letter-spacing:0.5px; margin-top:2px;">Selesai</small>
                                                <span style="font-size:13px;"><?= date('d M Y', strtotime($k->tanggal_selesai)) ?></span>
                                            <?php endif; ?>
                                            <?php if(!$k->tanggal_mulai && !$k->tanggal_selesai): ?>
                                                <span class="text-muted" style="font-size:12px;">-</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-dark">Rp <?= number_format($k->biaya, 0, ',', '.') ?></span>
                                    </td>
                                    <td>
                                        <?php if($k->status == 'aktif'): ?>
                                            <span class="badge bg-success"><i class="fas fa-circle me-1" style="font-size:8px;"></i>Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark"><i class="fas fa-circle me-1" style="font-size:8px;"></i>Nonaktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="<?= base_url('index.php/admin/kegiatan_pembayaran/'.$k->id_kegiatan) ?>" class="btn btn-sm btn-outline-primary" title="Lihat Pembayaran">
                                            <i class="fas fa-receipt me-1"></i><?= $k->jumlah_bayar ?? 0 ?>
                                        </a>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="<?= base_url('index.php/admin/edit_kegiatan/'.$k->id_kegiatan) ?>" class="btn btn-action btn-light text-warning border" title="Edit">
                                                <i class="fas fa-pen"></i>
                                            </a>
                                            <a href="<?= base_url('index.php/admin/hapus_kegiatan/'.$k->id_kegiatan) ?>" class="btn btn-action btn-light text-danger border" title="Hapus" onclick="return confirm('Yakin ingin menghapus kegiatan ini?')">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:80px; height:80px;">
                                        <i class="fas fa-calendar-times fa-2x text-secondary"></i>
                                    </div>
                                    <h6 class="fw-bold text-dark mb-1">Belum Ada Kegiatan</h6>
                                    <p class="mb-3" style="font-size:13px;">Tambahkan kegiatan pertama untuk ditampilkan ke siswa.</p>
                                    <a href="<?= base_url('index.php/admin/tambah_kegiatan') ?>" class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus me-1"></i>Tambah Kegiatan
                                    </a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    </div><!-- end card-body -->
</div><!-- end card -->
