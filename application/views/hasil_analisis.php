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

    .card-header-blue .badge-total {
        background: rgba(255, 255, 255, 0.2);
        color: #fff;
        font-size: 12px;
        font-weight: 600;
        border-radius: 99px;
        padding: 2px 10px;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .table thead.thead-blue th {
        background: #1d3461;
        color: #fff;
        font-weight: 600;
        border-color: #172b52;
        white-space: nowrap;
        -webkit-font-smoothing: antialiased;
    }

    .tbl-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .tbl-toolbar .tbl-show-info {
        font-size: 13px;
        color: #6c757d;
    }

    .tbl-search-wrap {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: #495057;
        font-weight: 500;
    }

    .tbl-search-wrap input {
        border: 1px solid #ced4da;
        border-radius: 6px;
        padding: 5px 10px;
        font-size: 13px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
        min-width: 220px;
    }

    .tbl-search-wrap input:focus {
        border-color: #1d3461;
        box-shadow: 0 0 0 2px rgba(29, 52, 97, .15);
    }

    .tbl-length-wrap {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: #495057;
    }

    .tbl-length-wrap select {
        border: 1px solid #ced4da;
        border-radius: 6px;
        padding: 4px 8px;
        font-size: 13px;
        outline: none;
    }

    .tbl-pagination {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .tbl-pagination button {
        border: 1px solid #dee2e6;
        background: #fff;
        color: #495057;
        border-radius: 6px;
        padding: 5px 12px;
        font-size: 13px;
        cursor: pointer;
        transition: all .15s;
        line-height: 1.4;
    }

    .tbl-pagination button:hover:not(:disabled) {
        background: #e8ecf5;
        border-color: #1d3461;
        color: #1d3461;
    }

    .tbl-pagination button.active {
        background: #1d3461;
        border-color: #1d3461;
        color: #fff;
        font-weight: 600;
    }

    .tbl-pagination button:disabled {
        opacity: .45;
        cursor: not-allowed;
    }

    .badge-keputusan {
        font-size: 12px;
        padding: 5px 10px;
        white-space: nowrap;
        display: inline-block;
    }

    .badge-keputusan-orange {
        background-color: #fd7e14;
        color: #fff;
    }

    .badge-warning.badge-keputusan {
        color: #fff;
    }
    </style>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card"
                        style="border-top:3px solid #1d3461; border-radius:10px; box-shadow:0 2px 16px rgba(29,52,97,0.10);">
                        <div class="card-header-blue">
                            <h3 class="card-title">
                                <i class="fas fa-table" style="opacity:.85"></i>
                                List Tabel Hasil Analisis
                                <span class="badge-total">Total Data: <?= $db_total ?? 0; ?></span>
                            </h3>
                            <div class="btn-group">
                                <a class="btn btn-sm btn-light btn-flat"
                                    href="<?= base_url('hasil_analisis/download'); ?>"
                                    style="color:#1d3461; font-weight:600;">
                                    <i class="fas fa-download"></i> Download
                                </a>
                            </div>
                        </div>

                        <div class="card-body">

                            <div class="tbl-toolbar mb-2">
                                <div class="tbl-length-wrap">
                                    Tampilkan
                                    <select id="tbl-per-page">
                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                    </select>
                                    data
                                </div>
                                <div class="tbl-search-wrap">
                                    Cari:
                                    <input type="text" id="tbl-search" placeholder="Ketik untuk mencari...">
                                </div>
                            </div>

                            <div class="table-responsive p-0">
                                <table id="tbl-main" class="table table-hover table-bordered mb-0"
                                    style="min-width:1080px;">
                                    <thead class="thead-blue">
                                        <tr>
                                            <th class="text-center">No</th>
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
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbl-body">
                                        <?php if (isset($get_proses) && !empty($get_proses)): ?>
                                        <?php $no = 1; foreach ($get_proses as $data): ?>
                                        <?php
                                                // =====================================================
                                                // FIX: DB sekarang menyimpan 0-3 langsung (tidak -1)
                                                // =====================================================
                                                $keputusan_db = trim($data['keputusan'] ?? '');
                                                $nilai        = nilai_risiko_bullying($keputusan_db);

                                                $nama_siswa = !empty(trim($data['nama_siswa'] ?? '')) ? $data['nama_siswa'] : '-';
                                                $usia_siswa = !empty(trim($data['usia_siswa'] ?? '')) ? $data['usia_siswa'] : '-';
                                                $jk_raw     = $data['Jenis_kelamin'] ?? '';
                                                if ($jk_raw == '1' || strtolower($jk_raw) == 'laki-laki') {
                                                    $jk = 'Laki-laki';
                                                } elseif ($jk_raw == '0' || strtolower($jk_raw) == 'perempuan') {
                                                    $jk = 'Perempuan';
                                                } else {
                                                    $jk = '-';
                                                }
                                            ?>
                                        <tr>
                                            <td class="text-center"><?= $no++; ?></td>
                                            <td class="text-center">
                                                <?= isset($data['tanggal']) ? mediumdate_indo($data['tanggal']) : '-'; ?>
                                            </td>
                                            <td><?= htmlspecialchars(strtoupper($nama_siswa)); ?></td>
                                            <td class="text-center"><?= htmlspecialchars($usia_siswa); ?></td>
                                            <td class="text-center"><?= $jk; ?></td>
                                            <td class="text-center"><?= render_kali($data['Diintimidasi'] ?? '-'); ?>
                                            </td>
                                            <td class="text-center"><?= render_kali($data['Diserang_fisik'] ?? '-'); ?>
                                            </td>
                                            <td class="text-center"><?= render_kali($data['Berkelahi_fisik'] ?? '-'); ?>
                                            </td>
                                            <td class="text-center"><?= render_kali($data['Bolos_sekolah'] ?? '-'); ?>
                                            </td>
                                            <td class="text-center"><?= render_kesepian($data['Kesepian'] ?? '-'); ?>
                                            </td>
                                            <td class="text-center"><?= render_orang($data['Teman_dekat'] ?? '-'); ?>
                                            </td>
                                            <td class="text-center"><?= render_badge_bullying($nilai); ?></td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-danger btn-xs" data-toggle="modal"
                                                    data-target="#modal-hapus-<?= $data['id']; ?>">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                        <?php else: ?>
                                        <tr id="tbl-empty">
                                            <td colspan="13" class="text-center text-muted py-3">
                                                <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                                Belum ada data.
                                            </td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="tbl-toolbar mt-3">
                                <div class="tbl-show-info" id="tbl-info">Menampilkan 0 data</div>
                                <div class="tbl-pagination" id="tbl-pagination"></div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal Hapus -->
<?php if (isset($get_proses) && !empty($get_proses)): ?>
<?php foreach ($get_proses as $data): ?>
<div class="modal fade" id="modal-hapus-<?= $data['id']; ?>">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h4 class="modal-title text-white">
                    <i class="fas fa-exclamation-triangle"></i> Konfirmasi Hapus
                </h4>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form action="<?= base_url('hasil_analisis/hapusdata'); ?>" method="post">
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus data berikut?</p>
                    <table class="table table-sm table-bordered">
                        <tr>
                            <th width="40%">Nama Siswa</th>
                            <td><?= htmlspecialchars(strtoupper($data['nama_siswa'] ?? '-')); ?></td>
                        </tr>
                        <tr>
                            <th>Tanggal</th>
                            <td><?= isset($data['tanggal']) ? mediumdate_indo($data['tanggal']) : '-'; ?></td>
                        </tr>
                        <tr>
                            <th>Hasil</th>
                            <td>
                                <?php
                                        $h_modal = trim($data['keputusan'] ?? '');
                                        $n_modal = nilai_risiko_bullying($h_modal);
                                        echo render_badge_bullying($n_modal);
                                    ?>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer justify-content-between">
                    <input type="hidden" name="id" value="<?= $data['id']; ?>">
                    <button type="button" class="btn btn-default" data-dismiss="modal">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>
<?php endif; ?>

<!-- Pagination & Search JS -->
<script>
(function() {
    var allRows = [];
    var filtered = [];
    var currentPage = 1;
    var perPage = 10;

    var tbody = document.getElementById('tbl-body');
    var searchInput = document.getElementById('tbl-search');
    var perPageSel = document.getElementById('tbl-per-page');
    var infoEl = document.getElementById('tbl-info');
    var paginEl = document.getElementById('tbl-pagination');

    var rows = tbody.querySelectorAll('tr');
    rows.forEach(function(tr) {
        if (!tr.id || tr.id !== 'tbl-empty') {
            allRows.push(tr);
        }
    });

    function getSearchText(tr) {
        return tr.innerText.toLowerCase();
    }

    function applyFilter() {
        var q = searchInput ? searchInput.value.toLowerCase().trim() : '';
        filtered = allRows.filter(function(tr) {
            return q === '' || getSearchText(tr).indexOf(q) !== -1;
        });
        currentPage = 1;
        render();
    }

    function render() {
        var total = filtered.length;
        var totalPages = Math.max(1, Math.ceil(total / perPage));
        if (currentPage > totalPages) currentPage = totalPages;

        var start = (currentPage - 1) * perPage;
        var end = Math.min(start + perPage, total);

        allRows.forEach(function(tr) {
            tr.style.display = 'none';
        });

        if (total === 0) {
            var empty = document.getElementById('tbl-empty');
            if (empty) {
                empty.style.display = '';
            } else {
                var emptyTr = document.createElement('tr');
                emptyTr.id = 'tbl-empty-dyn';
                emptyTr.innerHTML =
                    '<td colspan="13" class="text-center text-muted py-3"><i class="fas fa-search fa-2x d-block mb-2"></i>Data tidak ditemukan.</td>';
                tbody.appendChild(emptyTr);
            }
        } else {
            var dynEmpty = document.getElementById('tbl-empty-dyn');
            if (dynEmpty) dynEmpty.remove();
            var empty2 = document.getElementById('tbl-empty');
            if (empty2) empty2.style.display = 'none';

            for (var i = start; i < end; i++) {
                filtered[i].style.display = '';
            }
        }

        if (total === 0) {
            infoEl.textContent = 'Tidak ada data yang ditemukan';
        } else {
            infoEl.textContent = 'Menampilkan ' + (start + 1) + '\u2013' + end + ' dari ' + total + ' data';
        }

        renderPagination(totalPages);
    }

    function renderPagination(totalPages) {
        paginEl.innerHTML = '';

        function makeBtn(label, page, isActive, isDisabled) {
            var btn = document.createElement('button');
            btn.innerHTML = label;
            if (isActive) btn.classList.add('active');
            if (isDisabled) btn.disabled = true;
            btn.addEventListener('click', function() {
                if (!isDisabled && !isActive) {
                    currentPage = page;
                    render();
                }
            });
            return btn;
        }

        paginEl.appendChild(makeBtn('&laquo; Sebelumnya', currentPage - 1, false, currentPage === 1));

        var startPage = Math.max(1, currentPage - 2);
        var endPage = Math.min(totalPages, startPage + 4);
        if (endPage - startPage < 4) startPage = Math.max(1, endPage - 4);

        for (var p = startPage; p <= endPage; p++) {
            paginEl.appendChild(makeBtn(p, p, p === currentPage, false));
        }

        paginEl.appendChild(makeBtn('Berikutnya &raquo;', currentPage + 1, false, currentPage === totalPages));
    }

    if (searchInput) {
        searchInput.addEventListener('input', applyFilter);
    }
    if (perPageSel) {
        perPageSel.addEventListener('change', function() {
            perPage = parseInt(this.value);
            currentPage = 1;
            render();
        });
    }

    if (allRows.length > 0) {
        filtered = allRows.slice();
        render();
    }
})();
</script>

<?php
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

// =====================================================
// FIX: DB sekarang menyimpan 0-3 langsung
// Tidak perlu dikurangi 1 lagi
// =====================================================
function nilai_risiko_bullying($keputusan)
{
    $kep = intval(trim($keputusan));
    if ($kep >= 0 && $kep <= 3) {
        return strval($kep); // langsung pakai nilainya
    }
    return '-';
}

function render_badge_bullying($nilai)
{
    $warna = [
        '0' => 'success',
        '1' => 'warning',
        '2' => 'orange',
        '3' => 'danger',
    ];
    $label = [
        '0' => 'Ringan',
        '1' => 'Sedang',
        '2' => 'Berat',
        '3' => 'Sangat Berat',
    ];
    if ($nilai === '-') return '-';
    $badge = $warna[$nilai] ?? 'secondary';
    $teks  = $label[$nilai] ?? $nilai;
    $kelas_tambahan = ($badge === 'orange') ? 'badge-keputusan-orange' : 'badge-' . $badge;
    return '<span class="badge ' . $kelas_tambahan . ' badge-keputusan">'
           . htmlspecialchars($nilai) . ' &ndash; ' . htmlspecialchars($teks)
           . '</span>';
}
?>