

<?php $__env->startSection('title', 'Laporan Gangguan — ArsipNet'); ?>
<?php $__env->startSection('page-title', 'Laporan Gangguan'); ?>
<?php $__env->startSection('breadcrumb', 'Laporan'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="card card-info">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Daftar Laporan Gangguan</h3>
                <a href="<?php echo e(route('laporan-gangguans.create')); ?>" class="btn btn-sm btn-success">
                    <i class="fas fa-plus"></i> Tambah Laporan
                </a>
            </div>

            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                    <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="thead-light">
                            <tr>
                                <th width="5%">ID</th>
                                <th width="12%">Tanggal</th>
                                <th>Lokasi</th>
                                <th>Pekerjaan</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $laporanGangguans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $laporan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($laporan->id); ?></td>
                                    <td><?php echo e($laporan->tanggal->format('d M Y')); ?></td>
                                    <td><?php echo e($laporan->lokasi); ?></td>
                                    <td><?php echo e($laporan->pekerjaan->nama_pekerjaan ?? '-'); ?></td>
                                    <td>
                                        <a href="<?php echo e(route('laporan-gangguans.show', $laporan)); ?>" class="btn btn-xs btn-info" title="Lihat">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?php echo e(route('laporan-gangguans.edit', $laporan)); ?>" class="btn btn-xs btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="<?php echo e(route('laporan-gangguans.destroy', $laporan)); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus laporan ini?');">
                                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-xs btn-danger" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox text-muted" style="font-size: 2em;"></i>
                                        <p class="mt-2">Belum ada laporan gangguan.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php if($laporanGangguans->hasPages()): ?>
                <div class="card-footer">
                    <?php echo e($laporanGangguans->links('pagination::bootstrap-4')); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\si_arjan\resources\views/laporan_gangguans/index.blade.php ENDPATH**/ ?>