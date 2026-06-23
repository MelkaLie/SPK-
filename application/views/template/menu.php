<aside class="main-sidebar sidebar-light-primary elevation-4" style="background-color: #ffffff;">

    <a href="<?= base_url('home');?>" class="brand-link" style="border-bottom: 1px solid #eee; padding: 15px 12px;">
        <img src="<?= base_url('assets/') ?>img/sk.jpeg" alt="wardahlogo" class="brand-image img-circle elevation-1"
            style="opacity: .9; max-height: 35px;">
        <span class="brand-text font-weight-bold" style="color: #102854; font-size: 18px; letter-spacing: 0.5px;">SPK
            BULLYING</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex" style="border-bottom: 1px solid #eee;">
            <div class="image d-flex align-items-center">
                <?php
                $foto_session = $this->session->userdata('foto');
                $nm = isset($nama_pengguna) ? $nama_pengguna : ($this->session->userdata('logged_in') ? $this->session->userdata('logged_in')->username : 'User');
                $parts = explode(' ', trim($nm));
                $inisial = strtoupper(substr($parts[0],0,1) . (isset($parts[1]) ? substr($parts[1],0,1) : substr($parts[0],1,1)));
                
                if (!empty($foto_session) && $foto_session !== 'default.png' && file_exists(FCPATH . 'assets/img/profile/' . $foto_session)):
                ?>
                <img src="<?= base_url('assets/img/profile/' . $foto_session) ?>" class="img-circle elevation-1"
                    style="width:40px;height:40px;object-fit:cover;flex-shrink:0;" alt="User Image">
                <?php else: ?>
                <div class="img-circle elevation-1 d-flex align-items-center justify-content-center font-weight-bold"
                    style="width:40px;height:40px;background:#102854;color:#fff;font-size:14px;flex-shrink:0;">
                    <?= $inisial ?>
                </div>
                <?php endif; ?>
            </div>
            <div class="info" style="padding-left: 12px;">
                <a href="#" class="d-block font-weight-bold" style="color: #102854; font-size: 16px;">
                    <?= isset($nama_pengguna) ? htmlspecialchars($nama_pengguna) : ($this->session->userdata('logged_in') ? htmlspecialchars($this->session->userdata('logged_in')->username) : 'User'); ?>
                </a>
            </div>
        </div>

        <style>
        /* Warna tombol ketika aktif (Menu Utama / Sub Menu) */
        .nav-sidebar .nav-link.active {
            background-color: #102854 !important;
            color: #ffffff !important;
            box-shadow: 0 4px 8px rgba(16, 40, 84, 0.2) !important;
            border-radius: 6px;
        }

        /* FIX: Memastikan teks dan background MENU INDUK tetap PUTIH saat menu dropdown terbuka/aktif */
        .nav-sidebar .menu-open>.nav-link.active,
        .nav-sidebar .menu-open>.nav-link {
            background-color: #102854 !important;
            color: #ffffff !important;
        }

        /* FIX: Memastikan ikon fontawesome bawaan AdminLTE ikut berwarna putih saat aktif/open */
        .nav-sidebar .menu-open>.nav-link i,
        .nav-sidebar .nav-link.active i {
            color: #ffffff !important;
        }

        /* Efek hover ketika menu disorot cursor */
        .nav-sidebar .nav-link:hover:not(.active) {
            background-color: rgba(16, 40, 84, 0.06) !important;
            color: #102854 !important;
            border-radius: 6px;
        }

        /* Ukuran font teks menu utama */
        .nav-sidebar .nav-link p {
            font-weight: 600 !important;
            font-size: 16px !important;
            margin-bottom: 0px;
        }

        /* Ukuran icon menu utama */
        .nav-sidebar .nav-link .nav-icon {
            font-size: 17px !important;
        }

        /* Mengatur jarak antar list menu */
        .nav-item {
            margin-bottom: 5px;
        }
        </style>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                <li class="nav-item">
                    <a href="<?= base_url('home/') ?>"
                        class="nav-link <?= $this->uri->segment(1) == 'home' || $this->uri->segment(1) == '' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('profile') ?>"
                        class="nav-link <?= $this->uri->segment(1) == 'profile' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-user-cog"></i>
                        <p>Profil Saya</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('hasil_analisis/') ?>"
                        class="nav-link <?= $this->uri->segment(1) == 'hasil_analisis' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-shield-alt"></i>
                        <p>Data Analisis Kasus</p>
                    </a>
                </li>

                <li
                    class="nav-item has-treeview <?= in_array($this->uri->segment(1), ['user', 'guru', 'produk', 'tanya']) ? 'menu-open' : '' ?>">
                    <a href="#"
                        class="nav-link <?= in_array($this->uri->segment(1), ['user', 'guru', 'produk', 'tanya']) ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-folder-open"></i>
                        <p>
                            Master Data Sekolah
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview" style="padding-left: 10px;">
                        <li class="nav-item">
                            <a href="<?= base_url('guru/') ?>"
                                class="nav-link <?= $this->uri->segment(1) == 'guru' ? 'active' : '' ?>">
                                <i class="fas fa-angle-right nav-icon" style="font-size: 13px;"></i>
                                <p style="font-size: 15px !important; font-weight: 500 !important;">Data Guru </p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="<?= base_url('user/') ?>"
                                class="nav-link <?= $this->uri->segment(1) == 'user' ? 'active' : '' ?>">
                                <i class="fas fa-angle-right nav-icon" style="font-size: 13px;"></i>
                                <p style="font-size: 15px !important; font-weight: 500 !important;">Data Akun </p>
                            </a>
                        </li>
                    </ul>
                </li>

            </ul>
        </nav>
    </div>
</aside>