<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'Sistem Arsip Jaringan — Dashboard'); ?></title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
    <?php echo $__env->make('partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <!-- Left navbar links -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
        </ul>

        <!-- Right navbar links -->
        <ul class="navbar-nav ml-auto">
            <!-- User Account: style can be found in dropdown.less -->
            <li class="nav-item dropdown user-menu">
                <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">
                    <img src="https://www.gravatar.com/avatar/<?php echo e(md5(strtolower(trim(Auth::user()->email ?? 'user@example.com')))); ?>?s=160&d=identicon" class="user-image img-circle elevation-2" alt="User Image">
                    <span class="d-none d-md-inline"><?php echo e(Auth::user()->name ?? 'User'); ?></span>
                </a>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                    <!-- User image -->
                    <div class="user-panel pb-3">
                        <div class="image">
                            <img src="https://www.gravatar.com/avatar/<?php echo e(md5(strtolower(trim(Auth::user()->email ?? 'user@example.com')))); ?>?s=160&d=identicon" class="img-circle elevation-2" alt="User Image">
                        </div>
                        <div class="info">
                            <a href="<?php echo e(route('users.show', Auth::user())); ?>" class="d-block"><?php echo e(Auth::user()->name ?? 'User'); ?></a>
                            <small class="text-muted"><?php echo e(Auth::user()->email ?? 'user@example.com'); ?></small>
                        </div>
                    </div>

                    <!-- Menu Body -->
                    <div class="dropdown-divider"></div>
                    <a href="<?php echo e(route('users.edit', Auth::user())); ?>" class="dropdown-item">
                        <i class="fas fa-user-edit mr-2"></i> Edit Profil
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="<?php echo e(route('users.index')); ?>" class="dropdown-item">
                        <i class="fas fa-list mr-2"></i> Daftar Pengguna
                    </a>
                    <div class="dropdown-divider"></div>

                    <!-- Footer -->
                    <form action="<?php echo e(route('logout')); ?>" method="POST" style="display: inline;">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </button>
                    </form>
                </div>
            </li>
        </ul>
    </nav>

    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard.index')); ?>">Home</a></li>
                            <li class="breadcrumb-item active"><?php echo $__env->yieldContent('breadcrumb', 'Dashboard'); ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </section>
    </div>

    <footer class="main-footer">
        <strong>&copy; 2026 <a href="#">ArsipNet</a>.</strong> All rights reserved.
    </footer>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\si_arjan\resources\views/layouts/master.blade.php ENDPATH**/ ?>