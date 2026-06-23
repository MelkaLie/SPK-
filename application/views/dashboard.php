<div class="content-wrapper" style="background-color: #f4f6f9;">
    <?php $this->load->view('template/breadcumb'); ?>

    <section class="content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-lg-4 col-6">
                    <div class="small-box"
                        style="background-color: #102854; color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                        <div class="inner">
                            <h3><?= $total_cs; ?></h3>
                            <p style="font-weight: 500;">Data Guru</p>
                        </div>
                        <div class="icon" style="color: rgba(255,255,255,0.12);">
                            <i class="fas fa-users"></i>
                        </div>
                        <a href="<?= base_url('guru')?>" class="small-box-footer"
                            style="background-color: rgba(0, 0, 0, 0.15); color: rgba(255,255,255,0.8) !important;">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-6">
                    <div class="small-box"
                        style="background-color: #218838; color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                        <div class="inner">
                            <h3><?= $total_user; ?></h3>
                            <p style="font-weight: 500;">Data Akun </p>
                        </div>
                        <div class="icon" style="color: rgba(255,255,255,0.12);">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <a href="<?= base_url('user')?>" class="small-box-footer"
                            style="background-color: rgba(0, 0, 0, 0.15); color: rgba(255,255,255,0.8) !important;">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-12">
                    <div class="small-box"
                        style="background-color: #523499; color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                        <div class="inner">
                            <h3><?= $total_proses; ?></h3>
                            <p style="font-weight: 500;">Data Analisis Kasus</p>
                        </div>
                        <div class="icon" style="color: rgba(255,255,255,0.12);">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                        <a href="<?= base_url('hasil_analisis')?>" class="small-box-footer"
                            style="background-color: rgba(0, 0, 0, 0.15); color: rgba(255,255,255,0.8) !important;">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card" style="border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border: none;">
                        <div class="card-body p-5 text-center" style="background: #ffffff; border-radius: 8px;">
                            <i class="fas fa-bullhorn fa-3x mb-4" style="color: #523499;"></i>
                            <h2 style="color: #102854; font-weight: 700; margin-bottom: 10px;">Selamat Datang di SPK
                                Bullying</h2>
                            <p class="text-muted mx-auto" style="max-width: 600px; font-size: 15px;">
                                Platform Sistem Pendukung Keputusan ini dirancang untuk membantu tenaga pendidik
                                mendeteksi, menganalisis, dan menangani tindak perundungan di lingkungan sekolah secara
                                cerdas, objektif, dan terintegrasi.
                            </p>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>