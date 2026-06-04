<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pembayaran Kegiatan — <?= htmlspecialchars($pembayaran->nama_kegiatan, ENT_QUOTES) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #3730a3;
            --success: #10b981;
            --success-light: #d1fae5;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-400: #94a3b8;
            --gray-600: #475569;
            --gray-700: #334155;
            --gray-900: #0f172a;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--gray-100);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 30px 16px;
            color: var(--gray-900);
        }

        /* ── Toolbar (tidak tercetak) ── */
        .toolbar {
            width: 100%;
            max-width: 720px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 10px;
        }

        .toolbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 18px;
            background: white;
            border: 1px solid var(--gray-200);
            border-radius: 10px;
            color: var(--gray-700);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
            cursor: pointer;
        }
        .btn-back:hover { background: var(--gray-50); transform: translateY(-1px); }

        .btn-print {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 22px;
            background: linear-gradient(135deg, var(--primary), #7c3aed);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 15px rgba(79,70,229,0.3);
        }
        .btn-print:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(79,70,229,0.4); }

        /* ── Billing Card ── */
        .billing-card {
            width: 100%;
            max-width: 720px;
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 60px -15px rgba(0,0,0,0.12);
            overflow: hidden;
        }

        /* Header Gradient */
        .bill-header {
            background: linear-gradient(135deg, var(--primary) 0%, #7c3aed 60%, #6d28d9 100%);
            padding: 36px 40px 80px;
            position: relative;
            color: white;
            overflow: hidden;
        }

        .bill-header::before {
            content: '';
            position: absolute;
            top: -60px; right: -60px;
            width: 220px; height: 220px;
            background: rgba(255,255,255,0.07);
            border-radius: 50%;
        }
        .bill-header::after {
            content: '';
            position: absolute;
            bottom: -40px; left: 30%;
            width: 160px; height: 160px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }

        .bill-header-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 28px;
        }

        .school-brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .school-icon {
            width: 52px; height: 52px;
            background: rgba(255,255,255,0.2);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            backdrop-filter: blur(6px);
        }

        .school-name {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        .school-subtitle {
            font-size: 12px;
            opacity: 0.8;
            margin-top: 2px;
        }

        .verified-badge {
            display: flex;
            align-items: center;
            gap: 6px;
            background: rgba(16,185,129,0.25);
            border: 1px solid rgba(16,185,129,0.5);
            color: #a7f3d0;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            backdrop-filter: blur(6px);
        }

        .bill-header h2 {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin-bottom: 6px;
        }
        .bill-header p {
            font-size: 13px;
            opacity: 0.8;
        }

        /* Nomor bukti chip */
        .nomor-bukti {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.25);
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-top: 10px;
            backdrop-filter: blur(6px);
        }

        /* Wave separator */
        .wave-sep {
            background: linear-gradient(135deg, var(--primary), #7c3aed);
            height: 50px;
            margin-top: -50px;
            position: relative;
        }

        /* Floating amount card */
        .amount-float {
            margin: -46px 40px 0;
            background: white;
            border-radius: 20px;
            padding: 24px 30px;
            box-shadow: 0 10px 40px -10px rgba(0,0,0,0.15);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            z-index: 2;
            border: 1px solid var(--gray-100);
        }

        .amount-label {
            font-size: 12px;
            color: var(--gray-400);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 4px;
            font-weight: 600;
        }

        .amount-value {
            font-size: 32px;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -1px;
        }

        .status-pill {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--success-light);
            color: var(--success);
            padding: 10px 20px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 700;
        }
        .status-pill .dot {
            width: 8px; height: 8px;
            background: var(--success);
            border-radius: 50%;
            animation: pulse-dot 2s infinite;
        }

        @keyframes pulse-dot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.8); }
        }

        /* Detail body */
        .bill-body {
            padding: 32px 40px;
        }

        .section-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--gray-400);
            margin-bottom: 16px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            border: 1px solid var(--gray-100);
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 24px;
        }

        .detail-item {
            padding: 18px 20px;
            border-bottom: 1px solid var(--gray-100);
        }
        .detail-item:nth-child(odd) { border-right: 1px solid var(--gray-100); }
        .detail-item:nth-last-child(-n+2) { border-bottom: none; }

        /* handle odd number of items */
        .detail-item.full-width {
            grid-column: 1 / -1;
            border-right: none;
        }

        .detail-item-label {
            font-size: 11px;
            color: var(--gray-400);
            text-transform: uppercase;
            letter-spacing: 0.8px;
            font-weight: 600;
            margin-bottom: 5px;
        }
        .detail-item-value {
            font-size: 14px;
            font-weight: 600;
            color: var(--gray-700);
        }
        .detail-item-value.highlight {
            color: var(--primary);
            font-weight: 700;
        }

        /* Kegiatan info box */
        .kegiatan-box {
            background: linear-gradient(135deg, rgba(79,70,229,0.05), rgba(124,58,237,0.05));
            border: 1px solid rgba(79,70,229,0.12);
            border-radius: 16px;
            padding: 22px;
            margin-bottom: 24px;
            display: flex;
            gap: 16px;
            align-items: flex-start;
        }

        .kegiatan-icon {
            width: 48px; height: 48px;
            background: linear-gradient(135deg, var(--primary), #7c3aed);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
            flex-shrink: 0;
        }

        .kegiatan-name {
            font-size: 17px;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 4px;
        }
        .kegiatan-desc {
            font-size: 13px;
            color: var(--gray-600);
            line-height: 1.6;
        }

        /* Divider */
        .dashed-divider {
            border: none;
            border-top: 2px dashed var(--gray-200);
            margin: 24px 0;
        }

        /* Watermark stamp */
        .stamp-area {
            display: flex;
            justify-content: center;
            padding: 20px 0 10px;
        }

        .stamp {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .stamp-ring {
            width: 90px; height: 90px;
            border: 3px solid var(--success);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        .stamp-ring::before {
            content: '';
            position: absolute;
            inset: 4px;
            border: 1.5px dashed var(--success);
            border-radius: 50%;
            opacity: 0.5;
        }

        .stamp-inner {
            display: flex;
            flex-direction: column;
            align-items: center;
            color: var(--success);
        }
        .stamp-inner i { font-size: 22px; }
        .stamp-inner span { font-size: 9px; font-weight: 800; letter-spacing: 0.5px; margin-top: 2px; }

        .stamp-text {
            font-size: 11px;
            color: var(--gray-400);
            font-weight: 500;
        }

        /* Footer */
        .bill-footer {
            background: var(--gray-50);
            border-top: 1px solid var(--gray-100);
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .footer-info {
            font-size: 12px;
            color: var(--gray-400);
            line-height: 1.6;
        }

        .footer-qr-placeholder {
            width: 60px; height: 60px;
            background: white;
            border: 1px solid var(--gray-200);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: var(--gray-400);
            flex-shrink: 0;
        }

        /* ── PRINT STYLES ── */
        @media print {
            body {
                background: white !important;
                padding: 0 !important;
                display: block;
            }

            .toolbar { display: none !important; }

            .billing-card {
                max-width: 100%;
                border-radius: 0;
                box-shadow: none;
            }

            .bill-header { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .amount-float { box-shadow: none; border: 1px solid #e2e8f0; }
            .kegiatan-box { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .status-pill { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .stamp-ring { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .verified-badge { -webkit-print-color-adjust: exact; print-color-adjust: exact; }

            .amount-value { color: var(--primary) !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .btn-print { display: none !important; }
        }
    </style>
</head>
<body>

    <!-- Toolbar (tidak ikut cetak) -->
    <div class="toolbar">
        <div class="toolbar-left">
            <a href="<?= base_url('index.php/siswa/kegiatan') ?>" class="btn-back">
                <i class="fas fa-arrow-left"></i> Kembali ke Kegiatan
            </a>
        </div>
        <button class="btn-print" onclick="window.print()">
            <i class="fas fa-print"></i> Cetak / Simpan PDF
        </button>
    </div>

    <!-- Billing Card -->
    <div class="billing-card">

        <!-- Header -->
        <div class="bill-header">
            <div class="bill-header-top">
                <div class="school-brand">
                    <div class="school-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div>
                        <div class="school-name">Sistem SPP Sekolah</div>
                        <div class="school-subtitle">Portal Pembayaran Resmi</div>
                    </div>
                </div>
                <div class="verified-badge">
                    <i class="fas fa-shield-check"></i> Terverifikasi
                </div>
            </div>

            <h2>Bukti Pembayaran</h2>
            <p>Kegiatan Sekolah &mdash; Pembayaran telah dikonfirmasi</p>
            <div class="nomor-bukti">
                <i class="fas fa-hashtag" style="opacity:0.7"></i>
                <?= htmlspecialchars($nomor_bukti, ENT_QUOTES) ?>
            </div>
        </div>

        <!-- Floating Amount -->
        <div class="amount-float">
            <div>
                <div class="amount-label">Total Dibayar</div>
                <div class="amount-value">Rp <?= number_format($pembayaran->jumlah_bayar, 0, ',', '.') ?></div>
            </div>
            <div class="status-pill">
                <div class="dot"></div>
                <i class="fas fa-check-circle"></i> LUNAS
            </div>
        </div>

        <!-- Body -->
        <div class="bill-body">

            <!-- Info Kegiatan -->
            <div class="section-title">Detail Kegiatan</div>
            <div class="kegiatan-box">
                <div class="kegiatan-icon">
                    <i class="fas fa-calendar-star"></i>
                </div>
                <div>
                    <div class="kegiatan-name"><?= htmlspecialchars($pembayaran->nama_kegiatan, ENT_QUOTES) ?></div>
                    <?php if (!empty($pembayaran->deskripsi_kegiatan)): ?>
                        <div class="kegiatan-desc"><?= htmlspecialchars($pembayaran->deskripsi_kegiatan, ENT_QUOTES) ?></div>
                    <?php endif; ?>
                    <?php if ($pembayaran->tanggal_mulai || $pembayaran->tanggal_selesai): ?>
                        <div style="margin-top:8px; font-size:12px; color:#64748b;">
                            <i class="fas fa-calendar-day me-1"></i>
                            <?php if ($pembayaran->tanggal_mulai): ?>
                                <?= date('d M Y', strtotime($pembayaran->tanggal_mulai)) ?>
                            <?php endif; ?>
                            <?php if ($pembayaran->tanggal_selesai): ?>
                                &mdash; <?= date('d M Y', strtotime($pembayaran->tanggal_selesai)) ?>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Info Siswa & Transaksi -->
            <div class="section-title">Data Pembayaran</div>
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="detail-item-label">Nama Siswa</div>
                    <div class="detail-item-value"><?= htmlspecialchars($pembayaran->nama_siswa ?? '-', ENT_QUOTES) ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-item-label">Kelas</div>
                    <div class="detail-item-value"><?= htmlspecialchars($pembayaran->nama_kelas ?? '-', ENT_QUOTES) ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-item-label">NISN</div>
                    <div class="detail-item-value"><?= htmlspecialchars($pembayaran->nisn_siswa ?? '-', ENT_QUOTES) ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-item-label">NIS</div>
                    <div class="detail-item-value"><?= htmlspecialchars($pembayaran->nis ?? '-', ENT_QUOTES) ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-item-label">Tanggal Pembayaran</div>
                    <div class="detail-item-value"><?= $pembayaran->tgl_bayar ? date('d M Y, H:i', strtotime($pembayaran->tgl_bayar)) : '-' ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-item-label">Metode Pembayaran</div>
                    <div class="detail-item-value"><?= htmlspecialchars($pembayaran->metode_pembayaran ?? '-', ENT_QUOTES) ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-item-label">ID Transaksi</div>
                    <div class="detail-item-value highlight" style="font-size:12px; word-break:break-all;">
                        #<?= htmlspecialchars($pembayaran->id_pembayaran_kegiatan, ENT_QUOTES) ?>
                    </div>
                </div>
                <div class="detail-item">
                    <div class="detail-item-label">Status</div>
                    <div class="detail-item-value">
                        <span style="display:inline-flex; align-items:center; gap:5px; background:#d1fae5; color:#059669; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:700;">
                            <i class="fas fa-check-circle"></i> LUNAS
                        </span>
                    </div>
                </div>
                <?php if (!empty($pembayaran->bukti)): ?>
                <div class="detail-item full-width">
                    <div class="detail-item-label">Bukti Pembayaran</div>
                    <div class="detail-item-value">
                        <a href="<?= base_url('assets/bukti/'.$pembayaran->bukti) ?>" target="_blank"
                           style="color: var(--primary); text-decoration:none; font-size:13px; display:inline-flex; align-items:center; gap:6px;">
                            <i class="fas fa-image"></i>
                            Lihat Foto Bukti
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <hr class="dashed-divider">

            <!-- Stamp -->
            <div class="stamp-area">
                <div class="stamp">
                    <div class="stamp-ring">
                        <div class="stamp-inner">
                            <i class="fas fa-check"></i>
                            <span>VERIFIED</span>
                        </div>
                    </div>
                    <div class="stamp-text">Diverifikasi oleh Admin Sekolah</div>
                </div>
            </div>

            <hr class="dashed-divider">

            <!-- Note -->
            <div style="background:#fefce8; border:1px solid #fde68a; border-radius:12px; padding:16px 20px; display:flex; gap:12px; align-items:flex-start;">
                <i class="fas fa-triangle-exclamation" style="color:#d97706; margin-top:2px; flex-shrink:0;"></i>
                <div style="font-size:12.5px; color:#92400e; line-height:1.6;">
                    <strong>Informasi Penting:</strong> Dokumen ini merupakan bukti pembayaran yang sah. Harap simpan dengan baik.
                    Jika terdapat pertanyaan, hubungi administrasi sekolah dengan mencantumkan nomor bukti di atas.
                </div>
            </div>

        </div>

        <!-- Footer -->
        <div class="bill-footer">
            <div class="footer-info">
                <div style="font-weight:600; color:#334155; margin-bottom:4px;">Sistem Pembayaran SPP Sekolah</div>
                <div>Dicetak pada: <?= date('d M Y, H:i:s') ?> WIB</div>
                <div>Nomor Bukti: <?= htmlspecialchars($nomor_bukti, ENT_QUOTES) ?></div>
            </div>
            <div class="footer-qr-placeholder">
                <i class="fas fa-qrcode"></i>
            </div>
        </div>

    </div><!-- /.billing-card -->

    <script>
        // Auto-trigger print jika ada ?print=1 di URL
        const params = new URLSearchParams(window.location.search);
        if (params.get('print') === '1') {
            window.addEventListener('load', function() {
                setTimeout(function() { window.print(); }, 600);
            });
        }
    </script>
</body>
</html>
