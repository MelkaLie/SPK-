<?php
/**
 * View: tabel.php
 * Menampilkan tabel entropy & gain hasil proses mining C4.5
 *
 * Format data dari hitung_gain() di Model_mining:
 * [
 * 'nama_atribut' => 'Kesepian',
 * 'kondisi1'     => "Kesepian = 'Kadang-kadang'",
 * 'kondisi2'     => "Kesepian = 'Tidak Pernah'",
 * ...
 * 'rendah1'      => n, 'sedang1' => n, 'tinggi1' => n,
 * 'sangat_tinggi1' => n, 'jml1' => n, 'ent1' => n,
 * 'rendah2'      => n, ...
 * 'jml_total'    => n,
 * 'gain'         => 0.123456
 * ]
 */

// Daftar key gain atribut — disesuaikan agar toleran terhadap variasi nama variabel usia
$atribut_keys = [
    'kesepian'        => 'gain_kesepian',
    'jenis_kelamin'   => 'gain_jk',
    'usia_siswa'            => isset($gain_usia) ? 'gain_usia' : 'gain_usia_siswa', 
    'diserang_fisik'  => 'gain_diserang',
    'berkelahi_fisik' => 'gain_berkelahi',
    'diintimidasi'    => 'gain_diintimidasi',
    'bolos_sekolah'   => 'gain_bolos',
    'teman_dekat'     => 'gain_teman',
];

// Helper: ambil cabang dari flat array hasil hitung_gain()
if (!function_exists('parse_cabang')) {
    function parse_cabang($gain_data) {
        $cabang = [];
        $i = 1;
        while (isset($gain_data["kondisi$i"])) {
            $cabang[] = [
                'kondisi'      => $gain_data["kondisi$i"]      ?? '-',
                'jml'          => $gain_data["jml$i"]          ?? 0,
                'ringan'       => $gain_data["ringan$i"]       ?? 0,
                'sedang'       => $gain_data["sedang$i"]       ?? 0,
                'berat'       => $gain_data["berat$i"]       ?? 0,
                'sangatberat' => $gain_data["sangat_berat$i"] ?? 0,
                'entropy'      => $gain_data["ent$i"]          ?? 0,
            ];
            $i++;
        }
        return $cabang;
    }
}
?>

<table class="table table-bordered table-striped table-hover table-sm">
    <thead class="text-center">

        <?php if (!empty($kasus)): ?>
        <tr>
            <th colspan="10" class="bg-light">
                <strong class="text-danger">Cabang : <?= htmlspecialchars($kasus); ?></strong>
            </th>
        </tr>
        <?php endif; ?>

        <tr>
            <th rowspan="2" style="vertical-align:middle;">Atribut</th>
            <th rowspan="2" style="vertical-align:middle;">Nilai Atribut</th>
            <th colspan="6">Jumlah</th>
            <th rowspan="2" style="vertical-align:middle;">Entropy</th>
            <th rowspan="2" style="vertical-align:middle;">Information Gain</th>
        </tr>
        <tr>
            <th>Total Data</th>
            <th>Risiko ringan</th>
            <th>Risiko Sedang</th>
            <th>Risiko berat</th>
            <th>Risiko Sangat berat</th>
            <th>&nbsp;</th>
        </tr>
    </thead>

    <tbody>

        <tr class="table-primary">
            <td colspan="2" class="text-center font-weight-bold">Total</td>
            <td class="text-center"><?= $jumlahdata            ?? 0; ?></td>
            <td class="text-center"><?= $risiko_ringan        ?? 0; ?></td>
            <td class="text-center"><?= $risiko_sedang         ?? 0; ?></td>
            <td class="text-center"><?= $risiko_berat         ?? 0; ?></td>
            <td class="text-center"><?= $risiko_sangat_berat  ?? 0; ?></td>
            <td class="text-center">—</td>
            <td class="text-center font-weight-bold"><?= $entropy_all ?? 0; ?></td>
            <td class="text-center">—</td>
        </tr>

        <?php foreach ($atribut_keys as $label => $key):

            // Cek apakah variabel dinamis ($gain_kesepian, $gain_usia, dll) ada dan berbentuk array
            if (empty($$key) || !is_array($$key)) continue;

            $gain_data    = $$key;
            
            // Paksa nama tampilan jika labelnya adalah usia agar seragam
            if ($label === 'usia') {
                $gain_data['nama_atribut'] = 'Usia';
            }

            $nama_atribut = $gain_data['nama_atribut'] ?? $label;
            $gain_val     = $gain_data['gain']         ?? 0;
            $cabang_list  = parse_cabang($gain_data);

            if (empty($cabang_list)) continue;

            $total_cabang = count($cabang_list);
        ?>

        <?php foreach ($cabang_list as $idx => $cab):
            $is_last = ($idx === $total_cabang - 1);
        ?>
        <tr>
            <?php if ($idx === 0): ?>
            <td class="text-center align-middle font-weight-bold" rowspan="<?= $total_cabang; ?>">
                <?= htmlspecialchars($nama_atribut); ?>
            </td>
            <?php endif; ?>

            <td class="text-center">
                <small><?= htmlspecialchars($cab['kondisi'] ?? '-'); ?></small>
            </td>
            <td class="text-center"><?= $cab['jml']          ?? 0; ?></td>
            <td class="text-center"><?= $cab['ringan']       ?? 0; ?></td>
            <td class="text-center"><?= $cab['sedang']       ?? 0; ?></td>
            <td class="text-center"><?= $cab['berat']       ?? 0; ?></td>
            <td class="text-center"><?= $cab['sangatberat'] ?? 0; ?></td>
            <td class="text-center">—</td>
            <td class="text-center"><?= $cab['entropy']      ?? 0; ?></td>

            <td class="text-center font-weight-bold <?= $is_last ? 'text-success' : ''; ?>">
                <?= $is_last ? number_format($gain_val, 6) : ''; ?>
            </td>
        </tr>
        <?php endforeach; ?>

        <tr>
            <td colspan="10" class="p-0" style="border:none; height:4px; background:#f8f9fa;"></td>
        </tr>

        <?php endforeach; ?>

        <?php if (!empty($infogain) && !empty($infogain['atribut'])): ?>
        <tr class="table-warning">
            <td colspan="10" class="text-center">
                <strong class="text-danger">
                    Atribut Terpilih = <?= htmlspecialchars($infogain['atribut']); ?>,
                    dengan Nilai Gain = <?= htmlspecialchars($infogain['max_gain']); ?>
                </strong>
            </td>
        </tr>
        <?php endif; ?>

        <?php if (!empty($keputusan)): ?>
        <tr class="table-success">
            <td colspan="10" class="text-center">
                <strong>
                    Cabang = <?= htmlspecialchars($parent ?? '-'); ?> →
                    Menghasilkan Keputusan :
                </strong>
                <strong class="text-danger">
                    <?= strtoupper(htmlspecialchars($keputusan)); ?>
                </strong>
            </td>
        </tr>
        <?php endif; ?>

    </tbody>
</table>