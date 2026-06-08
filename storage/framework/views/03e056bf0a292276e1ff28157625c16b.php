

<?php $__env->startSection('title', 'Commerçants'); ?>

<?php $__env->startSection('content'); ?>

<div class="d-flex justify-content-end mb-4">
    <a href="<?php echo e(route('admin.commercants.create')); ?>" class="btn btn-primary btn-sm">
        <i class="fas fa-plus"></i> Nouveau commerçant
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Commerçant</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Commandes</th>
                        <th>Inscrit le</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $commercants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $commercant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div style="width:38px;height:38px;background:rgba(255,77,0,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;color:#FF4D00;flex-shrink:0;">
                                    <?php echo e(strtoupper(substr($commercant->nom ?? $commercant->name, 0, 2))); ?>

                                </div>
                                <span style="font-weight:600;"><?php echo e($commercant->nom ?? $commercant->name); ?></span>
                            </div>
                        </td>
                        <td style="color:#888899;"><?php echo e($commercant->email); ?></td>
                        <td><?php echo e($commercant->telephone ?? '—'); ?></td>
                        <td style="font-weight:700;color:#FF4D00;"><?php echo e($commercant->commandes()->count()); ?></td>
                        <td style="color:#888899;"><?php echo e($commercant->created_at->format('d/m/Y')); ?></td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="<?php echo e(route('admin.commercants.edit', $commercant->id)); ?>" class="btn btn-edit btn-icon btn-sm">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form method="POST" action="<?php echo e(route('admin.commercants.destroy', $commercant->id)); ?>">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-delete btn-icon btn-sm"
                                        onclick="return confirm('Supprimer ce commerçant ?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5" style="color:#888899;">
                            Aucun commerçant enregistré.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Documents\swiftdrop\resources\views/admin/commercants/index.blade.php ENDPATH**/ ?>