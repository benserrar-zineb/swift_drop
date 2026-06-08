<?php $__env->startSection('title', 'Détail Commande'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .content { display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-top:0; }
    .card { padding:20px; }
    .card-title { font-family:'Barlow Condensed',sans-serif; font-size:18px; font-weight:900; margin-bottom:12px; display:flex; align-items:center; gap:10px; }
    .card-title i { color:var(--orange); }
    .affecter-card { grid-column:1/-1; }
    .info-row { display:flex; justify-content:space-between; align-items:center; padding:8px 0; border-bottom:1px solid var(--border); }
    .info-row:last-child { border-bottom:none; }
    .info-label { font-size:12px; color:var(--muted); font-weight:600; text-transform:uppercase; letter-spacing:1px; }
    .info-value { font-weight:600; font-size:14px; }
    .badge-attente  { background:rgba(234,179,8,.15);  color:var(--yellow); }
    .badge-affectee { background:rgba(59,130,246,.15); color:var(--blue); }
    .badge-ramassee { background:rgba(240,78,26,.15);  color:var(--orange); }
    .badge-cours    { background:rgba(168,85,247,.15); color:#a855f7; }
    .badge-livree   { background:rgba(34,197,94,.15);  color:var(--green); }
    .badge-annulee  { background:rgba(239,68,68,.15);  color:var(--red); }
    .badge-retour   { background:rgba(107,114,128,.15);color:#6b7280; }
    select { width:100%; background:var(--surface2); border:1px solid var(--border); color:var(--text); padding:10px 14px; border-radius:10px; font-size:14px; font-family:'Barlow',sans-serif; margin-bottom:12px; }
    select:focus { outline:none; border-color:var(--orange); }
    .btn-orange { background:var(--orange); color:#fff; border:none; padding:10px 24px; border-radius:10px; font-weight:700; font-size:14px; cursor:pointer; display:inline-flex; align-items:center; gap:8px; font-family:'Barlow',sans-serif; }
    .btn-orange:hover { background:var(--orange2); }
</style>

<div class="content">

    
    <div class="card">
        <div class="card-title"><i class="fa-solid fa-user"></i> Infos Client</div>
        <div class="info-row">
            <span class="info-label">Nom</span>
            <span class="info-value"><?php echo e($commande->nom_client); ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Téléphone</span>
            <span class="info-value"><?php echo e($commande->telephone_client); ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Adresse</span>
            <span class="info-value"><?php echo e($commande->adresse_client); ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Ville</span>
            <span class="info-value"><?php echo e($commande->ville->nom ?? '—'); ?></span>
        </div>
    </div>

    
    <div class="card">
        <div class="card-title"><i class="fa-solid fa-box"></i> Infos Commande</div>
        <div class="info-row">
            <span class="info-label">Commerçant</span>
            <span class="info-value"><?php echo e($commande->commercant->nom ?? '—'); ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Montant</span>
            <span class="info-value" style="color:var(--orange);"><?php echo e(number_format($commande->montant,0)); ?> DH</span>
        </div>
        <div class="info-row">
            <span class="info-label">Prix livraison</span>
            <span class="info-value"><?php echo e($commande->prix_livraison); ?> DH</span>
        </div>
        <div class="info-row">
            <span class="info-label">Statut</span>
            <span class="info-value">
                <?php
                    $badgeClass = match($commande->statut) {
                        'en_attente' => 'badge-attente',
                        'confirmee'  => 'badge-affectee',
                        'affectee'   => 'badge-affectee',
                        'ramassee'   => 'badge-ramassee',
                        'en_cours'   => 'badge-cours',
                        'livree'     => 'badge-livree',
                        'annulee'    => 'badge-annulee',
                        'retournee'  => 'badge-retour',
                        default      => 'badge-attente',
                    };
                    $badgeLabel = match($commande->statut) {
                        'en_attente' => 'En attente',
                        'confirmee'  => 'Confirmée',
                        'affectee'   => 'Affectée',
                        'ramassee'   => 'Ramassée',
                        'en_cours'   => 'En cours',
                        'livree'     => 'Livrée',
                        'annulee'    => 'Annulée',
                        'retournee'  => 'Retournée',
                        default      => $commande->statut,
                    };
                ?>
                <span class="badge <?php echo e($badgeClass); ?>"><?php echo e($badgeLabel); ?></span>
            </span>
        </div>
        <div class="info-row">
            <span class="info-label">Date</span>
            <span class="info-value" style="color:var(--muted);"><?php echo e($commande->created_at->format('d/m/Y H:i')); ?></span>
        </div>
    </div>

    
    <?php if(!in_array($commande->statut, ['annulee', 'livree', 'retournee'])): ?>
    <div class="card affecter-card">
        <div class="card-title"><i class="fa-solid fa-motorcycle"></i> Affecter à un Livreur</div>
        <form method="POST" action="<?php echo e(route('admin.commandes.affecter', $commande->id)); ?>">
            <?php echo csrf_field(); ?>
            <select name="livreur_id">
                <option value="">-- Choisir un livreur --</option>
                <?php $__currentLoopData = $livreurs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $livreur): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($livreur->id); ?>"
                        <?php echo e($commande->livreur_id == $livreur->id ? 'selected' : ''); ?>>
                        <?php echo e($livreur->nom); ?> — <?php echo e($livreur->telephone); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button type="submit" class="btn-orange">
                <i class="fa-solid fa-motorcycle"></i> Affecter
            </button>
        </form>
    </div>
    <?php else: ?>
    <div class="card affecter-card">
        <div class="card-title"><i class="fa-solid fa-motorcycle"></i> Affectation</div>
        <p style="color:var(--muted); font-size:14px; padding:6px 0;">
            <i class="fa-solid fa-ban" style="color:var(--red);"></i>
            Cette commande est <strong><?php echo e($commande->statut === 'annulee' ? 'annulée' : ($commande->statut === 'livree' ? 'livrée' : 'retournée')); ?></strong> — l'affectation n'est pas possible.
        </p>
    </div>
    <?php endif; ?>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Documents\swiftdrop\resources\views/admin/commandes/show.blade.php ENDPATH**/ ?>