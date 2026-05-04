

<?php $__env->startSection('title', 'Monitoring Sistem — ArsipNet'); ?>
<?php $__env->startSection('page-title', 'Monitoring Sistem'); ?>
<?php $__env->startSection('breadcrumb', 'Monitoring'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="card card-danger">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Daftar Monitoring Sistem</h3>
                <a href="<?php echo e(route('monitoring-sistems.create')); ?>" class="btn btn-sm btn-success">
                    <i class="fas fa-plus"></i> Tambah Monitoring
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
                                <th>Kondisi Sistem</th>
                                <th>Update Status</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $monitoringSistems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $monitor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($monitor->id); ?></td>
                                    <td><?php echo e($monitor->tanggal_monitoring->format('d M Y')); ?></td>
                                    <td><?php echo e($monitor->kondisi_sistem); ?></td>
                                    <td><?php echo e($monitor->updateStatus->status_pekerjaan ?? '-'); ?></td>
                                    <td>
                                        <a href="<?php echo e(route('monitoring-sistems.show', $monitor)); ?>" class="btn btn-xs btn-info" title="Lihat">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?php echo e(route('monitoring-sistems.edit', $monitor)); ?>" class="btn btn-xs btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="<?php echo e(route('monitoring-sistems.destroy', $monitor)); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus monitoring?');">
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
                                        <p class="mt-2">Belum ada monitoring sistem.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php if($monitoringSistems->hasPages()): ?>
                <div class="card-footer">
                    <?php echo e($monitoringSistems->links('pagination::bootstrap-4')); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\si_arjan\resources\views/monitoring_sistems/index.blade.php ENDPATH**/ ?>