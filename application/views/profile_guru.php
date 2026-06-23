<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya – SPK Bullying</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@2.44.0/tabler-icons.min.css">

    <style>
    *,
    *::before,
    *::after {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background: #f4f7fa;
        min-height: 100vh;
        color: #2d3748;
    }

    /* TOPBAR */
    .topbar {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: 60px;
        background: #1a3a6b;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 24px;
        z-index: 100;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .topbar-brand {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .topbar-icon {
        width: 36px;
        height: 36px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
    }

    .logo-custom {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
        object-fit: contain;
        padding: 2px;
    }

    .topbar-title {
        color: #fff;
        font-size: 16px;
        font-weight: 700;
        line-height: 1.2;
    }

    .topbar-title span {
        display: block;
        font-weight: 400;
        font-size: 11px;
        opacity: 0.7;
    }

    .topbar-actions {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .btn-topbar {
        display: flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 50px;
        padding: 6px 14px 6px 10px;
        color: #fff;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.2s;
    }

    .btn-topbar:hover {
        background: rgba(255, 255, 255, 0.25);
        border-color: #fff;
    }

    .btn-topbar.danger:hover {
        background: #ef4444;
        border-color: #ef4444;
    }

    .btn-topbar i {
        font-size: 16px;
    }

    /* LAYOUT */
    .main {
        margin-top: 60px;
        padding: 24px;
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 24px;
        align-items: start;
    }

    .sidebar {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    /* PROFILE CARD */
    .profile-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        overflow: hidden;
    }

    .profile-header {
        background: linear-gradient(135deg, #1a3a6b, #2a5298);
        padding: 30px 20px;
        text-align: center;
    }

    .avatar-wrap {
        position: relative;
        display: inline-block;
        margin-bottom: 12px;
        cursor: pointer;
    }

    .avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        border: 3px solid rgba(255, 255, 255, 0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        font-weight: 700;
        color: #fff;
        margin: 0 auto;
        overflow: hidden;
        position: relative;
        transition: all 0.2s ease;
    }

    .avatar-wrap:hover .avatar {
        border-color: #fff;
        background: rgba(255, 255, 255, 0.3);
        transform: scale(1.02);
    }

    .camera-badge {
        position: absolute;
        bottom: 2px;
        right: 2px;
        width: 26px;
        height: 26px;
        background: #fff;
        border-radius: 50%;
        border: 2px solid #1a3a6b;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        transition: all 0.2s ease;
    }

    .camera-badge i {
        font-size: 14px;
        color: #1a3a6b;
    }

    .avatar-wrap:hover .camera-badge {
        background: #3b82f6;
        border-color: #fff;
    }

    .avatar-wrap:hover .camera-badge i {
        color: #fff;
    }

    .avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .profile-name {
        color: #fff;
        font-size: 17px;
        font-weight: 700;
        letter-spacing: -0.3px;
    }

    .profile-role {
        display: inline-block;
        background: rgba(255, 255, 255, 0.15);
        color: #fff;
        font-size: 12px;
        padding: 3px 12px;
        border-radius: 20px;
        margin-top: 6px;
        font-weight: 500;
    }

    .profile-body {
        padding: 16px 20px;
    }

    .info-row {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-icon {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        background: #f0f5ff;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .info-icon i {
        font-size: 18px;
        color: #3b82f6;
    }

    .info-label {
        font-size: 12px;
        color: #94a3b8;
        font-weight: 500;
    }

    .info-value {
        font-size: 14px;
        color: #334155;
        font-weight: 600;
        margin-top: 2px;
    }

    /* CONTENT FORM CARD */
    .content-area {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        padding: 24px 30px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
    }

    .card-title {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 8px;
        border-bottom: 2px solid #f1f5f9;
        padding-bottom: 12px;
    }

    .card-title i {
        color: #1a3a6b;
        font-size: 20px;
    }

    /* FORM STYLING */
    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 8px;
    }

    .form-control {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px;
        color: #334155;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .form-control:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }

    .form-control:disabled {
        background: #f8fafc;
        color: #94a3b8;
        cursor: not-allowed;
    }

    .btn-submit {
        background: #1a3a6b;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 12px 24px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
    }

    .btn-submit:hover {
        background: #2a5298;
        transform: translateY(-1px);
    }

    /* ALERTS */
    .alert-box {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 20px;
        border-radius: 12px;
        margin-bottom: 24px;
        animation: slideIn 0.3s ease;
    }

    .alert-box.success {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
    }

    .alert-box.error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    .alert-icon i {
        font-size: 20px;
    }

    .alert-content {
        font-size: 14px;
        font-weight: 600;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media(max-width:900px) {
        .main {
            grid-template-columns: 1fr
        }
    }
    </style>
</head>

<body>

    <?php
function inisial_guru($nama) {
    $parts = explode(' ', trim($nama ?? ''));
    if (count($parts) >= 2 && !empty($parts[0]) && !empty($parts[1]))
        return strtoupper(substr($parts[0],0,1).substr($parts[1],0,1));
    return strtoupper(substr($nama ?? 'G', 0, 2));
}
?>

    <div class="topbar">
        <div class="topbar-brand">
            <div class="topbar-icon">
                <img src="<?= base_url('assets/img/sk.jpeg') ?>" alt="Logo" class="logo-custom">
            </div>
            <div class="topbar-title">SPK Bullying<span>Sistem Prediksi Bullying Siswa</span></div>
        </div>
        <div class="topbar-actions">
            <a href="<?= base_url('prediksi') ?>" class="btn-topbar">
                <i class="ti ti-layout-dashboard"></i> Dashboard
            </a>
            <a href="<?= base_url('login/logout') ?>" class="btn-topbar danger">
                <i class="ti ti-logout"></i> Logout
            </a>
        </div>
    </div>

    <div class="main">

        <!-- Sidebar -->
        <div class="sidebar">
            <div class="profile-card">
                <div class="profile-header">
                    <div class="avatar-wrap" onclick="triggerPhotoSelect()">
                        <div class="avatar" id="avatarContainer">
                            <?php if (!empty($foto) && $foto !== 'default.png'): ?>
                            <img id="sidebarAvatar" src="<?= base_url('assets/img/profile/'.$foto) ?>"
                                alt="Foto Profil">
                            <?php else: ?>
                            <span id="sidebarInisial"><?= inisial_guru($nama_pengguna) ?></span>
                            <img id="sidebarAvatar" style="display:none; width:100%; height:100%; object-fit:cover;">
                            <?php endif; ?>
                        </div>
                        <div class="camera-badge"><i class="ti ti-camera"></i></div>
                    </div>
                    <div class="profile-name"><?= htmlspecialchars($nama_pengguna) ?></div>
                    <div class="profile-role"><?= htmlspecialchars($jabatan) ?></div>
                </div>
                <div class="profile-body">
                    <div class="info-row">
                        <div class="info-icon"><i class="ti ti-building"></i></div>
                        <div>
                            <div class="info-label">Sekolah</div>
                            <div class="info-value" id="sidebarSekolah">
                                <?= htmlspecialchars($sekolah ? $sekolah : '-') ?>
                            </div>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-icon"><i class="ti ti-school"></i></div>
                        <div>
                            <div class="info-label">Kelas</div>
                            <div class="info-value" id="sidebarKelas"><?= htmlspecialchars($kelas ? $kelas : '-') ?>
                            </div>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-icon"><i class="ti ti-mail"></i></div>
                        <div>
                            <div class="info-label">Email</div>
                            <div class="info-value" id="sidebarEmail"><?= htmlspecialchars($email) ?></div>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-icon"><i class="ti ti-id-badge"></i></div>
                        <div>
                            <div class="info-label">NIP</div>
                            <div class="info-value" id="sidebarNip"><?= htmlspecialchars($nip ? $nip : '-') ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Form -->
        <div class="content-area">

            <!-- Alert Box -->
            <?php $pesan = $this->session->flashdata('pesan'); ?>
            <?php if (!empty($pesan)): ?>
            <div class="alert-box <?= in_array($pesan, ['profile_sukses', 'pw_sukses']) ? 'success' : 'error' ?>">
                <div class="alert-icon">
                    <i
                        class="ti ti-<?= in_array($pesan, ['profile_sukses', 'pw_sukses']) ? 'circle-check' : 'circle-x' ?>"></i>
                </div>
                <div class="alert-content">
                    <?php
          if ($pesan == 'profile_sukses') echo 'Profil Anda berhasil diperbarui.';
          elseif ($pesan == 'pw_sukses') echo 'Password Anda berhasil diperbarui.';
          elseif ($pesan == 'pw_lama_salah') echo 'Password saat ini yang Anda masukkan salah!';
          elseif ($pesan == 'pw_beda') echo 'Konfirmasi password baru tidak sesuai.';
          elseif ($pesan == 'username_ada') echo 'Username sudah digunakan oleh orang lain.';
          elseif ($pesan == 'email_ada') echo 'Email sudah terdaftar untuk pengguna lain.';
          elseif ($pesan == 'upload_gagal') echo 'Gagal mengunggah foto profil: ' . $this->session->flashdata('error_upload');
          else echo 'Terjadi kesalahan. Silakan coba lagi.';
          ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Form Profil -->
            <div class="card">
                <div class="card-title">
                    <i class="ti ti-user-edit"></i> Edit Profil Saya
                </div>
                <?= form_open_multipart('profile/update_profile') ?>

                <!-- Input File hidden, dipicu dari avatar click -->
                <input type="file" name="foto" id="guruPhotoInput" accept="image/*" style="display:none;"
                    onchange="previewGuruPhoto(event)">

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control"
                            value="<?= htmlspecialchars($nama_pengguna) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($username) ?>" disabled>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email) ?>"
                            required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jabatan (Haka)</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($jabatan) ?>" disabled>
                    </div>
                </div>

                <!-- NIP, Kelas & Sekolah dikelola oleh Admin di Master Data, hanya tampil sebagai info di sidebar -->

                <button type="submit" class="btn-submit">
                    <i class="ti ti-device-floppy"></i> Simpan Perubahan Profil
                </button>
                <?= form_close() ?>
            </div>

            <!-- Form Password -->
            <div class="card">
                <div class="card-title">
                    <i class="ti ti-lock-cog"></i> Pengaturan Password Baru
                </div>
                <?= form_open('profile/update_password') ?>
                <div class="form-group">
                    <label class="form-label">Password Sekarang</label>
                    <input type="password" name="current_password" class="form-control"
                        placeholder="Masukkan password saat ini" required>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="new_password" class="form-control"
                            placeholder="Masukkan password baru" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" name="confirm_password" class="form-control"
                            placeholder="Ulangi password baru" required>
                    </div>
                </div>
                <button type="submit" class="btn-submit">
                    <i class="ti ti-key"></i> Simpan Password Baru
                </button>
                <?= form_close() ?>
            </div>

        </div>

    </div>

    <script>
    function triggerPhotoSelect() {
        document.getElementById('guruPhotoInput').click();
    }

    function previewGuruPhoto(event) {
        const file = event.target.files[0];
        if (file && file.size > 10240 * 1024) {
            alert("Ukuran file terlalu besar! Maksimal 10MB.");
            event.target.value = "";
            return;
        }
        const reader = new FileReader();
        reader.onload = function() {
            const avatarImg = document.getElementById('sidebarAvatar');
            const inisialSpan = document.getElementById('sidebarInisial');

            if (inisialSpan) {
                inisialSpan.style.display = 'none';
            }

            avatarImg.src = reader.result;
            avatarImg.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
    </script>
</body>

</html>