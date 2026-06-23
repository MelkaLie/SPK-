<div class="content-wrapper">
    <?php $this->load->view('template/breadcumb'); ?>

    <style>
    .card-header-blue {
        background: #1d3461;
        border-radius: 8px 8px 0 0;
        padding: 14px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .card-header-blue .card-title {
        color: #fff;
        font-size: 15px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
        -webkit-font-smoothing: antialiased;
    }

    /* ── FOTO PROFIL (format AJAX, samakan dengan Dashboard Guru) ── */
    .avatar-wrap {
        position: relative;
        display: inline-block;
        margin-bottom: 12px;
        cursor: pointer;
    }

    .avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: rgba(26, 58, 107, 0.15);
        border: 3px solid #1d3461;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        font-weight: 700;
        color: #1d3461;
        margin: 0 auto;
        overflow: hidden;
        position: relative;
        transition: all 0.2s ease;
    }

    .avatar-wrap:hover .avatar {
        border-color: #2a5298;
        background: rgba(26, 58, 107, 0.25);
        transform: scale(1.02);
    }

    .avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .camera-badge {
        position: absolute;
        bottom: 2px;
        right: 2px;
        width: 28px;
        height: 28px;
        background: #fff;
        border-radius: 50%;
        border: 2px solid #1d3461;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        transition: all 0.2s ease;
    }

    .camera-badge i {
        font-size: 14px;
        color: #1d3461;
    }

    .avatar-wrap:hover .camera-badge {
        background: #3b82f6;
        border-color: #fff;
    }

    .avatar-wrap:hover .camera-badge i {
        color: #fff;
    }

    /* ── END FOTO PROFIL ── */
    </style>

    <section class="content">
        <div class="container-fluid">
            <?php $pesan = $this->session->flashdata('pesan'); ?>
            <?php if ($pesan == 'profile_sukses') : ?>
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <i class="fas fa-check-circle mr-1"></i> Profil berhasil diperbarui.
            </div>
            <?php elseif ($pesan == 'pw_sukses') : ?>
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <i class="fas fa-check-circle mr-1"></i> Password berhasil diubah.
            </div>
            <?php elseif ($pesan == 'pw_lama_salah') : ?>
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <i class="fas fa-exclamation-circle mr-1"></i> Password lama salah!
            </div>
            <?php elseif ($pesan == 'pw_beda') : ?>
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <i class="fas fa-exclamation-circle mr-1"></i> Konfirmasi password baru tidak cocok.
            </div>
            <?php elseif ($pesan == 'username_ada') : ?>
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <i class="fas fa-exclamation-circle mr-1"></i> Username sudah digunakan oleh pengguna lain.
            </div>
            <?php elseif ($pesan == 'email_ada') : ?>
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <i class="fas fa-exclamation-circle mr-1"></i> Email sudah digunakan oleh pengguna lain.
            </div>
            <?php elseif ($pesan == 'upload_gagal') : ?>
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <i class="fas fa-exclamation-circle mr-1"></i> Gagal mengunggah foto profil:
                <?= $this->session->flashdata('error_upload'); ?>
            </div>
            <?php endif; ?>

            <div class="row">
                <!-- Kolom Profil -->
                <div class="col-md-7">
                    <div class="card shadow-sm" style="border-top:3px solid #1d3461; border-radius:10px;">
                        <div class="card-header-blue">
                            <h3 class="card-title">
                                <i class="fas fa-user-edit mr-2"></i>
                                Ganti Profil
                            </h3>
                        </div>
                        <div class="card-body">
                            <?= form_open_multipart('profile/update_profile') ?>
                            <div class="text-center">

                                <!-- ── FOTO PROFIL (format AJAX) ── -->
                                <div class="avatar-wrap" onclick="pilihFile()">
                                    <div class="avatar" id="avatarContainer">
                                        <?php if (!empty($foto) && $foto !== 'default.png'): ?>
                                        <img src="<?= base_url('assets/img/profile/'.$foto) ?>" alt="Foto Profil">
                                        <?php else: ?>
                                        <?= inisial($nama_pengguna) ?>
                                        <?php endif; ?>
                                    </div>
                                    <div class="camera-badge">
                                        <i class="fas fa-camera"></i>
                                    </div>
                                </div>
                                <input type="file" id="fotoInput" accept="image/*" style="display:none;"
                                    onchange="kirimFotoProfilAjax()">
                                <!-- ── END FOTO PROFIL ── -->

                                <h5 class="font-weight-bold mb-1"><?= htmlspecialchars($nama_pengguna) ?></h5>
                                <p class="text-muted text-sm"><?= htmlspecialchars($jabatan) ?></p>
                            </div>
                            <hr>

                            <div class="form-group">
                                <label for="nama">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control"
                                    value="<?= htmlspecialchars($nama_pengguna) ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="username">Username</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars($username) ?>"
                                    disabled>
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" name="email" class="form-control"
                                    value="<?= htmlspecialchars($email) ?>" required>
                            </div>

                            <button type="submit" class="btn btn-block text-white" style="background: #1d3461;">
                                <i class="fas fa-save mr-1"></i> Simpan Profil
                            </button>
                            <?= form_close() ?>
                        </div>
                    </div>
                </div>

                <!-- Kolom Ganti Password -->
                <div class="col-md-5">
                    <div class="card shadow-sm" style="border-top:3px solid #1d3461; border-radius:10px;">
                        <div class="card-header-blue">
                            <h3 class="card-title">
                                <i class="fas fa-lock mr-2"></i>
                                Ganti Password
                            </h3>
                        </div>
                        <div class="card-body">
                            <?= form_open('profile/update_password') ?>
                            <div class="form-group">
                                <label for="current_password">Password Sekarang</label>
                                <input type="password" name="current_password" class="form-control"
                                    placeholder="Masukkan password sekarang" required>
                            </div>
                            <div class="form-group">
                                <label for="new_password">Password Baru</label>
                                <input type="password" name="new_password" class="form-control"
                                    placeholder="Masukkan password baru" required>
                            </div>
                            <div class="form-group">
                                <label for="confirm_password">Konfirmasi Password Baru</label>
                                <input type="password" name="confirm_password" class="form-control"
                                    placeholder="Ulangi password baru" required>
                            </div>
                            <button type="submit" class="btn btn-block text-white" style="background: #1d3461;">
                                <i class="fas fa-key mr-1"></i> Update Password
                            </button>
                            <?= form_close() ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
// ── FOTO PROFIL (format AJAX, samakan dengan Dashboard Guru) ──
function pilihFile() {
    document.getElementById('fotoInput').click();
}

function kirimFotoProfilAjax() {
    const input = document.getElementById('fotoInput');
    if (!input.files || !input.files[0]) return;
    const file = input.files[0];

    if (file.size > 10240 * 1024) {
        alert('Ukuran file terlalu besar! Maksimal 10MB.');
        input.value = '';
        return;
    }

    // Preview langsung sebelum upload
    const reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById('avatarContainer').innerHTML =
            '<img src="' + e.target.result + '" alt="Foto Profil">';
    };
    reader.readAsDataURL(file);

    // Upload via AJAX
    const fd = new FormData();
    fd.append('foto_profil', file);

    fetch("<?= base_url('prediksi/update_foto_profil') ?>", {
            method: 'POST',
            body: fd
        })
        .then(r => r.json())
        .then(data => {
            if (data.status !== 'success') {
                alert('Gagal: ' + data.message);
            }
        })
        .catch(err => {
            console.error(err);
            alert('Terjadi kesalahan saat upload.');
        });
}
</script>