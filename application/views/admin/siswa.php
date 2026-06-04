<div class="card animate__animated animate__fadeInUp">
    <div class="card-header d-flex justify-content-between align-items-center bg-transparent border-bottom-0 pb-0 pt-4">
        <div>
            <h5 class="mb-0 text-primary fw-bold"><i class="fas fa-users me-2"></i>Data Siswa</h5>
            <p class="text-muted mb-0" style="font-size: 13px;">Kelola informasi dan data diri siswa.</p>
        </div>
        <a href="<?= base_url('index.php/admin/tambah_siswa') ?>" class="btn btn-primary rounded-pill px-3 shadow-sm">
            <i class="fas fa-plus me-1"></i> Tambah Siswa
        </a>
    </div>
    
    <div class="card-body">
        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeIn" role="alert">
                <i class="fas fa-check-circle me-2"></i><?= $this->session->flashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show animate__animated animate__fadeIn" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i><?= $this->session->flashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th width="15%">NISN</th>
                        <th width="15%">NIK</th>
                        <th width="35%">Nama Siswa</th>
                        <th width="20%">Kelas</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($siswa)): ?>
                        <?php foreach($siswa as $s): ?>
                            <tr>
                                <td class="fw-semibold text-dark"><?= htmlspecialchars($s->nisn, ENT_QUOTES) ?></td>
                                <td class="text-muted"><?= htmlspecialchars($s->nis, ENT_QUOTES) ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="user-avatar me-3 bg-opacity-10 text-primary border border-primary border-opacity-25" style="width: 36px; height: 36px; background: rgba(2, 132, 199, 0.1);">
                                            <?= strtoupper(substr($s->nama, 0, 1)) ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($s->nama, ENT_QUOTES) ?></div>
                                            <small class="text-muted" style="font-size: 11px;">Aktif</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-2 py-1"><i class="fas fa-school me-1"></i> <?= htmlspecialchars($s->kelas, ENT_QUOTES) ?></span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="<?= base_url('index.php/admin/edit_siswa/'.$s->nisn) ?>" class="btn btn-action btn-light text-warning border" title="Edit Data">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <a href="<?= base_url('index.php/admin/hapus_siswa/'.$s->nisn) ?>" class="btn btn-action btn-light text-danger border" title="Hapus Data" onclick="return confirm('Apakah Anda yakin ingin menghapus data siswa ini?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                    <i class="fas fa-users-slash fa-2x text-secondary"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">Data Siswa Kosong</h6>
                                <p class="mb-0" style="font-size: 13px;">Belum ada data siswa yang terdaftar di sistem.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>