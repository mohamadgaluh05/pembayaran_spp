<?php // views/admin/edit_ujian.php ?>
<div class="animate__animated animate__fadeInUp">

    <!-- Back & Header -->
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="<?= base_url('index.php/admin/informasi_ujian') ?>" class="btn btn-light border btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
        <div>
            <h4 class="fw-bold mb-0" style="color: var(--text-dark);">
                <i class="fas fa-edit me-2 text-warning"></i>Edit Informasi Ujian
            </h4>
            <p class="text-muted mb-0" style="font-size:13px;">Perbarui detail informasi ujian. Perubahan langsung tampil ke siswa.</p>
        </div>
    </div>

    <!-- Flash -->
    <?php if($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i><?= $this->session->flashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= base_url('index.php/admin/edit_ujian/' . $ujian->id_ujian) ?>">
        <div class="row g-4">
            <!-- Left Column -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header bg-transparent border-bottom py-3">
                        <span class="fw-bold"><i class="fas fa-info-circle me-2 text-primary"></i>Informasi Ujian</span>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Judul Ujian <span class="text-danger">*</span></label>
                            <input type="text" name="judul" id="judul" class="form-control"
                                   placeholder="Contoh: UTS Matematika Kelas X" required
                                   value="<?= htmlspecialchars($ujian->judul, ENT_QUOTES) ?>">
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Mata Pelajaran</label>
                                <input type="text" name="mata_pelajaran" id="mata_pelajaran" class="form-control"
                                       placeholder="Contoh: Matematika"
                                       value="<?= htmlspecialchars($ujian->mata_pelajaran ?? '', ENT_QUOTES) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jenis Ujian</label>
                                <select name="jenis_ujian" id="jenis_ujian" class="form-select">
                                    <option value="">-- Pilih Jenis --</option>
                                    <?php foreach (['Ulangan Harian','UTS','UAS','Sumatif','Remedial','Lainnya'] as $j): ?>
                                        <option value="<?= $j ?>" <?= ($ujian->jenis_ujian == $j) ? 'selected' : '' ?>><?= $j ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3 mt-3">
                            <label class="form-label">Lokasi / Ruangan</label>
                            <input type="text" name="lokasi" id="lokasi" class="form-control"
                                   placeholder="Contoh: Ruang Kelas 10A"
                                   value="<?= htmlspecialchars($ujian->lokasi ?? '', ENT_QUOTES) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi / Keterangan</label>
                            <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3"
                                      placeholder="Deskripsi singkat tentang ujian ini..."><?= htmlspecialchars($ujian->deskripsi ?? '', ENT_QUOTES) ?></textarea>
                        </div>
                        <div class="mb-0">
                            <label class="form-label">Materi yang Diujikan</label>
                            <textarea name="materi" id="materi" class="form-control" rows="4"
                                      placeholder="Tulis materi yang akan diujikan..."><?= htmlspecialchars($ujian->materi ?? '', ENT_QUOTES) ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-lg-4">
                <!-- Jadwal -->
                <div class="card mb-4">
                    <div class="card-header bg-transparent border-bottom py-3">
                        <span class="fw-bold"><i class="fas fa-calendar-alt me-2 text-primary"></i>Jadwal Ujian</span>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control"
                                   value="<?= $ujian->tanggal_mulai ?? '' ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control"
                                   value="<?= $ujian->tanggal_selesai ?? '' ?>">
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label">Jam Mulai</label>
                                <input type="time" name="jam_mulai" id="jam_mulai" class="form-control"
                                       value="<?= $ujian->jam_mulai ?? '' ?>">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Jam Selesai</label>
                                <input type="time" name="jam_selesai" id="jam_selesai" class="form-control"
                                       value="<?= $ujian->jam_selesai ?? '' ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kelas Target -->
                <?php
                    $is_semua = ($ujian->kelas_target === 'Semua Kelas' || empty($ujian->kelas_target));
                    $selected_kelas = $is_semua ? [] : array_map('trim', explode(',', $ujian->kelas_target));
                ?>
                <div class="card mb-4">
                    <div class="card-header bg-transparent border-bottom py-3">
                        <span class="fw-bold"><i class="fas fa-users me-2 text-primary"></i>Kelas Target</span>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="kelas_semua" id="kelas_semua_ya" value="1"
                                       <?= $is_semua ? 'checked' : '' ?> onchange="toggleKelasSelect(true)">
                                <label class="form-check-label fw-semibold" for="kelas_semua_ya">
                                    <i class="fas fa-globe-asia me-1 text-primary"></i> Semua Kelas
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="kelas_semua" id="kelas_semua_tidak" value="0"
                                       <?= !$is_semua ? 'checked' : '' ?> onchange="toggleKelasSelect(false)">
                                <label class="form-check-label fw-semibold" for="kelas_semua_tidak">
                                    <i class="fas fa-filter me-1 text-warning"></i> Pilih Kelas Tertentu
                                </label>
                            </div>
                        </div>
                        <div id="kelas_select_wrapper" style="display:<?= $is_semua ? 'none' : 'block' ?>;">
                            <label class="form-label">Pilih Kelas (bisa lebih dari satu)</label>
                            <div style="max-height: 180px; overflow-y: auto; border: 1px solid #e2e8f0; border-radius: 10px; padding: 10px;">
                                <?php if (!empty($kelas_list)): ?>
                                    <?php foreach ($kelas_list as $k): ?>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                   name="kelas_target[]"
                                                   id="kelas_<?= $k->id_kelas ?>"
                                                   value="<?= htmlspecialchars($k->nama_kelas, ENT_QUOTES) ?>"
                                                   <?= in_array($k->nama_kelas, $selected_kelas) ? 'checked' : '' ?>
                                                   <?= $is_semua ? 'disabled' : '' ?>>
                                            <label class="form-check-label" for="kelas_<?= $k->id_kelas ?>">
                                                <?= htmlspecialchars($k->nama_kelas, ENT_QUOTES) ?>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="text-muted mb-0" style="font-size:13px;">Belum ada kelas terdaftar.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <input type="hidden" name="kelas_target" id="kelas_target_all"
                               value="Semua Kelas" <?= !$is_semua ? 'disabled' : '' ?>>
                    </div>
                </div>

                <!-- Status -->
                <div class="card mb-4">
                    <div class="card-header bg-transparent border-bottom py-3">
                        <span class="fw-bold"><i class="fas fa-toggle-on me-2 text-primary"></i>Status</span>
                    </div>
                    <div class="card-body">
                        <select name="status" id="status" class="form-select">
                            <option value="aktif" <?= $ujian->status == 'aktif' ? 'selected' : '' ?>>Aktif (Tampil ke Siswa)</option>
                            <option value="nonaktif" <?= $ujian->status == 'nonaktif' ? 'selected' : '' ?>>Nonaktif (Tersembunyi)</option>
                        </select>
                        <small class="text-muted mt-2 d-block">Status <strong>Aktif</strong> berarti informasi ujian langsung tampil di halaman siswa.</small>
                    </div>
                </div>

                <!-- Submit -->
                <button type="submit" name="submit" class="btn btn-warning w-100" style="color:#fff;">
                    <i class="fas fa-save me-2"></i> Simpan Perubahan
                </button>
            </div>
        </div>
    </form>
</div>

<script>
function toggleKelasSelect(isAll) {
    const wrapper = document.getElementById('kelas_select_wrapper');
    const allInput = document.getElementById('kelas_target_all');
    const checkboxes = document.querySelectorAll('input[name="kelas_target[]"]');
    if (isAll) {
        wrapper.style.display = 'none';
        allInput.disabled = false;
        checkboxes.forEach(cb => cb.disabled = true);
    } else {
        wrapper.style.display = 'block';
        allInput.disabled = true;
        checkboxes.forEach(cb => cb.disabled = false);
    }
}
</script>
