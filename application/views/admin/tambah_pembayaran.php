<div class="card animate__animated animate__fadeInUp">
    <div class="card-header d-flex justify-content-between align-items-center bg-transparent border-bottom-0 pb-0 pt-4">
        <div>
            <h5 class="mb-0 text-primary fw-bold"><i class="fas fa-plus-circle me-2"></i>Tambah Pembayaran SPP</h5>
            <p class="text-muted mb-0" style="font-size:13px;">Input pembayaran SPP cash dari siswa secara manual.</p>
        </div>
        <a href="<?= base_url('index.php/admin/pengaturan_biaya_spp') ?>" class="btn btn-outline-primary rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card-body p-4">

        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i><?= $this->session->flashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= base_url('index.php/admin/tambah_pembayaran') ?>">

            <div class="row g-4">

                <!-- Pilih Siswa -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Siswa <span class="text-danger">*</span></label>
                    <select name="nisn" class="form-select" required onchange="loadInfoSiswa(this.value)">
                        <option value="">-- Pilih Siswa --</option>
                        <?php foreach($siswa_list as $s): ?>
                            <option value="<?= htmlspecialchars($s->nisn, ENT_QUOTES) ?>"
                                data-nama="<?= htmlspecialchars($s->nama, ENT_QUOTES) ?>"
                                data-kelas="<?= htmlspecialchars($s->nama_kelas ?? '-', ENT_QUOTES) ?>">
                                <?= htmlspecialchars($s->nama, ENT_QUOTES) ?> (<?= htmlspecialchars($s->nisn, ENT_QUOTES) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <!-- Info siswa terpilih -->
                    <div id="info-siswa" class="mt-2 d-none">
                        <div class="d-flex align-items-center gap-2 p-2 rounded-3" style="background:#f0f9ff; border:1px solid #bae6fd;">
                            <div style="width:36px;height:36px;background:#0284c7;color:white;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;flex-shrink:0;" id="avatar-inisial">?</div>
                            <div>
                                <div class="fw-bold" id="info-nama" style="font-size:14px;color:#0c4a6e;"></div>
                                <small class="text-muted" id="info-kelas"></small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6"></div>

                <!-- Bulan -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Bulan Tagihan <span class="text-danger">*</span></label>
                    <select name="bulan_dibayar" class="form-select" required>
                        <option value="">-- Pilih Bulan --</option>
                        <?php
                        $bulan_list = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                        $bulan_sekarang = $bulan_list[(int)date('n') - 1];
                        foreach($bulan_list as $b): ?>
                            <option value="<?= $b ?>" <?= $b == $bulan_sekarang ? 'selected' : '' ?>><?= $b ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Tahun -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tahun <span class="text-danger">*</span></label>
                    <select name="tahun_dibayar" class="form-select" required>
                        <?php for($y = date('Y'); $y >= date('Y')-3; $y--): ?>
                            <option value="<?= $y ?>" <?= $y == date('Y') ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>

                <!-- Tanggal Bayar -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tanggal Bayar <span class="text-danger">*</span></label>
                    <input type="date" name="tgl_bayar" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </div>

                <!-- Jumlah -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Jumlah Pembayaran <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-white fw-bold text-muted">Rp</span>
                        <input type="number" name="jumlah_bayar" class="form-control" value="<?= $biaya_spp ?>" min="1" required>
                    </div>
                    <small class="text-muted">Default: Rp <?= number_format($biaya_spp, 0, ',', '.') ?></small>
                </div>

                <!-- Metode -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Metode Pembayaran <span class="text-danger">*</span></label>
                    <select name="metode_pembayaran" class="form-select" required>
                        <option value="Cash">💵 Cash / Tunai</option>
                        <option value="Transfer">🏦 Transfer Bank</option>
                        <option value="QRIS">📱 QRIS</option>
                    </select>
                </div>

                <!-- Catatan -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Catatan <span class="text-muted fw-normal">(opsional)</span></label>
                    <input type="text" name="catatan" class="form-control" placeholder="Misal: Diterima langsung dari orang tua">
                </div>

            </div>

            <!-- Info -->
            <div class="d-flex gap-2 align-items-start mt-4 p-3 rounded-3" style="background:#eff6ff; border:1px solid #bfdbfe;">
                <i class="fas fa-info-circle text-primary mt-1"></i>
                <div style="font-size:13px; color:#1e40af;">
                    Pembayaran yang diinput admin akan otomatis berstatus <strong>Lunas</strong> karena dianggap sudah diterima secara langsung di sekolah.
                </div>
            </div>

            <!-- Submit -->
            <div class="d-flex gap-2 justify-content-end mt-4 pt-3 border-top">
                <a href="<?= base_url('index.php/admin/pengaturan_biaya_spp') ?>" class="btn btn-light px-4">
                    <i class="fas fa-times me-1"></i> Batal
                </a>
                <button type="submit" name="submit" class="btn btn-primary px-5 shadow-sm">
                    <i class="fas fa-save me-2"></i> Simpan Pembayaran
                </button>
            </div>

        </form>
    </div>
</div>

<script>
function loadInfoSiswa(nisn) {
    const sel   = document.querySelector('select[name="nisn"]');
    const opt   = sel.options[sel.selectedIndex];
    const info  = document.getElementById('info-siswa');
    const nama  = opt.getAttribute('data-nama') || '';
    const kelas = opt.getAttribute('data-kelas') || '';

    if (nisn && nama) {
        document.getElementById('info-nama').textContent      = nama;
        document.getElementById('info-kelas').textContent     = 'Kelas: ' + kelas;
        document.getElementById('avatar-inisial').textContent = nama.charAt(0).toUpperCase();
        info.classList.remove('d-none');
    } else {
        info.classList.add('d-none');
    }
}
</script>
