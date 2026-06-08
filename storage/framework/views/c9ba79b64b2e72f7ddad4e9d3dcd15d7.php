<?php $__env->startSection('title', 'Colis non facturés'); ?>

<?php $__env->startSection('content'); ?>

<?php
    $total_livres     = $commandes->count();
    $total_refuses    = \App\Models\Commande::where('commercant_id', auth()->id())->where('statut', 'refusee')->whereNull('facture_id')->count();
    $total_annules    = \App\Models\Commande::where('commercant_id', auth()->id())->where('statut', 'annulee')->whereNull('facture_id')->count();
    $total_ramassages = \App\Models\Ramassage::where('commercant_id', auth()->id())->count();
    $total_colis      = $total_livres + $total_refuses + $total_annules + $total_ramassages;
    $montant_total    = $commandes->sum('montant');
    $frais_total      = $commandes->sum('prix_livraison');
    $net              = $montant_total - $frais_total;
?>

<div style="background:#fff; border:1px solid #E2E2E6; border-radius:16px; padding:28px; margin-bottom:20px;">
    <p style="font-size:12px; font-weight:700; color:#888899; text-transform:uppercase; letter-spacing:1px; margin:0 0 6px;">Nombre total de colis</p>
    <p style="font-family:'Syne',sans-serif; font-size:48px; font-weight:900; color:#1A1A2E; margin:0 0 24px; line-height:1;"><?php echo e($total_colis); ?></p>

    <table style="width:100%; border-collapse:collapse;">
        <tr style="border-top:1px solid #F0F0F2;">
            <td style="padding:12px 0; color:#888899; font-size:14px;">Colis livrés</td>
            <td style="padding:12px 0; text-align:right; font-weight:700; font-size:14px; color:#059669;"><?php echo e($total_livres); ?></td>
        </tr>
        <tr style="border-top:1px solid #F0F0F2;">
            <td style="padding:12px 0; color:#888899; font-size:14px;">Colis refusés</td>
            <td style="padding:12px 0; text-align:right; font-weight:700; font-size:14px; color:#dc2626;"><?php echo e($total_refuses); ?></td>
        </tr>
        <tr style="border-top:1px solid #F0F0F2;">
            <td style="padding:12px 0; color:#888899; font-size:14px;">Colis annulés</td>
            <td style="padding:12px 0; text-align:right; font-weight:700; font-size:14px; color:#d97706;"><?php echo e($total_annules); ?></td>
        </tr>
        <tr style="border-top:1px solid #F0F0F2;">
        <tr style="border-top:1px solid #F0F0F2;">
    </table>
</div>

<div style="background:#fff; border:1px solid #E2E2E6; border-radius:16px; padding:28px; margin-bottom:20px;">
    <p style="font-size:12px; font-weight:700; color:#888899; text-transform:uppercase; letter-spacing:1px; margin:0 0 6px;">Montant à percevoir</p>
    <p style="font-family:'Syne',sans-serif; font-size:48px; font-weight:900; color:#1A1A2E; margin:0 0 24px; line-height:1;"><?php echo e(number_format($net, 2)); ?> <span style="font-size:22px;">DH</span></p>

    <table style="width:100%; border-collapse:collapse;">
        <tr style="border-top:1px solid #F0F0F2;">
            <td style="padding:12px 0; color:#888899; font-size:14px;">Montant encaissé</td>
            <td style="padding:12px 0; text-align:right; font-weight:700; font-size:14px; color:#059669;"><?php echo e(number_format($montant_total, 2)); ?> DH</td>
        </tr>
        <tr style="border-top:1px solid #F0F0F2;">
            <td style="padding:12px 0; color:#888899; font-size:14px;">Frais des colis</td>
            <td style="padding:12px 0; text-align:right; font-weight:700; font-size:14px; color:#dc2626;"><?php echo e(number_format($frais_total, 2)); ?> DH</td>
        </tr>
        <tr style="border-top:1px solid #F0F0F2;">
        <tr style="border-top:1px solid #F0F0F2;">
        <tr style="border-top:1px solid #F0F0F2;">
    </table>
</div>

<div style="background:#fff; border:1px solid #E2E2E6; border-radius:16px; overflow:hidden;">
    <div style="padding:20px 24px; border-bottom:1px solid #E2E2E6;">
        <p style="font-family:'Syne',sans-serif; font-size:18px; font-weight:700; margin:0;">Colis non facturés</p>
    </div>
    <table style="width:100%; border-collapse:collapse;">
        <thead>
            <tr style="background:#F8F8FA;">
                <th style="font-size:11px; font-weight:700; color:#888899; text-transform:uppercase; letter-spacing:1.5px; padding:12px 24px; text-align:left; border-bottom:1px solid #E2E2E6;">N° Commande</th>
                <th style="font-size:11px; font-weight:700; color:#888899; text-transform:uppercase; letter-spacing:1.5px; padding:12px 24px; text-align:left; border-bottom:1px solid #E2E2E6;">Client</th>
                <th style="font-size:11px; font-weight:700; color:#888899; text-transform:uppercase; letter-spacing:1.5px; padding:12px 24px; text-align:left; border-bottom:1px solid #E2E2E6;">Ville</th>
                <th style="font-size:11px; font-weight:700; color:#888899; text-transform:uppercase; letter-spacing:1.5px; padding:12px 24px; text-align:left; border-bottom:1px solid #E2E2E6;">Statut</th>
                <th style="font-size:11px; font-weight:700; color:#888899; text-transform:uppercase; letter-spacing:1.5px; padding:12px 24px; text-align:left; border-bottom:1px solid #E2E2E6;">Montant</th>
                <th style="font-size:11px; font-weight:700; color:#888899; text-transform:uppercase; letter-spacing:1.5px; padding:12px 24px; text-align:left; border-bottom:1px solid #E2E2E6;">Frais livraison</th>
            </tr>
        </thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $commandes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cmd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr style="border-bottom:1px solid #F0F0F2;">
                <td style="padding:14px 24px;">
                    <span style="font-weight:700; color:#FF4D00; font-size:15px;"><?php echo e($cmd->numero_commande); ?></span>
                </td>
                <td style="padding:14px 24px;">
                    <div style="font-weight:600; font-size:14px;"><?php echo e($cmd->nom_client); ?></div>
                    <div style="font-size:12px; color:#888899;"><?php echo e($cmd->telephone_client); ?></div>
                </td>
                <td style="padding:14px 24px; font-size:14px; color:#1A1A2E;"><?php echo e($cmd->ville->nom ?? '—'); ?></td>
                <td style="padding:14px 24px;">
                    <span style="background:rgba(34,197,94,.15); color:#059669; display:inline-flex; align-items:center; gap:5px; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:700;">
                        <span style="width:5px; height:5px; border-radius:50%; background:#059669; display:inline-block;"></span>
                        Livrée
                    </span>
                </td>
                <td style="padding:14px 24px; font-weight:700; color:#FF4D00; font-size:14px;"><?php echo e(number_format($cmd->montant, 2)); ?> DH</td>
                <td style="padding:14px 24px; font-size:14px; color:#888899;"><?php echo e(number_format($cmd->prix_livraison, 2)); ?> DH</td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="6" style="text-align:center; padding:60px 20px;">
                    <div style="font-size:48px; margin-bottom:16px; opacity:.3;">📦</div>
                    <div style="color:#888899; font-size:15px;">Aucun colis non facturé.</div>
                </td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.commercant', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Documents\swiftdrop\resources\views/commercant/factures/non_factures.blade.php ENDPATH**/ ?>