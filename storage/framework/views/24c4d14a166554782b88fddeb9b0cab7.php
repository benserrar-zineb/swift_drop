<?php $__env->startSection('title', 'Nouveau livreur'); ?>

<?php $__env->startSection('content'); ?>

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="<?php echo e(route('admin.livreurs.index')); ?>" class="btn btn-sm" style="background:#f1f1f1;color:#333;">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
    <h5 class="mb-0" style="font-weight:700;">Nouveau livreur</h5>
</div>

<?php if(session('success')): ?>
<div class="alert alert-success mb-4"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<?php if($errors->any()): ?>
<div class="alert alert-danger mb-4">
    <ul class="mb-0">
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($error); ?></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?php echo e(route('admin.livreurs.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-600">Nom *</label>
                    <input type="text" name="nom" class="form-control"
                        value="<?php echo e(old('nom')); ?>"
                        required placeholder="Nom du livreur">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-600">Email *</label>
                    <input type="email" name="email" class="form-control"
                        value="<?php echo e(old('email')); ?>"
                        required placeholder="email@exemple.com">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-600">Téléphone *</label>
                    <input type="text" name="telephone" class="form-control"
                        value="<?php echo e(old('telephone')); ?>"
                        required placeholder="06XXXXXXXX">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-600">Mot de passe *</label>
                    <input type="password" name="password" class="form-control"
                        required placeholder="Minimum 6 caractères">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-600">Confirmer le mot de passe *</label>
                    <input type="password" name="password_confirmation" class="form-control"
                        required placeholder="Répéter le mot de passe">
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Créer le livreur
                </button>
                <a href="<?php echo e(route('admin.livreurs.index')); ?>" class="btn" style="background:#f1f1f1;color:#333;">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Pictures\swiftdrop\resources\views/admin/livreurs/create.blade.php ENDPATH**/ ?>