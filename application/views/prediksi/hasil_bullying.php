<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Prediksi Bullying</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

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
        background: #f0f4f8;
        min-height: 100vh;
        display: flex;
        align-items: flex-start;
        justify-content: center;
        padding: 40px 16px;
    }

    .card {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06), 0 4px 24px rgba(0, 0, 0, 0.06);
        width: 100%;
        max-width: 520px;
        overflow: hidden;
    }

    /* Header */
    .card-header {
        background: #1a56a8;
        padding: 24px 28px;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .header-logo-container {
        width: 48px;
        height: 48px;
        background: #ffffff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        overflow: hidden;
    }

    .header-logo-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .header-text h1 {
        font-size: 17px;
        font-weight: 600;
        color: #fff;
    }

    .header-text p {
        font-size: 12px;
        color: rgba(255, 255, 255, 0.65);
        margin-top: 2px;
    }

    /* Body */
    .card-body {
        padding: 28px 28px 8px;
    }

    /* Nama Siswa */
    .nama-siswa-box {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #f0f6ff;
        border: 1.5px solid #bfdbfe;
        border-radius: 10px;
        padding: 14px 16px;
        margin-bottom: 20px;
    }

    .nama-avatar {
        width: 40px;
        height: 40px;
        background: #1a56a8;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .nama-avatar i {
        font-size: 20px;
        color: #fff;
    }

    .nama-info .nama-label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #3b5280;
    }

    .nama-info .nama-value {
        font-size: 16px;
        font-weight: 700;
        color: #1a56a8;
        margin-top: 2px;
    }

    /* Error state */
    .error-box {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        background: #fff5f5;
        border: 1.5px solid #f7c1c1;
        border-radius: 10px;
        padding: 16px;
        margin-bottom: 24px;
    }

    .error-box i {
        font-size: 20px;
        color: #A32D2D;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .error-box p {
        font-size: 14px;
        color: #791F1F;
        line-height: 1.5;
    }

    /* Status badge besar */
    .status-block {
        border-radius: 12px;
        padding: 24px 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 20px;
    }

    .status-block.status-ringan {
        background: #e0f2fe;
        border: 1.5px solid #bae6fd;
    }

    .status-block.status-sedang {
        background: #FAEEDA;
        border: 1.5px solid #FAC775;
    }

    .status-block.status-berat {
        background: #FAECE7;
        border: 1.5px solid #F5C4B3;
    }

    .status-block.status-sangat_berat {
        background: #FCEBEB;
        border: 1.5px solid #F7C1C1;
    }

    .status-icon {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .status-ringan .status-icon {
        background: #0284c7;
    }

    .status-sedang .status-icon {
        background: #BA7517;
    }

    .status-berat .status-icon {
        background: #993C1D;
    }

    .status-sangat_berat .status-icon {
        background: #A32D2D;
    }

    .status-icon i {
        font-size: 26px;
        color: #fff;
    }

    .status-text .label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        margin-bottom: 4px;
    }

    .status-ringan .status-text .label {
        color: #0369a1;
    }

    .status-sedang .status-text .label {
        color: #854F0B;
    }

    .status-berat .status-text .label {
        color: #993C1D;
    }

    .status-sangat_berat .status-text .label {
        color: #A32D2D;
    }

    .status-text .value {
        font-size: 20px;
        font-weight: 700;
        line-height: 1.2;
    }

    .status-ringan .status-text .value {
        color: #0c4a6e;
    }

    .status-sedang .status-text .value {
        color: #633806;
    }

    .status-berat .status-text .value {
        color: #712B13;
    }

    .status-sangat_berat .status-text .value {
        color: #791F1F;
    }

    /* Detail row */
    .detail-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 12px;
        margin-bottom: 24px;
    }

    .detail-item {
        background: #f0f6ff;
        border: 1px solid #bfdbfe;
        border-radius: 10px;
        padding: 14px 16px;
    }

    .detail-item .d-label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .detail-item .d-label i {
        font-size: 13px;
        color: #2563eb;
    }

    .detail-item .d-value {
        font-size: 18px;
        font-weight: 700;
        color: #1a56a8;
    }

    /* Keterangan level */
    .info-note {
        font-size: 12px;
        line-height: 1.6;
        background: #f0f6ff;
        border-radius: 0 8px 8px 0;
        padding: 10px 14px;
        margin-bottom: 24px;
    }

    .status-ringan.info-note {
        border-left: 3px solid #0284c7;
        color: #0c4a6e;
        background: #e0f2fe;
    }

    .status-sedang.info-note {
        border-left: 3px solid #BA7517;
        color: #633806;
        background: #FAEEDA;
    }

    .status-berat.info-note {
        border-left: 3px solid #993C1D;
        color: #712B13;
        background: #FAECE7;
    }

    .status-sangat_berat.info-note {
        border-left: 3px solid #A32D2D;
        color: #791F1F;
        background: #FCEBEB;
    }

    /* Footer */
    .card-footer {
        padding: 0 28px 28px;
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .btn-dashboard {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 20px;
        background: #f1f5f9;
        color: #475569;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px;
        font-weight: 500;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.15s, color 0.15s;
        flex: 1;
    }

    .btn-dashboard:hover {
        background: #e2e8f0;
        color: #1e293b;
    }

    .btn-input-baru {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 24px;
        background: #1a56a8;
        color: #fff;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px;
        font-weight: 600;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.15s;
        flex: 1.2;
    }

    .btn-input-baru:hover {
        background: #124082;
    }

    .btn-dashboard i,
    .btn-input-baru i {
        font-size: 16px;
    }

    @media (max-width: 420px) {

        .card-header,
        .card-body,
        .card-footer {
            padding-left: 18px;
            padding-right: 18px;
        }

        .card-footer {
            flex-direction: column-reverse;
            align-items: stretch;
            gap: 10px;
        }

        .btn-dashboard,
        .btn-input-baru {
            width: 100%;
            flex: none;
        }
    }
    </style>
</head>

<body>

    <?php
// Ambil nilai teks keputusan langsung dari Controller
// Sekarang prediction sudah berupa STRING: "RINGAN" / "SEDANG" / "BERAT" / "SANGAT BERAT"
$status_raw = isset($hasil['prediction']) ? strtoupper(trim($hasil['prediction'])) : 'RINGAN';

// Ambil nama siswa
$nama_siswa = isset($hasil['nama']) ? $hasil['nama'] : '-';

// Konfigurasi tampilan berdasarkan label string dari Flask
$level_config = [
    'RINGAN' => [
        'css_class'   => 'status-ringan',
        'icon'        => 'ti-circle-check',
        'status_text' => 'RINGAN',
        'angka_value' => 0,
        'note'        => 'Berdasarkan hasil analisis, siswa berada pada tingkat risiko ringan. Disarankan kepada siswa untuk senantiasa membangun kepercayaan diri, menjalin hubungan sosial yang positif dengan teman sebaya, serta melaporkan kepada guru atau orang tua apabila terdapat situasi yang dirasa tidak nyaman di lingkungan sekolah.',
    ],
    'SEDANG' => [
        'css_class'   => 'status-sedang',
        'icon'        => 'ti-alert-triangle',
        'status_text' => 'SEDANG',
        'angka_value' => 1,
        'note'        => 'Berdasarkan hasil analisis, siswa berada pada tingkat risiko sedang. Siswa disarankan untuk segera menyampaikan permasalahan yang dialami kepada orang tua, wali kelas, atau guru Bimbingan Konseling. Hindari situasi yang berpotensi menimbulkan konflik, perkuat relasi dengan teman yang dapat dipercaya, serta tidak mengambil tindakan balasan secara mandiri.',
    ],
    'BERAT' => [
        'css_class'   => 'status-berat',
        'icon'        => 'ti-alert-circle',
        'status_text' => 'BERAT',
        'angka_value' => 2,
        'note'        => 'Berdasarkan hasil analisis, siswa berada pada tingkat risiko berat. Siswa disarankan untuk segera melaporkan kondisi yang dialami kepada pihak sekolah dan orang tua. Siswa dianjurkan mengikuti sesi konseling bersama guru Bimbingan Konseling secara berkala, menghindari isolasi diri, serta senantiasa berada di lingkungan yang aman dan didampingi oleh pihak yang dapat dipercaya.',
    ],
    'SANGAT BERAT' => [
        'css_class'   => 'status-sangat_berat',
        'icon'        => 'ti-urgent',
        'status_text' => 'SANGAT BERAT',
        'angka_value' => 3,
        'note'        => 'Berdasarkan hasil analisis, siswa berada pada tingkat risiko sangat berat. Pihak sekolah dan orang tua wajib segera dilibatkan dalam penanganan kasus ini. Siswa diwajibkan mengikuti program konseling intensif bersama guru Bimbingan Konseling, dipisahkan dari pelaku, serta apabila diperlukan dapat dirujuk kepada psikolog atau lembaga perlindungan anak untuk mendapatkan penanganan profesional lebih lanjut.',
    ],
];

$css_class   = $level_config[$status_raw]['css_class']   ?? 'status-ringan';
$icon        = $level_config[$status_raw]['icon']        ?? 'ti-circle-check';
$status      = $level_config[$status_raw]['status_text'] ?? 'RINGAN';
$angka_nilai = $level_config[$status_raw]['angka_value'] ?? 0;
$note        = $level_config[$status_raw]['note']        ?? '';
?>

    <div class="card">

        <div class="card-header">
            <div class="header-logo-container">
                <img src="<?= base_url('assets/') ?>img/sk.jpeg" alt="Logo Stop Bullying">
            </div>
            <div class="header-text">
                <h1>Hasil Prediksi</h1>
                <p>Analisis tingkat risiko bullying siswa</p>
            </div>
        </div>

        <div class="card-body">

            <div class="nama-siswa-box">
                <div class="nama-avatar">
                    <i class="ti ti-user"></i>
                </div>
                <div class="nama-info">
                    <div class="nama-label">Nama Siswa</div>
                    <div class="nama-value"><?= htmlspecialchars(strtoupper($nama_siswa)) ?></div>
                </div>
            </div>

            <?php if (isset($hasil['error'])): ?>

            <div class="error-box">
                <i class="ti ti-circle-x"></i>
                <p><strong>Terjadi kesalahan:</strong><br><?= htmlspecialchars($hasil['error']) ?></p>
            </div>

            <?php else: ?>

            <div class="status-block <?= $css_class ?>">
                <div class="status-icon">
                    <i class="ti <?= $icon ?>"></i>
                </div>
                <div class="status-text">
                    <div class="label">Status Prediksi</div>
                    <div class="value"><?= htmlspecialchars($status) ?></div>
                </div>
            </div>

            <div class="detail-grid">
                <div class="detail-item">
                    <div class="d-label">
                        <i class="ti ti-hash"></i> Hasil Prediksi
                    </div>
                    <div class="d-value"><?= $angka_nilai ?></div>
                </div>
            </div>

            <div class="info-note <?= $css_class ?>">
                <strong>Keterangan:</strong> <?= $note ?>
            </div>

            <?php endif; ?>

        </div>

        <div class="card-footer">
            <a href="<?= base_url('prediksi') ?>" class="btn-dashboard">
                <i class="ti ti-layout-dashboard"></i>
                Kembali Kehalaman Dashboard
            </a>

            <a href="<?= base_url('prediksi/form') ?>" class="btn-input-baru">
                <i class="ti ti-plus"></i>
                Input Data Baru
            </a>
        </div>

    </div>
</body>

</html>