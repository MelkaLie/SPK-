<div class="content-wrapper">
    <?php $this->load->view('template/breadcumb'); ?>

    <style>
    .card-header-blue {
        background: #1d3461; border-radius: 8px 8px 0 0;
        padding: 14px 20px; display: flex;
        align-items: center; justify-content: space-between;
    }
    .card-header-blue .card-title {
        color: #fff; font-size: 15px; font-weight: 700; margin: 0;
        display: flex; align-items: center; gap: 8px; -webkit-font-smoothing: antialiased;
    }
    .card-header-blue .badge-total {
        background: rgba(255,255,255,0.2); color: #fff; font-size: 12px;
        font-weight: 600; border-radius: 99px; padding: 2px 10px;
        border: 1px solid rgba(255,255,255,0.3);
    }
    .table thead.thead-blue th {
        background: #1d3461; color: #fff; font-weight: 600;
        border-color: #172b52; white-space: nowrap; -webkit-font-smoothing: antialiased;
    }
    .tbl-toolbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; }
    .tbl-toolbar .tbl-show-info { font-size: 13px; color: #6c757d; }
    .tbl-search-wrap { display: flex; align-items: center; gap: 6px; font-size: 13px; color: #495057; font-weight: 500; }
    .tbl-search-wrap input {
        border: 1px solid #ced4da; border-radius: 6px; padding: 5px 10px;
        font-size: 13px; outline: none; transition: border-color .2s, box-shadow .2s; min-width: 220px;
    }
    .tbl-search-wrap input:focus { border-color: #1d3461; box-shadow: 0 0 0 2px rgba(29,52,97,.15); }
    .tbl-length-wrap { display: flex; align-items: center; gap: 6px; font-size: 13px; color: #495057; }
    .tbl-length-wrap select { border: 1px solid #ced4da; border-radius: 6px; padding: 4px 8px; font-size: 13px; outline: none; }
    .tbl-pagination { display: flex; align-items: center; gap: 4px; }
    .tbl-pagination button {
        border: 1px solid #dee2e6; background: #fff; color: #495057;
        border-radius: 6px; padding: 5px 12px; font-size: 13px;
        cursor: pointer; transition: all .15s; line-height: 1.4;
    }
    .tbl-pagination button:hover:not(:disabled) { background: #e8ecf5; border-color: #1d3461; color: #1d3461; }
    .tbl-pagination button.active { background: #1d3461; border-color: #1d3461; color: #fff; font-weight: 600; }
    .tbl-pagination button:disabled { opacity: .45; cursor: not-allowed; }
    </style>

    <section class="content">
        <div class="container-fluid">

            <?php $pesan = $this->session->flashdata('pesan'); ?>
            <?php if ($pesan === 'berhasil'): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle"></i> Data berhasil disimpan.
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            <?php elseif ($pesan === 'hapus'): ?>
                <div class="alert alert-info alert-dismissible fade show">
                    <i class="fas fa-trash"></i> Data berhasil dihapus.
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            <?php elseif ($pesan === 'kelas_wajib'): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle"></i> <strong>Kelas wajib diisi</strong> untuk Guru BK. Silakan isi kolom kelas terlebih dahulu.
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            <?php elseif ($pesan === 'gagal'): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-times-circle"></i> Terjadi kesalahan, data gagal disimpan.
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-12">
                    <div class="card" style="border-top:3px solid #1d3461; border-radius:10px; box-shadow:0 2px 16px rgba(29,52,97,0.10);">
                        <div class="card-header-blue">
                            <h3 class="card-title">
                                <i class="fas fa-table" style="opacity:.85"></i>
                                List Tabel Guru
                                <span class="badge-total">Total Data: <?= isset($db_cs) ? count($db_cs) : 0; ?></span>
                            </h3>
                            
                           
                               
                            </button>
                        </div>

                        <div class="card-body">
                            <div class="tbl-toolbar mb-2">
                                <div class="tbl-length-wrap">
                                    Tampilkan
                                    <select id="guru-per-page">
                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                    </select>
                                    data
                                </div>
                                <div class="tbl-search-wrap">
                                    Cari:
                                    <input type="text" id="guru-search" placeholder="Ketik untuk mencari...">
                                </div>
                            </div>

                            <div class="table-responsive p-0">
                                <table class="table table-hover table-bordered mb-0" style="min-width:1100px;">
                                    <thead class="thead-blue">
                                        <tr>
                                            <th class="text-center">No</th>
                                            <th>Nama</th>
                                            <th>Email</th>
                                            <th>Kelas</th>
                                            
                                            <th>Jabatan</th>
                                            <th>NIP</th>
                                            <th>Sekolah</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="guru-body">
                                        <?php if (!empty($db_cs)) : ?>
                                            <?php $no = 1; foreach ($db_cs as $data) : ?>
                                            <tr>
                                                <td class="text-center"><?= $no++; ?></td>
                                                <td><?= htmlspecialchars($data['nama']); ?></td>
                                                <td><?= htmlspecialchars($data['email'] ?? '-'); ?></td>
                                                <td><?= htmlspecialchars($data['kelas'] ?? '-'); ?></td>
                                                <td><?= htmlspecialchars($data['jabatan'] ?? '-'); ?></td>
                                                <td><?= htmlspecialchars($data['nip'] ?? '-'); ?></td>
                                                <td><?= htmlspecialchars($data['sekolah'] ?? '-'); ?></td>
                                                <td class="text-center">
                                                    <div class="btn-group">
                                                        <button type="button" class="btn btn-warning btn-xs"
                                                            data-toggle="modal"
                                                            data-target="#modal-edit-cs<?= $data['id']; ?>">
                                                            <i class="fas fa-pen"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-danger btn-xs"
                                                            data-toggle="modal"
                                                            data-target="#modal-hapus-cs<?= $data['id']; ?>">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php else : ?>
                                            <tr id="guru-empty">
                                                <td colspan="7" class="text-center text-muted py-3">
                                                    <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                                    Belum ada data.
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="tbl-toolbar mt-3">
                                <div class="tbl-show-info" id="guru-info">Menampilkan 0 data</div>
                                <div class="tbl-pagination" id="guru-pagination"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>



<!-- ====== Modal Edit & Hapus ====== -->
<?php if (!empty($db_cs)) : foreach ($db_cs as $data) :
    $id      = $data['id'];
    $nama    = $data['nama'];
    $email   = $data['email']   ?? '';
    $kelas   = $data['kelas']   ?? '';
    $jabatan = $data['jabatan'] ?? '';
    $nip     = $data['nip']     ?? '';
?>

<!-- Modal Edit -->
<div class="modal fade" id="modal-edit-cs<?= $id; ?>">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background:#1d3461;">
                <h4 class="modal-title text-white"><i class="fas fa-pen"></i> Edit Data Guru</h4>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form action="<?= base_url('guru/updatedata'); ?>" method="post">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Lengkap</label>
                                <input type="text" class="form-control" name="nama" value="<?= htmlspecialchars($nama); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($email); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label id="label-kelas-<?= $id; ?>">
                                    Kelas
                                    <?php if ($jabatan !== 'Kepala Sekolah'): ?>
                                        <span class="text-danger">*</span>
                                    <?php else: ?>
                                        <small class="text-muted">(Opsional)</small>
                                    <?php endif; ?>
                                </label>
                                <input type="text" class="form-control edit-kelas" 
                                       id="kelas-<?= $id; ?>"
                                       name="kelas" 
                                       value="<?= htmlspecialchars($kelas); ?>"
                                       <?= $jabatan !== 'Kepala Sekolah' ? 'required' : ''; ?>
                                       placeholder="Contoh: 1A, IIB, VII A">
                                <small id="hint-kelas-<?= $id; ?>" class="form-text" style="font-style:italic;">
                                    <?php if ($jabatan === 'Kepala Sekolah'): ?>
                                        <span style="color:#0277bd;">*Opsional bagi Kepala Sekolah.</span>
                                    <?php else: ?>
                                        <span style="color:#c62828;">*Wajib diisi untuk Guru BK.</span>
                                    <?php endif; ?>
                                </small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Jabatan</label>
                                <select class="form-control edit-jabatan" 
                                        id="jabatan-<?= $id; ?>"
                                        name="jabatan" 
                                        data-id="<?= $id; ?>"
                                        required>
                                    <option value="Guru BK"        <?= $jabatan=='Guru BK'?'selected':''; ?>>Guru BK</option>
                                    <option value="Kepala Sekolah" <?= $jabatan=='Kepala Sekolah'?'selected':''; ?>>Kepala Sekolah</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>NIP</label>
                                <input type="text" class="form-control" name="nip" value="<?= htmlspecialchars($nip); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Sekolah</label>
                                <input type="text" class="form-control" name="sekolah" value="<?= htmlspecialchars($data['sekolah'] ?? ''); ?>">
                            </div>
                       
                                
                            </div>
                        </div>
                    </div>
                
                <div class="modal-footer justify-content-between">
                    <input type="hidden" name="id" value="<?= $id; ?>">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary" style="background:#1d3461;border-color:#1d3461;">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Hapus -->
<div class="modal fade" id="modal-hapus-cs<?= $id; ?>">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h4 class="modal-title text-white"><i class="fas fa-exclamation-triangle"></i> Hapus Data Guru</h4>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form action="<?= base_url('guru/hapusdata'); ?>" method="post">
                <div class="modal-body">
                    <p>Yakin ingin menghapus data guru <b><?= htmlspecialchars($nama); ?></b>?</p>
                </div>
                <div class="modal-footer justify-content-between">
                    <input type="hidden" name="id" value="<?= $id; ?>">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php endforeach; endif; ?>

<!-- ====== JS Pagination & Search ====== -->
<script>
(function () {
    var allRows = [], filtered = [], currentPage = 1, perPage = 10;
    var tbody       = document.getElementById('guru-body');
    var searchInput = document.getElementById('guru-search');
    var perPageSel  = document.getElementById('guru-per-page');
    var infoEl      = document.getElementById('guru-info');
    var paginEl     = document.getElementById('guru-pagination');

    tbody.querySelectorAll('tr').forEach(function(tr) {
        if (!tr.id || tr.id !== 'guru-empty') allRows.push(tr);
    });

    function applyFilter() {
        var q = searchInput ? searchInput.value.toLowerCase().trim() : '';
        filtered = allRows.filter(function(tr) { return q === '' || tr.innerText.toLowerCase().indexOf(q) !== -1; });
        currentPage = 1; render();
    }

    function render() {
        var total = filtered.length;
        var totalPages = Math.max(1, Math.ceil(total / perPage));
        if (currentPage > totalPages) currentPage = totalPages;
        var start = (currentPage - 1) * perPage;
        var end   = Math.min(start + perPage, total);
        allRows.forEach(function(tr) { tr.style.display = 'none'; });
        var dynEmpty = document.getElementById('guru-empty-dyn');
        if (total === 0) {
            if (!dynEmpty) {
                dynEmpty = document.createElement('tr');
                dynEmpty.id = 'guru-empty-dyn';
                dynEmpty.innerHTML = '<td colspan="7" class="text-center text-muted py-3"><i class="fas fa-search fa-2x d-block mb-2"></i>Data tidak ditemukan.</td>';
                tbody.appendChild(dynEmpty);
            }
            dynEmpty.style.display = '';
        } else {
            if (dynEmpty) dynEmpty.remove();
            var empty2 = document.getElementById('guru-empty');
            if (empty2) empty2.style.display = 'none';
            for (var i = start; i < end; i++) filtered[i].style.display = '';
        }
        infoEl.textContent = total === 0 ? 'Tidak ada data yang ditemukan'
            : 'Menampilkan ' + (start + 1) + '\u2013' + end + ' dari ' + total + ' data';
        renderPagination(totalPages);
    }

    function renderPagination(totalPages) {
        paginEl.innerHTML = '';
        function makeBtn(label, page, isActive, isDisabled) {
            var btn = document.createElement('button');
            btn.innerHTML = label;
            if (isActive) btn.classList.add('active');
            if (isDisabled) btn.disabled = true;
            btn.addEventListener('click', function() { if (!isDisabled && !isActive) { currentPage = page; render(); } });
            return btn;
        }
        paginEl.appendChild(makeBtn('&laquo; Sebelumnya', currentPage - 1, false, currentPage === 1));
        var startPage = Math.max(1, currentPage - 2);
        var endPage   = Math.min(totalPages, startPage + 4);
        if (endPage - startPage < 4) startPage = Math.max(1, endPage - 4);
        for (var p = startPage; p <= endPage; p++) paginEl.appendChild(makeBtn(p, p, p === currentPage, false));
        paginEl.appendChild(makeBtn('Berikutnya &raquo;', currentPage + 1, false, currentPage === totalPages));
    }

    if (searchInput) searchInput.addEventListener('input', applyFilter);
    if (perPageSel)  perPageSel.addEventListener('change', function() { perPage = parseInt(this.value); currentPage = 1; render(); });
    if (allRows.length > 0) { filtered = allRows.slice(); render(); }
})();

// ====== Toggle Kelas Wajib/Opsional di Modal Edit ======
document.querySelectorAll('.edit-jabatan').forEach(function(selJabatan) {
    var id         = selJabatan.getAttribute('data-id');
    var inputKelas = document.getElementById('kelas-' + id);
    var labelKelas = document.getElementById('label-kelas-' + id);
    var hintKelas  = document.getElementById('hint-kelas-' + id);

    function toggleKelas() {
        if (selJabatan.value === 'Kepala Sekolah') {
            inputKelas.removeAttribute('required');
            inputKelas.placeholder = 'Kosongkan jika tidak mengajar (Opsional)';
            labelKelas.innerHTML   = 'Kelas <small class="text-muted">(Opsional)</small>';
            hintKelas.innerHTML    = '<span style="color:#0277bd;">*Opsional bagi Kepala Sekolah.</span>';
        } else {
            inputKelas.setAttribute('required', 'required');
            inputKelas.placeholder = 'Contoh: 1A, IIB, VII A';
            labelKelas.innerHTML   = 'Kelas <span class="text-danger">*</span>';
            hintKelas.innerHTML    = '<span style="color:#c62828;">*Wajib diisi untuk Guru BK.</span>';
        }
    }

    selJabatan.addEventListener('change', toggleKelas);
});
</script>