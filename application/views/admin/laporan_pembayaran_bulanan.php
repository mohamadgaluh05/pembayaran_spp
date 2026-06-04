<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card animate__animated animate__fadeInUp mb-4">
            <div class="card-header bg-transparent border-bottom-0 pb-0 pt-4 px-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; font-size: 20px;">
                        <i class="fas fa-file-excel"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 text-primary fw-bold">Ekspor Laporan Pembayaran</h5>
                        <p class="text-muted mb-0" style="font-size: 13px;">Generate laporan rekapitulasi pembayaran SPP siswa ke dalam format Microsoft Excel (.xlsx).</p>
                    </div>
                </div>
                <hr class="mb-0 mt-3">
            </div>
            
            <div class="card-body p-4">
                <form method="get" class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label text-muted" style="font-size: 12px; font-weight: 600; text-transform: uppercase;"><i class="far fa-calendar-alt text-primary me-1"></i> Periode Awal</label>
                        <input type="month" name="start_month" class="form-control form-control-lg bg-light" value="<?= htmlspecialchars($start_month ?? '', ENT_QUOTES) ?>">
                        <small class="text-muted mt-1 d-block" style="font-size: 11px;">Mulai dari bulan tagihan.</small>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label text-muted" style="font-size: 12px; font-weight: 600; text-transform: uppercase;"><i class="far fa-calendar-check text-primary me-1"></i> Periode Akhir</label>
                        <input type="month" name="end_month" class="form-control form-control-lg bg-light" value="<?= htmlspecialchars($end_month ?? '', ENT_QUOTES) ?>">
                        <small class="text-muted mt-1 d-block" style="font-size: 11px;">Sampai dengan bulan tagihan.</small>
                    </div>
                    
                    <div class="col-12">
                        <label class="form-label text-muted" style="font-size: 12px; font-weight: 600; text-transform: uppercase;"><i class="fas fa-filter text-primary me-1"></i> Format Rekapitulasi</label>
                        <select name="report_type" class="form-select form-select-lg bg-light" id="reportTypeSelect">
                            <option value="perkelas" <?= ($report_type ?? 'perkelas') === 'perkelas' ? 'selected' : '' ?>>Rekapitulasi Dikelompokkan Per Kelas</option>
                            <option value="semua" <?= ($report_type ?? '') === 'semua' ? 'selected' : '' ?>>Rekapitulasi Seluruh Siswa (Gabungan)</option>
                        </select>
                    </div>
                    
                    <div class="col-12" id="kelasFilterDiv" style="<?= (($report_type ?? 'perkelas') === 'perkelas') ? '' : 'display:none;' ?>">
                        <label class="form-label text-muted" style="font-size: 12px; font-weight: 600; text-transform: uppercase;"><i class="fas fa-school text-primary me-1"></i> Pilih Kelas</label>
                        <select name="kelas" class="form-select form-select-lg bg-light">
                            <option value="">-- Semua Kelas --</option>
                            <?php foreach ($kelas_list as $k): ?>
                                <option value="<?= htmlspecialchars($k->id_kelas, ENT_QUOTES) ?>" <?= ($selected_kelas == $k->id_kelas) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($k->nama_kelas, ENT_QUOTES) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted mt-1 d-block" style="font-size: 11px;">Kosongkan untuk menampilkan semua kelas dalam satu laporan.</small>
                    </div>
                    
                    <div class="col-12 d-flex gap-3 mt-4 pt-3 border-top">
                        <a id="downloadReportBtn" href="<?= base_url('index.php/admin/laporan_pembayaran_bulanan_excel?start_month=' . urlencode($start_month ?? '') . '&end_month=' . urlencode($end_month ?? '') . '&report_type=' . urlencode($report_type ?? 'perkelas') . '&kelas=' . urlencode($selected_kelas ?? '')) ?>" class="btn btn-success btn-lg w-100 shadow-sm rounded-3">
                            <i class="fas fa-download me-2"></i> Download Laporan Excel
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="alert alert-info border-0 shadow-sm rounded-4 d-flex align-items-start p-4 animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
            <i class="fas fa-info-circle fa-2x me-3 mt-1 text-info"></i>
            <div>
                <h6 class="fw-bold mb-1">Informasi Laporan</h6>
                <p class="mb-0" style="font-size: 13px; line-height: 1.6;">Laporan Excel akan memuat data Nomor Induk Siswa (NIS/NISN), Nama Lengkap, Kelas, Total Tagihan, dan Detail Pembayaran berdasarkan periode bulan dan format yang Anda tentukan di atas.</p>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const startInput = document.querySelector('input[name="start_month"]');
        const endInput = document.querySelector('input[name="end_month"]');
        const reportTypeSelect = document.getElementById('reportTypeSelect');
        const kelasSelect = document.querySelector('select[name="kelas"]');
        const kelasFilterDiv = document.getElementById('kelasFilterDiv');
        const downloadButton = document.getElementById('downloadReportBtn');

        function updateDownloadLink() {
            const params = new URLSearchParams();
            if (startInput.value) params.set('start_month', startInput.value);
            if (endInput.value) params.set('end_month', endInput.value);
            if (reportTypeSelect.value) params.set('report_type', reportTypeSelect.value);
            if (kelasSelect && kelasSelect.value) params.set('kelas', kelasSelect.value);
            downloadButton.href = '<?= base_url('index.php/admin/laporan_pembayaran_bulanan_excel') ?>?' + params.toString();
        }

        function toggleKelasFilter() {
            if (reportTypeSelect.value === 'perkelas') {
                kelasFilterDiv.style.display = 'block';
            } else {
                kelasFilterDiv.style.display = 'none';
                kelasSelect.value = '';
            }
        }

        [startInput, endInput, reportTypeSelect, kelasSelect].forEach(el => {
            if (el) {
                el.addEventListener('change', function() {
                    if (this === reportTypeSelect) {
                        toggleKelasFilter();
                    }
                    updateDownloadLink();
                });
            }
        });

        toggleKelasFilter();
        updateDownloadLink();
    });
</script>
