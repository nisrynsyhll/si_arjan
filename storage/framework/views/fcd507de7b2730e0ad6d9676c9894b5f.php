<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — SiArjan</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/iCheck/1.0.3/icheck-bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>
        .login-page {
            background: linear-gradient(135deg, #ff4b2b 0%, #800000 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-box {
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
        }
        .login-card {
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            border: none;
        }
        .login-card .card-header {
            background: linear-gradient(135deg, #ff4b2b 0%, #800000 100%);
            border-radius: 10px 10px 0 0;
            border: none;
        }
        .login-logo {
            text-align: center;
            margin-bottom: 20px;
            color: white;
        }
        .login-logo i {
            font-size: 50px;
            margin-bottom: 10px;
        }
        .login-logo h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 26px;
            font-weight: 700;
            letter-spacing: 1px;
            margin: 0;
        }
        .login-logo p {
            margin: 5px 0 0 0;
            font-size: 12px;
            opacity: 0.9;
        }
        .form-control {
            border-radius: 5px;
            border: 1px solid #ddd;
            padding: 10px 15px;
            font-size: 14px;
        }
        .form-control:focus {
            border-color: #ff4b2b;
            box-shadow: 0 0 0 0.2rem rgba(255, 75, 43, 0.25);
        }
        .btn-login {
            background: linear-gradient(135deg, #ff4b2b 0%, #800000 100%);
            border: none;
            border-radius: 5px;
            padding: 10px;
            font-weight: bold;
            font-size: 14px;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #e03e1f 0%, #660000 100%);
            color: white;
        }
        .login-card-body {
            padding: 30px;
        }
        .alert {
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .remember-me {
            margin: 15px 0;
        }
        .forgot-password {
            text-align: right;
            margin-top: 15px;
        }
        .forgot-password a {
            color: #ff4b2b;
            text-decoration: none;
            font-size: 12px;
        }
        .forgot-password a:hover {
            text-decoration: underline;
        }
        .form-group label {
            font-weight: 500;
            color: #333;
            margin-bottom: 8px;
        }
        .input-group-text {
            background-color: #f0f0f0;
            border: 1px solid #ddd;
            border-radius: 5px 0 0 5px;
        }
        .input-group .form-control {
            border-radius: 0 5px 5px 0;
        }
        .invalid-feedback {
            display: block;
            color: #dc3545;
            font-size: 12px;
            margin-top: 5px;
        }
    </style>
</head>
<body class="login-page">
    <div class="login-box">
        <div class="login-logo">
            <i class="fas fa-archive"></i>
            <h2>SiArjan</h2>
            <p>Sistem Arsip Jaringan</p>
        </div>

        <div class="card login-card">
            <div class="card-header">
                <div class="text-center text-white mb-0">
                    <h3 class="mb-0"><i class="fas fa-sign-in-alt mr-2"></i>Login</h3>
                </div>
            </div>

            <div class="login-card-body">
                <?php if($errors->any()): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i>
                        <strong>Login Gagal!</strong>
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div><?php echo e($error); ?></div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <button type="button" class="close" data-dismiss="alert">
                            <span>&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <?php if(session('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

                        <button type="button" class="close" data-dismiss="alert">
                            <span>&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <form action="<?php echo e(route('login')); ?>" method="POST" novalidate>
                    <?php echo csrf_field(); ?>

                    <div class="form-group">
                        <label>Email</label>
                        <div class="input-group">
                            <input type="email" class="form-control" name="email" placeholder="Masukkan email Anda" required>
                            <div class="input-group-append">
                                <span class="input-group-text"><i class="fas fa-at"></i></span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password Anda" required>
                            <div class="input-group-append">
                                <span class="input-group-text toggle-password" style="cursor: pointer;">
                                    <i class="fas fa-eye" id="toggleIcon"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="remember-me">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="remember" name="remember">
                            <label class="custom-control-label" for="remember">
                                <small>Ingat saya</small>
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-login btn-block mt-3">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login
                    </button>
                </form>

                <div class="text-center mt-3">
                    <p class="text-muted mb-0">
                        <small>Demo User: admin@example.com / password</small>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
    <script>
        $('.toggle-password').click(function() {
            const input = $('#password');
            const icon = $('#toggleIcon');

            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                input.attr('type', 'password');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });

        setTimeout(() => $('.alert').fadeOut(), 5000);
    </script>
</body>
</html><?php /**PATH D:\si_arjan\resources\views/auth/login.blade.php ENDPATH**/ ?>