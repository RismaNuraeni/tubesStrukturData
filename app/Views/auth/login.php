<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>TeaTrace | Login</title>

    <!-- Font Awesome -->
    <link href="<?= base_url('sb-admin/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">

    <!-- SB Admin 2 CSS -->
    <link href="<?= base_url('sb-admin/css/sb-admin-2.min.css') ?>" rel="stylesheet">

</head>

<body class="bg-gradient-success">

<div class="container">

    <div class="row justify-content-center">

        <div class="col-xl-10 col-lg-12 col-md-9">

            <div class="card o-hidden border-0 shadow-lg my-5">

                <div class="card-body p-0">

                    <div class="row">

                        <!-- Gambar -->
                        <div class="col-lg-6 d-none d-lg-block bg-login-image"></div>

                        <!-- Form Login -->
                        <div class="col-lg-6">

                            <div class="p-5">

                                <div class="text-center">

                                    <h1 class="h3 text-success mb-2">
                                        TeaTrace
                                    </h1>

                                    <p class="text-muted mb-4">
                                        Sistem Pelacakan Distribusi Produk Teh
                                    </p>

                                </div>

                                <!-- Flash Message -->
                                <?php if(session()->getFlashdata('error')) : ?>

                                    <div class="alert alert-danger">

                                        <?= session()->getFlashdata('error') ?>

                                    </div>

                                <?php endif; ?>

                                <form class="user"
                                      action="<?= base_url('login') ?>"
                                      method="post">

                                    <?= csrf_field(); ?>

                                    <div class="form-group">

                                        <input
                                            type="text"
                                            class="form-control form-control-user"
                                            name="username"
                                            placeholder="Masukkan Username"
                                            required>

                                    </div>

                                    <div class="form-group">

                                        <input
                                            type="password"
                                            class="form-control form-control-user"
                                            name="password"
                                            placeholder="Masukkan Password"
                                            required>

                                    </div>

                                    <button
                                        type="submit"
                                        class="btn btn-success btn-user btn-block">

                                        <i class="fas fa-sign-in-alt"></i>
                                        Login

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- jQuery -->
<script src="<?= base_url('vendor/jquery/jquery.min.js') ?>"></script>

<!-- Bootstrap -->
<script src="<?= base_url('vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

<!-- jQuery Easing -->
<script src="<?= base_url('vendor/jquery-easing/jquery.easing.min.js') ?>"></script>

<!-- SB Admin -->
<script src="<?= base_url('js/sb-admin-2.min.js') ?>"></script>

</body>
</html>