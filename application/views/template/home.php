<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>SPK BULLYING | <?= $title; ?></title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="<?= base_url('assets/img/'); ?>sk.jpeg" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/fontawesome-free/css/all.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet"
        href="<?= base_url('assets/') ?>https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Tempusdominus Bbootstrap 4 -->
    <link rel="stylesheet"
        href="<?= base_url('assets/') ?>plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <!-- iCheck -->
    <link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- JQVMap -->
    <link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/jqvmap/jqvmap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?= base_url('assets/') ?>dist/css/adminlte.css">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <!-- Daterange picker -->
    <link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/daterangepicker/daterangepicker.css">
    <!-- summernote -->
    <link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/summernote/summernote-bs4.css">
    <!-- Google Font: Source Sans Pro -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/datatables-bs4/css/dataTables.bootstrap4.css">
    <link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/toastr/toastr.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
    <!-- Ekko Lightbox -->
    <link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/ekko-lightbox/ekko-lightbox.css">
</head>

<body
    class="hold-transition sidebar-mini layout-fixed <?=  $this->uri->segment(1) == 'cs'  || $this->uri->segment(1) == 'hasil_analisis' ? 'sidebar-collapse' : '' ?> <?= $this->uri->segment(1) == 'login'|| $this->uri->segment(1) == '' ? 'login-page' : '' ?>">
    <div class="wrapper">
        <div class="flash-data" data-flashdata="<?= $this->session->flashdata('pesan'); ?>"></div>
        <?php if($konten == "login" || $konten == "daftar"): ?>
        <?php $this->load->view($konten) ?>
        <?php elseif($this->uri->segment(1) == 'cs'): ?>
        <?php $this->load->view('template/header') ?>
        <?php $this->load->view('template/menu_cs') ?>
        <?php $this->load->view($konten) ?>
        <?php else: ?>
        <?php $this->load->view('template/header') ?>
        <?php $this->load->view('template/menu') ?>
        <?php $this->load->view($konten) ?>
        <?php endif; ?>

    </div>
    <!-- ./wrapper -->

    <!-- jQuery -->
    <script src="<?= base_url('assets/') ?>plugins/jquery/jquery.min.js"></script>
    <!-- jQuery UI 1.11.4 -->
    <script src="<?= base_url('assets/') ?>plugins/jquery-ui/jquery-ui.min.js"></script>
    <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
    <script>
    $.widget.bridge('uibutton', $.ui.button)
    </script>
    <!-- Bootstrap 4 -->
    <script src="<?= base_url('assets/') ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- ChartJS -->
    <script src="<?= base_url('assets/') ?>plugins/chart.js/Chart.min.js"></script>
    <!-- Sparkline -->
    <script src="<?= base_url('assets/') ?>plugins/sparklines/sparkline.js"></script>
    <!-- JQVMap -->
    <script src="<?= base_url('assets/') ?>plugins/jqvmap/jquery.vmap.min.js"></script>
    <script src="<?= base_url('assets/') ?>plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
    <!-- jQuery Knob Chart -->
    <script src="<?= base_url('assets/') ?>plugins/jquery-knob/jquery.knob.min.js"></script>
    <!-- daterangepicker -->
    <script src="<?= base_url('assets/') ?>plugins/moment/moment.min.js"></script>
    <script src="<?= base_url('assets/') ?>plugins/daterangepicker/daterangepicker.js"></script>
    <!-- Tempusdominus Bootstrap 4 -->
    <script src="<?= base_url('assets/') ?>plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js">
    </script>
    <!-- Summernote -->
    <script src="<?= base_url('assets/') ?>plugins/summernote/summernote-bs4.min.js"></script>
    <!-- overlayScrollbars -->
    <script src="<?= base_url('assets/') ?>plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
    <!-- AdminLTE App -->
    <script src="<?= base_url('assets/') ?>dist/js/adminlte.js"></script>
    <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
    <script src="<?= base_url('assets/') ?>dist/js/pages/dashboard.js"></script>
    <!-- AdminLTE-->
    <script src="<?= base_url('assets/') ?>dist/js/demo.js"></script>
    <!-- DataTables -->
    <script src="<?= base_url('assets/') ?>plugins/datatables/jquery.dataTables.js"></script>
    <script src="<?= base_url('assets/') ?>plugins/datatables-bs4/js/dataTables.bootstrap4.js"></script>
    <link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
    <!-- Select2 -->
    <script src="<?= base_url('assets/') ?>plugins/select2/js/select2.full.min.js"></script>
    <!-- Toastr -->
    <script src="<?= base_url('assets/') ?>plugins/toastr/toastr.min.js"></script>
    <script src="<?= base_url('assets/') ?>plugins/sweetalert2/sweetalert2.min.js"></script>
    <!-- Ekko Lightbox -->
    <script src="<?= base_url('assets/') ?>plugins/ekko-lightbox/ekko-lightbox.min.js"></script>
    <script>
    $(function() {
        $(document).on('click', '[data-toggle="lightbox"]', function(event) {
            event.preventDefault();
            $(this).ekkoLightbox({
                alwaysShowClose: true
            });
        });
        $("#example1").DataTable();
        $("#example3").DataTable();
        $('#example2').DataTable({
            "paging": true,
            "lengthChange": false,
            "searching": false,
            "ordering": true,
            "info": true,
            "autoWidth": false,
        });
        // $('.filter-container').filterizr({
        // 	gutterPixels: 3
        // });
        // $('.btn[data-filter]').on('click', function() {
        // 	$('.btn[data-filter]').removeClass('active');
        // 	$(this).addClass('active');
        // });

        $('.select2').select2()

        //Initialize Select2 Elements
        $('.selectcostume').select2({
            theme: 'bootstrap4',
            placeholder: "Cari Nama guru",
            allowClear: true,
            width: '100%',
            dropdownParent: $("#modal-tambah-user")
        })
        $('.selectcostume2').select2({
            theme: 'bootstrap4',
            placeholder: "Cari Nama guru",
            allowClear: true,
            width: '100%',
            dropdownParent: $("#modal-edit-user")
        })
        $("#example1").DataTable();
        $('#example2').DataTable({
            "paging": true,
            "lengthChange": false,
            "searching": false,
            "ordering": true,
            "info": true,
            "autoWidth": false,
        });


        const flashData = $('.flash-data').data('flashdata');
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000
        });
        if (flashData == 'berhasil') {
            $(document).Toasts('create', {
                class: 'bg-success',
                title: 'Success',
                autohide: true,
                delay: 1500,
                body: 'Data Berhasil disimpan.'
            })
        } else if (flashData == 'loginberhasil') {
            $(document).Toasts('create', {
                class: 'bg-info',
                title: 'Success',
                autohide: true,
                delay: 1500,
                body: 'Login System Berhasil, Selamat Datang Kembali.'
            })
        } else if (flashData == 'gagal') {
            $(document).Toasts('create', {
                class: 'bg-danger',
                title: 'Error',
                autohide: true,
                delay: 1500,
                body: 'Data Gagal disimpan.'
            })
        } else if (flashData == 'rubah') {
            $(document).Toasts('create', {
                class: 'bg-info',
                title: 'Success',
                autohide: true,
                delay: 1500,
                body: 'Data berhasil dirubah.'
            })
        } else if (flashData == 'hapus') {
            $(document).Toasts('create', {
                class: 'bg-warning',
                title: 'Success',
                autohide: true,
                delay: 1500,
                body: 'Data berhasil dihapus.'
            })
        }

    });
    </script>
</body>

</html>