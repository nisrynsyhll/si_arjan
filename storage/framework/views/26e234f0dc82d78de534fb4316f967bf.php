

<?php $__env->startSection('title', 'Detail Laporan Gangguan — ArsipNet'); ?>
<?php $__env->startSection('page-title', 'Detail Laporan Gangguan'); ?>
<?php $__env->startSection('breadcrumb', 'Detail'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-file-alt mr-2"></i>Informasi Laporan Gangguan</h3>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong><i class="fas fa-hashtag text-muted mr-2"></i>ID</strong>
                    </div>
                    <div class="col-md-9">
                        <p><?php echo e($laporanGangguan->id); ?></p>
                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong><i class="fas fa-calendar text-warning mr-2"></i>Tanggal</strong>
                    </div>
                    <div class="col-md-9">
                        <p><?php echo e($laporanGangguan->tanggal->format('d M Y')); ?></p>
                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong><i class="fas fa-map-marker-alt text-danger mr-2"></i>Lokasi</strong>
                    </div>
                    <div class="col-md-9">
                        <p><?php echo e($laporanGangguan->lokasi); ?></p>
                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong><i class="fas fa-align-left text-primary mr-2"></i>Deskripsi</strong>
                    </div>
                    <div class="col-md-9">
                        <p style="white-space: pre-wrap;"><?php echo e($laporanGangguan->deskripsi); ?></p>
                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong><i class="fas fa-tasks text-info mr-2"></i>Pekerjaan</strong>
                    </div>
                    <div class="col-md-9">
                        <p><?php echo e($laporanGangguan->pekerjaan->nama_pekerjaan ?? '-'); ?></p>
                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong><i class="fas fa-calendar-alt text-success mr-2"></i>Dibuat Pada</strong>
                    </div>
                    <div class="col-md-9">
                        <p><?php echo e($laporanGangguan->created_at->format('d M Y H:i')); ?></p>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-3">
                        <strong><i class="fas fa-sync-alt text-muted mr-2"></i>Diperbarui</strong>
                    </div>
                    <div class="col-md-9">
                        <p><?php echo e($laporanGangguan->updated_at->format('d M Y H:i')); ?></p>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="<?php echo e(route('laporan-gangguans.index')); ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <a href="<?php echo e(route('laporan-gangguans.edit', $laporanGangguan)); ?>" class="btn btn-primary float-right">
                    <i class="fas fa-edit"></i> Edit
                </a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\si_arjan\resources\views/laporan_gangguans/show.blade.php ENDPATH**/ ?>