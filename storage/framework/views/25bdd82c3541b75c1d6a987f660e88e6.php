<?php $__env->startSection('title', 'Demander un Ramassage'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .form-card { background:#fff; border:1px solid #E2E2E6; border-radius:16px; padding:28px; margin-bottom:20px; box-shadow:0 2px 8px rgba(0,0,0,0.04); }
    .form-card-title { font-family:'Barlow Condensed',sans-serif; font-size:20px; font-weight:900; margin-bottom:20px; display:flex; align-items:center; gap:10px; color:#1A1A2E; }
    .form-card-title i { color:#f04e1a; }
    .colis-list { display:flex; flex-direction:column; gap:10px; }
    .colis-item { display:flex; align-items:center; gap:14px; padding:14px 16px; background:#F0F0F2; border:1px solid #E2E2E6; border-radius:10px; cursor:pointer; transition:border-color .2s; }
    .colis-item:hover { border-color:#f04e1a; }
    .colis-item input[type="radio"] { width:18px; height:18px; accent-color:#f04e1a; flex-shrink:0; }
    .colis-num { font-family:'Barlow Condensed',sans-serif; font-weight:900; color:#f04e1a; font-size:16px; }
    .colis-info { font-size:12px; color:#888899; margin-top:2px; }
    .colis-montant { margin-left:auto; font-weight:700; color:#f04e1a; }
    .badge-attente { background:rgba(234,179,8,.15); color:#d97706; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:700; }
    .empty-colis { text-align:center; padding:24px; color:#888899; font-size:14px; }
    .btn-orange { background:#f04e1a; color:#fff; border:none; padding:12px 28px; border-radius:10px; font-weight:700; font-size:15px; cursor:pointer; display:inline-flex; align-items:center; gap:8px; }
    .btn-orange:hover { background:#ff6b35; }
    .btn-back { background:#F0F0F2; color:#1A1A2E; border:1px solid #E2E2E6; padding:12px 20px; border-radius:10px; font-weight:600; font-size:14px; text-decoration:none; display:inline-flex; align-items:center; gap:8px; }
    .btn-back:hover { background:#E2E2E6; }
    .error { color:#ef4444; font-size:12px; margin-top:6px; }
</style>

<div style="max-width:700px;">
    <form method="POST" action="<?php echo e(route('commercant.ramassages.store')); ?>">
        <?php echo csrf_field(); ?>

        <div class="form-card">
            <div class="form-card-title">
                <i class="fa-solid fa-boxes-stacked"></i>
                Liste des colis à ramasser — <?php echo e($commandes->count()); ?>

            </div>
            <?php if($commandes->count() > 0): ?>
                <div class="colis-list">
                    <?php $__currentLoopData = $commandes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cmd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label class="colis-item" onclick="remplirChamps(<?php echo e($cmd->id); ?>)">
                        <input type="radio" name="commande_id" value="<?php echo e($cmd->id); ?>" required>
                        <div style="flex:1;">
                            <div class="colis-num"><?php echo e($cmd->numero_commande); ?></div>
                            <div class="colis-info"><?php echo e($cmd->nom_client); ?> · <?php echo e($cmd->ville->nom ?? '—'); ?></div>
                        </div>
                        <span class="badge-attente"><?php echo e(ucfirst(str_replace('_',' ',$cmd->statut))); ?></span>
                        <div class="colis-montant"><?php echo e(number_format($cmd->montant,0)); ?> DH</div>
                    </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                <div class="empty-colis">
                    <i class="fa-solid fa-box-open" style="font-size:32px;margin-bottom:10px;opacity:.3;display:block;"></i>
                    Aucune commande en attente disponible.
                </div>
            <?php endif; ?>
        </div>

        <div class="form-card">
            <div class="form-card-title">
                <i class="fa-solid fa-location-dot"></i>
                Informations de ramassage
            </div>
            <div class="form-group" style="margin-bottom:20px;">
                <label class="form-label">Adresse de ramassage</label>
                <input type="text" name="adresse" id="champ_adresse" class="form-control"
                    value="<?php echo e(old('adresse')); ?>"
                    placeholder="Ex: 12 Rue Hassan II, Casablanca">
                <?php $__errorArgs = ['adresse'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="form-group" style="margin-bottom:20px;">
                <label class="form-label">Ville</label>
                <select name="ville_id" id="champ_ville" class="form-select no-select2">
                    <option value="">-- Choisir une ville --</option>
                    <?php $__currentLoopData = $villes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ville): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($ville->id); ?>" <?php echo e(old('ville_id') == $ville->id ? 'selected' : ''); ?>>
                            <?php echo e($ville->nom); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['ville_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="form-group" style="margin-bottom:20px;">
                <label class="form-label">Date souhaitée</label>
                <input type="date" name="date_souhaitee" class="form-control"
                    value="<?php echo e(old('date_souhaitee')); ?>"
                    min="<?php echo e(date('Y-m-d')); ?>">
                <?php $__errorArgs = ['date_souhaitee'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="form-group" style="margin-bottom:20px;">
                <label class="form-label">Remarque (optionnel)</label>
                <textarea name="remarque" class="form-control" placeholder="Ex: Disponible après 10h..."><?php echo e(old('remarque')); ?></textarea>
            </div>
            <div style="display:flex;gap:12px;margin-top:8px;">
                <a href="<?php echo e(route('commercant.ramassages.index')); ?>" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Annuler
                </a>
                <button type="submit" class="btn-orange">
                    <i class="fa-solid fa-paper-plane"></i> Enregistrer
                </button>
            </div>
        </div>
    </form>
</div>

<script>
const commandesData = {
    <?php $__currentLoopData = $commandes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cmd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php echo e($cmd->id); ?>: {
        adresse: "<?php echo e(addslashes($cmd->adresse_client)); ?>",
        ville_id: "<?php echo e($cmd->ville_id); ?>"
    },
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
};

function remplirChamps(id) {
    const cmd = commandesData[id];
    if (!cmd) return;
    document.getElementById('champ_adresse').value = cmd.adresse;
    document.getElementById('champ_ville').value   = cmd.ville_id;
}
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.commercant', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Pictures\swiftdrop\resources\views/commercant/ramassages/create.blade.php ENDPATH**/ ?>