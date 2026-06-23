<div class="content-wrapper">
    <?php $this->load->view('template/breadcumb'); ?>

    <style>
    .card-header-blue {
        background: #1d3461; border-radius: 8px 8px 0 0;
        padding: 14px 20px; display: flex; align-items: center; justify-content: space-between;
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
    .badge-pending { background: #fff3cd; color: #856404; border: 1px solid #ffc107; font-size: 12px; padding: 4px 8px; border-radius: 99px; }
    </style>

    <section class="content">
        <div class="container-fluid">

            <?php $pesan = $this->session->flashdata('pesan'); ?>
            <?php if ($pesan == 'berhasil') : ?>
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <i class="fas fa-check-circle"></i> Data berhasil disimpan.
            </div>
            <?php elseif ($pesan == 'aktif') : ?>
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <i class="fas fa-check-circle"></i> Akun berhasil diaktifkan.
            </div>
            <?php elseif ($pesan == 'nonaktif') : ?>
            <div class="alert alert-warning alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <i class="fas fa-exclamation-circle"></i> Akun berhasil dinonaktifkan.
            </div>
            <?php elseif ($pesan == 'hapus') : ?>
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <i class="fas fa-trash"></i> Akun berhasil dihapus.
            </div>
            <?php elseif ($pesan == 'sudah_ada') : ?>
            <div class="alert alert-warning alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <i class="fas fa-exclamation-triangle"></i> Guru ini sudah memiliki akun.
            </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-12">
                    <div class="card" style="border-top:3px solid #1d3461; border-radius:10px; box-shadow:0 2px 16px rgba(29,52,97,0.10);">
                        <div class="card-header-blue">
                            <h3 class="card-title">
                                <i class="fas fa-table" style="opacity:.85"></i>
                                List Tabel Akun
                                <span class="badge-total">Total Data: <?= isset($db_user) ? count($db_user) : 0; ?></span>
                            </h3>
                            <button type="button" class="btn btn-sm btn-light btn-flat"
                                data-toggle="modal" data-target="#modal-tambah-user"
                                style="color:#1d3461; font-weight:600;">
                                <i class="fas fa-key"></i> Reset Password
                            </button>
                        </div>

                        <div class="card-body">
                            <div class="tbl-toolbar mb-2">
                                <div class="tbl-length-wrap">
                                    Tampilkan
                                    <select id="user-per-page">
                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                    </select>
                                    data
                                </div>
                                <div class="tbl-search-wrap">
                                    Cari:
                                    <input type="text" id="user-search" placeholder="Ketik untuk mencari...">
                                </div>
                            </div>

                            <div class="table-responsive p-0">
                                <table class="table table-hover table-bordered mb-0" style="min-width:800px;">
                                    <thead class="thead-blue">
                                        <tr>
                                            <th class="text-center">No</th>
                                            <th>Nama</th>
                                            <th>Email</th>
                                            <th>Hak Akses</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="user-body">
                                        <?php if (!empty($db_user)) : ?>
                                            <?php $no = 1; foreach ($db_user as $data) : ?>
                                            <tr>
                                                <td class="text-center"><?= $no++; ?></td>
                                                <td><?= htmlspecialchars($data['nama'] ?? '-'); ?></td>
                                                <td><?= htmlspecialchars($data['email'] ?? '-'); ?></td>
                                                <td>
                                                    <?php
                                                        $haka = $data['haka'] ?? '';
                                                        if (strtolower($haka) === 'guru') {
                                                            echo htmlspecialchars($data['jabatan'] ?? 'Guru BK / Kepala Sekolah');
                                                        } else {
                                                            echo htmlspecialchars($haka);
                                                        }
                                                    ?>
                                                </td>
                                                <td class="text-center">
                                                    <?php if (($data['status'] ?? '0') === '1') : ?>
                                                        <span class="badge badge-success">Aktif</span>
                                                    <?php else : ?>
                                                        <span class="badge badge-pending">Nonaktif</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <div style="display: flex; gap: 4px; justify-content: center; align-items: center;">
                                                        <button type="button" class="btn btn-warning btn-xs text-white" title="Edit Akun"
                                                            data-toggle="modal" data-target="#modal-edit-user<?= $data['id']; ?>">
                                                            <i class="fas fa-pen"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-danger btn-xs" title="Hapus Akun"
                                                            data-toggle="modal" data-target="#modal-hapus-user<?= $data['id']; ?>">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php else : ?>
                                            <tr id="user-empty">
                                                <td colspan="6" class="text-center text-muted py-3">
                                                    <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                                    Belum ada data.
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="tbl-toolbar mt-3">
                                <div class="tbl-show-info" id="user-info">Menampilkan 0 data</div>
                                <div class="tbl-pagination" id="user-pagination"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- ============================================================ -->
<!-- MODAL RESET PASSWORD GURU                                     -->
<!-- ============================================================ -->
<div class="modal fade" id="modal-tambah-user">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background:#1d3461;">
                <h4 class="modal-title text-white"><i class="fas fa-key"></i> Reset Password</h4>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form action="<?= base_url('user/resetpassword'); ?>" method="post">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Pilih Guru</label>
                        <select class="form-control" name="user_id" id="select-cs-tambah" required>
                            <option value="">-- Pilih Nama Guru --</option>
                            <?php if (!empty($db_user)) : foreach ($db_user as $u) :
                                if (strtolower($u['haka'] ?? '') === 'administrator') continue; ?>
                            <option value="<?= $u['id']; ?>"
                                data-email="<?= htmlspecialchars($u['email'] ?? ''); ?>"
                                data-haka="<?= htmlspecialchars($u['jabatan'] ?? 'Guru BK / Kepala Sekolah'); ?>">
                                <?= htmlspecialchars($u['nama'] ?? '-'); ?>
                            </option>
                            <?php endforeach; endif; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="text" class="form-control" id="input-email-tambah"
                            readonly style="background:#f8f9fa;" placeholder="Otomatis terisi">
                    </div>
                    <div class="form-group">
                        <label>Hak Akses</label>
                        <input type="text" class="form-control" id="input-haka-tambah"
                            readonly style="background:#f8f9fa;" placeholder="Otomatis terisi">
                    </div>
                    <div class="form-group">
                        <label>Password Baru</label>
                        <input type="password" class="form-control" name="password"
                            placeholder="Masukkan password baru untuk guru" required>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary" style="background:#1d3461;border-color:#1d3461;">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL EDIT AKUN                                              -->
<!-- ============================================================ -->
<?php if (!empty($db_user)) : foreach ($db_user as $data) :
    $id     = $data['id'];
    $cs_id  = $data['cs_id'];
    $email  = $data['email'] ?? '';
    $haka   = $data['haka'] ?? 'guru';
    $status = $data['status'] ?? '0';
    $nama   = $data['nama'] ?? '-';
?>
<div class="modal fade" id="modal-edit-user<?= $id; ?>">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background:#1d3461;">
                <h4 class="modal-title text-white"><i class="fas fa-pen"></i> Edit Akun</h4>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form action="<?= base_url('user/updatedata'); ?>" method="post">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama</label>
                                <input type="text" class="form-control" readonly
                                    value="<?= htmlspecialchars($nama); ?>"
                                    style="background:#f8f9fa;">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" class="form-control" name="email"
                                    value="<?= htmlspecialchars($email); ?>" required>
                            </div>
                        </div>
                       
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Hak Akses</label>
                                <select class="form-control" name="haka" required>
                                    <option value="Administrator" <?= $haka == 'Administrator' ? 'selected' : ''; ?>>Administrator</option>
                                    <option value="guru" <?= (strtolower($haka) == 'guru') ? 'selected' : ''; ?>>Guru BK </option>
                                    <option value="Kepala Sekolah" <?= $haka == 'Kepala Sekolah' ? 'selected' : ''; ?>>Kepala Sekolah</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Status</label>
                                <select class="form-control" name="status" required>
                                    <option value="1" <?= $status == '1' ? 'selected' : ''; ?>>Aktif</option>
                                    <option value="0" <?= $status == '0' ? 'selected' : ''; ?>>Non-aktif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <input type="hidden" name="id"    value="<?= $id; ?>">
                    <input type="hidden" name="id_cs" value="<?= $cs_id; ?>">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary" style="background:#1d3461;border-color:#1d3461;">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; endif; ?>

<!-- ============================================================ -->
<!-- MODAL HAPUS AKUN                                             -->
<!-- ============================================================ -->
<?php if (!empty($db_user)) : foreach ($db_user as $data) :
    $id   = $data['id'];
    $nama = $data['nama'] ?? '-';
?>
<div class="modal fade" id="modal-hapus-user<?= $id; ?>">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h4 class="modal-title text-white"><i class="fas fa-exclamation-triangle"></i> Hapus Akun</h4>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form action="<?= base_url('user/hapusdata'); ?>" method="post">
                <div class="modal-body">
                    <p>Yakin ingin menghapus akun <b><?= htmlspecialchars($nama); ?></b>?</p>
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

<script>
(function () {

    // -------------------------------------------------------
    // AUTO-FILL EMAIL & HAK AKSES saat pilih guru di form Edit Akun
    // -------------------------------------------------------
    var selectCs   = document.getElementById('select-cs-tambah');
    var inputEmail = document.getElementById('input-email-tambah');
    var inputHaka  = document.getElementById('input-haka-tambah');
    var inputHakaH = document.getElementById('input-haka-hidden');

    if (selectCs) {
        selectCs.addEventListener('change', function () {
            var selected = this.options[this.selectedIndex];
            var email    = selected.getAttribute('data-email') || '';
            var haka     = selected.getAttribute('data-haka')  || 'Guru BK / Kepala Sekolah';
            if (inputEmail) inputEmail.value = email;
            if (inputHaka)  inputHaka.value  = haka;
            if (inputHakaH) inputHakaH.value = 'guru';
        });
    }

    // -------------------------------------------------------
    // TABEL: search, pagination, per-page
    // -------------------------------------------------------
    var allRows = [], filtered = [], currentPage = 1, perPage = 10;
    var tbody       = document.getElementById('user-body');
    var searchInput = document.getElementById('user-search');
    var perPageSel  = document.getElementById('user-per-page');
    var infoEl      = document.getElementById('user-info');
    var paginEl     = document.getElementById('user-pagination');

    function initRows() {
        allRows = [];
        tbody.querySelectorAll('tr').forEach(function (tr) {
            if (tr.id !== 'user-empty' && tr.id !== 'user-empty-dyn') {
                allRows.push(tr);
            }
        });
    }

    function applyFilter() {
        var q = searchInput ? searchInput.value.toLowerCase().trim() : '';
        filtered = allRows.filter(function (tr) {
            return q === '' || tr.innerText.toLowerCase().indexOf(q) !== -1;
        });
        currentPage = 1;
        render();
    }

    function render() {
        var total      = filtered.length;
        var totalPages = Math.max(1, Math.ceil(total / perPage));
        if (currentPage > totalPages) currentPage = totalPages;
        var start = (currentPage - 1) * perPage;
        var end   = Math.min(start + perPage, total);

        allRows.forEach(function (tr) { tr.style.display = 'none'; });

        var dynEmpty = document.getElementById('user-empty-dyn');
        if (total === 0) {
            if (!dynEmpty) {
                dynEmpty = document.createElement('tr');
                dynEmpty.id = 'user-empty-dyn';
                dynEmpty.innerHTML = '<td colspan="6" class="text-center text-muted py-3"><i class="fas fa-search fa-2x d-block mb-2"></i>Data tidak ditemukan.</td>';
                tbody.appendChild(dynEmpty);
            }
            dynEmpty.style.display = '';
            var emptyRow = document.getElementById('user-empty');
            if (emptyRow) emptyRow.style.display = 'none';
        } else {
            if (dynEmpty) dynEmpty.remove();
            var emptyRow = document.getElementById('user-empty');
            if (emptyRow) emptyRow.style.display = 'none';
            for (var i = start; i < end; i++) {
                filtered[i].style.display = '';
            }
        }

        infoEl.textContent = total === 0
            ? 'Tidak ada data yang ditemukan'
            : 'Menampilkan ' + (start + 1) + '\u2013' + end + ' dari ' + total + ' data';

        renderPagination(totalPages);
    }

    function renderPagination(totalPages) {
        paginEl.innerHTML = '';
        function makeBtn(label, page, isActive, isDisabled) {
            var btn = document.createElement('button');
            btn.innerHTML = label;
            if (isActive)   btn.classList.add('active');
            if (isDisabled) btn.disabled = true;
            btn.addEventListener('click', function () {
                if (!isDisabled && !isActive) { currentPage = page; render(); }
            });
            return btn;
        }
        paginEl.appendChild(makeBtn('&laquo; Sebelumnya', currentPage - 1, false, currentPage === 1));
        var startPage = Math.max(1, currentPage - 2);
        var endPage   = Math.min(totalPages, startPage + 4);
        if (endPage - startPage < 4) startPage = Math.max(1, endPage - 4);
        for (var p = startPage; p <= endPage; p++) {
            paginEl.appendChild(makeBtn(p, p, p === currentPage, false));
        }
        paginEl.appendChild(makeBtn('Berikutnya &raquo;', currentPage + 1, false, currentPage === totalPages));
    }

    initRows();
    if (searchInput) searchInput.addEventListener('input', applyFilter);
    if (perPageSel)  perPageSel.addEventListener('change', function () { perPage = parseInt(this.value); currentPage = 1; render(); });
    filtered = allRows.slice();
    render();

})();
</script>