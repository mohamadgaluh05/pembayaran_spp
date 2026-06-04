<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card animate__animated animate__fadeInUp">
            <div class="card-header bg-transparent border-bottom-0 pb-0 pt-4 px-4">
                <div class="d-flex align-items-center mb-3">
                    <a href="<?= base_url('index.php/admin/kelas') ?>" class="btn btn-sm btn-light border text-muted me-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <div>
                        <h5 class="mb-0 text-primary fw-bold"><i class="fas fa-edit me-2"></i>Perbarui Data Kelas</h5>
                        <p class="text-muted mb-0" style="font-size: 13px;">Ubah informasi data kelas yang sudah ada.</p>
                    </div>
                </div>
                <hr class="mb-0">
            </div>
            
            <div class="card-body p-4">
                <?php if(isset($kelas) && $kelas): ?>
                <form method="post" action="">
                    <div class="mb-4">
                        <label class="form-label"><i class="fas fa-tag text-primary me-1"></i> Nama Kelas</label>
                        <input type="text" class="form-control" name="nama_kelas" value="<?= isset($kelas->nama_kelas) ? htmlspecialchars($kelas->nama_kelas, ENT_QUOTES) : '' ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label"><i class="fas fa-layer-group text-primary me-1"></i> Tingkat Pendidikan</label>
                        <select class="form-select" name="tingkat" required>
                            <option value="" disabled>-- Pilih Tingkat Pendidikan --</option>
                            <option value="10" <?= isset($kelas->tingkat) && $kelas->tingkat == 10 ? 'selected' : '' ?>>Kelas X (Sepuluh)</option>
                            <option value="11" <?= isset($kelas->tingkat) && $kelas->tingkat == 11 ? 'selected' : '' ?>>Kelas XI (Sebelas)</option>
                            <option value="12" <?= isset($kelas->tingkat) && $kelas->tingkat == 12 ? 'selected' : '' ?>>Kelas XII (Dua Belas)</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="<?= base_url('index.php/admin/kelas') ?>" class="btn btn-light border px-4">Batal</a>
                        <button type="submit" name="submit" class="btn btn-primary px-4 shadow-sm">
                            <i class="fas fa-save me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
                <?php else: ?>
                <div class="alert alert-danger d-flex align-items-center mb-4">
                    <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Data Tidak Ditemukan!</h6>
                        <span style="font-size: 13px;">Data kelas yang Anda cari tidak ada di dalam database.</span>
                    </div>
                </div>
                <div class="text-center">
                    <a href="<?= base_url('index.php/admin/kelas') ?>" class="btn btn-primary rounded-pill px-4">
                        Kembali ke Data Kelas
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
