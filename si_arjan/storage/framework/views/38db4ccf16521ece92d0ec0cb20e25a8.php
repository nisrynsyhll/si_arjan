

<?php $__env->startSection('title', 'Pekerjaan — ArsipNet'); ?>
<?php $__env->startSection('page-title', 'Data Pekerjaan'); ?>
<?php $__env->startSection('breadcrumb', 'Pekerjaan'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="card card-primary">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Daftar Pekerjaan</h3>
                <a href="<?php echo e(route('pekerjaans.create')); ?>" class="btn btn-sm btn-success">
                    <i class="fas fa-plus"></i> Tambah Pekerjaan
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
                                <th>Nama Pekerjaan</th>
                                <th width="12%">Status</th>
                                <th>Pemilik</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $pekerjaans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pekerjaan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($pekerjaan->id); ?></td>
                                    <td><?php echo e($pekerjaan->nama_pekerjaan); ?></td>
                                    <td>
                                        <?php if($pekerjaan->status === 'aktif'): ?>
                                            <span class="badge badge-success"><?php echo e(ucfirst($pekerjaan->status)); ?></span>
                                        <?php else: ?>
                                            <span class="badge badge-secondary"><?php echo e(ucfirst($pekerjaan->status)); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo e($pekerjaan->user->name ?? '-'); ?></td>
                                    <td>
                                        <a href="<?php echo e(route('pekerjaans.show', $pekerjaan)); ?>" class="btn btn-xs btn-info" title="Lihat">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?php echo e(route('pekerjaans.edit', $pekerjaan)); ?>" class="btn btn-xs btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="<?php echo e(route('pekerjaans.destroy', $pekerjaan)); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus pekerjaan ini?');">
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
                                        <p class="mt-2">Belum ada pekerjaan.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php if($pekerjaans->hasPages()): ?>
                <div class="card-footer">
                    <?php echo e($pekerjaans->links('pagination::bootstrap-4')); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\si_arjan\resources\views/pekerjaans/index.blade.php ENDPATH**/ ?>