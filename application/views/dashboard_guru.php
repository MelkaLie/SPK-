<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru – SPK Bullying</title>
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
        overflow-x: hidden; /* ← FIX: cegah halaman scroll ke kanan */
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

    .logout-btn {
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

    .logout-btn:hover {
        background: #ef4444;
        border-color: #ef4444;
    }

    .logout-btn i {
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
        max-width: 100%;   /* ← FIX: pastikan tidak melebihi viewport */
        overflow: hidden;  /* ← FIX: kurung overflow di dalam layout */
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

    .profile-avatar-wrap {
        position: relative;
        width: 80px;
        height: 80px;
        margin: 0 auto 12px auto;
        border-radius: 50%;
        overflow: hidden;
        border: 3px solid rgba(255, 255, 255, 0.4);
        cursor: pointer;
    }

    .profile-avatar-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .profile-avatar-wrap .upload-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        color: #fff;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.2s ease-in-out;
        font-size: 11px;
        gap: 4px;
    }

    .profile-avatar-wrap:hover .upload-overlay {
        opacity: 1;
    }

    .profile-avatar-wrap .upload-overlay i {
        font-size: 20px;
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

    /* STAT CARDS */
    .dashboard-right {
        display: flex;
        flex-direction: column;
        gap: 24px;
        min-width: 0; /* ← FIX: cegah kolom kanan melebar melebihi grid */
    }

    .stat-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 14px;
    }

    .stat-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        padding: 20px 16px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.01);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: #e2e8f0;
    }

    .stat-card.blue::before { background: #3b82f6; }
    .stat-card.green::before { background: #10b981; }
    .stat-card.yellow::before { background: #f59e0b; }
    .stat-card.orange::before { background: #f97316; }
    .stat-card.red::before { background: #ef4444; }

    .stat-val {
        font-size: 28px;
        font-weight: 800;
        color: #1e293b;
        line-height: 1;
        margin-bottom: 8px;
    }

    .stat-card.blue .stat-val { color: #3b82f6; }
    .stat-card.green .stat-val { color: #10b981; }
    .stat-card.yellow .stat-val { color: #d97706; }
    .stat-card.orange .stat-val { color: #ea580c; }
    .stat-card.red .stat-val { color: #ef4444; }

    .stat-label {
        font-size: 13px;
        color: #64748b;
        font-weight: 600;
    }

    .stat-card.active { transform: translateY(-2px); box-shadow: 0 6px 12px rgba(0,0,0,0.08); }
    .stat-card.blue.active { border-color: #3b82f6; background: #f0f6ff; }
    .stat-card.green.active { border-color: #10b981; background: #f0fdf4; }
    .stat-card.yellow.active { border-color: #f59e0b; background: #fffbeb; }
    .stat-card.orange.active { border-color: #f97316; background: #fff7ed; }
    .stat-card.red.active { border-color: #ef4444; background: #fef2f2; }

    /* SECTION */
    .riwayat-container {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .section-title {
        font-size: 19px;
        font-weight: 700;
        color: #1e293b;
        letter-spacing: -0.3px;
    }

    .section-sub {
        font-size: 14px;
        color: #64748b;
        margin-top: 2px;
    }

    .section-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .prediksi-btn-top {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #1a3a6b;
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 10px 18px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.2s;
        box-shadow: 0 4px 12px rgba(26, 58, 107, 0.15);
        white-space: nowrap;
    }

    .prediksi-btn-top:hover {
        background: #2a5298;
        transform: translateY(-1px);
    }

    .prediksi-btn-top i { font-size: 16px; }

    .btn-download {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #fff;
        color: #1a3a6b;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 10px 18px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.2s;
        white-space: nowrap;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .btn-download:hover {
        background: #f0f6ff;
        border-color: #1a3a6b;
        transform: translateY(-1px);
    }

    .btn-download i { font-size: 16px; }

    /* SEARCH BAR */
    .search-bar {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 16px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.01);
    }

    .search-bar i { font-size: 18px; color: #94a3b8; }

    .search-bar input {
        border: none;
        outline: none;
        font-size: 15px;
        color: #334155;
        width: 100%;
        font-family: 'Plus Jakarta Sans', sans-serif;
        background: transparent;
    }

    /* MINI DATE CONTAINER */
    .mini-date-container {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 16px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.01);
        margin-top: -4px;
    }

    .mini-date-label {
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .mini-date-input {
        padding: 6px 10px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 13px;
        color: #334155;
        outline: none;
        background: #fff;
    }

    .btn-reset-text {
        background: none;
        border: none;
        color: #ef4444;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        display: none;
        align-items: center;
    }

    .btn-reset-text:hover { text-decoration: underline; }

    /* TABLE */
    .table-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
    }

    /* ← FIX: wrapper scroll hanya di sini, bukan di seluruh halaman */
    .table-responsive-wrap {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch; /* scroll mulus di Safari/iOS */
    }

    .table-responsive-wrap table {
        width: 100%;
        border-collapse: collapse;
        table-layout: auto; /* biarkan browser hitung lebar kolom dari konten */
    }

    /* Min-width per kolom lewat th — lebih reliable dari colgroup */
    #tabelRiwayat th:nth-child(1)  { min-width: 50px;  width: 50px; }   /* No */
    #tabelRiwayat th:nth-child(2)  { min-width: 110px; width: 110px; }  /* Tanggal */
    #tabelRiwayat th:nth-child(3)  { min-width: 180px; }                /* Nama Siswa */
    #tabelRiwayat th:nth-child(4)  { min-width: 80px;  width: 80px; }   /* Usia */
    #tabelRiwayat th:nth-child(5)  { min-width: 110px; width: 110px; }  /* Jenis Kelamin */
    #tabelRiwayat th:nth-child(6)  { min-width: 95px;  width: 95px; }   /* Intimidasi */
    #tabelRiwayat th:nth-child(7)  { min-width: 90px;  width: 90px; }   /* Diserang */
    #tabelRiwayat th:nth-child(8)  { min-width: 95px;  width: 95px; }   /* Berkelahi */
    #tabelRiwayat th:nth-child(9)  { min-width: 80px;  width: 80px; }   /* Bolos */
    #tabelRiwayat th:nth-child(10) { min-width: 120px; width: 120px; }  /* Kesepian */
    #tabelRiwayat th:nth-child(11) { min-width: 110px; width: 110px; }  /* Teman Dekat */
    #tabelRiwayat th:nth-child(12) { min-width: 125px; width: 125px; }  /* Keputusan */
    #tabelRiwayat th:nth-child(13) { min-width: 85px;  width: 85px; }   /* Aksi */

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead.thead-blue th {
        background: #1d3461;
        color: #fff;
        font-weight: 600;
        border-color: #172b52;
        padding: 12px 12px;
        font-size: 11px;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        white-space: nowrap;
        -webkit-font-smoothing: antialiased;
    }

    td {
        padding: 12px 12px;
        font-size: 13px;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        white-space: nowrap;
    }

    tr:last-child td { border-bottom: none; }
    tr:hover td { background: #f8fafc; }

    .text-center { text-align: center; }

    .name-cell {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .name-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 700;
        flex-shrink: 0;
        background: #eff6ff;
        color: #2563eb;
        border: 1px solid #dbeafe;
    }

    .name-text {
        font-weight: 600;
        color: #1e293b;
        text-transform: capitalize;
        font-size: 13px;
    }

    .name-sub {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 1px;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 5px 14px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
    }

    .badge-keputusan {
        font-size: 12px;
        padding: 4px 9px;
        white-space: nowrap;
        display: inline-block;
        border-radius: 3px;
        font-weight: 700;
        color: #fff;
    }

    .badge-keputusan.bk-0 { background-color: #28a745; }
    .badge-keputusan.bk-1 { background-color: #ffc107; color: #fff; }
    .badge-keputusan.bk-2 { background-color: #fd7e14; }
    .badge-keputusan.bk-3 { background-color: #dc3545; }

    .btn-hapus {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 5px 10px;
        background: #fff5f5;
        color: #e11d48;
        border: 1px solid #fecdd3;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.2s;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .btn-hapus:hover {
        background: #ffe4e6;
        color: #be123c;
        border-color: #fda4af;
    }

    .btn-hapus i { font-size: 12px; }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #64748b;
    }

    .empty-state i {
        font-size: 54px;
        color: #cbd5e1;
        display: block;
        margin-bottom: 14px;
    }

    .empty-state p { font-size: 14px; font-weight: 500; }

    /* PAGINATION */
    .pagination-wrap {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 18px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        flex-wrap: wrap;
        gap: 10px;
    }

    .page-info {
        font-size: 13px;
        color: #64748b;
        font-weight: 500;
    }

    .pagination-btns {
        display: flex;
        gap: 6px;
        align-items: center;
        flex-wrap: wrap;
    }

    .page-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 34px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        font-family: 'Plus Jakarta Sans', sans-serif;
        padding: 0 10px;
    }

    .page-btn:hover:not(:disabled) {
        background: #f0f6ff;
        border-color: #3b82f6;
        color: #3b82f6;
    }

    .page-btn.active {
        background: #1a3a6b;
        border-color: #1a3a6b;
        color: #fff;
    }

    .page-btn:disabled { opacity: 0.4; cursor: not-allowed; }

    @keyframes shake {
        0%   { transform: rotate(0) }
        15%  { transform: rotate(-6deg) }
        30%  { transform: rotate(6deg) }
        45%  { transform: rotate(-4deg) }
        60%  { transform: rotate(4deg) }
        75%  { transform: rotate(-2deg) }
        90%  { transform: rotate(2deg) }
        100% { transform: rotate(0) }
    }

    .stat-card:hover { animation: shake 0.5s ease; }

    @media(max-width:1100px) {
        .stat-grid { grid-template-columns: repeat(3, 1fr); }
    }

    @media(max-width:900px) {
        .main {
            grid-template-columns: 1fr;
            overflow: visible; /* biarkan normal di mobile, scroll sudah di wrapper */
        }
        .stat-grid { grid-template-columns: repeat(2, 1fr); }
        .section-header { flex-wrap: wrap; gap: 10px; }
    }
    </style>
</head>

<body>

    <?php
function inisial($nama) {
    $parts = explode(' ', trim($nama ?? ''));
    if (count($parts) >= 2 && !empty($parts[0]) && !empty($parts[1]))
        return strtoupper(substr($parts[0],0,1).substr($parts[1],0,1));
    return strtoupper(substr($nama ?? 'S', 0, 2));
}

function tampil_keputusan($keputusan) {
    $k = trim($keputusan ?? '');
    if ($k === '') return null;
    return intval($k);
}

function get_label_keputusan($v) {
    $map = [
        0 => 'Risiko Ringan',
        1 => 'Risiko Sedang',
        2 => 'Risiko Berat',
        3 => 'Risiko Sangat Berat'
    ];
    return $map[$v] ?? '—';
}

function render_kali($nilai)
{
    if ($nilai === '-' || $nilai === '' || $nilai === null) return '-';
    $n = intval($nilai);
    if ($n === 0) return '0';
    return htmlspecialchars($n) . ' <small class="text-muted">kali</small>';
}

function render_kesepian($nilai)
{
    if ($nilai === '-' || $nilai === '' || $nilai === null) return '-';
    $label = [
        '1' => 'Tidak Pernah',
        '2' => 'Jarang',
        '3' => 'Kadang-kadang',
        '4' => 'Sering',
    ];
    $n    = strval(intval($nilai));
    $teks = $label[$n] ?? '-';
    return htmlspecialchars($teks);
}

function render_orang($nilai)
{
    if ($nilai === '-' || $nilai === '' || $nilai === null) return '-';
    $n = intval($nilai);
    if ($n === 0) return '0';
    return htmlspecialchars($n) . ' <small class="text-muted">orang</small>';
}

function nilai_risiko_bullying($keputusan)
{
    $kep = intval(trim($keputusan));
    if ($kep >= 0 && $kep <= 3) {
        return strval($kep);
    }
    return '-';
}

function render_badge_bullying($nilai)
{
    $label = [
        '0' => 'Ringan',
        '1' => 'Sedang',
        '2' => 'Berat',
        '3' => 'Sangat Berat',
    ];
    if ($nilai === '-') return '<span style="color:#94a3b8;">—</span>';
    $teks = $label[$nilai] ?? $nilai;
    return '<span class="badge-keputusan bk-' . htmlspecialchars($nilai) . '">'
           . htmlspecialchars($nilai) . ' &ndash; ' . htmlspecialchars($teks)
           . '</span>';
}

$nama_guru = $nama_pengguna ?? '-';
$jabatan   = $jabatan       ?? '-';
$sekolah   = $sekolah       ?? '-';
$kelas     = $kelas         ?? '-';
$email     = $email         ?? '-';
$nip       = $nip           ?? '-';
$riwayat   = $riwayat       ?? [];
$foto      = $foto          ?? 'default.png';

if (!empty($riwayat)) {
    usort($riwayat, function($a,$b){
        $ta = is_object($a)?($a->tanggal??''):($a['tanggal']??'');
        $tb = is_object($b)?($b->tanggal??''):($b['tanggal']??'');
        return strtotime($tb)-strtotime($ta);
    });
}

$total=$ringan=$sedang=$berat=$sangat_berat=0;
$total = count($riwayat ?? []);

if (!empty($riwayat)) {
    foreach ($riwayat as $r) {
        $kep = is_object($r) ? ($r->keputusan) : ($r['keputusan']);
        $tampil_status = tampil_keputusan($kep);
        if ($tampil_status === null) continue;
        if ($tampil_status == 0) $ringan++;
        elseif($tampil_status == 1) $sedang++;
        elseif($tampil_status == 2) $berat++;
        elseif($tampil_status == 3) $sangat_berat++;
    }
}
?>

    <div class="topbar">
        <div class="topbar-brand">
            <div class="topbar-icon">
                <img src="<?= base_url('assets/img/sk.jpeg') ?>" alt="Logo" class="logo-custom">
            </div>
            <div class="topbar-title">SPK Bullying<span>Sistem Prediksi Bullying Siswa</span></div>
        </div>
        <div style="display:flex;gap:10px;align-items:center;">
            <a href="<?= base_url('profile') ?>" class="logout-btn" style="background:rgba(255,255,255,0.15);">
                <i class="ti ti-user-cog"></i> Profil & Password
            </a>
            <a href="<?= base_url('login/logout') ?>" class="logout-btn">
                <i class="ti ti-logout"></i> Logout
            </a>
        </div>
    </div>

    <div class="main">

        <div class="sidebar">
            <div class="profile-card">
                <div class="profile-header">

                    <div class="profile-avatar-wrap" onclick="triggerPhotoAdmin()">
                        <img id="admin-avatar-preview" src="<?= base_url('assets/img/profile/' . $foto) ?>"
                            alt="Foto Profil">
                        <div class="upload-overlay">
                            <i class="ti ti-camera"></i>
                            <span>Ubah Foto</span>
                        </div>
                    </div>
                    <input type="file" name="foto" id="adminPhotoInput" accept="image/*" style="display:none;"
                        onchange="previewAdminPhoto(event)">

                    <div class="profile-name"><?= htmlspecialchars($nama_guru) ?></div>
                    <div class="profile-role"><?= htmlspecialchars($jabatan) ?></div>
                </div>
                <div class="profile-body">
                    <div class="info-row">
                        <div class="info-icon"><i class="ti ti-building"></i></div>
                        <div>
                            <div class="info-label">Sekolah</div>
                            <div class="info-value"><?= htmlspecialchars($sekolah) ?></div>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-icon"><i class="ti ti-school"></i></div>
                        <div>
                            <div class="info-label">Kelas</div>
                            <div class="info-value"><?= htmlspecialchars($kelas) ?></div>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-icon"><i class="ti ti-mail"></i></div>
                        <div>
                            <div class="info-label">Email</div>
                            <div class="info-value"><?= htmlspecialchars($email) ?></div>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-icon"><i class="ti ti-id-badge"></i></div>
                        <div>
                            <div class="info-label">NIP</div>
                            <div class="info-value"><?= htmlspecialchars($nip) ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="dashboard-right">

            <div class="stat-grid">
                <div class="stat-card blue active" onclick="filterByStatus('all',this)">
                    <div class="stat-val"><?= $total ?></div>
                    <div class="stat-label">Total Prediksi</div>
                </div>
                <div class="stat-card green" onclick="filterByStatus('0',this)">
                    <div class="stat-val"><?= $ringan ?></div>
                    <div class="stat-label">Risiko Ringan</div>
                </div>
                <div class="stat-card yellow" onclick="filterByStatus('1',this)">
                    <div class="stat-val"><?= $sedang ?></div>
                    <div class="stat-label">Risiko Sedang</div>
                </div>
                <div class="stat-card orange" onclick="filterByStatus('2',this)">
                    <div class="stat-val"><?= $berat ?></div>
                    <div class="stat-label">Risiko Berat</div>
                </div>
                <div class="stat-card red" onclick="filterByStatus('3',this)">
                    <div class="stat-val"><?= $sangat_berat ?></div>
                    <div class="stat-label">Risiko Sangat Berat</div>
                </div>
            </div>

            <div class="riwayat-container">
                <div class="section-header">
                    <div>
                        <div class="section-title">Riwayat Hasil Prediksi</div>
                        <div class="section-sub" id="counterInfo"><?= $total ?> data siswa telah diprediksi</div>
                    </div>
                    <div class="section-actions">
                        <button type="button" class="btn-download" id="btnDownloadCSV">
                            <i class="ti ti-download"></i> Download
                        </button>
                        <a href="<?= base_url('prediksi/form') ?>" class="prediksi-btn-top">
                            <i class="ti ti-plus"></i> Tambah Prediksi Baru
                        </a>
                    </div>
                </div>

                <div class="search-bar">
                    <i class="ti ti-search"></i>
                    <input type="text" id="searchInput" placeholder="Cari nama atau hasil prediksi..."
                        onkeyup="jalankanFilterGabungan()">
                </div>

                <div class="mini-date-container">
                    <div class="mini-date-label">
                        <i class="ti ti-calendar-event"></i> Filter Tanggal:
                    </div>
                    <input type="date" id="dateFilterInput" class="mini-date-input"
                        onchange="filterOlehTanggal(this.value)">
                    <button id="calResetBtn" class="btn-reset-text" onclick="resetFilterTanggal()">
                        Reset
                    </button>
                </div>

                <div class="table-card">
                    <?php if (!empty($riwayat)): ?>
                    <div class="table-responsive-wrap">
                        <table id="tabelRiwayat">
                            <thead class="thead-blue">
                                <tr>
                                    <th class="text-center" style="width:50px;">No</th>
                                    <th class="text-center">Tanggal</th>
                                    <th>Nama Siswa</th>
                                    <th class="text-center">Usia Siswa</th>
                                    <th class="text-center">Jenis Kelamin</th>
                                    <th class="text-center">Intimidasi</th>
                                    <th class="text-center">Diserang</th>
                                    <th class="text-center">Berkelahi</th>
                                    <th class="text-center">Bolos</th>
                                    <th class="text-center">Kesepian</th>
                                    <th class="text-center">Teman Dekat</th>
                                    <th class="text-center">Keputusan</th>
                                    <th class="text-center" style="width:80px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($riwayat as $i => $row): ?>
                                <?php
              $nama_fix  = is_object($row)?($row->nama_siswa??'-'):($row['nama_siswa']??'-');
              $usia_fix  = is_object($row)?($row->usia_siswa??'-'):($row['usia_siswa']??'-');
              $tgl_fix   = is_object($row)?($row->tanggal??null):($row['tanggal']??null);
              $id_fix    = is_object($row)?($row->id??$row->id_prediksi??''):($row['id']??$row['id_prediksi']??'');
              $kep_fix   = is_object($row)?($row->keputusan??''):($row['keputusan']??'');
              $jk_val    = is_object($row)?($row->Jenis_kelamin??$row->jenis_kelamin??0):($row['Jenis_kelamin']??$row['jenis_kelamin']??0);
              $jk        = ($jk_val==1)?'Laki-laki':'Perempuan';
              $tampil    = tampil_keputusan($kep_fix);
              $label_kep = get_label_keputusan($tampil);
              $tgl_iso   = $tgl_fix ? date('Y-m-d', strtotime($tgl_fix)) : '';

              $intimidasi_val = is_object($row)?($row->Diintimidasi??'-'):($row['Diintimidasi']??'-');
              $diserang_val   = is_object($row)?($row->Diserang_fisik??'-'):($row['Diserang_fisik']??'-');
              $berkelahi_val  = is_object($row)?($row->Berkelahi_fisik??'-'):($row['Berkelahi_fisik']??'-');
              $bolos_val      = is_object($row)?($row->Bolos_sekolah??'-'):($row['Bolos_sekolah']??'-');
              $kesepian_val   = is_object($row)?($row->Kesepian??'-'):($row['Kesepian']??'-');
              $teman_val      = is_object($row)?($row->Teman_dekat??'-'):($row['Teman_dekat']??'-');

              $nilai_badge = nilai_risiko_bullying($kep_fix);
            ?>
                                <tr data-status="<?= ($tampil!==null)?$tampil:'' ?>"
                                    data-label-status="<?= strtolower($label_kep) ?>" data-tanggal="<?= $tgl_iso ?>">
                                    <td class="row-num text-center"><?= $i+1 ?></td>
                                    <td class="text-center"><?= $tgl_fix ? date('d/m/Y', strtotime($tgl_fix)) : '-' ?>
                                    </td>
                                    <td>
                                        <div class="name-cell">
                                            <div class="name-avatar"><?= inisial($nama_fix) ?></div>
                                            <div>
                                                <div class="name-text"><?= htmlspecialchars($nama_fix) ?></div>
                                                <div class="name-sub"><?= $jk ?> · <?= $usia_fix ?> thn</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center"><?= htmlspecialchars($usia_fix) ?></td>
                                    <td class="text-center"><?= $jk ?></td>
                                    <td class="text-center"><?= render_kali($intimidasi_val) ?></td>
                                    <td class="text-center"><?= render_kali($diserang_val) ?></td>
                                    <td class="text-center"><?= render_kali($berkelahi_val) ?></td>
                                    <td class="text-center"><?= render_kali($bolos_val) ?></td>
                                    <td class="text-center"><?= render_kesepian($kesepian_val) ?></td>
                                    <td class="text-center"><?= render_orang($teman_val) ?></td>
                                    <td class="text-center"><?= render_badge_bullying($nilai_badge) ?></td>
                                    <td class="text-center">
                                        <a href="<?= base_url('prediksi/hapus/'.$id_fix) ?>" class="btn-hapus"
                                            onclick="return confirm('Hapus data <?= htmlspecialchars($nama_fix) ?>?')">
                                            <i class="ti ti-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="pagination-wrap">
                        <div class="page-info" id="tabelInfoBawah">Menampilkan 1–<?= min(10,$total) ?> dari
                            <?= $total ?> data</div>
                        <div class="pagination-btns" id="paginasiWrap"></div>
                    </div>
                    <?php else: ?>
                    <div class="empty-state">
                        <i class="ti ti-database-off"></i>
                        <p>Belum ada data prediksi tersimpan.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
    // ── STATE ─────────────────────────────────────────────────────
    var selectedDateStr = null;
    var statusFilterAktif = 'all';
    var currentPage = 1;
    var ROWS_PER_PAGE = 10;
    var visibleRows = [];

    var namaBulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    // ── PAGINASI ──────────────────────────────────────────────────
    function renderPaginasi() {
        var totalHalaman = Math.ceil(visibleRows.length / ROWS_PER_PAGE);
        var wrap = document.getElementById('paginasiWrap');
        if (!wrap) return;
        wrap.innerHTML = '';

        if (totalHalaman < 1) totalHalaman = 1;

        var btnPrev = document.createElement('button');
        btnPrev.className = 'page-btn';
        btnPrev.innerHTML = '&laquo; Sebelumnya';
        btnPrev.disabled = (currentPage === 1);
        btnPrev.onclick = function() {
            if (currentPage > 1) { currentPage--; tampilHalaman(); }
        };
        wrap.appendChild(btnPrev);

        var range = [];
        for (var p = 1; p <= totalHalaman; p++) {
            if (p === 1 || p === totalHalaman || (p >= currentPage - 2 && p <= currentPage + 2)) {
                range.push(p);
            } else if (range[range.length - 1] !== '...') {
                range.push('...');
            }
        }

        range.forEach(function(item) {
            if (item === '...') {
                var span = document.createElement('span');
                span.textContent = '...';
                span.style.cssText = 'padding:0 4px;color:#94a3b8;font-size:13px;align-self:center;';
                wrap.appendChild(span);
            } else {
                (function(pg) {
                    var btn = document.createElement('button');
                    btn.className = 'page-btn' + (pg === currentPage ? ' active' : '');
                    btn.textContent = pg;
                    btn.onclick = function() { currentPage = pg; tampilHalaman(); };
                    wrap.appendChild(btn);
                })(item);
            }
        });

        var btnNext = document.createElement('button');
        btnNext.className = 'page-btn';
        btnNext.innerHTML = 'Berikutnya &raquo;';
        btnNext.disabled = (currentPage === totalHalaman);
        btnNext.onclick = function() {
            if (currentPage < totalHalaman) { currentPage++; tampilHalaman(); }
        };
        wrap.appendChild(btnNext);
    }

    function tampilHalaman() {
        var start = (currentPage - 1) * ROWS_PER_PAGE;
        var end = start + ROWS_PER_PAGE;

        visibleRows.forEach(function(row) { row.style.display = 'none'; });

        var nomor = start + 1;
        visibleRows.slice(start, end).forEach(function(row) {
            row.style.display = '';
            row.querySelector('.row-num').textContent = nomor++;
        });

        var totalHalaman = Math.ceil(visibleRows.length / ROWS_PER_PAGE);
        var infoStart = visibleRows.length === 0 ? 0 : start + 1;
        var infoEnd = Math.min(end, visibleRows.length);
        document.getElementById('tabelInfoBawah').textContent =
            'Menampilkan ' + infoStart + '–' + infoEnd + ' dari ' + visibleRows.length + ' data';

        renderPaginasi();
    }

    // ── FILTER GABUNGAN ───────────────────────────────────────────
    function jalankanFilterGabungan() {
        var kataKunci = document.getElementById('searchInput').value.toLowerCase().trim();
        var rows = document.querySelectorAll('#tabelRiwayat tbody tr');

        visibleRows = [];

        rows.forEach(function(row) {
            row.style.display = 'none';

            var nama = row.cells[2].querySelector('.name-text').textContent.toLowerCase();
            var status = row.getAttribute('data-status');
            var labelSts = row.getAttribute('data-label-status');
            var tglRow = row.getAttribute('data-tanggal');

            var cocokCari = !kataKunci || nama.includes(kataKunci) || status === kataKunci || labelSts.includes(kataKunci);
            var cocokCard = (statusFilterAktif === 'all' || status === statusFilterAktif);
            var cocokTanggal = !selectedDateStr || tglRow === selectedDateStr;

            if (cocokCari && cocokCard && cocokTanggal) visibleRows.push(row);
        });

        currentPage = 1;
        tampilHalaman();

        var info = visibleRows.length + ' data siswa ditampilkan';
        if (selectedDateStr) {
            var p = selectedDateStr.split('-');
            info += ' · Tanggal: ' + parseInt(p[2]) + ' ' + namaBulan[parseInt(p[1]) - 1] + ' ' + p[0];
        }
        document.getElementById('counterInfo').textContent = info;
    }

    // ── FILTER DATE ───────────────────────────────────────────────
    function filterOlehTanggal(val) {
        if (!val) { resetFilterTanggal(); return; }
        selectedDateStr = val;
        document.getElementById('calResetBtn').style.display = 'inline-flex';
        jalankanFilterGabungan();
    }

    function resetFilterTanggal() {
        selectedDateStr = null;
        document.getElementById('dateFilterInput').value = '';
        document.getElementById('calResetBtn').style.display = 'none';
        jalankanFilterGabungan();
    }

    // ── FILTER STAT CARD ──────────────────────────────────────────
    function filterByStatus(status, element) {
        document.querySelectorAll('.stat-card').forEach(function(c) { c.classList.remove('active'); });
        element.classList.add('active');
        statusFilterAktif = status;
        jalankanFilterGabungan();
    }

    // ── DOWNLOAD CSV ──────────────────────────────────────────────
    function downloadTabelCSV() {
        var headers = [
            'No', 'Tanggal', 'Nama Siswa', 'Usia Siswa', 'Jenis Kelamin',
            'Intimidasi', 'Diserang', 'Berkelahi', 'Bolos', 'Kesepian',
            'Teman Dekat', 'Keputusan'
        ];

        if (!visibleRows || visibleRows.length === 0) {
            alert('Tidak ada data untuk diunduh.');
            return;
        }

        function bersihkanTeks(teks) {
            teks = (teks === null || teks === undefined ? '' : String(teks)).replace(/\s+/g, ' ').trim();
            return '"' + teks.replace(/"/g, '""') + '"';
        }

        function ambilTeksSel(row, index, fallbackSelector) {
            var cell = row.cells[index];
            if (!cell) return '';
            if (fallbackSelector) {
                var el = cell.querySelector(fallbackSelector);
                if (el) return el.textContent;
            }
            return cell.textContent;
        }

        try {
            var rowsData = visibleRows.map(function(row, idx) {
                return [
                    idx + 1,
                    ambilTeksSel(row, 1),
                    ambilTeksSel(row, 2, '.name-text'),
                    ambilTeksSel(row, 3),
                    ambilTeksSel(row, 4),
                    ambilTeksSel(row, 5),
                    ambilTeksSel(row, 6),
                    ambilTeksSel(row, 7),
                    ambilTeksSel(row, 8),
                    ambilTeksSel(row, 9),
                    ambilTeksSel(row, 10),
                    ambilTeksSel(row, 11)
                ].map(bersihkanTeks).join(',');
            });

            var csvContent = '\uFEFF' + headers.map(bersihkanTeks).join(',') + '\r\n' + rowsData.join('\r\n');
            var blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            var tanggalFile = new Date().toISOString().slice(0, 10);
            var namaFile = 'riwayat_prediksi_bullying_' + tanggalFile + '.csv';

            if (window.navigator && window.navigator.msSaveOrOpenBlob) {
                window.navigator.msSaveOrOpenBlob(blob, namaFile);
                return;
            }

            var url = URL.createObjectURL(blob);
            var link = document.createElement('a');
            link.style.display = 'none';
            link.href = url;
            link.download = namaFile;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            setTimeout(function() { URL.revokeObjectURL(url); }, 1000);
        } catch (err) {
            console.error('Gagal membuat file CSV:', err);
            alert('Terjadi kesalahan saat membuat file unduhan.');
        }
    }

    var btnDownloadCSV = document.getElementById('btnDownloadCSV');
    if (btnDownloadCSV) btnDownloadCSV.addEventListener('click', downloadTabelCSV);

    // ── FOTO PROFIL ───────────────────────────────────────────────
    function triggerPhotoAdmin() {
        document.getElementById('adminPhotoInput').click();
    }

    function previewAdminPhoto(event) {
        const file = event.target.files[0];
        if (file && file.size > 10240 * 1024) {
            alert("Ukuran file terlalu besar! Maksimal 10MB.");
            event.target.value = "";
            return;
        }
        const reader = new FileReader();
        reader.onload = function() {
            document.getElementById('admin-avatar-preview').src = reader.result;
        };
        reader.readAsDataURL(file);
    }

    // ── INISIALISASI ──────────────────────────────────────────────
    jalankanFilterGabungan();
    </script>
</body>

</html>