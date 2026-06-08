<?php $__env->startSection('title', 'Mon Compte'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .profil-grid { display:grid; grid-template-columns:280px 1fr; gap:24px; align-items:start; }
    .profil-card { background:#fff; border:1px solid #E2E2E6; border-radius:16px; padding:28px; text-align:center; box-shadow:0 2px 8px rgba(0,0,0,.04); }
    .avatar-big { width:90px; height:90px; background:#FF4D00; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:38px; font-weight:900; color:#fff; margin:0 auto 14px; }
    .profil-name { font-family:'Syne',sans-serif; font-size:20px; font-weight:700; color:#1A1A2E; margin-bottom:4px; }
    .profil-role { display:inline-block; background:rgba(255,77,0,0.1); color:#FF4D00; font-size:12px; font-weight:600; padding:4px 14px; border-radius:20px; margin-bottom:20px; }
    .info-row { display:flex; align-items:center; gap:10px; padding:9px 0; border-bottom:1px solid #E2E2E6; text-align:left; font-size:13px; }
    .info-row:last-child { border-bottom:none; }
    .info-row i { color:#FF4D00; width:16px; flex-shrink:0; }
    .info-row span { color:#888899; word-break:break-all; }
    .form-card { background:#fff; border:1px solid #E2E2E6; border-radius:16px; padding:28px; margin-bottom:20px; box-shadow:0 2px 8px rgba(0,0,0,.04); }
    .form-card-title { font-family:'Syne',sans-serif; font-size:16px; font-weight:600; color:#1A1A2E; margin-bottom:20px; display:flex; align-items:center; gap:10px; border-bottom:1px solid #E2E2E6; padding-bottom:14px; }
    .form-card-title i { color:#FF4D00; }
    .form-grid2 { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
    .form-group2 { display:flex; flex-direction:column; gap:6px; }
    .form-group2.full { grid-column:1/-1; }
    .form-group2 label { font-size:11px; font-weight:700; color:#888899; text-transform:uppercase; letter-spacing:1px; }
    .form-group2 input { background:#F0F0F2; border:1px solid #E2E2E6; color:#1A1A2E; padding:11px 14px; border-radius:10px; font-size:14px; transition:border-color .2s; }
    .form-group2 input:focus { outline:none; border-color:#FF4D00; background:#fff; box-shadow:0 0 0 3px rgba(255,77,0,0.08); }
    .section-divider2 { font-size:11px; font-weight:700; color:#888899; text-transform:uppercase; letter-spacing:2px; margin:8px 0 4px; display:flex; align-items:center; gap:10px; grid-column:1/-1; }
    .section-divider2::after { content:''; flex:1; height:1px; background:#E2E2E6; }
    .btn-save { background:#FF4D00; color:#fff; border:none; padding:11px 26px; border-radius:10px; font-size:14px; font-weight:600; cursor:pointer; margin-top:16px; display:inline-flex; align-items:center; gap:8px; transition:background .2s; }
    .btn-save:hover { background:#cc3d00; }
    .alert-ok  { background:rgba(16,185,129,0.08); border:1px solid rgba(16,185,129,0.25); color:#059669; padding:12px 16px; border-radius:10px; margin-bottom:20px; display:flex; align-items:center; gap:10px; }
    .alert-err { background:rgba(239,68,68,0.08); border:1px solid rgba(239,68,68,0.25); color:#dc2626; padding:12px 16px; border-radius:10px; margin-bottom:16px; font-size:13px; display:flex; align-items:center; gap:8px; }
</style>

<?php if(session('success')): ?>
    <div class="alert-ok"><i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if(session('success_password')): ?>
    <div class="alert-ok"><i class="fas fa-check-circle"></i> <?php echo e(session('success_password')); ?></div>
<?php endif; ?>

<div class="profil-grid">
    <div class="profil-card">
        <div class="avatar-big"><?php echo e(strtoupper(substr($user->nom ?? $user->name, 0, 1))); ?></div>
        <div class="profil-name"><?php echo e($user->nom ?? $user->name); ?></div>
        <span class="profil-role">🛡️ Administrateur</span>
        <div class="info-row"><i class="fas fa-envelope"></i><span><?php echo e($user->email); ?></span></div>
        <div class="info-row"><i class="fas fa-phone"></i><span><?php echo e($user->telephone ?? '—'); ?></span></div>
        <div class="info-row"><i class="fas fa-city"></i><span><?php echo e($user->ville ?? '—'); ?></span></div>
        <div class="info-row"><i class="fas fa-map-marker-alt"></i><span><?php echo e($user->adresse ?? '—'); ?></span></div>
        <div class="info-row"><i class="fas fa-university"></i><span><?php echo e($user->nom_banque ?? '—'); ?></span></div>
        <div class="info-row"><i class="fas fa-hashtag"></i><span><?php echo e($user->numero_compte ?? '—'); ?></span></div>
    </div>

    <div>
        <div class="form-card">
            <div class="form-card-title"><i class="fas fa-edit"></i> Informations personnelles</div>
            <form method="POST" action="<?php echo e(route('profil.update')); ?>">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <div class="form-grid2">
                    <div class="form-group2">
                        <label>Nom complet</label>
                        <input type="text" name="nom" value="<?php echo e(old('nom', $user->nom ?? $user->name)); ?>" required>
                    </div>
                    <div class="form-group2">
                        <label>Adresse électronique</label>
                        <input type="email" name="email" value="<?php echo e(old('email', $user->email)); ?>" required>
                    </div>
                    <div class="form-group2">
                        <label>Numéro de téléphone</label>
                        <input type="text" name="telephone" value="<?php echo e(old('telephone', $user->telephone)); ?>">
                    </div>
                    <div class="form-group2">
                        <label>Ville</label>
                        <input type="text" name="ville" value="<?php echo e(old('ville', $user->ville)); ?>">
                    </div>
                    <div class="form-group2 full">
                        <label>Adresse</label>
                        <input type="text" name="adresse" value="<?php echo e(old('adresse', $user->adresse)); ?>">
                    </div>
                    <div class="section-divider2">Informations bancaires</div>
                    <div class="form-group2">
                        <label>Nom de banque</label>
                        <input type="text" name="nom_banque" value="<?php echo e(old('nom_banque', $user->nom_banque)); ?>">
                    </div>
                    <div class="form-group2">
                        <label>Numéro de compte</label>
                        <input type="text" name="numero_compte" value="<?php echo e(old('numero_compte', $user->numero_compte)); ?>">
                    </div>
                </div>
                <button type="submit" class="btn-save"><i class="fas fa-save"></i> Enregistrer</button>
            </form>
        </div>

        <div class="form-card">
            <div class="form-card-title"><i class="fas fa-lock"></i> Changer le mot de passe</div>
            <?php if($errors->has('current_password')): ?>
                <div class="alert-err"><i class="fas fa-times-circle"></i> <?php echo e($errors->first('current_password')); ?></div>
            <?php endif; ?>
            <form method="POST" action="<?php echo e(route('profil.password')); ?>">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <div class="form-grid2">
                    <div class="form-group2 full">
                        <label>Mot de passe actuel</label>
                        <input type="password" name="current_password" required>
                    </div>
                    <div class="form-group2">
                        <label>Nouveau mot de passe</label>
                        <input type="password" name="password" required>
                    </div>
                    <div class="form-group2">
                        <label>Confirmer</label>
                        <input type="password" name="password_confirmation" required>
                    </div>
                </div>
                <button type="submit" class="btn-save"><i class="fas fa-key"></i> Changer le mot de passe</button>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Documents\swiftdrop\resources\views/admin/profil.blade.php ENDPATH**/ ?>