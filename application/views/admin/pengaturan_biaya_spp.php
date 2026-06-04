<div class="card animate__animated animate__fadeInUp mb-4">
    <div class="card-header bg-transparent border-bottom-0 pb-0 pt-4 px-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 text-primary fw-bold"><i class="fas fa-money-bill-wave me-2"></i>Pengaturan Biaya SPP</h5>
                <p class="text-muted mb-0" style="font-size: 13px;">Kelola dan tetapkan nominal biaya SPP bulanan yang berlaku untuk seluruh siswa.</p>
            </div>
            <a href="<?= base_url('index.php/admin/tambah_pembayaran') ?>" class="btn btn-success rounded-pill px-3 shadow-sm">
                <i class="fas fa-hand-holding-usd me-1"></i> Catat pembayaran cash 
            </a>
        </div>
        <hr class="mb-0 mt-3">
    </div>
</div>

<?php if($this->session->flashdata('success')): ?>
<div class="alert alert-success d-flex align-items-center mb-4 border-0 shadow-sm" style="background-color: #ecfdf5; color: #065f46;">
    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px;">
        <i class="fas fa-check"></i>
    </div>
    <div>
        <strong>Berhasil!</strong> <?= $this->session->flashdata('success') ?>
    </div>
    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<?php if($this->session->flashdata('error')): ?>
<div class="alert alert-danger d-flex align-items-center mb-4 border-0 shadow-sm" style="background-color: #fef2f2; color: #991b1b;">
    <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px;">
        <i class="fas fa-exclamation"></i>
    </div>
    <div>
        <strong>Gagal!</strong> <?= $this->session->flashdata('error') ?>
    </div>
    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card animate__animated animate__fadeInUp h-100" style="animation-delay: 0.1s;">
            <div class="card-header bg-transparent">
                <h6 class="mb-0 fw-bold"><i class="fas fa-edit text-primary me-2"></i> Form Pengaturan</h6>
            </div>
            <div class="card-body p-4">
                <form method="post" action="<?= base_url('index.php/admin/pengaturan_biaya_spp') ?>">
                    <div class="mb-4">
                        <label for="biaya_spp" class="form-label"><i class="fas fa-coins text-warning me-1"></i> Nominal Biaya Bulanan</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 fw-bold text-muted">Rp</span>
                            <input type="number" class="form-control form-control-lg border-start-0 ps-0 fw-bold text-dark" id="biaya_spp" name="biaya_spp"
                                   value="<?= htmlspecialchars($biaya_spp ?? 50000, ENT_QUOTES) ?>"
                                   min="0" step="1000" style="font-size: 24px;" required>
                        </div>
                        <small class="text-muted mt-2 d-block" style="font-size: 12px;">Masukkan nilai numerik tanpa titik (contoh: 50000).</small>
                    </div>

                    <div class="bg-light p-3 rounded-3 border mb-4">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-shield-check text-success mt-1 me-2 fs-5"></i>
                            <div>
                                <h6 class="fw-bold mb-1" style="font-size: 13px;">Keamanan Data</h6>
                                <p class="text-muted mb-0" style="font-size: 12px; line-height: 1.5;">Perubahan tarif ini akan diterapkan ke semua tagihan bulan berikutnya. Tagihan yang sudah berstatus <strong>Lunas</strong> atau <strong>Pending</strong> pada riwayat transaksi tidak akan terpengaruh.</p>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary btn-lg shadow-sm px-4" style="border-radius: 12px;">
                            <i class="fas fa-save me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card animate__animated animate__fadeInUp mb-4" style="animation-delay: 0.2s;">
            <div class="card-header bg-transparent">
                <h6 class="mb-0 fw-bold"><i class="fas fa-calculator text-primary me-2"></i> Kalkulasi Pratinjau</h6>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-4 rounded-4 border text-center" style="background: linear-gradient(to bottom, #ffffff, #f8fafc);">
                            <div class="text-muted mb-2 text-uppercase" style="font-size: 11px; letter-spacing: 1px; font-weight: 600;">Per Bulan</div>
                            <h4 class="fw-bold text-primary mb-0 fs-5">Rp <?= number_format($biaya_spp ?? 50000, 0, ',', '.') ?></h4>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-4 rounded-4 border text-center" style="background: linear-gradient(to bottom, #ffffff, #f0fdf4); border-color: #bbf7d0 !important;">
                            <div class="text-muted mb-2 text-uppercase" style="font-size: 11px; letter-spacing: 1px; font-weight: 600;">Per Tahun (12 Bln)</div>
                            <h4 class="fw-bold text-success mb-0 fs-5">Rp <?= number_format(($biaya_spp ?? 50000) * 12, 0, ',', '.') ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card animate__animated animate__fadeInUp" style="animation-delay: 0.3s;">
            <div class="card-body p-4">
                <div class="d-flex align-items-start">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; flex-shrink: 0;">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-2">Tips Pengelolaan</h6>
                        <ul class="text-muted ps-3 mb-0" style="font-size: 12px; line-height: 1.6;">
                            <li class="mb-1">Biasanya nominal SPP hanya diubah pada saat pergantian tahun ajaran baru.</li>
                            <li>Pastikan telah menyosialisasikan perubahan ini kepada wali murid.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>