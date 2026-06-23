<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Prediksi Bullying</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f0f4f8;
            min-height: 100vh;
            padding: 40px 16px;
        }

        .wrap { max-width: 1200px; margin: 0 auto; }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .page-title { display: flex; align-items: center; gap: 12px; }

        .page-title-icon {
            width: 44px; height: 44px;
            background: #1a56a8;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
        }

        .page-title-icon i { font-size: 22px; color: #fff; }

        .page-title h1 { font-size: 18px; font-weight: 600; color: #1e2e4a; }
        .page-title p  { font-size: 12px; color: #3b5280; margin-top: 2px; }

        .btn-new {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 10px 20px;
            background: #1a56a8; color: #fff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px; font-weight: 600;
            border: none; border-radius: 8px;
            cursor: pointer; text-decoration: none;
            transition: background 0.15s;
        }
        .btn-new:hover { background: #124082; }
        .btn-new i { font-size: 16px; }

        .card {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06), 0 4px 24px rgba(0,0,0,0.06);
            overflow: hidden;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table { width: 100%; border-collapse: collapse; min-width: 1100px; }

        thead { background: #1a56a8; }

        thead th {
            padding: 13px 14px;
            font-size: 11px; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.05em;
            color: rgba(255,255,255,0.85);
            text-align: left; white-space: nowrap;
        }

        .text-center { text-align: center; }

        tbody tr { border-bottom: 1px solid #e8f0fe; transition: background 0.1s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #f0f6ff; }

        tbody td {
            padding: 11px 14px;
            font-size: 13px; color: #1e2e4a;
            vertical-align: middle;
        }

        .text-muted { color: #6c757d; font-size: 12px; }

        /* Badge status keputusan yang sudah diperbaiki warnanya */
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 99px;
            font-size: 11px; font-weight: 600;
            white-space: nowrap;
        }

        .badge-ringan   { background: #e6f4ea; color: #137333; border: 1px solid #ceead6; } /* Hijau murni untuk Ringan */
        .badge-sedang   { background: #fef7e0; color: #b06000; border: 1px solid #feebc8; } /* Kuning/Orange untuk Sedang */
        .badge-berat    { background: #fce8e6; color: #c5221f; border: 1px solid #fad2cf; } /* Merah tipis untuk Berat */
        .badge-sangat   { background: #fce8e6; color: #c5221f; border: 1px solid #fad2cf; } /* Merah tebal */
        .badge-default  { background: #f0f6ff; color: #3b5280; }

        .btn-hapus {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 5px 11px;
            background: #fff5f5; color: #A32D2D;
            border: 1px solid #f7c1c1; border-radius: 6px;
            font-size: 12px; font-weight: 500;
            font-family: 'Plus Jakarta Sans', sans-serif;
            cursor: pointer; text-decoration: none;
            transition: background 0.15s;
        }
        .btn-hapus:hover { background: #FCEBEB; }
        .btn-hapus i { font-size: 14px; }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #3b5280;
        }
        .empty-state i { font-size: 48px; color: #bfdbfe; display: block; margin-bottom: 12px; }
        .empty-state p { font-size: 14px; }
    </style>
</head>
<body>

<?php
// ====== HELPER RENDER DATA SINKRON ======

function dapatkan_angka_keputusan($keputusan) {
    $k = trim($keputusan ?? '');
    if ($k === '') return null;

    $angka_saja = filter_var($k, FILTER_SANITIZE_NUMBER_INT);
    if ($angka_saja !== '') {
        return intval($angka_saja);
    }

    $k_cek = strtoupper($k);
    if (strpos($k_cek, 'SANGAT') !== false) return 3;
    if (strpos($k_cek, 'BERAT') !== false) return 2;
    if (strpos($k_cek, 'SEDANG') !== false) return 1;
    if (strpos($k_cek, 'RINGAN') !== false) return 0;

    return null;
}

function render_badge_riwayat($keputusan_raw) {
    $nilai = dapatkan_angka_keputusan($keputusan_raw);
    if ($nilai === null) {
        return '<span class="badge badge-default">—</span>';
    }

    $map = [
        0 => ['class' => 'badge-ringan', 'teks' => '0 - Ringan'],
        1 => ['class' => 'badge-sedang', 'teks' => '1 - Sedang'],
        2 => ['class' => 'badge-berat',  'teks' => '2 - Berat'],
        3 => ['class' => 'badge-sangat', 'teks' => '3 - Sangat Berat'],
    ];

    $res = $map[$nilai] ?? ['class' => 'badge-default', 'teks' => $keputusan_raw];
    return '<span class="badge ' . $res['class'] . '">' . htmlspecialchars($res['teks']) . '</span>';
}

function render_kali($nilai) {
    if ($nilai === '-' || $nilai === '' || $nilai === null) return '-';
    $n = intval($nilai);
    if ($n === 0) return '0';
    return htmlspecialchars($n) . ' <span class="text-muted">kali</span>';
}

function render_kesepian($nilai) {
    if ($nilai === '-' || $nilai === '' || $nilai === null) return '-';
    $label = [
        '1' => 'Tidak Pernah',
        '2' => 'Jarang',
        '3' => 'Kadang-kadang',
        '4' => 'Sering',
    ];
    $n = strval(intval($nilai));
    return htmlspecialchars($label[$n] ?? $nilai);
}

function render_orang($nilai) {
    if ($nilai === '-' || $nilai === '' || $nilai === null) return '-';
    $n = intval($nilai);
    if ($n === 0) return '0';
    return htmlspecialchars($n) . ' <span class="text-muted">orang</span>';
}
?>

<div class="wrap">

    <div class="page-header">
        <div class="page-title">
            <div class="page-title-icon">
                <i class="ti ti-history"></i>
            </div>
            <div>
                <h1>Riwayat Prediksi</h1>
                <p>Semua hasil prediksi bullying dari tabel tb_proses</p>
            </div>
        </div>
        <a href="<?= base_url('prediksi') ?>" class="btn-new">
            <i class="ti ti-plus"></i> Prediksi Baru
        </a>
    </div>

    <div class="card">
        <?php if (!empty($riwayat)): ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th class="text-center" style="width: 50px;">No</th>
                        <th class="text-center">Tanggal</th>
                        <th>Nama Siswa</th>
                        <th class="text-center">Usia siswa</th>
                        <th class="text-center">Jenis Kelamin</th>
                        <th class="text-center">Intimidasi</th>
                        <th class="text-center">Diserang Fisik</th>
                        <th class="text-center">Berkelahi Fisik</th>
                        <th class="text-center">Bolos Sekolah</th>
                        <th class="text-center">Kesepian</th>
                        <th class="text-center">Teman Dekat</th>
                        <th class="text-center">Keputusan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($riwayat as $i => $row): ?>
                    <?php 
                        $jk_raw = $row->Jenis_kelamin ?? '';
                        if ($jk_raw == '1' || strtolower($jk_raw) == 'laki-laki') {
                            $jk = 'Laki-laki';
                        } elseif ($jk_raw == '0' || strtolower($jk_raw) == 'perempuan') {
                            $jk = 'Perempuan';
                        } else {
                            $jk = '-';
                        }
                    ?>
                    <tr>
                        <td class="text-center"><?= $i + 1 ?></td>
                        <td class="text-center"><?= date('d/m/Y', strtotime($row->tanggal)) ?></td>
                        <td><strong><?= htmlspecialchars(strtoupper($row->nama_siswa ?: '-')) ?></strong></td>
                        <td class="text-center"><?= htmlspecialchars($row->usia_siswa ?: '-') ?></td>
                        <td class="text-center"><?= $jk ?></td>
                        <td class="text-center"><?= render_kali($row->Diintimidasi) ?></td>
                        <td class="text-center"><?= render_kali($row->Diserang_fisik) ?></td>
                        <td class="text-center"><?= render_kali($row->Berkelahi_fisik) ?></td>
                        <td class="text-center"><?= render_kali($row->Bolos_sekolah) ?></td>
                        <td class="text-center"><?= render_kesepian($row->Kesepian) ?></td>
                        <td class="text-center"><?= render_orang($row->Teman_dekat) ?></td>
                        <td class="text-center">
                            <?= render_badge_riwayat($row->keputusan) ?>
                        </td>
                        <td class="text-center">
                            <a href="<?= base_url('prediksi/hapus/' . $row->id) ?>"
                               class="btn-hapus"
                               onclick="return confirm('Hapus data <?= htmlspecialchars($row->nama_siswa) ?>?')">
                                <i class="ti ti-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="ti ti-database-off"></i>
            <p>Belum ada data prediksi tersimpan.</p>
        </div>
        <?php endif; ?>
    </div>

</div>

</body>
</html>