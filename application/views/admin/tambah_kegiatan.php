<?php // views/admin/tambah_kegiatan.php ?>
<div class="animate__animated animate__fadeInUp">

    <!-- Breadcrumb Header -->
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="<?= base_url('index.php/admin/kegiatan') ?>" class="btn btn-light border" style="border-radius:10px; padding:8px 14px;">
            <i class="fas fa-arrow-left text-muted"></i>
        </a>
        <div>
            <h5 class="fw-bold text-dark mb-0"><i class="fas fa-plus-circle me-2 text-primary"></i>Tambah Kegiatan Baru</h5>
            <p class="text-muted mb-0" style="font-size:13px;">Isi data kegiatan yang akan ditampilkan kepada siswa.</p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-transparent border-bottom py-3">
                    <h6 class="fw-bold mb-0"><i class="fas fa-calendar-plus me-2 text-primary"></i>Form Kegiatan</h6>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="<?= base_url('index.php/admin/tambah_kegiatan') ?>">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

                        <div class="mb-4">
                            <label class="form-label" for="nama_kegiatan">Nama Kegiatan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_kegiatan" name="nama_kegiatan" placeholder="Contoh: Study Tour Bandung 2025" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="deskripsi">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" placeholder="Jelaskan detail kegiatan ini..."></textarea>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label" for="tanggal_mulai">Tanggal Mulai</label>
                                <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="tanggal_selesai">Tanggal Selesai</label>
                                <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="biaya">Biaya Kegiatan (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 fw-semibold text-muted" style="border-radius:10px 0 0 10px;">Rp</span>
                                <input type="number" class="form-control" id="biaya" name="biaya" placeholder="0" min="0" required style="border-radius:0 10px 10px 0;">
                            </div>
                            <small class="text-muted mt-1 d-block"><i class="fas fa-info-circle me-1"></i>Masukkan nominal biaya yang harus dibayar siswa.</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="batas_bayar">Batas Waktu Pembayaran</label>
                            <input type="date" class="form-control" id="batas_bayar" name="batas_bayar">
                            <small class="text-muted mt-1 d-block">Kosongkan jika tidak ada batas waktu pembayaran.</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="status">Status Kegiatan <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="aktif" selected>Aktif (tampil ke siswa)</option>
                                <option value="nonaktif">Nonaktif (sembunyikan dari siswa)</option>
                            </select>
                        </div>

                        <div class="d-flex gap-3 pt-2">
                            <button type="submit" name="submit" class="btn btn-primary px-5">
                                <i class="fas fa-save me-2"></i>Simpan Kegiatan
                            </button>
                            <a href="<?= base_url('index.php/admin/kegiatan') ?>" class="btn btn-light border px-4">
                                <i class="fas fa-times me-2"></i>Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
