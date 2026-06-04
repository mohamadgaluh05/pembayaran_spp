<div class="card animate__animated animate__fadeInUp mb-4">
    <div class="card-header bg-transparent border-bottom-0 pb-0 pt-4 px-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; font-size: 20px;">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div>
                    <h5 class="mb-0 text-primary fw-bold">Data Pembayaran SPP</h5>
                    <p class="text-muted mb-0" style="font-size: 13px;">Riwayat transaksi khusus untuk <strong><?= isset($kelas->nama_kelas) ? htmlspecialchars($kelas->nama_kelas, ENT_QUOTES) : 'Kelas' ?></strong></p>
                </div>
            </div>
            <a href="<?= base_url('index.php/admin/pembayaran') ?>" class="btn btn-light border shadow-sm rounded-pill px-4">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
        </div>
        <hr class="mb-0 mt-3">
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th width="10%" class="text-center ps-4">No</th>
                        <th width="30%">Nama Siswa</th>
                        <th width="25%">Tanggal Transaksi</th>
                        <th width="15%" class="text-center">Status</th>
                        <th width="20%" class="text-center pe-4">Bukti Upload</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($pembayaran)): ?>
                        <?php $no = 1; ?>
                        <?php foreach($pembayaran as $p): ?>
                            <tr>
                                <td class="text-center text-muted fw-semibold ps-4"><?= $no++ ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="user-avatar me-3 bg-opacity-10 text-primary border border-primary border-opacity-25" style="width: 36px; height: 36px; background: rgba(2, 132, 199, 0.1);">
                                            <?= strtoupper(substr($p->nama, 0, 1)) ?>
                                        </div>
                                        <div class="fw-bold text-dark fs-6"><?= isset($p->nama) ? htmlspecialchars($p->nama, ENT_QUOTES) : '-' ?></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">
                                        <?= isset($p->tanggal) && $p->tanggal ? date('d M Y', strtotime($p->tanggal)) : (isset($p->created_at) && $p->created_at ? date('d M Y', strtotime($p->created_at)) : '-') ?>
                                    </div>
                                    <div class="text-muted" style="font-size: 11px;">
                                        <i class="far fa-clock me-1"></i> <?= isset($p->tanggal) && $p->tanggal ? date('H:i:s', strtotime($p->tanggal)) : (isset($p->created_at) && $p->created_at ? date('H:i:s', strtotime($p->created_at)) : '') ?>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <?php 
                                        $status = strtolower($p->status ?? 'pending');
                                        $sClass = 'warning'; $sIcon = 'fa-clock';
                                        if ($status === 'lunas') { $sClass = 'success'; $sIcon = 'fa-check-circle'; }
                                        elseif ($status === 'gagal') { $sClass = 'danger'; $sIcon = 'fa-times-circle'; }
                                    ?>
                                    <span class="badge bg-<?= $sClass ?> bg-opacity-10 text-<?= $sClass === 'warning' ? 'dark' : $sClass ?> border border-<?= $sClass ?> border-opacity-25 px-3 py-2 rounded-pill">
                                        <i class="fas <?= $sIcon ?> me-1"></i> <?= ucfirst($status) ?>
                                    </span>
                                </td>
                                <td class="text-center pe-4">
                                    <?php if(isset($p->bukti) && !empty($p->bukti)): ?>
                                        <a href="<?= base_url('assets/bukti/' . $p->bukti) ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-sm">
                                            <i class="fas fa-file-image me-1"></i> Lihat File
                                        </a>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border px-3 py-2 rounded-pill"><i class="fas fa-minus me-1"></i> Tidak Ada</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                    <i class="fas fa-receipt fa-2x text-secondary"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">Belum Ada Transaksi</h6>
                                <p class="mb-0" style="font-size: 13px;">Siswa di kelas ini belum memiliki riwayat pembayaran.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
