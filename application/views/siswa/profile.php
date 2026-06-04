<style>
    .profile-card {
        border-radius: 16px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }
    
    .profile-header {
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.05) 0%, rgba(124, 58, 237, 0.05) 100%);
        border-bottom: 1px dashed rgba(79, 70, 229, 0.2);
        padding: 30px;
        display: flex;
        align-items: center;
        gap: 20px;
    }
    
    .profile-avatar-container {
        position: relative;
    }
    
    .profile-avatar {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .upload-btn-wrapper {
        position: absolute;
        bottom: 0;
        right: 0;
        background: var(--primary-color);
        color: white;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        transition: all 0.3s ease;
    }
    
    .upload-btn-wrapper:hover {
        background: var(--primary-hover);
        transform: scale(1.1);
    }
    
    .upload-btn-wrapper input[type=file] {
        font-size: 100px;
        position: absolute;
        left: 0;
        top: 0;
        opacity: 0;
        cursor: pointer;
    }

    .form-group-custom .form-label {
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-muted);
        margin-bottom: 8px;
    }
    
    .form-group-custom .form-control {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
        font-size: 15px;
        transition: all 0.3s ease;
    }
    
    .form-group-custom .form-control:focus {
        background-color: white;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
    }
    
    .form-group-custom .form-control[readonly] {
        background-color: #f1f5f9;
        color: #64748b;
        cursor: not-allowed;
    }
    
    .form-group-custom .input-group-text {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-right: none;
        border-radius: 12px 0 0 12px;
        color: var(--primary-color);
    }
    
    .form-group-custom .form-control.with-icon {
        border-left: none;
    }
</style>

<div class="row animate__animated animate__fadeIn">
    <div class="col-md-10 col-lg-8 mx-auto">
        
        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success border-0 rounded-4 shadow-sm d-flex align-items-center mb-4">
                <i class="fas fa-check-circle fs-4 me-3"></i>
                <div><?= $this->session->flashdata('success') ?></div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger border-0 rounded-4 shadow-sm d-flex align-items-center mb-4">
                <i class="fas fa-exclamation-circle fs-4 me-3"></i>
                <div><?= $this->session->flashdata('error') ?></div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card profile-card">
            <form method="post" enctype="multipart/form-data">
                
                <div class="profile-header">
                    <div class="profile-avatar-container">
                        <img id="avatarPreview" src="<?= base_url('assets/foto/'.($siswa_login->foto ?? 'default.png')) ?>" alt="Foto Profil" class="profile-avatar">
                        <div class="upload-btn-wrapper" title="Ubah Foto Profil">
                            <i class="fas fa-camera"></i>
                            <input type="file" name="foto" id="fotoInput" accept="image/png, image/jpeg, image/jpg, image/gif" onchange="previewImage(this)">
                        </div>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-1"><?= htmlspecialchars($siswa_login->nama ?? 'Nama Siswa', ENT_QUOTES) ?></h4>
                        <p class="text-muted mb-0"><i class="fas fa-graduation-cap me-1"></i> Kelas <?= htmlspecialchars($siswa_login->kelas ?? '-', ENT_QUOTES) ?></p>
                    </div>
                </div>

                <div class="card-body p-4 p-md-5">
                    <h6 class="text-primary fw-bold mb-4 border-bottom pb-2">Data Akademik</h6>
                    
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <div class="form-group-custom">
                                <label class="form-label">NISN</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                    <input type="text" class="form-control with-icon" value="<?= $siswa_login->nisn ?>" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-custom">
                                <label class="form-label">NIK / Username</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-fingerprint"></i></span>
                                    <input type="text" class="form-control with-icon" value="<?= $siswa_login->nis ?>" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h6 class="text-primary fw-bold mb-4 border-bottom pb-2 mt-5">Data Personal</h6>

                    <div class="form-group-custom mb-4">
                        <label class="form-label">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input type="text" name="nama" class="form-control with-icon" value="<?= $siswa_login->nama ?>" required>
                        </div>
                    </div>

                    <div class="form-group-custom mb-4">
                        <label class="form-label">No. Telepon / WhatsApp</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-phone-alt"></i></span>
                            <input type="text" name="no_telp" class="form-control with-icon" placeholder="Misal: 081234567890" value="<?= $siswa_login->no_telp ?? '' ?>">
                        </div>
                    </div>

                    <div class="form-group-custom mb-4">
                        <label class="form-label">Alamat Lengkap</label>
                        <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat domisili lengkap"><?= $siswa_login->alamat ?? '' ?></textarea>
                    </div>

                    <h6 class="text-primary fw-bold mb-4 border-bottom pb-2 mt-5">Keamanan Akun</h6>

                    <div class="form-group-custom mb-5">
                        <label class="form-label">Ubah Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" name="password" class="form-control with-icon" placeholder="Masukkan password baru (Opsional)">
                        </div>
                        <small class="text-muted mt-2 d-block"><i class="fas fa-info-circle me-1"></i> Biarkan kosong jika tidak ingin mengubah password saat ini.</small>
                    </div>

                    <div class="d-flex flex-column flex-sm-row gap-3 mt-4">
                        <button type="submit" name="submit" value="1" class="btn btn-primary flex-grow-1 py-3 fw-bold rounded-3">
                            <i class="fas fa-save me-2"></i> Simpan Perubahan
                        </button>
                        <a href="<?= base_url('index.php/siswa') ?>" class="btn btn-light border py-3 px-4 fw-bold rounded-3 text-dark">
                            Batal
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatarPreview').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
