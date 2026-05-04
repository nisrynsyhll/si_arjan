

<?php $__env->startSection('title', 'Dashboard — ArsipNet'); ?>
<?php $__env->startSection('page-title', 'Dashboard'); ?>
<?php $__env->startSection('breadcrumb', 'Ringkasan'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3><?php echo e(number_format($totalPekerjaan ?? 0)); ?></h3>
                <p>Total Pekerjaan</p>
            </div>
            <div class="icon"><i class="fas fa-briefcase"></i></div>
            <a href="<?php echo e(route('pekerjaans.index')); ?>" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3><?php echo e(number_format($totalLaporan ?? 0)); ?></h3>
                <p>Total Laporan Gangguan</p>
            </div>
            <div class="icon"><i class="fas fa-file-alt"></i></div>
            <a href="<?php echo e(route('laporan-gangguans.index')); ?>" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3><?php echo e(number_format($totalUpdateStatus ?? 0)); ?></h3>
                <p>Update Status</p>
            </div>
            <div class="icon"><i class="fas fa-sync-alt"></i></div>
            <a href="<?php echo e(route('update-statuses.index')); ?>" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3><?php echo e(number_format($totalMonitoring ?? 0)); ?></h3>
                <p>Monitoring Sistem</p>
            </div>
            <div class="icon"><i class="fas fa-desktop"></i></div>
            <a href="<?php echo e(route('monitoring-sistems.index')); ?>" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-7">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-map-signs mr-1"></i> Alur Aplikasi</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php $__currentLoopData = ['Login', 'Dashboard', 'Input Laporan', 'Tracking', 'Kelola User', 'Akses Sistem', 'Database', 'Update Status', 'Logout']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-6 mb-2">
                            <div class="info-box bg-light">
                                <span class="info-box-icon text-info"><i class="fas fa-angle-right"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text"><?php echo e($step); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title">Ringkasan Arsip</h3>
            </div>
            <div class="card-body">
                <p class="text-muted">Updated 1 menit yang lalu</p>
                <div class="progress-group">
                    Pengajuan Perizinan
                    <span class="float-right"><b>4208</b></span>
                    <div class="progress progress-sm">
                        <div class="progress-bar bg-primary" style="width: 20%"></div>
                    </div>
                </div>
                <div class="progress-group">
                    Laporan Bulanan
                    <span class="float-right"><b>2760</b></span>
                    <div class="progress progress-sm">
                        <div class="progress-bar bg-success" style="width: 27%"></div>
                    </div>
                </div>
                <div class="progress-group">
                    Dokumen Internal
                    <span class="float-right"><b>1534</b></span>
                    <div class="progress progress-sm">
                        <div class="progress-bar bg-warning" style="width: 31%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">Pemberitahuan</h3>
            </div>
            <div class="card-body">
                <div class="callout callout-danger">
                    <h5><i class="fas fa-exclamation-circle"></i> Maintenance 09 Apr</h5>
                    <p>Backup data sebelum maintenance.</p>
                </div>
                <div class="callout callout-info">
                    <h5><i class="fas fa-shield-alt"></i> Backup Otomatis</h5>
                    <p>Berjalan setiap 24 jam.</p>
                </div>
                <div class="callout callout-success">
                    <h5><i class="fas fa-envelope"></i> 5 Notifikasi</h5>
                    <p>Belum dibaca.</p>
                </div>
                <a href="<?php echo e(route('pekerjaans.index')); ?>" class="btn btn-primary btn-block">Lihat Pekerjaan</a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\si_arjan\resources\views/dashboard.blade.php ENDPATH**/ ?>