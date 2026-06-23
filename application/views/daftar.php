<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

body.register-page {
    background: transparent !important;
}

.spk-wrap {
    font-family: 'Plus Jakarta Sans', sans-serif;
    padding: 2rem 1rem;
}

.spk-card {
    max-width: 560px;
    margin: 0 auto;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 8px 40px rgba(0, 0, 0, 0.13);
    background: #fff;
}

.spk-header {
    background: linear-gradient(135deg, #1a3a6b, #2a5298);
    padding: 1.75rem 2rem 1.25rem;
    text-align: center;
}

.spk-header img {
    width: 88px;
    height: 88px;
    border-radius: 50%;
    border: 4px solid rgba(255, 255, 255, 0.45);
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
    object-fit: cover;
    display: block;
    margin: 0 auto 0.75rem;
}

.spk-header h2 {
    color: #fff;
    font-size: 17px;
    font-weight: 700;
    letter-spacing: 0.5px;
    margin: 0;
}

.spk-body {
    padding: 1.75rem 2rem 2rem;
}

.spk-alert {
    border-radius: 10px;
    font-size: 13px;
    padding: 0.7rem 1rem;
    margin-bottom: 1.25rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.spk-alert-success {
    background: #e8f5e9;
    color: #2e7d32;
    border: 1px solid #a5d6a7;
}

.spk-alert-danger {
    background: #ffebee;
    color: #c62828;
    border: 1px solid #ef9a9a;
}

.spk-label {
    display: block;
    font-size: 11px;
    font-weight: 700;
    color: #546e7a;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    margin-bottom: 0.3rem;
}

.spk-field {
    margin-bottom: 1rem;
}

.spk-input-wrap {
    position: relative;
    display: flex;
    align-items: center;
}

.spk-input-wrap i.fas {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #90a4ae;
    font-size: 14px;
    pointer-events: none;
    z-index: 2;
}

.spk-input-wrap input,
.spk-input-wrap select {
    width: 100%;
    background: #f5f7fa;
    border: 1.5px solid #e0e7ef;
    border-radius: 10px;
    padding: 0.65rem 0.75rem 0.65rem 2.4rem;
    font-size: 14px;
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: #263238;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
    -webkit-appearance: none;
    appearance: none;
    height: auto;
    box-shadow: none;
}

.spk-input-wrap input:focus,
.spk-input-wrap select:focus {
    border-color: #1a3a6b;
    box-shadow: 0 0 0 3px rgba(26, 58, 107, 0.12);
    background: #fff;
}

.spk-input-wrap input:disabled,
.spk-input-wrap input[readonly] {
    background: #e0e6ed;
    cursor: not-allowed;
    color: #78909c;
    opacity: 0.8;
}

/* Penyelarasan ikon dropdown select */
.spk-select-arrow {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #90a4ae;
    font-size: 12px;
    pointer-events: none;
    z-index: 2;
}

.spk-grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0 1rem;
}

.spk-divider {
    height: 1px;
    background: #e8edf2;
    border: none;
    margin: 1.25rem 0 1.25rem;
}

.spk-terms {
    display: flex;
    align-items: center;
    gap: 0.65rem;
    margin: 1.25rem 0 1.25rem;
}

.spk-terms input[type="checkbox"] {
    width: 17px;
    height: 17px;
    accent-color: #1a3a6b;
    cursor: pointer;
    flex-shrink: 0;
}

.spk-terms label {
    font-size: 13px;
    color: #546e7a;
    cursor: pointer;
    margin: 0;
    text-transform: none;
    font-weight: 500;
    letter-spacing: normal;
}

.spk-terms a {
    color: #1a3a6b;
    font-weight: 700;
    text-decoration: none;
}

.spk-btn {
    width: 100%;
    background: linear-gradient(135deg, #1a3a6b, #2a5298);
    color: #fff;
    border: none;
    border-radius: 12px;
    padding: 0.9rem;
    font-size: 15px;
    font-weight: 700;
    font-family: 'Plus Jakarta Sans', sans-serif;
    cursor: pointer;
    letter-spacing: 0.3px;
    box-shadow: 0 4px 15px rgba(26, 58, 107, 0.3);
    transition: transform 0.15s, box-shadow 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.spk-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(26, 58, 107, 0.4);
}

.spk-btn:active {
    transform: translateY(0);
}

.spk-login-link {
    text-align: center;
    margin-top: 1.25rem;
    font-size: 13px;
    color: #78909c;
}

.spk-login-link a {
    color: #1a3a6b;
    font-weight: 700;
    text-decoration: none;
}

.kelas-hint {
    font-size: 11px;
    color: #78909c;
    margin-top: 4px;
    display: block;
    font-style: italic;
    font-weight: 500;
}
</style>

<div class="spk-wrap">
    <div class="spk-card">

        <div class="spk-header">
            <a href="../../index2.html">
                <img src="<?= base_url('assets/') ?>img/sk.jpeg" alt="logo">
            </a>
            <h2><?= strtoupper($title); ?></h2>
        </div>

        <div class="spk-body">

            <?php if ($this->session->flashdata('pesan') == 'daftar_berhasil'): ?>
            <div class="spk-alert spk-alert-success">
                <i class="fas fa-check-circle"></i> Pendaftaran berhasil! Silakan login dengan akun Anda.
            </div>
            <?php elseif ($this->session->flashdata('pesan') == 'daftar_gagal'): ?>
            <div class="spk-alert spk-alert-danger">
                <i class="fas fa-times-circle"></i> Pendaftaran gagal, coba lagi.
            </div>
            <?php endif; ?>

            <form action="<?= base_url('login/getDaftar') ?>" method="post">

                <div class="spk-field">
                    <span class="spk-label">Nama Lengkap</span>
                    <div class="spk-input-wrap">
                        <i class="fas fa-user"></i>
                        <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>
                    </div>
                </div>

                <div class="spk-field">
                    <span class="spk-label">Email</span>
                    <div class="spk-input-wrap">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="email" placeholder="email@contoh.com" required>
                    </div>
                </div>

                <div class="spk-field">
                    <span class="spk-label">Password</span>
                    <div class="spk-input-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" placeholder="Buat password Anda" required>
                    </div>
                </div>

                <hr class="spk-divider">

                <div class="spk-grid-2">
                    <div class="spk-field">
                        <span class="spk-label">Jabatan</span>
                        <div class="spk-input-wrap">
                            <i class="fas fa-briefcase"></i>
                            <select name="jabatan" id="reg_jabatan" required>
                                <option value="">-- Pilih Jabatan --</option>
                                <option value="Guru BK">Guru BK</option>
                                <option value="Kepala Sekolah">Kepala Sekolah</option>
                            </select>
                            <i class="fas fa-chevron-down spk-select-arrow"></i>
                        </div>
                    </div>
                    <div class="spk-field">
                        <span class="spk-label">NIP</span>
                        <div class="spk-input-wrap">
                            <i class="fas fa-id-card"></i>
                            <input type="text" name="nip" placeholder="Nomor Induk Pegawai" required>
                        </div>
                    </div>
                </div>

                <div class="spk-field">
                    <span class="spk-label">Sekolah</span>
                    <div class="spk-input-wrap">
                        <i class="fas fa-building"></i>
                        <input type="text" name="sekolah" id="reg_sekolah"
                            placeholder="Nama sekolah tempat Anda mengajar" required>
                    </div>
                </div>

                <div class="spk-field">
                    <span class="spk-label">Kelas Yang Diajar</span>
                    <div class="spk-input-wrap">
                        <i class="fas fa-school"></i>
                        <input type="text" name="kelas" id="reg_kelas"
                            placeholder=" Kelas yang Anda ajar (misal: 1A, IIB, VII A, atau X IPA 1)  " required>
                    </div>
                    <span id="kelas_hint" class="kelas-hint"></span>
                </div>

                <div class="spk-terms">
                    <input type="checkbox" id="agreeTerms" name="agree" value="1" required>
                    <label for="agreeTerms">
                        Saya menyetujui <a href="#">syarat &amp; ketentuan</a>
                    </label>
                </div>

                <button type="submit" class="spk-btn">
                    <i class="fas fa-user-plus"></i> Daftar Sekarang
                </button>

            </form>

            <div class="spk-login-link">
                Sudah punya akun? <a href="<?= base_url('login') ?>"><b>Masuk di sini</b></a>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const selectJabatan = document.getElementById("reg_jabatan");
    const inputKelas = document.getElementById("reg_kelas");
    const hintKelas = document.getElementById("kelas_hint");

    function sesuaikanAturanKelas() {
        if (selectJabatan.value === "Kepala Sekolah") {
            inputKelas.removeAttribute("required");
            inputKelas.placeholder = "Kosongkan jika tidak mengajar (Opsional)";
            hintKelas.textContent = "*Opsional bagi Kepala Sekolah jika tidak memegang kelas murni.";
            hintKelas.style.color = "#2a5298";
        } else if (selectJabatan.value === "Guru BK") {
            inputKelas.setAttribute("required", "required");
            inputKelas.placeholder = "Contoh: 1A, IIB, VII A, atau X IPA 1";
            hintKelas.textContent = "*Wajib diisi untuk Guru BK guna menentukan wilayah pemantauan.";
            hintKelas.style.color = "#c62828";
        } else {
            inputKelas.setAttribute("required", "required");
            inputKelas.placeholder = "Kelas yang Anda ajar (misal: 1A, IIB, VII A, atau X IPA 1)";
            hintKelas.textContent = "";
        }
    }

    selectJabatan.addEventListener("change", sesuaikanAturanKelas);
    sesuaikanAturanKelas(); // Jalankan sekali saat load halaman awal
});
</script>