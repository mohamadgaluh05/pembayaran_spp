<div class="card animate__animated animate__fadeInUp mb-4">
    <div class="card-header bg-transparent border-bottom-0 pb-0 pt-4 px-4">
        <div>
            <h5 class="mb-0 text-primary fw-bold"><i class="fas fa-receipt me-2"></i>Data Transaksi Pembayaran</h5>
            <p class="text-muted mb-0" style="font-size: 13px;">Kelola dan pantau seluruh transaksi SPP yang masuk ke sistem.</p>
        </div>
        <hr class="mb-0 mt-3">
    </div>
    <div class="card-body p-4 bg-light rounded-bottom-4 border-top">
        <form method="get" action="">
            <div class="row g-2">
                <div class="col-lg-3 col-md-6">
                    <label class="form-label text-muted" style="font-size: 11px; font-weight: 600; text-transform: uppercase;">Pencarian Siswa</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-search"></i></span>
                        <input type="text" name="q" class="form-control border-start-0 ps-0" placeholder="Ketik nama atau NISN..." value="<?= htmlspecialchars($filter_q ?? '', ENT_QUOTES) ?>">
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <label class="form-label text-muted" style="font-size: 11px; font-weight: 600; text-transform: uppercase;">Status Transaksi</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="Lunas" <?= isset($filter_status) && $filter_status == 'Lunas' ? 'selected' : '' ?>>✅ Lunas</option>
                        <option value="Pending" <?= isset($filter_status) && $filter_status == 'Pending' ? 'selected' : '' ?>>⏳ Pending</option>
                        <option value="Gagal" <?= isset($filter_status) && $filter_status == 'Gagal' ? 'selected' : '' ?>>❌ Gagal</option>
                    </select>
                </div>

                <div class="col-lg-3 col-md-6">
                    <label class="form-label text-muted" style="font-size: 11px; font-weight: 600; text-transform: uppercase;">Filter Kelas</label>
                    <select name="kelas" class="form-select">
                        <option value="">Semua Kelas</option>
                        <?php if (!empty($kelas_list)): ?>
                            <?php foreach ($kelas_list as $kelas): ?>
                                <option value="<?= htmlspecialchars($kelas->id_kelas, ENT_QUOTES) ?>" <?= isset($filter_kelas) && $filter_kelas == $kelas->id_kelas ? 'selected' : '' ?>><?= htmlspecialchars($kelas->nama_kelas, ENT_QUOTES) ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="col-lg-3 col-md-6">
                    <label class="form-label text-muted" style="font-size: 11px; font-weight: 600; text-transform: uppercase;">Verifikasi Pembayaran</label>
                    <select name="verifikasi" class="form-select">
                        <option value="">Semua Verifikasi</option>
                        <option value="menunggu" <?= isset($filter_verifikasi) && $filter_verifikasi == 'menunggu' ? 'selected' : '' ?>>Menunggu Verifikasi</option>
                        <option value="terverifikasi" <?= isset($filter_verifikasi) && $filter_verifikasi == 'terverifikasi' ? 'selected' : '' ?>>Terverifikasi</option>
                    </select>
                </div>

                <div class="col-lg-3 col-md-6">
                    <label class="form-label text-muted" style="font-size: 11px; font-weight: 600; text-transform: uppercase;">Bulan Tagihan</label>
                    <input type="month" name="month_year" class="form-control" value="<?= htmlspecialchars($filter_month_year ?? '', ENT_QUOTES) ?>">
                </div>

                <div class="col-lg-3 col-md-6">
                    <label class="form-label text-muted" style="font-size: 11px; font-weight: 600; text-transform: uppercase;">Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control" value="<?= htmlspecialchars($filter_start_date ?? '', ENT_QUOTES) ?>">
                </div>

                <div class="col-lg-3 col-md-6">
                    <label class="form-label text-muted" style="font-size: 11px; font-weight: 600; text-transform: uppercase;">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control" value="<?= htmlspecialchars($filter_end_date ?? '', ENT_QUOTES) ?>">
                </div>
                
                <div class="col-lg-3 col-md-6 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 shadow-sm"><i class="fas fa-filter me-2"></i> Terapkan Filter</button>
                </div>
            </div>
            <?php if(!empty($filter_q) || !empty($filter_status) || !empty($filter_verifikasi) || !empty($filter_month_year) || !empty($filter_kelas) || !empty($filter_start_date) || !empty($filter_end_date)): ?>
                <div class="mt-3 text-end">
                    <a href="<?= base_url('index.php/admin/pembayaran') ?>" class="text-danger text-decoration-none" style="font-size: 13px;"><i class="fas fa-times-circle me-1"></i> Reset Filter</a>
                </div>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="text-nowrap">
                    <tr>
                        <th class="ps-4">Tanggal Transaksi</th>
                        <th>Informasi Siswa</th>
                        <th>Periode Tagihan</th>
                        <th>Metode</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Nominal</th>
                        <th class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($pembayaran)): ?>
                        <?php foreach($pembayaran as $d): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold text-dark"><?= $d->tgl_bayar ? date('d M Y', strtotime($d->tgl_bayar)) : '-' ?></div>
                                    <div class="text-muted" style="font-size: 11px;"><i class="far fa-clock me-1"></i> <?= $d->tgl_bayar ? date('H:i:s', strtotime($d->tgl_bayar)) : '' ?></div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="user-avatar me-3 bg-opacity-10 text-primary border border-primary border-opacity-25" style="width: 36px; height: 36px; background: rgba(2, 132, 199, 0.1);">
                                            <?= strtoupper(substr($d->nama, 0, 1)) ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark" style="font-size: 14px;"><?= htmlspecialchars($d->nama ?? '-', ENT_QUOTES) ?></div>
                                            <div class="text-muted" style="font-size: 11px;">NISN: <?= htmlspecialchars($d->nisn ?? '-', ENT_QUOTES) ?> &bull; <?= htmlspecialchars($d->kelas ?? '-', ENT_QUOTES) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1"><i class="far fa-calendar-alt me-1 text-primary"></i> <?= htmlspecialchars(($d->bulan_dibayar ?? '-') . ' ' . ($d->tahun_dibayar ?? ''), ENT_QUOTES) ?></span>
                                </td>
                                <td>
                                    <?php
                                        $channel = strtoupper($d->metode_pembayaran ?? '-');
                                        $icon = 'fa-wallet';
                                        if ($channel == 'TRANSFER') { $channel = 'Transfer'; $icon = 'fa-exchange-alt'; } 
                                        elseif ($channel == 'VA') { $channel = 'VA'; $icon = 'fa-university'; }
                                        elseif ($channel == 'QRIS') { $icon = 'fa-qrcode'; }
                                    ?>
                                    <div class="d-flex align-items-center text-secondary" style="font-size: 13px;">
                                        <i class="fas <?= $icon ?> me-2"></i> <?= htmlspecialchars($channel, ENT_QUOTES) ?>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <?php
                                        $status_label = $d->status ?? 'Pending';
                                        $status_class = 'warning';
                                        $status_icon = 'fa-clock';

                                        if (strtolower($status_label) === 'lunas') {
                                            $status_class = 'success';
                                            $status_icon = 'fa-check-circle';
                                            $status_label = 'Lunas';
                                        } elseif (strtolower($status_label) === 'gagal') {
                                            $status_class = 'danger';
                                            $status_icon = 'fa-times-circle';
                                            $status_label = 'Gagal';
                                        } else {
                                            $status_label = 'Pending';
                                        }
                                    ?>
                                    <span class="badge bg-<?= $status_class ?> bg-opacity-10 text-<?= $status_class === 'warning' ? 'dark' : $status_class ?> border border-<?= $status_class ?> border-opacity-25 px-3 py-2 rounded-pill">
                                        <i class="fas <?= $status_icon ?> me-1"></i> <?= htmlspecialchars(ucfirst($status_label), ENT_QUOTES) ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="fw-bold text-dark fs-6">Rp <?= number_format($d->jumlah_bayar ?? 0, 0, ',', '.') ?></div>
                                </td>
                                <td class="text-center pe-4">
                                    <?php if (strtolower($status_label) === 'pending'): ?>
                                        <a href="<?= base_url('index.php/admin/verifikasi/'.$d->id_pembayaran) ?>" class="btn btn-sm btn-success shadow-sm" onclick="return confirm('Verifikasi pembayaran ini menjadi Lunas?')">
                                            <i class="fas fa-check me-1"></i> Verifikasi
                                        </a>
                                    <?php elseif (strtolower($status_label) === 'gagal'): ?>
                                        <a href="<?= base_url('index.php/admin/hapus_pembayaran/'.$d->id_pembayaran) ?>" class="btn btn-sm btn-danger shadow-sm" onclick="return confirm('Hapus pembayaran gagal ini?')">
                                            <i class="fas fa-trash me-1"></i> Hapus
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted" style="font-size: 13px;"><i class="fas fa-check-double text-success me-1"></i> Selesai</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                    <i class="fas fa-search text-secondary fa-2x"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">Pencarian Tidak Ditemukan</h6>
                                <p class="mb-0" style="font-size: 13px;">Tidak ada data transaksi yang cocok dengan filter yang Anda berikan.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if($this->session->flashdata('success')): ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: '<?= $this->session->flashdata('success') ?>',
    confirmButtonColor: '#0284c7',
    customClass: {
        popup: 'rounded-4'
    }
});
</script>
<?php endif; ?>