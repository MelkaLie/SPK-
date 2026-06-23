<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prediksi Bullying Siswa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
 
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
 
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f0f4f8; /* Background dashboard gurumu */
            min-height: 100vh;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 40px 16px;
        }
 
        .card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06), 0 4px 24px rgba(27, 58, 107, 0.06);
            width: 100%;
            max-width: 580px;
            overflow: hidden;
        }
 
        /* Header */
        .card-header {
            background: #1b3a6b; /* KUSTOM: Mengikuti warna Navy gelap di blok profil kiri */
            padding: 28px 32px 24px;
            display: flex;
            align-items: center;
            gap: 16px;
        }
 
        .header-icon {
            width: 48px;
            height: 48px;
            background: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }
 
        .logo-form-custom {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            padding: 4px;
        }
 
        .header-text h1 {
            font-size: 18px;
            font-weight: 600;
            color: #ffffff;
            line-height: 1.3;
        }
 
        .header-text p {
            font-size: 13px;
            color: rgba(255,255,255,0.7);
            margin-top: 3px;
        }
 
        /* Body */
        .card-body {
            padding: 28px 32px 32px;
        }
 
        /* Section title */
        .section-title {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: #1049a3; /* KUSTOM: Biru terang tombol "+ Tambah Prediksi Baru" */
            padding-bottom: 10px;
            border-bottom: 1.5px solid #dbeafe; 
            margin-bottom: 16px;
            margin-top: 24px;
        }
 
        .section-title:first-child {
            margin-top: 0;
        }
 
        /* Grid */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }
 
        .field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
 
        .field.full {
            grid-column: 1 / -1;
        }
 
        .field label {
            font-size: 12px;
            font-weight: 500;
            color: #334155; 
            display: flex;
            align-items: center;
            gap: 5px;
        }
 
        .field label i {
            font-size: 13px;
            color: #1049a3; /* KUSTOM: Icon diganti ke biru */
        }
 
        .field input,
        .field select {
            width: 100%;
            padding: 10px 12px;
            font-size: 14px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1e293b;
            background: #f8fafc; 
            border: 1.5px solid #cbd5e1; 
            border-radius: 8px;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
            appearance: none;
            -webkit-appearance: none;
        }
 
        .field select {
            /* KUSTOM: Arrow select diubah kodenya mengikuti warna biru (#1049a3) */
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%231049a3' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            padding-right: 34px;
        }
 
        .field input:focus,
        .field select:focus {
            border-color: #1049a3; /* KUSTOM: Border focus biru terang */
            background: #fff;
            box-shadow: 0 0 0 3px rgba(16, 73, 163, 0.12); 
        }
 
        .field input::placeholder {
            color: #94a3b8;
        }
 
        /* Footer & Buttons */
        .card-footer {
            padding: 0 32px 28px;
            display: flex;
            gap: 12px;
            align-items: center;
        }
 
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 24px;
            background: #1049a3; /* KUSTOM: Tombol utama pakai warna biru terang "+ Tambah Prediksi Baru" */
            color: #fff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14px;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.15s, transform 0.1s;
            text-decoration: none;
        }
 
        .btn-primary:hover {
            background: #0b3576; /* Hover biru lebih gelap */
        }
 
        .btn-primary:active {
            transform: scale(0.98);
        }
 
        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 11px 18px;
            background: transparent;
            color: #1049a3; /* KUSTOM: Tulisan reset jadi biru */
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14px;
            font-weight: 500;
            border: 1.5px solid #cbd5e1; 
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.15s;
        }
 
        .btn-secondary:hover {
            background: #f1f5f9; 
        }
 
        /* TOMBOL KEMBALI KUSTOM */
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 11px 18px;
            background: #f1f5f9;
            color: #475569;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14px;
            font-weight: 500;
            border: 1.5px solid #cbd5e1;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.15s, color 0.15s;
            text-decoration: none; 
            margin-left: auto;     
        }
 
        .btn-back:hover {
            background: #e2e8f0;
            color: #1e293b;
        }
 
        .btn-primary i, .btn-secondary i, .btn-back i {
            font-size: 16px;
        }
 
        /* Divider antara body dan footer */
        .divider {
            height: 1px;
            background: #e2e8f0; 
            margin: 0 32px 24px;
        }
 
        @media (max-width: 500px) {
            .card-header, .card-body, .card-footer {
                padding-left: 20px;
                padding-right: 20px;
            }
            .divider {
                margin-left: 20px;
                margin-right: 20px;
            }
            .form-grid {
                grid-template-columns: 1fr;
            }
            .field.full {
                grid-column: 1;
            }
            .card-footer {
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
            }
            .btn-back {
                margin-left: 0;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<div class="card">

    <div class="card-header">
        <div class="header-icon">
            <img src="<?= base_url('assets/img/sk.jpeg') ?>" alt="Logo SPK" class="logo-form-custom">
        </div>
        <div class="header-text">
            <h1>Prediksi Bullying Siswa</h1>
            <p>Isi semua data di bawah untuk mendapatkan hasil prediksi</p>
        </div>
    </div>

    <form method="post" action="<?= base_url('Prediksi/prediksi') ?>">

        <div class="card-body">

            <div class="section-title">Data Pribadi</div>
            <div class="form-grid">
                <div class="field full">
                    <label><i class="ti ti-user"></i> Nama Siswa</label>
                    <input type="text" name="Nama_siswa" placeholder="Masukkan nama lengkap siswa" required>
                </div>
                <div class="field">
                    <label><i class="ti ti-calendar"></i> Usia</label>
                    <input type="number" name="Usia" placeholder="Contoh: 15" min="5" max="25" required>
                </div>
                <div class="field">
                    <label><i class="ti ti-gender-bigender"></i> Jenis Kelamin</label>
                    <select name="Jenis_kelamin" required>
                        <option value="0">Perempuan</option>
                        <option value="1">Laki-laki</option>
                    </select>
                </div>
            </div>

            <div class="section-title">Pengalaman di Sekolah</div>
            <div class="form-grid">

                <div class="field">
                    <label><i class="ti ti-building-school"></i> Pernah diintimidasi di Sekolah dalam 12 bulan terakhir</label>
                    <select name="Diintimidasi" required>
                        <option value="0">Tidak</option>
                        <option value="1">Ya</option>
                    </select>
                </div>

                <div class="field">
                    <label><i class="ti ti-hand-stop"></i> Pernah Diserang Secara Fisik berapa kali</label>
                    <input type="number"
                           name="Diserang_fisik"
                           placeholder="Jumlah kejadian"
                           min="0"
                           required>
                </div>

                <div class="field">
                    <label><i class="ti ti-sword"></i> Pernah Berkelahi Secara Fisik berapa kali</label>
                    <input type="number"
                           name="Berkelahi_fisik"
                           placeholder="Jumlah kejadian"
                           min="0"
                           required>
                </div>

                <div class="field">
                    <label><i class="ti ti-door-exit"></i> Tidak Masuk Sekolah Tanpa Izin berapa hari</label>
                    <input type="number"
                           name="Bolos_sekolah"
                           placeholder="Jumlah hari"
                           min="0"
                           required>
                </div>

            </div>

            <div class="section-title">Kondisi Sosial</div>
            <div class="form-grid">

                <div class="field">
                    <label><i class="ti ti-mood-sad"></i> Merasa Kesepian</label>
                    <select name="Kesepian" required>
                        <option value="1">Tidak Pernah</option>
                        <option value="2">Jarang</option>
                        <option value="3">Kadang-kadang</option>
                        <option value="4">Sering</option>
                    </select>
                </div>

                <div class="field">
                    <label><i class="ti ti-users"></i> Jumlah Teman Dekat</label>
                    <select name="Teman_dekat">
                        <option value="0">Tidak Ada</option>
                        <option value="1">1 Teman</option>
                        <option value="2">2 Teman</option>
                        <option value="3">3 atau lebih</option>
                    </select>
                </div>

            </div>

        </div><div class="divider"></div>

        <div class="card-footer">
            <button type="submit" class="btn-primary">
                <i class="ti ti-brain"></i>
                Prediksi
            </button>
            <button type="reset" class="btn-secondary">
                <i class="ti ti-refresh"></i>
                Reset
            </button>
            
            <a href="<?= base_url('Prediksi') ?>" class="btn-back">
                <i class="ti ti-arrow-left"></i>
                Kembali
            </a>
        </div>

    </form>

</div></body>
</html>