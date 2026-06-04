<style>
    .payment-header {
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.05) 0%, rgba(124, 58, 237, 0.05) 100%);
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        border: 1px dashed rgba(79, 70, 229, 0.2);
    }
    
    .checkout-form .form-label {
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 8px;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .checkout-form .form-select,
    .checkout-form .form-control {
        height: 54px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background-color: #f8fafc;
        font-size: 15px;
        font-weight: 500;
        box-shadow: none;
    }

    .checkout-form .form-select:focus,
    .checkout-form .form-control:focus {
        border-color: var(--primary-color);
        background-color: #fff;
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
    }
    
    .checkout-form .form-control[readonly] {
        background-color: #f1f5f9;
        color: var(--text-dark);
        opacity: 1;
    }

    .summary-box {
        background: rgba(79, 70, 229, 0.05);
        border: 1px solid rgba(79, 70, 229, 0.1);
        border-radius: 12px;
        padding: 20px;
        margin-top: 20px;
        display: none;
        animation: fadeIn 0.3s ease;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .btn-pay {
        height: 54px;
        border-radius: 12px;
        font-size: 16px;
        letter-spacing: 0.5px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .btn-pay:not(:disabled):hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
    }
    
    .history-table-container {
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #f1f5f9;
    }
    
    .history-table th {
        background-color: #f8fafc;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 1px;
        color: var(--text-muted);
        padding: 16px 20px;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .history-table td {
        padding: 16px 20px;
        vertical-align: middle;
        font-size: 14px;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .history-table tr:last-child td {
        border-bottom: none;
    }
    
    .history-table tbody tr:hover {
        background-color: #f8fafc;
    }
</style>

<div class="row animate__animated animate__fadeIn">
    <div class="col-md-12 col-lg-5 mb-4">
        <h4 class="fw-bold mb-4 d-flex align-items-center">
            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                <i class="fas fa-credit-card"></i>
            </div>
            Form Pembayaran
        </h4>

        <!-- NOTIF -->
        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success border-0 rounded-3 shadow-sm d-flex align-items-center mb-4">
                <i class="fas fa-check-circle fs-4 me-3"></i>
                <div><?= $this->session->flashdata('success') ?></div>
            </div>
        <?php endif; ?>

        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger border-0 rounded-3 shadow-sm d-flex align-items-center mb-4">
                <i class="fas fa-exclamation-circle fs-4 me-3"></i>
                <div><?= $this->session->flashdata('error') ?></div>
            </div>
        <?php endif; ?>

        <!-- FORM PEMBAYARAN -->
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4 p-xl-5">
                
                <div class="payment-header">
                    <h6 class="mb-1 text-primary fw-bold"><i class="fas fa-info-circle me-1"></i> Informasi Tagihan</h6>
                    <p class="text-muted mb-0" style="font-size: 13px;">Silakan pilih bulan yang ingin dibayarkan. Anda hanya dapat memilih bulan yang belum lunas.</p>
                </div>

                <form id="paymentForm" class="checkout-form">
                    <div class="mb-4">
                        <label class="form-label">Bulan Pembayaran</label>
                        <select name="bulan" class="form-select" id="bulan" required>
                            <option value="">-- Pilih Bulan --</option>
                            <?php
                            $bulan_list = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                            foreach ($bulan_list as $bulan) {
                                $disabled = in_array($bulan, $paid_months) ? 'disabled' : '';
                                $text = in_array($bulan, $paid_months) ? $bulan . ' (Lunas)' : $bulan;
                                echo "<option value='$bulan' $disabled>$text</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Nominal Tagihan</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted fw-bold" style="border-radius: 12px 0 0 12px; border: 1px solid #e2e8f0;">Rp</span>
                            <input type="text" class="form-control border-start-0 ps-0 fw-bold text-dark fs-5" id="jumlah" readonly value="<?= number_format($biaya_spp, 0, ',', '.') ?>">
                        </div>
                        <input type="hidden" name="jumlah" value="<?= $biaya_spp ?>">
                        <input type="hidden" name="metode_pembayaran" value="QRIS">
                    </div>

                    <div id="paymentSummary" class="summary-box">
                        <h6 class="fw-bold text-dark mb-2">Ringkasan Checkout</h6>
                        <p id="summaryText" class="text-muted mb-0" style="font-size: 14px;"></p>
                    </div>

                    <button type="button" id="bayarBtn" class="btn btn-success btn-pay w-100 fw-bold mt-4" disabled>
                        <i class="fas fa-lock me-2"></i> Bayar Sekarang
                    </button>

                </form>
            </div>
        </div>
    </div>

    <div class="col-md-12 col-lg-7">
        <h4 class="fw-bold mb-4 d-flex align-items-center">
            <div class="bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-3 border" style="width: 40px; height: 40px;">
                <i class="fas fa-history"></i>
            </div>
            Riwayat Transaksi
        </h4>

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-0">
                <div class="table-responsive history-table-container m-3 mb-4 mt-4">
                    <table class="table history-table mb-0">
                        <thead>
                            <tr>
                                <th>Periode</th>
                                <th>Nominal</th>
                                <th>Metode</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if(!empty($pembayaran)): ?>
                            <?php foreach($pembayaran as $p): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($p->bulan_dibayar, ENT_QUOTES) ?></div>
                                        <div class="text-muted" style="font-size: 12px;"><?= htmlspecialchars($p->tahun_dibayar, ENT_QUOTES) ?></div>
                                    </td>
                                    <td class="fw-semibold text-dark">
                                        Rp <?= number_format($p->jumlah_bayar, 0, ',', '.') ?>
                                    </td>
                                    <td>
                                        <?php if(strtolower($p->metode_pembayaran) == 'qris'): ?>
                                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-2 py-1"><i class="fas fa-qrcode me-1"></i> QRIS</span>
                                        <?php elseif(strtolower($p->metode_pembayaran) == 'transfer'): ?>
                                            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-2 py-1"><i class="fas fa-exchange-alt me-1"></i> Transfer</span>
                                        <?php else: ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1"><i class="fas fa-university me-1"></i> <?= htmlspecialchars(ucfirst($p->metode_pembayaran ?? 'VA'), ENT_QUOTES) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php 
                                            $statusClass = strtolower($p->status) == 'lunas' ? 'success' : 'warning';
                                            $statusIcon = strtolower($p->status) == 'lunas' ? 'check-circle' : 'clock';
                                        ?>
                                        <span class="badge bg-<?= $statusClass ?> rounded-pill px-3 py-2">
                                            <i class="fas fa-<?= $statusIcon ?> me-1"></i> <?= htmlspecialchars($p->status, ENT_QUOTES) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                        <i class="fas fa-receipt fa-2x text-secondary"></i>
                                    </div>
                                    <h6 class="fw-bold text-dark mb-1">Belum Ada Transaksi</h6>
                                    <p class="mb-0" style="font-size: 14px;">Riwayat pembayaran SPP Anda akan muncul di sini.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?php echo $this->config->item('midtrans_client_key'); ?>"></script>
<script>
const bulanSelect = document.getElementById('bulan');
const bayarBtn = document.getElementById('bayarBtn');
const paymentSummary = document.getElementById('paymentSummary');
const summaryText = document.getElementById('summaryText');

function handleBulanChange() {
    const bulan = bulanSelect.value;
    const selectedOption = bulanSelect.options[bulanSelect.selectedIndex];
    
    if (bulan && !selectedOption.disabled) {
        summaryText.innerHTML = `Anda akan melakukan pembayaran SPP untuk periode <strong class="text-primary">${bulan} 2024</strong> dengan nominal <strong class="text-primary">Rp <?= number_format($biaya_spp, 0, ',', '.') ?></strong>.`;
        paymentSummary.style.display = 'block';
        bayarBtn.disabled = false;
    } else {
        paymentSummary.style.display = 'none';
        bayarBtn.disabled = true;
    }
}

bulanSelect.addEventListener('change', handleBulanChange);

bayarBtn.addEventListener('click', function() {
    const bulan = bulanSelect.value;
    const jumlah = document.querySelector('input[name="jumlah"]').value;
    const metode = document.querySelector('input[name="metode_pembayaran"]').value;
    
    if (!bulan) {
        alert('Pilih bulan terlebih dahulu');
        return;
    }
    
    const originalBtnContent = bayarBtn.innerHTML;
    bayarBtn.innerHTML = '<i class="fas fa-circle-notch fa-spin me-2"></i> Memproses...';
    bayarBtn.disabled = true;
    
    const formData = new FormData();
    formData.append('bulan', bulan);
    formData.append('jumlah', jumlah);
    formData.append('metode_pembayaran', metode);
    
    fetch('<?php echo base_url('index.php/siswa/bayar'); ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            const currentOrderId = data.order_id;
            const currentPaymentType = 'qris';

            snap.pay(data.snap_token, {
                onSuccess: function(result) {
                    const confirmData = new FormData();
                    confirmData.append('order_id', result.order_id);
                    confirmData.append('transaction_status', result.transaction_status || 'settlement');
                    confirmData.append('payment_type', result.payment_type || currentPaymentType);

                    fetch('<?php echo site_url('siswa/confirm_gateway'); ?>', {
                        method: 'POST',
                        body: confirmData
                    })
                    .then(res => res.text().then(text => {
                        try { return JSON.parse(text || '{}'); }
                        catch (err) { throw new Error('Invalid JSON response: ' + text); }
                    }))
                    .then(confirmResult => {
                        if (confirmResult.status === 'success') {
                            alert('Pembayaran berhasil dan status sudah diperbarui.');
                        } else {
                            alert('Pembayaran berhasil, tetapi status tidak dapat diperbarui: ' + (confirmResult.message || 'Tidak diketahui'));
                        }
                        window.location.href = '<?php echo site_url('siswa/bayar'); ?>';
                    })
                    .catch(error => {
                        alert('Pembayaran berhasil, namun gagal memperbarui status. Mohon refresh halaman.\n' + error.message);
                        window.location.href = '<?php echo site_url('siswa/bayar'); ?>';
                    });
                },
                onPending: function(result) {
                    const confirmData = new FormData();
                    confirmData.append('order_id', result.order_id);
                    confirmData.append('transaction_status', result.transaction_status || 'pending');
                    confirmData.append('payment_type', result.payment_type || currentPaymentType);

                    fetch('<?php echo site_url('siswa/confirm_gateway'); ?>', {
                        method: 'POST',
                        body: confirmData
                    }).finally(() => {
                        alert('Pembayaran pending. Silakan selesaikan pembayaran.');
                        window.location.href = '<?php echo base_url('index.php/siswa/bayar'); ?>';
                    });
                },
                onError: function(result) {
                    const confirmData = new FormData();
                    confirmData.append('order_id', currentOrderId);
                    confirmData.append('transaction_status', 'failure');
                    confirmData.append('payment_type', currentPaymentType);

                    fetch('<?php echo site_url('siswa/confirm_gateway'); ?>', {
                        method: 'POST',
                        body: confirmData
                    }).finally(() => {
                        alert('Pembayaran gagal! Status transaksi diubah menjadi Gagal.');
                        window.location.href = '<?php echo base_url('index.php/siswa/bayar'); ?>';
                    });
                },
                onClose: function() {
                    alert('Pembayaran dibatalkan.');
                    window.location.href = '<?php echo base_url('index.php/siswa/bayar'); ?>';
                }
            });
        } else {
            alert('Error: ' + data.message);
            bayarBtn.innerHTML = originalBtnContent;
            bayarBtn.disabled = false;
        }
    })
    .catch(error => {
        alert('Terjadi kesalahan saat memproses pembayaran');
        bayarBtn.innerHTML = originalBtnContent;
        bayarBtn.disabled = false;
    });
});

handleBulanChange();
</script>