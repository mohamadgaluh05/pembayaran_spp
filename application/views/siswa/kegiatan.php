<?php // views/siswa/kegiatan.php ?>
<style>
/* ── Page Styles ── */
.kg-hero{background:linear-gradient(135deg,#4f46e5 0%,#7c3aed 100%);border-radius:24px;padding:32px;color:#fff;margin-bottom:28px;position:relative;overflow:hidden;}
.kg-hero::before{content:'';position:absolute;top:-40px;right:-40px;width:180px;height:180px;background:rgba(255,255,255,.07);border-radius:50%;}
.kg-hero::after{content:'';position:absolute;bottom:-60px;left:20%;width:140px;height:140px;background:rgba(255,255,255,.05);border-radius:50%;}
.kg-stat{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);border-radius:14px;padding:16px 20px;backdrop-filter:blur(8px);}
.kg-stat-num{font-size:26px;font-weight:800;line-height:1;}
.kg-stat-lbl{font-size:11px;opacity:.75;text-transform:uppercase;letter-spacing:.8px;margin-top:3px;}

/* Cards */
.keg-card{border-radius:20px;border:none;background:#fff;box-shadow:0 4px 20px rgba(0,0,0,.06);transition:transform .25s,box-shadow .25s;overflow:hidden;}
.keg-card:hover{transform:translateY(-5px);box-shadow:0 16px 40px rgba(0,0,0,.12);}
.keg-bar{height:4px;width:100%;}
.keg-icon{width:52px;height:52px;border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;}
.keg-price{font-size:22px;font-weight:800;letter-spacing:-0.5px;}
.keg-badge{display:inline-flex;align-items:center;gap:5px;padding:5px 12px;border-radius:20px;font-size:11px;font-weight:700;}

/* Status colors */
.s-lunas .keg-bar{background:linear-gradient(90deg,#10b981,#059669);}
.s-lunas .keg-icon{background:rgba(16,185,129,.12);color:#10b981;}
.s-lunas .keg-price{color:#10b981;}
.s-lunas .keg-badge{background:#d1fae5;color:#059669;}

.s-pending .keg-bar{background:linear-gradient(90deg,#f59e0b,#d97706);}
.s-pending .keg-icon{background:rgba(245,158,11,.12);color:#f59e0b;}
.s-pending .keg-price{color:#f59e0b;}
.s-pending .keg-badge{background:#fef3c7;color:#b45309;}

.s-closed .keg-bar{background:linear-gradient(90deg,#ef4444,#dc2626);}
.s-closed .keg-icon{background:rgba(239,68,68,.1);color:#ef4444;}
.s-closed .keg-price{color:#94a3b8;}
.s-closed .keg-badge{background:#fee2e2;color:#dc2626;}

.s-open .keg-bar{background:linear-gradient(90deg,#4f46e5,#7c3aed);}
.s-open .keg-icon{background:rgba(79,70,229,.1);color:#4f46e5;}
.s-open .keg-price{color:#4f46e5;}
.s-open .keg-badge{background:#ede9fe;color:#6d28d9;}

/* Info rows */
.info-row{display:flex;align-items:center;gap:8px;font-size:12.5px;color:#64748b;}
.info-row i{width:14px;font-size:12px;}

/* Action buttons */
.btn-bayar{background:linear-gradient(135deg,#4f46e5,#7c3aed);color:#fff;border:none;border-radius:12px;padding:12px;font-size:13.5px;font-weight:700;width:100%;display:flex;align-items:center;justify-content:center;gap:8px;transition:all .2s;box-shadow:0 4px 14px rgba(79,70,229,.35);}
.btn-bayar:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(79,70,229,.45);color:#fff;}
.btn-cetak{background:linear-gradient(135deg,#10b981,#059669);color:#fff;border:none;border-radius:12px;padding:11px;font-size:13px;font-weight:700;width:100%;display:flex;align-items:center;justify-content:center;gap:8px;transition:all .2s;box-shadow:0 4px 12px rgba(16,185,129,.3);text-decoration:none;}
.btn-cetak:hover{transform:translateY(-2px);box-shadow:0 8px 18px rgba(16,185,129,.4);color:#fff;}
.status-box{border-radius:12px;padding:13px 16px;display:flex;align-items:center;gap:12px;margin-bottom:10px;}

/* Modal */
.modal-content{border:none;border-radius:24px;overflow:hidden;}
.modal-custom-header{background:linear-gradient(135deg,#4f46e5,#7c3aed);color:#fff;padding:24px 28px;}
.metode-card{border:2px solid #e2e8f0;border-radius:14px;padding:14px 16px;cursor:pointer;transition:all .2s;display:flex;align-items:center;gap:12px;}
.metode-card:hover,.metode-card.active{border-color:#4f46e5;background:#f5f3ff;}
.metode-card input{accent-color:#4f46e5;}
.upload-zone{border:2px dashed #c4b5fd;border-radius:14px;padding:24px;text-align:center;background:#f5f3ff;cursor:pointer;transition:all .2s;}
.upload-zone:hover{border-color:#7c3aed;background:#ede9fe;}
.upload-zone.has-file{border-color:#10b981;background:#f0fdf4;}
.bank-info{background:linear-gradient(135deg,#f0fdf4,#dcfce7);border:1px solid #86efac;border-radius:14px;padding:16px;}

/* Empty state */
.empty-state{text-align:center;padding:60px 20px;}
.empty-icon{width:100px;height:100px;background:linear-gradient(135deg,rgba(79,70,229,.08),rgba(124,58,237,.08));border-radius:28px;display:inline-flex;align-items:center;justify-content:center;margin-bottom:20px;font-size:38px;color:#7c3aed;}
</style>

<div class="animate__animated animate__fadeInUp">

<!-- Page Header -->
<div class="mb-4">
  <h5 class="fw-bold text-dark mb-1"><i class="fas fa-flag-checkered me-2 text-primary"></i>Kegiatan Sekolah</h5>
  <p class="text-muted mb-0" style="font-size:13px;">Daftar kegiatan sekolah yang memerlukan pembayaran dari kamu.</p>
</div>

<!-- Flash Messages -->
<?php if($this->session->flashdata('success')): ?>
  <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 mb-4" role="alert" style="background:#d1fae5;color:#065f46;">
    <i class="fas fa-check-circle me-2"></i><?= $this->session->flashdata('success') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>
<?php if($this->session->flashdata('error')): ?>
  <div class="alert alert-danger alert-dismissible fade show border-0 rounded-3 mb-4" role="alert" style="background:#fee2e2;color:#991b1b;">
    <i class="fas fa-exclamation-circle me-2"></i><?= $this->session->flashdata('error') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>

<?php if(!empty($kegiatan)): ?>
<div class="row g-4">
  <?php foreach($kegiatan as $k):
    $status_bayar = null;
    foreach($riwayat_bayar as $rb){ if($rb->id_kegiatan==$k->id_kegiatan){$status_bayar=$rb;break;} }
    $sudah_lunas = ($status_bayar && $status_bayar->status=='Lunas');
    $menunggu    = ($status_bayar && $status_bayar->status=='Pending');
    $expired     = $k->batas_bayar && strtotime($k->batas_bayar)<strtotime(date('Y-m-d'));
    $cls = $sudah_lunas?'s-lunas':($menunggu?'s-pending':($expired?'s-closed':'s-open'));
    $icon= $sudah_lunas?'check-circle':($menunggu?'clock':($expired?'lock':'calendar-star'));
  ?>
  <div class="col-md-6 col-xl-4">
    <div class="keg-card h-100 <?= $cls ?>">
      <div class="keg-bar"></div>
      <div class="p-4">

        <!-- Top row -->
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div class="keg-icon"><i class="fas fa-<?= $icon ?>"></i></div>
          <span class="keg-badge">
            <?php if($sudah_lunas): ?><i class="fas fa-check-double"></i> Sudah Bayar
            <?php elseif($menunggu): ?><i class="fas fa-clock"></i> Menunggu Verif
            <?php elseif($expired): ?><i class="fas fa-lock"></i> Tutup
            <?php else: ?><i class="fas fa-circle" style="font-size:7px;"></i> Buka
            <?php endif; ?>
          </span>
        </div>

        <!-- Name -->
        <h5 class="fw-bold mb-1" style="font-size:16px;line-height:1.3;color:#1e293b;"><?= htmlspecialchars($k->nama_kegiatan,ENT_QUOTES) ?></h5>
        <?php if(!empty($k->deskripsi)): ?>
          <p class="text-muted mb-3" style="font-size:12.5px;line-height:1.6;"><?= htmlspecialchars(mb_strimwidth($k->deskripsi,0,80,'…'),ENT_QUOTES) ?></p>
        <?php else: ?><div class="mb-3"></div><?php endif; ?>

        <!-- Info rows -->
        <div class="d-flex flex-column gap-2 mb-4">
          <?php if($k->tanggal_mulai): ?>
          <div class="info-row"><i class="fas fa-calendar-day"></i>
            <?= date('d M Y',strtotime($k->tanggal_mulai)) ?>
            <?= $k->tanggal_selesai ? ' — '.date('d M Y',strtotime($k->tanggal_selesai)) : '' ?>
          </div>
          <?php endif; ?>
          <?php if($k->batas_bayar): ?>
          <div class="info-row"><i class="fas fa-hourglass-half" style="color:<?= $expired?'#ef4444':'#f59e0b' ?>;"></i>
            <span style="color:<?= $expired?'#ef4444':'#64748b' ?>;font-weight:<?= $expired?'600':'400' ?>;">
              Batas: <?= date('d M Y',strtotime($k->batas_bayar)) ?><?= $expired?' (Tutup)':'' ?>
            </span>
          </div>
          <?php endif; ?>
        </div>

        <!-- Price -->
        <div class="d-flex align-items-center gap-2 mb-4 p-3 rounded-3" style="background:#f8fafc;">
          <i class="fas fa-tag" style="color:#94a3b8;font-size:12px;"></i>
          <span style="font-size:11px;color:#94a3b8;text-transform:uppercase;letter-spacing:.8px;font-weight:600;">Total Biaya</span>
          <span class="ms-auto keg-price">Rp <?= number_format($k->biaya,0,',','.') ?></span>
        </div>

        <!-- Actions -->
        <?php if($sudah_lunas): ?>
          <div class="status-box mb-3" style="background:#d1fae5;border:1px solid #86efac;">
            <i class="fas fa-check-double" style="color:#059669;font-size:18px;"></i>
            <div>
              <div style="font-size:13px;font-weight:700;color:#065f46;">Pembayaran Lunas</div>
              <div style="font-size:11px;color:#6ee7b7;">Diverifikasi <?= date('d M Y',strtotime($status_bayar->tgl_bayar)) ?></div>
            </div>
          </div>
          <a href="<?= base_url('index.php/siswa/cetak_bukti_kegiatan/'.$status_bayar->id_pembayaran_kegiatan) ?>" target="_blank" class="btn-cetak">
            <i class="fas fa-print"></i> Cetak Bukti Pembayaran
          </a>

        <?php elseif($menunggu): ?>
          <div class="status-box" style="background:#fef3c7;border:1px solid #fcd34d;">
            <i class="fas fa-clock" style="color:#d97706;font-size:18px;"></i>
            <div>
              <div style="font-size:13px;font-weight:700;color:#92400e;">Menunggu Verifikasi Admin</div>
              <div style="font-size:11px;color:#d97706;">Dikirim <?= date('d M Y',strtotime($status_bayar->tgl_bayar)) ?></div>
            </div>
          </div>

        <?php elseif($expired): ?>
          <button class="btn-bayar" disabled style="background:#e2e8f0;color:#94a3b8;box-shadow:none;cursor:not-allowed;">
            <i class="fas fa-lock"></i> Batas Waktu Habis
          </button>

        <?php else: ?>
          <button class="btn-bayar"
            data-bs-toggle="modal" data-bs-target="#modalBayarKegiatan"
            data-id="<?= $k->id_kegiatan ?>"
            data-nama="<?= htmlspecialchars($k->nama_kegiatan,ENT_QUOTES) ?>"
            data-biaya="<?= $k->biaya ?>"
            data-biaya-fmt="<?= number_format($k->biaya,0,',','.') ?>">
            <i class="fas fa-credit-card"></i> Bayar Sekarang
          </button>
        <?php endif; ?>

      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<?php else: ?>
<div class="empty-state">
  <div class="empty-icon"><i class="fas fa-calendar-times"></i></div>
  <h4 class="fw-bold mb-2" style="color:#1e293b;">Belum Ada Kegiatan</h4>
  <p class="text-muted" style="font-size:14px;max-width:320px;margin:0 auto;">Saat ini belum ada kegiatan yang tersedia. Cek kembali nanti ya!</p>
</div>
<?php endif; ?>
</div>

<!-- ── Modal Bayar ── -->
<div class="modal fade" id="modalBayarKegiatan" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-custom-header">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <h5 class="fw-bold mb-1" style="font-size:18px;">Bayar Kegiatan</h5>
            <p class="mb-0" style="font-size:13px;opacity:.8;" id="modalKegiatanNama">-</p>
          </div>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <!-- Amount badge -->
        <div class="mt-3 d-inline-flex align-items-center gap-2 px-4 py-2 rounded-3" style="background:rgba(255,255,255,.15);backdrop-filter:blur(6px);">
          <i class="fas fa-tag" style="font-size:13px;opacity:.8;"></i>
          <span style="font-size:13px;opacity:.8;">Total Bayar</span>
          <span class="fw-bold ms-1" style="font-size:20px;" id="modalKegiatanBiaya">Rp 0</span>
        </div>
      </div>

      <div class="modal-body p-4">
        <form id="formBayarKegiatan" method="POST" action="<?= base_url('index.php/siswa/bayar_kegiatan') ?>" enctype="multipart/form-data">
          <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
          <input type="hidden" name="id_kegiatan" id="inputIdKegiatan" value="">

          <!-- Metode -->
          <div class="mb-4">
            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:#94a3b8;margin-bottom:12px;">Metode Pembayaran</div>
            <div class="d-flex flex-column gap-2" id="metodeList">
              <?php if(!empty($pembayaran_settings) && !empty($pembayaran_settings->nomor_rekening)): ?>
              <label class="metode-card" id="labelTransfer">
                <input type="radio" name="metode_pembayaran" value="Transfer Bank" id="metodeTransfer" required onchange="onMetodeChange('Transfer Bank')">
                <div class="d-flex align-items-center gap-3">
                  <div style="width:38px;height:38px;background:linear-gradient(135deg,#0ea5e9,#0284c7);border-radius:10px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:15px;flex-shrink:0;">
                    <i class="fas fa-university"></i>
                  </div>
                  <div>
                    <div style="font-size:13.5px;font-weight:700;color:#1e293b;">Transfer Bank</div>
                    <div style="font-size:11.5px;color:#64748b;"><?= htmlspecialchars($pembayaran_settings->bank_name??'',ENT_QUOTES) ?> — <?= htmlspecialchars($pembayaran_settings->nomor_rekening,ENT_QUOTES) ?></div>
                  </div>
                </div>
              </label>
              <?php endif; ?>
              <label class="metode-card" id="labelTunai">
                <input type="radio" name="metode_pembayaran" value="Tunai" id="metodeTunai" required onchange="onMetodeChange('Tunai')">
                <div class="d-flex align-items-center gap-3">
                  <div style="width:38px;height:38px;background:linear-gradient(135deg,#10b981,#059669);border-radius:10px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:15px;flex-shrink:0;">
                    <i class="fas fa-money-bill-wave"></i>
                  </div>
                  <div>
                    <div style="font-size:13.5px;font-weight:700;color:#1e293b;">Tunai / Cash</div>
                    <div style="font-size:11.5px;color:#64748b;">Serahkan langsung ke sekolah</div>
                  </div>
                </div>
              </label>
            </div>
          </div>

          <!-- Bank info -->
          <?php if(!empty($pembayaran_settings) && !empty($pembayaran_settings->nomor_rekening)): ?>
          <div id="bankInfo" class="bank-info mb-4" style="display:none;">
            <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:#059669;margin-bottom:8px;"><i class="fas fa-university me-1"></i><?= htmlspecialchars($pembayaran_settings->bank_name??'Bank',ENT_QUOTES) ?></div>
            <div style="font-size:22px;font-weight:800;color:#1e293b;letter-spacing:1px;"><?= htmlspecialchars($pembayaran_settings->nomor_rekening,ENT_QUOTES) ?></div>
            <div style="font-size:12px;color:#64748b;margin-top:2px;">a.n <?= htmlspecialchars($pembayaran_settings->atas_nama??'',ENT_QUOTES) ?></div>
          </div>
          <?php endif; ?>

          <!-- Upload bukti -->
          <div id="wrapperBukti" style="display:none;" class="mb-4">
            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:#94a3b8;margin-bottom:12px;">Upload Bukti Pembayaran <span style="color:#ef4444;">*</span></div>
            <label class="upload-zone w-100" id="uploadZone" for="buktiKegiatan">
              <i class="fas fa-cloud-upload-alt" style="font-size:28px;color:#7c3aed;margin-bottom:8px;display:block;"></i>
              <div style="font-size:13.5px;font-weight:600;color:#4f46e5;" id="uploadText">Klik untuk upload foto bukti</div>
              <div style="font-size:11.5px;color:#94a3b8;margin-top:4px;">JPG, PNG &bull; Maks 2MB</div>
            </label>
            <input type="file" class="d-none" name="bukti" id="buktiKegiatan" accept="image/*">
          </div>

          <div class="d-flex flex-column gap-2">
            <button type="submit" class="btn-bayar" id="btnSubmit" style="padding:14px;">
              <i class="fas fa-paper-plane"></i> Kirim Pembayaran
            </button>
            <button type="button" class="btn btn-light border" data-bs-dismiss="modal" style="border-radius:12px;font-weight:600;padding:12px;">Batal</button>
          </div>
        </form>
      </div>

    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded',function(){
  var modal = document.getElementById('modalBayarKegiatan');
  modal.addEventListener('show.bs.modal',function(e){
    var btn = e.relatedTarget;
    document.getElementById('modalKegiatanNama').textContent = btn.getAttribute('data-nama');
    document.getElementById('modalKegiatanBiaya').textContent = 'Rp '+btn.getAttribute('data-biaya-fmt');
    document.getElementById('inputIdKegiatan').value = btn.getAttribute('data-id');
    // Reset
    document.querySelectorAll('.metode-card').forEach(function(c){c.classList.remove('active');});
    document.querySelectorAll('input[name="metode_pembayaran"]').forEach(function(r){r.checked=false;});
    document.getElementById('wrapperBukti').style.display='none';
    var bi=document.getElementById('bankInfo'); if(bi) bi.style.display='none';
    document.getElementById('uploadText').textContent='Klik untuk upload foto bukti';
    document.getElementById('uploadZone').classList.remove('has-file');
  });

  // file input change
  var fi = document.getElementById('buktiKegiatan');
  if(fi) fi.addEventListener('change',function(){
    if(this.files && this.files[0]){
      document.getElementById('uploadText').textContent='✓ '+this.files[0].name;
      document.getElementById('uploadZone').classList.add('has-file');
    }
  });
});

function onMetodeChange(val){
  document.querySelectorAll('.metode-card').forEach(function(c){c.classList.remove('active');});
  var lbl = val==='Transfer Bank' ? document.getElementById('labelTransfer') : document.getElementById('labelTunai');
  if(lbl) lbl.classList.add('active');
  var show = (val==='Transfer Bank'||val==='Tunai');
  document.getElementById('wrapperBukti').style.display = show?'block':'none';
  var bi=document.getElementById('bankInfo');
  if(bi) bi.style.display = (val==='Transfer Bank')?'block':'none';
  document.getElementById('buktiKegiatan').required = show;
}
</script>
