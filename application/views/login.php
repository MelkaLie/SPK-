<style>
body {
    background: linear-gradient(135deg, #1a3a6b, #2a5298);
}

.login-box .card {
    border-radius: 16px;
    border: none;
    box-shadow: 0 10px 30px rgba(26, 58, 107, 0.25);
}

.login-box-msg {
    color: #1a3a6b;
}

.input-group .form-control:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.15);
}

.input-group-text {
    background: #f0f5ff;
    color: #3b82f6;
    border-color: #cbd5e1;
}

.input-group .form-control {
    border-color: #cbd5e1;
}

.btn-primary {
    background-color: #1a3a6b;
    border-color: #1a3a6b;
}

.btn-primary:hover {
    background-color: #2a5298;
    border-color: #2a5298;
}

.login-box a {
    color: #3b82f6;
}

.login-box .mt-2.mb-0.text-center a {
    color: #1a3a6b;
    font-weight: 600;
}

.login-box .mt-2.mb-0.text-center a:hover {
    color: #2a5298;
    text-decoration: underline;
}
</style>

<div class="login-box">
    <!-- /.login-logo -->
    <div class="card">
        <div class="card-body login-card-body">
            <div class="login-logo">
                <a href="<?= base_url(); ?>">
                    <img src="<?= base_url('assets/') ?>img/sk.jpeg" alt="wardahlogo" width="100" heigth="100"
                        class="brand-image">
                </a>
            </div>
            <p class="login-box-msg"><b><?= strtoupper($title); ?></b></p>
            <form action="<?= base_url('login/getLogin'); ?>" method="post">
                <div class="input-group mb-3">
                    <input type="email" class="form-control" name="email" placeholder="Email">
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-envelope"></span>
                        </div>
                    </div>
                </div>
                <div class="input-group mb-3">
                    <input type="password" class="form-control" name="password" placeholder="Password">
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <!-- /.col -->
                    <div class="col-4">
                        <!-- <button type="submit" class="btn btn-primary btn-block">Login</button> -->
                    </div>
                    <!-- /.col -->
                    <!-- /.col -->
                    <div class="col-4">
                        <button type="submit" class="btn btn-primary btn-block">MASUK</button>
                    </div>
                    <!-- /.col -->
                </div>
            </form>
            <p class="mt-2 mb-0 text-center">
                <a href="<?= base_url('login/daftar');?>" class="text-center">Daftar Akun SPK Bullying</a>
            </p>
        </div>
        <!-- /.login-card-body -->
    </div>
</div>
<!-- /.login-box -->