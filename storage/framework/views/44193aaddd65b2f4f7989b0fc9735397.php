

<?php $__env->startSection('title', 'Modifier commerçant'); ?>

<?php $__env->startSection('content'); ?>

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="<?php echo e(route('admin.commercants.index')); ?>" class="btn btn-sm" style="background:#f1f1f1;color:#333;">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
    <h5 class="mb-0" style="font-weight:700;">Modifier : <?php echo e($commercant->nom ?? $commercant->name); ?></h5>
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
        <form method="POST" action="<?php echo e(route('admin.commercants.update', $commercant->id)); ?>">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-600">Nom *</label>
                    <input type="text" name="name" class="form-control"
                        value="<?php echo e(old('name', $commercant->nom ?? $commercant->name)); ?>"
                        required placeholder="Nom du commerçant">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-600">Email *</label>
                    <input type="email" name="email" class="form-control"
                        value="<?php echo e(old('email', $commercant->email)); ?>"
                        required placeholder="email@exemple.com">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-600">Téléphone</label>
                    <input type="text" name="telephone" class="form-control"
                        value="<?php echo e(old('telephone', $commercant->telephone)); ?>"
                        placeholder="06XXXXXXXX">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-600">
                        Nouveau mot de passe
                        <small class="text-muted">(laisser vide pour ne pas changer)</small>
                    </label>
                    <div style="position:relative">
                        <input type="password" name="password" id="password"
                            class="form-control" placeholder="Minimum 6 caractères"
                            style="padding-right:40px">
                        <button type="button" onclick="togglePassword('password', 'eye1')"
                            style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#888;padding:0">
                            <i class="fas fa-eye" id="eye1"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-600">Confirmer le mot de passe</label>
                    <div style="position:relative">
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            class="form-control" placeholder="Répéter le mot de passe"
                            style="padding-right:40px">
                        <button type="button" onclick="togglePassword('password_confirmation', 'eye2')"
                            style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#888;padding:0">
                            <i class="fas fa-eye" id="eye2"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Enregistrer les modifications
                </button>
                <a href="<?php echo e(route('admin.commercants.index')); ?>" class="btn" style="background:#f1f1f1;color:#333;">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function togglePassword(fieldId, eyeId) {
    const field = document.getElementById(fieldId);
    const eye   = document.getElementById(eyeId);
    if (field.type === 'password') {
        field.type = 'text';
        eye.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        field.type = 'password';
        eye.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Documents\swiftdrop\resources\views/admin/commercants/edit.blade.php ENDPATH**/ ?>