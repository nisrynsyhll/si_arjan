<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="<?php echo e(route('dashboard.index')); ?>" class="brand-link">
        <i class="fas fa-archive brand-image img-circle elevation-3" style="opacity: .8"></i>
        <span class="brand-text font-weight-light">SiArjan</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="https://via.placeholder.com/40" class="img-circle elevation-2" alt="User">
            </div>
            <div class="info">
                <a href="#" class="d-block">Arsip Data Jaringan</a>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="<?php echo e(route('dashboard.index')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboard.*') ? 'active' : ''); ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('pekerjaans.index')); ?>" class="nav-link <?php echo e(request()->routeIs('pekerjaans.*') ? 'active' : ''); ?>">
                        <i class="nav-icon fas fa-briefcase"></i>
                        <p>Pekerjaan</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('laporan-gangguans.index')); ?>" class="nav-link <?php echo e(request()->routeIs('laporan-gangguans.*') ? 'active' : ''); ?>">
                        <i class="nav-icon fas fa-exclamation-triangle"></i>
                        <p>Laporan Gangguan</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('update-statuses.index')); ?>" class="nav-link <?php echo e(request()->routeIs('update-statuses.*') ? 'active' : ''); ?>">
                        <i class="nav-icon fas fa-sync-alt"></i>
                        <p>Update Status</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('monitoring-sistems.index')); ?>" class="nav-link <?php echo e(request()->routeIs('monitoring-sistems.*') ? 'active' : ''); ?>">
                        <i class="nav-icon fas fa-desktop"></i>
                        <p>Monitoring Sistem</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('users.index')); ?>" class="nav-link <?php echo e(request()->routeIs('users.*') ? 'active' : ''); ?>">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Pengguna</p>
                    </a>
                </li>
                <li class="nav-header">SETTINGS</li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-cogs"></i>
                        <p>Pengaturan</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
<?php /**PATH D:\si_arjan\resources\views/partials/sidebar.blade.php ENDPATH**/ ?>