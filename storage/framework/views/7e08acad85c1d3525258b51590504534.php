<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 13px; color: #1A1A2E; margin: 0; padding: 30px; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #FF4D00; padding-bottom: 16px; margin-bottom: 24px; }
        .title { font-size: 20px; font-weight: 700; color: #FF4D00; }
        .brand { font-size: 14px; color: #888899; }
        .grid { width: 100%; margin-bottom: 20px; }
        .grid td { padding: 6px 0; font-size: 13px; width: 50%; }
        .label { font-size: 10px; font-weight: 700; color: #888899; text-transform: uppercase; letter-spacing: 1px; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; }
        .badge-payee { background: rgba(34,197,94,.15); color: #059669; }
        .badge-attente { background: rgba(234,179,8,.15); color: #d97706; }
        .badge-annulee { background: rgba(239,68,68,.15); color: #dc2626; }
        .cards { width: 100%; margin-bottom: 24px; border-collapse: separate; border-spacing: 10px; }
        .card { border: 1px solid #E2E2E6; border-radius: 8px; padding: 16px; vertical-align: top; width: 50%; }
        .card-title { font-size: 10px; font-weight: 700; color: #888899; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; }
        .big-number { font-size: 32px; font-weight: 900; color: #1A1A2E; line-height: 1; margin-bottom: 4px; }
        .green-bar { height: 2px; background: #10b981; width: 50px; margin-bottom: 12px; }
        .inner-table { width: 100%; border-collapse: collapse; font-size: 12px; }
        .inner-table tr { border-top: 1px solid #F0F0F2; }
        .inner-table td { padding: 6px 0; color: #888899; }
        .inner-table td:last-child { text-align: right; font-weight: 600; color: #1A1A2E; }
        .green { color: #059669; }
        .red { color: #dc2626; }
        .colis-table { width: 100%; border-collapse: collapse; font-size: 12px; margin-top: 16px; }
        .colis-table th { font-size: 10px; font-weight: 700; color: #888899; text-transform: uppercase; letter-spacing: 1px; padding: 8px 0; text-align: left; border-bottom: 1px solid #E2E2E6; }
        .colis-table td { padding: 10px 0; border-bottom: 1px solid #F0F0F2; vertical-align: top; }
        .cmd-num { font-weight: 700; color: #059669; }
        .cmd-ville { font-size: 11px; color: #888899; }
        .status-badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; }
    </style>
</head>
<body>


<div class="header">
    <div class="title">&#x1F4B3; Affichage Paiement</div>
    <div class="brand">SwiftDrop</div>
</div>


<?php
    $badgeClass = match($facture->statut) {
        'payee'   => 'badge-payee',
        'annulee' => 'badge-annulee',
        default   => 'badge-attente',
    };
    $badgeLabel = match($facture->statut) {
        'payee'   => 'Facturé',
        'annulee' => 'Annulée',
        default   => 'En cours',
    };
?>

<table class="grid">
    <tr>
        <td><div class="label">Code</div><strong><?php echo e($facture->numero_facture); ?></strong></td>
        <td><div class="label">Date</div><strong><?php echo e($facture->date_facture->format('Y-m-d')); ?></strong></td>
    </tr>
    <tr>
        <td><div class="label">Statut</div><span class="badge <?php echo e($badgeClass); ?>"><?php echo e($badgeLabel); ?></span></td>
        <td><div class="label">Montant</div><strong><?php echo e(number_format($facture->net_a_payer, 2)); ?> DH</strong></td>
    </tr>
</table>


<table class="cards">
    <tr>
        <td class="card">
            <div class="card-title">Nombre Total</div>
            <div class="big-number"><?php echo e($facture->nombre_colis); ?></div>
            <div class="green-bar"></div>
            <table class="inner-table">
                <tr><td>Nombre des colis livrés</td><td><?php echo e($facture->colis_livres); ?></td></tr>
                <tr><td>Nombre des colis refusés</td><td>0</td></tr>
                <tr><td>Nombre des colis annulés</td><td><?php echo e($facture->colis_retournes); ?></td></tr>
                <tr><td>Nombre des ramassages</td><td>0</td></tr>
                <tr><td>Nombre des frais divers</td><td>0</td></tr>
            </table>
        </td>
        <td class="card">
            <div class="card-title">Montant Facturé</div>
            <div class="big-number"><?php echo e(number_format($facture->net_a_payer, 0)); ?> DH</div>
            <div class="green-bar"></div>
            <table class="inner-table">
                <tr><td>Montant encaissé</td><td class="green"><?php echo e(number_format($facture->montant_total, 0)); ?> DH</td></tr>
                <tr><td>Frais des colis</td><td class="red">-<?php echo e(number_format($facture->frais_livraison, 0)); ?> DH</td></tr>
                <tr><td>Frais de packaging</td><td><?php echo e(number_format($facture->frais_packaging ?? 0, 0)); ?> DH</td></tr>
                <tr><td>Frais de ramassage</td><td><?php echo e(number_format($facture->frais_ramassage ?? 0, 0)); ?> DH</td></tr>
                <tr><td>Frais divers</td><td><?php echo e(number_format($facture->frais_divers ?? 0, 0)); ?> DH</td></tr>
            </table>
        </td>
    </tr>
</table>


<table class="colis-table">
    <thead>
        <tr>
            <th>Colis</th>
            <th>Statut</th>
            <th>Montant / Frais</th>
        </tr>
    </thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $commandes_livrees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cmd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php
            $s = match($cmd->statut) {
                'livree'    => ['bg'=>'#dcfce7', 'color'=>'#059669', 'label'=>'Livré'],
                'annulee'   => ['bg'=>'#fee2e2', 'color'=>'#dc2626', 'label'=>'Annulé'],
                'refusee'   => ['bg'=>'#fee2e2', 'color'=>'#dc2626', 'label'=>'Refusé'],
                'retournee' => ['bg'=>'#f3f4f6', 'color'=>'#6b7280', 'label'=>'Retourné'],
                default     => ['bg'=>'#eee',    'color'=>'#888',    'label'=>$cmd->statut],
            };
        ?>
        <tr>
            <td>
                <div class="cmd-num"><?php echo e($cmd->numero_commande); ?></div>
                <div class="cmd-ville"><?php echo e($cmd->ville->nom ?? '—'); ?></div>
            </td>
            <td>
                <span class="status-badge" style="background:<?php echo e($s['bg']); ?>;color:<?php echo e($s['color']); ?>;"><?php echo e($s['label']); ?></span>
            </td>
            <td>
                <div style="font-weight:600;"><?php echo e(number_format($cmd->montant, 0)); ?> DH</div>
                <div style="font-size:11px;color:#888899;"><?php echo e(number_format($cmd->prix_livraison, 0)); ?> DH</div>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="3" style="text-align:center;padding:20px;color:#888899;">Aucun colis</td></tr>
    <?php endif; ?>
    </tbody>
</table>

</body>
</html><?php /**PATH C:\Users\Administrator\Pictures\swiftdrop\resources\views/commercant/factures/pdf.blade.php ENDPATH**/ ?>