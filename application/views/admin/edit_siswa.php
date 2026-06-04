<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card animate__animated animate__fadeInUp">
            <div class="card-header bg-transparent border-bottom-0 pb-0 pt-4 px-4">
                <div class="d-flex align-items-center mb-3">
                    <a href="<?= base_url('index.php/admin/siswa') ?>" class="btn btn-sm btn-light border text-muted me-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <div>
                        <h5 class="mb-0 text-primary fw-bold"><i class="fas fa-user-edit me-2"></i>Perbarui Data Siswa</h5>
                        <p class="text-muted mb-0" style="font-size: 13px;">Ubah informasi siswa yang sudah terdaftar di sistem.</p>
                    </div>
                </div>
                <hr class="mb-0">
            </div>
            
            <div class="card-body p-4">
                <form method="post" action="">
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label"><i class="fas fa-id-card text-primary me-1"></i> NISN</label>
                            <input type="text" value="<?= htmlspecialchars($siswa->nisn, ENT_QUOTES) ?>" class="form-control bg-light" readonly>
                            <small class="text-muted" style="font-size: 11px;">Nomor Induk Siswa Nasional (Tidak dapat diubah)</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><i class="fas fa-fingerprint text-primary me-1"></i> NIK / NIS</label>
                            <input type="text" name="nis" value="<?= htmlspecialchars($siswa->nis, ENT_QUOTES) ?>" class="form-control" required>
                            <small class="text-muted" style="font-size: 11px;">Digunakan untuk username login siswa</small>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label"><i class="fas fa-user text-primary me-1"></i> Nama Lengkap</label>
                        <input type="text" name="nama" value="<?= htmlspecialchars($siswa->nama, ENT_QUOTES) ?>" class="form-control" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label"><i class="fas fa-school text-primary me-1"></i> Penempatan Kelas</label>
                        <select name="id_kelas" class="form-select" required>
                            <option value="" disabled>-- Pilih Kelas --</option>
                            <?php foreach($kelas_list as $k): ?>
                                <option value="<?= $k->id_kelas ?>" <?= ($siswa->id_kelas == $k->id_kelas) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($k->nama_kelas, ENT_QUOTES) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-4 bg-light p-3 rounded-3 border">
                        <label class="form-label"><i class="fas fa-lock text-primary me-1"></i> Ganti Password</label>
                        <input type="password" name="password" placeholder="Masukkan password baru" class="form-control bg-white mb-2">
                        <div class="d-flex align-items-start text-muted" style="font-size: 12px;">
                            <i class="fas fa-info-circle text-warning mt-1 me-2"></i>
                            <span>Kosongkan kolom ini jika Anda <strong>tidak ingin</strong> mengubah password siswa saat ini.</span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="<?= base_url('index.php/admin/siswa') ?>" class="btn btn-light border px-4">Batal</a>
                        <button name="submit" type="submit" class="btn btn-primary px-4 shadow-sm">
                            <i class="fas fa-save me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>