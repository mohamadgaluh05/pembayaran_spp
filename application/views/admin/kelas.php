<div class="card animate__animated animate__fadeInUp">
    <div class="card-header d-flex justify-content-between align-items-center bg-transparent border-bottom-0 pb-0 pt-4">
        <div>
            <h5 class="mb-0 text-primary fw-bold"><i class="fas fa-school me-2"></i>Data Kelas</h5>
            <p class="text-muted mb-0" style="font-size: 13px;">Kelola informasi daftar kelas dan tingkat pendidikan.</p>
        </div>
        <a href="<?= base_url('index.php/admin/tambah_kelas') ?>" class="btn btn-primary rounded-pill px-3 shadow-sm">
            <i class="fas fa-plus me-1"></i> Tambah Kelas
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
                        <th width="10%" class="text-center">No</th>
                        <th width="40%">Nama Kelas</th>
                        <th width="30%">Tingkat Pendidikan</th>
                        <th width="20%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if(!empty($kelas)): 
                        $no = 1;
                        foreach($kelas as $k): 
                    ?>
                    <tr>
                        <td class="text-center text-muted fw-semibold"><?= $no++ ?></td>
                        <td>
                            <div class="fw-bold text-dark fs-6"><?= isset($k->nama_kelas) ? htmlspecialchars($k->nama_kelas, ENT_QUOTES) : '-' ?></div>
                        </td>
                        <td>
                            <?php 
                                $tingkat = '';
                                if(isset($k->tingkat)) {
                                    if($k->tingkat == 10) $tingkat = "Kelas X";
                                    elseif($k->tingkat == 11) $tingkat = "Kelas XI";
                                    elseif($k->tingkat == 12) $tingkat = "Kelas XII";
                                    else $tingkat = "Tingkat " . $k->tingkat;
                                } else {
                                    $tingkat = '-';
                                }
                            ?>
                            <span class="badge bg-secondary bg-opacity-10 text-dark border px-3 py-2"><i class="fas fa-layer-group me-1 text-muted"></i> <?= $tingkat ?></span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="<?= base_url('index.php/admin/edit_kelas/' . (isset($k->id_kelas) ? $k->id_kelas : '#')) ?>" 
                                   class="btn btn-action btn-light text-warning border" title="Edit Data">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <a href="<?= base_url('index.php/admin/hapus_kelas/' . (isset($k->id_kelas) ? $k->id_kelas : '#')) ?>" 
                                   class="btn btn-action btn-light text-danger border" title="Hapus Data" 
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus data kelas ini?')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                        endforeach;
                    else:
                    ?>
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                <i class="fas fa-school-slash fa-2x text-secondary"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">Data Kelas Kosong</h6>
                            <p class="mb-0" style="font-size: 13px;">Belum ada data kelas yang terdaftar di sistem.</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
