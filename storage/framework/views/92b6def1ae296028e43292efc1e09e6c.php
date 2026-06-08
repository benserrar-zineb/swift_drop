<?php $__env->startSection('title', 'Villes & Tarifs'); ?>

<?php $__env->startSection('content'); ?>

<div class="d-flex justify-content-end mb-4">
    <a href="<?php echo e(route('admin.villes.create')); ?>" class="btn btn-primary btn-sm">
        <i class="fas fa-plus"></i> Nouvelle ville
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Ville</th>
                        <th>Prix Livraison</th>
                        <th>Commandes</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $villes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $ville): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td style="color:#888899;"><?php echo e($index + 1); ?></td>
                        <td style="font-weight:600;"><?php echo e($ville->nom); ?></td>
                        <td style="font-weight:700;color:#FF4D00;"><?php echo e($ville->prix_livraison); ?> DH</td>
                        <td style="color:#888899;"><?php echo e($ville->commandes()->count()); ?></td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="<?php echo e(route('admin.villes.edit', $ville->id)); ?>" class="btn btn-edit btn-icon btn-sm">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form method="POST" action="<?php echo e(route('admin.villes.destroy', $ville->id)); ?>">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-delete btn-icon btn-sm"
                                        onclick="return confirm('Supprimer cette ville ?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5" style="color:#888899;">
                            Aucune ville enregistrée.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Documents\swiftdrop\resources\views/admin/villes/index.blade.php ENDPATH**/ ?>