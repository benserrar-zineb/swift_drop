<?php $__env->startSection('title', 'Facture'); ?>

<?php $__env->startSection('content'); ?>

<style>
@media print {
    /* Cacher tout */
    body * { visibility: hidden; }
    /* Afficher seulement la facture */
    #facture-print, #facture-print * { visibility: visible; }
    #facture-print {
        position: fixed;
        top: 0; left: 0;
        width: 100%;
        padding: 30px;
        background: #fff;
    }
}
</style>


<div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;" class="no-print">
    <a href="<?php echo e(route('commercant.factures.index')); ?>"
        style="background:#F0F0F2;border:1px solid #E2E2E6;color:#1A1A2E;padding:10px 20px;border-radius:10px;font-size:13px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:8px;">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
    <button onclick="window.print()"
        style="background:#FF4D00;border:none;color:#fff;padding:10px 20px;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:8px;font-family:'Barlow',sans-serif;">
        <i class="fas fa-file-pdf"></i> Télécharger PDF
    </button>
</div>


<div id="facture-print" style="max-width:740px;background:#fff;border:1px solid #E2E2E6;border-radius:16px;overflow:hidden;">

    <?php
        $badgeColor = match($facture->statut) {
            'payee'   => ['bg'=>'rgba(34,197,94,.15)', 'color'=>'#059669'],
            'annulee' => ['bg'=>'rgba(239,68,68,.15)', 'color'=>'#dc2626'],
            default   => ['bg'=>'rgba(234,179,8,.15)', 'color'=>'#d97706'],
        };
        $badgeLabel = match($facture->statut) {
            'payee'   => 'Facturé',
            'annulee' => 'Annulée',
            default   => 'En cours',
        };
    ?>

    
    <div style="padding:24px 28px;border-bottom:1px solid #E2E2E6;display:flex;align-items:center;justify-content:space-between;">
        <div style="font-family:'Syne',sans-serif;font-size:20px;font-weight:700;display:flex;align-items:center;gap:10px;">
            <i class="fas fa-credit-card" style="color:#FF4D00;"></i>
            Affichage Paiement
        </div>
        <div style="font-size:13px;color:#888899;">SwiftDrop</div>
    </div>

    <div style="padding:28px;">

        
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px;">
            <div>
                <div style="font-size:11px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Code</div>
                <div style="font-size:14px;font-weight:600;color:#1A1A2E;"><?php echo e($facture->numero_facture); ?></div>
            </div>
            <div>
                <div style="font-size:11px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Date</div>
                <div style="font-size:14px;font-weight:600;color:#1A1A2E;"><?php echo e($facture->date_facture->format('Y-m-d')); ?></div>
            </div>
            <div>
                <div style="font-size:11px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Statut</div>
                <span style="background:<?php echo e($badgeColor['bg']); ?>;color:<?php echo e($badgeColor['color']); ?>;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;display:inline-flex;align-items:center;gap:5px;">
                    <span style="width:5px;height:5px;border-radius:50%;background:<?php echo e($badgeColor['color']); ?>;display:inline-block;"></span>
                    <?php echo e($badgeLabel); ?>

                </span>
            </div>
            <div>
                <div style="font-size:11px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Montant</div>
                <div style="font-size:14px;font-weight:600;color:#1A1A2E;"><?php echo e(number_format($facture->net_a_payer, 2)); ?> DH</div>
            </div>
        </div>

        
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px;">

            
            <div style="border:1px solid #E2E2E6;border-radius:12px;padding:18px;">
                <div style="font-size:11px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">Nombre Total</div>
                <div style="font-family:'Syne',sans-serif;font-size:36px;font-weight:900;color:#1A1A2E;margin-bottom:4px;line-height:1;"><?php echo e($facture->nombre_colis); ?></div>
                <div style="height:2px;background:#10b981;width:60px;margin-bottom:16px;border-radius:2px;"></div>
                <table style="width:100%;border-collapse:collapse;font-size:13px;">
                    <tr style="border-top:1px solid #F0F0F2;"><td style="padding:8px 0;color:#888899;">Nombre des colis livrés</td><td style="text-align:right;font-weight:600;"><?php echo e($facture->colis_livres); ?></td></tr>
                    <tr style="border-top:1px solid #F0F0F2;"><td style="padding:8px 0;color:#888899;">Nombre des colis refusés</td><td style="text-align:right;font-weight:600;">0</td></tr>
                    <tr style="border-top:1px solid #F0F0F2;"><td style="padding:8px 0;color:#888899;">Nombre des colis annulés</td><td style="text-align:right;font-weight:600;"><?php echo e($facture->colis_retournes); ?></td></tr>
                    <tr style="border-top:1px solid #F0F0F2;"><td style="padding:8px 0;color:#888899;">Nombre des ramassages</td><td style="text-align:right;font-weight:600;">0</td></tr>
                    <tr style="border-top:1px solid #F0F0F2;"><td style="padding:8px 0;color:#888899;">Nombre des frais divers</td><td style="text-align:right;font-weight:600;">0</td></tr>
                </table>
            </div>

            
            <div style="border:1px solid #E2E2E6;border-radius:12px;padding:18px;">
                <div style="font-size:11px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">Montant Facturé</div>
                <div style="font-family:'Syne',sans-serif;font-size:36px;font-weight:900;color:#1A1A2E;margin-bottom:4px;line-height:1;"><?php echo e(number_format($facture->net_a_payer, 0)); ?> DH</div>
                <div style="height:2px;background:#10b981;width:60px;margin-bottom:16px;border-radius:2px;"></div>
                <table style="width:100%;border-collapse:collapse;font-size:13px;">
                    <tr style="border-top:1px solid #F0F0F2;"><td style="padding:8px 0;color:#888899;">Montant encaissé</td><td style="text-align:right;font-weight:600;color:#059669;"><?php echo e(number_format($facture->montant_total, 0)); ?> DH</td></tr>
                    <tr style="border-top:1px solid #F0F0F2;"><td style="padding:8px 0;color:#888899;">Frais des colis</td><td style="text-align:right;font-weight:600;color:#dc2626;">-<?php echo e(number_format($facture->frais_livraison, 0)); ?> DH</td></tr>
                    <tr style="border-top:1px solid #F0F0F2;"><td style="padding:8px 0;color:#888899;">Frais de packaging</td><td style="text-align:right;font-weight:600;"><?php echo e(number_format($facture->frais_packaging ?? 0, 0)); ?> DH</td></tr>
                    <tr style="border-top:1px solid #F0F0F2;"><td style="padding:8px 0;color:#888899;">Frais de ramassage</td><td style="text-align:right;font-weight:600;"><?php echo e(number_format($facture->frais_ramassage ?? 0, 0)); ?> DH</td></tr>
                    <tr style="border-top:1px solid #F0F0F2;"><td style="padding:8px 0;color:#888899;">Frais divers</td><td style="text-align:right;font-weight:600;"><?php echo e(number_format($facture->frais_divers ?? 0, 0)); ?> DH</td></tr>
                </table>
            </div>
        </div>

        
        <div style="border-top:1px solid #E2E2E6;padding-top:20px;">
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr>
                        <th style="font-size:11px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;padding:8px 0;text-align:left;">Colis</th>
                        <th style="font-size:11px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;padding:8px 0;text-align:left;">Statut</th>
                        <th style="font-size:11px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;padding:8px 0;text-align:left;">Montant / Frais</th>
                    </tr>
                </thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $commandes_livrees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cmd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $s = match($cmd->statut) {
                            'livree'    => ['bg'=>'rgba(34,197,94,.15)', 'color'=>'#059669', 'label'=>'Livré'],
                            'annulee'   => ['bg'=>'rgba(239,68,68,.15)', 'color'=>'#dc2626', 'label'=>'Annulé'],
                            'refusee'   => ['bg'=>'rgba(239,68,68,.15)', 'color'=>'#dc2626', 'label'=>'Refusé'],
                            'retournee' => ['bg'=>'rgba(107,114,128,.15)', 'color'=>'#6b7280', 'label'=>'Retourné'],
                            default     => ['bg'=>'#eee', 'color'=>'#888', 'label'=>$cmd->statut],
                        };
                    ?>
                    <tr style="border-top:1px solid #F0F0F2;">
                        <td style="padding:14px 0;">
                            <div style="font-weight:700;color:#059669;font-size:14px;"><?php echo e($cmd->numero_commande); ?></div>
                            <div style="font-size:12px;color:#888899;"><?php echo e($cmd->ville->nom ?? '—'); ?></div>
                        </td>
                        <td style="padding:14px 0;">
                            <span style="background:<?php echo e($s['bg']); ?>;color:<?php echo e($s['color']); ?>;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;"><?php echo e($s['label']); ?></span>
                        </td>
                        <td style="padding:14px 0;">
                            <div style="font-weight:600;font-size:14px;"><?php echo e(number_format($cmd->montant, 0)); ?> DH</div>
                            <div style="font-size:12px;color:#888899;"><?php echo e(number_format($cmd->prix_livraison, 0)); ?> DH</div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="3" style="text-align:center;padding:30px;color:#888899;">Aucun colis</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.commercant', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Documents\swiftdrop\resources\views/commercant/factures/show.blade.php ENDPATH**/ ?>