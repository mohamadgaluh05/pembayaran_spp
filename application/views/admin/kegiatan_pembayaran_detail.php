<?php // views/admin/kegiatan_pembayaran.php ?>
<div class="animate__animated animate__fadeInUp">

    <!-- Breadcrumb Header -->
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="<?= base_url('index.php/admin/kegiatan') ?>" class="btn btn-light border" style="border-radius:10px; padding:8px 14px;">
            <i class="fas fa-arrow-left text-muted"></i>
        </a>
        <div>
            <h5 class="fw-bold text-dark mb-0">
                <i class="fas fa-receipt me-2 text-primary"></i>Pembayaran Kegiatan
            </h5>
            <p class="text-muted mb-0" style="font-size:13px;">
                <strong><?= htmlspecialchars($kegiatan->nama_kegiatan, ENT_QUOTES) ?></strong>
                &mdash; Rp <?= number_format($kegiatan->biaya, 0, ',', '.') ?>
            </p>
        </div>
    </div>

    <!-- Summary Row -->
    <div class="row g-3 mb-4">
        <div class="col-sm-4">
            <div class="card border-0 h-100" style="background:linear-gradient(135deg,#10b981,#059669); border-radius:16px;">
                <div class="card-body text-white p-4">
                    <p class="mb-1 opacity-75" style="font-size:11px; text-transform:uppercase; letter-spacing:1px;">Sudah Bayar</p>
                    <h3 class="fw-bold mb-0"><?= $sudah_bayar ?> siswa</h3>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card border-0 h-100" style="background:linear-gradient(135deg,#f59e0b,#d97706); border-radius:16px;">
                <div class="card-body text-white p-4">
                    <p class="mb-1 opacity-75" style="font-size:11px; text-transform:uppercase; letter-spacing:1px;">Menunggu Verif</p>
                    <h3 class="fw-bold mb-0"><?= $menunggu ?> siswa</h3>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card border-0 h-100" style="background:linear-gradient(135deg,#0284c7,#06b6d4); border-radius:16px;">
                <div class="card-body text-white p-4">
                    <p class="mb-1 opacity-75" style="font-size:11px; text-transform:uppercase; letter-spacing:1px;">Total Pemasukan</p>
                    <h3 class="fw-bold mb-0" style="font-size:18px;">Rp <?= number_format($total_pemasukan, 0, ',', '.') ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i><?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i><?= $this->session->flashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Payment Records Table -->
    <div class="card">
        <div class="card-header bg-transparent border-bottom py-3 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-list text-primary"></i>
                <span class="fw-bold">Riwayat Pembayaran Siswa</span>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive" style="border-radius:0 0 16px 16px; border:none;">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Tanggal Bayar</th>
                            <th>Jumlah</th>
                            <th>Metode</th>
                            <th>Bukti</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($pembayaran)): ?>
                            <?php foreach($pembayaran as $i => $p): ?>
                                <tr>
                                    <td class="text-muted fw-semibold"><?= $i+1 ?></td>
                                    <td>
                                        <div class="fw-bold"><?= htmlspecialchars($p->nama_siswa ?? '-', ENT_QUOTES) ?></div>
                                        <small class="text-muted"><?= htmlspecialchars($p->nisn ?? '-', ENT_QUOTES) ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($p->nama_kelas ?? '-', ENT_QUOTES) ?></td>
                                    <td style="font-size:13px;"><?= $p->tgl_bayar ? date('d M Y H:i', strtotime($p->tgl_bayar)) : '-' ?></td>
                                    <td class="fw-bold">Rp <?= number_format($p->jumlah_bayar, 0, ',', '.') ?></td>
                                    <td>
                                        <span class="badge bg-info"><?= htmlspecialchars($p->metode_pembayaran ?? '-', ENT_QUOTES) ?></span>
                                    </td>
                                    <td>
                                        <?php if(!empty($p->bukti)): ?>
                                            <a href="<?= base_url('assets/bukti/'.$p->bukti) ?>" target="_blank" class="btn btn-sm btn-light border text-primary">
                                                <i class="fas fa-image me-1"></i>Lihat
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted" style="font-size:12px;">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($p->status == 'Lunas'): ?>
                                            <span class="badge bg-success">Lunas</span>
                                        <?php elseif($p->status == 'Pending'): ?>
                                            <span class="badge bg-warning text-dark">Menunggu</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger"><?= htmlspecialchars($p->status, ENT_QUOTES) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if($p->status == 'Pending'): ?>
                                            <a href="<?= base_url('index.php/admin/verifikasi_kegiatan/'.$p->id_pembayaran_kegiatan) ?>" class="btn btn-sm btn-success" onclick="return confirm('Verifikasi pembayaran ini sebagai Lunas?')">
                                                <i class="fas fa-check me-1"></i>Verifikasi
                                            </a>
                                        <?php elseif($p->status == 'Lunas'): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2" style="font-size:12px;">
                                                <i class="fas fa-check-double me-1"></i>Selesai
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted" style="font-size:12px;">—</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:70px; height:70px;">
                                        <i class="fas fa-receipt fa-xl text-secondary"></i>
                                    </div>
                                    <h6 class="fw-bold text-dark mb-1">Belum Ada Pembayaran</h6>
                                    <p class="mb-0" style="font-size:13px;">Belum ada siswa yang melakukan pembayaran untuk kegiatan ini.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
