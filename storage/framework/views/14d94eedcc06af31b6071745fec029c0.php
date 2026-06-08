<?php $__env->startSection('title', 'Demande de Retour'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .form-card { background:var(--surface); border:1px solid #E2E2E6; border-radius:16px; padding:28px; margin-bottom:20px; }
    .form-card-title { font-family:'Syne',sans-serif; font-size:18px; font-weight:700; margin-bottom:20px; display:flex; align-items:center; gap:10px; }
    .form-card-title i { color:var(--primary); }
    .form-group { margin-bottom:20px; }
    .form-row { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
    .error { color:#ef4444; font-size:12px; margin-top:6px; }

    /* Type cards */
    .type-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:8px; }
    .type-card { border:2px solid #E2E2E6; border-radius:14px; padding:24px; text-align:center; cursor:pointer; transition:all .2s; position:relative; }
    .type-card:hover { border-color:var(--primary); background:rgba(255,77,0,.05); }
    .type-card input[type="radio"] { position:absolute; top:14px; left:14px; width:18px; height:18px; accent-color:var(--primary); }
    .type-card.selected { border-color:var(--primary); background:rgba(255,77,0,.08); }
    .type-card i { font-size:32px; color:var(--primary); margin-bottom:12px; display:block; }
    .type-card-title { font-weight:700; font-size:15px; margin-bottom:6px; }
    .type-card-desc { font-size:12px; color:#888899; line-height:1.5; }

    /* Colis list */
    .colis-list { display:flex; flex-direction:column; gap:10px; }
    .colis-item { display:flex; align-items:center; gap:14px; padding:14px 16px; background:#F0F0F2; border:1px solid #E2E2E6; border-radius:10px; cursor:pointer; transition:border-color .2s; }
    .colis-item:hover { border-color:var(--primary); }
    .colis-item input[type="radio"] { width:18px; height:18px; accent-color:var(--primary); flex-shrink:0; }
    .colis-num { font-weight:700; color:var(--primary); font-size:16px; }
    .colis-info { font-size:12px; color:#888899; margin-top:2px; }
    .colis-montant { margin-left:auto; font-weight:700; color:var(--primary); }
    .badge-retournee { background:rgba(107,114,128,.15); color:#9ca3af; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:700; }
    .badge-annulee { background:rgba(239,68,68,.15); color:#ef4444; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:700; }
    .empty-colis { text-align:center; padding:24px; color:#888899; font-size:14px; }

    .btn-orange { background:#FF4D00; color:#fff; border:none; padding:12px 28px; border-radius:10px; font-weight:700; font-size:15px; cursor:pointer; display:inline-flex; align-items:center; gap:8px; font-family:'Barlow',sans-serif; }
    .btn-back { background:#F0F0F2; color:#888899; border:1px solid #E2E2E6; padding:12px 20px; border-radius:10px; font-weight:600; font-size:14px; text-decoration:none; display:inline-flex; align-items:center; gap:8px; }
</style>

<div style="max-width:800px;">
    <form method="POST" action="<?php echo e(route('commercant.retours.store')); ?>">
        <?php echo csrf_field(); ?>

        <div class="form-card">
            <div class="form-card-title">
                <i class="fa-solid fa-rotate-left"></i>
                Type de retour
            </div>
            <div class="type-grid">
                <label class="type-card <?php echo e(old('type') == 'client' ? 'selected' : ''); ?>">
                    <input type="radio" name="type" value="client" <?php echo e(old('type') == 'client' ? 'checked' : ''); ?> required>
                    <i class="fa-solid fa-user-xmark"></i>
                    <div class="type-card-title">Retour client</div>
                    <div class="type-card-desc">Le client refuse ou est absent lors de la livraison.</div>
                </label>
                <label class="type-card <?php echo e(old('type') == 'commercant' ? 'selected' : ''); ?>">
                    <input type="radio" name="type" value="commercant" <?php echo e(old('type') == 'commercant' ? 'checked' : ''); ?>>
                    <i class="fa-solid fa-shop-slash"></i>
                    <div class="type-card-title">Retour commerçant</div>
                    <div class="type-card-desc">Vous souhaitez récupérer votre colis pour une autre raison.</div>
                </label>
            </div>
            <?php $__errorArgs = ['type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="form-card">
            <div class="form-card-title">
                <i class="fa-solid fa-boxes-stacked"></i>
                Sélectionner le colis — <?php echo e($commandes->count()); ?>

            </div>
            <?php if($commandes->count() > 0): ?>
                <div class="colis-list">
                    <?php $__currentLoopData = $commandes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cmd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label class="colis-item">
                        <input type="radio" name="commande_id" value="<?php echo e($cmd->id); ?>" required>
                        <div style="flex:1;">
                            <div class="colis-num"><?php echo e($cmd->numero_commande); ?></div>
                            <div class="colis-info"><?php echo e($cmd->nom_client); ?> · <?php echo e($cmd->ville->nom ?? '—'); ?></div>
                        </div>
                        <?php if($cmd->statut === 'retournee'): ?>
                            <span class="badge-retournee">Retournée</span>
                        <?php elseif($cmd->statut === 'annulee'): ?>
                            <span class="badge-annulee">Annulée</span>
                        <?php endif; ?>
                        <div class="colis-montant"><?php echo e(number_format($cmd->montant, 0)); ?> DH</div>
                    </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                <div class="empty-colis">
                    <i class="fa-solid fa-box-open" style="font-size:32px;margin-bottom:10px;opacity:.3;display:block;"></i>
                    Aucun colis éligible au retour.
                </div>
            <?php endif; ?>
            <?php $__errorArgs = ['commande_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="form-card">
            <div class="form-card-title">
                <i class="fa-solid fa-comment-dots"></i>
                Remarque (optionnel)
            </div>
            <div class="form-group">
                <textarea name="remarque" class="form-control" placeholder="Expliquez la raison du retour..."><?php echo e(old('remarque')); ?></textarea>
            </div>
            <div style="display:flex;gap:12px;margin-top:8px;">
                <a href="<?php echo e(route('commercant.retours.index')); ?>" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Annuler
                </a>
                <button type="submit" class="btn-orange">
                    <i class="fa-solid fa-paper-plane"></i> Envoyer la demande
                </button>
            </div>
        </div>

    </form>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.commercant', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Documents\swiftdrop\resources\views/commercant/retours/create.blade.php ENDPATH**/ ?>