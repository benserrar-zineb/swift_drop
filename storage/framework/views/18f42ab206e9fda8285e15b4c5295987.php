
<?php $__env->startSection('title', 'Gestion des retours'); ?>

<?php $__env->startSection('content'); ?>

<?php if($commandes_refusees->count() > 0): ?>
<div style="background:#fff; border:1px solid #E2E2E6; border-radius:16px; overflow:hidden; margin-bottom:24px;">
    <div style="padding:16px 24px; border-bottom:1px solid #E2E2E6; background:rgba(239,68,68,.04); display:flex; align-items:center; gap:10px;">
        <i class="fas fa-exclamation-circle" style="color:#dc2626;"></i>
        <p style="font-family:'Syne',sans-serif; font-size:16px; font-weight:700; margin:0; color:#dc2626;">
            Commandes refusées — à traiter (<?php echo e($commandes_refusees->count()); ?>)
        </p>
    </div>
    <table style="width:100%; border-collapse:collapse;">
        <thead>
            <tr style="background:#F8F8FA;">
                <th style="font-size:11px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;padding:12px 20px;text-align:left;border-bottom:1px solid #E2E2E6;">Commande</th>
                <th style="font-size:11px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;padding:12px 20px;text-align:left;border-bottom:1px solid #E2E2E6;">Commerçant</th>
                <th style="font-size:11px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;padding:12px 20px;text-align:left;border-bottom:1px solid #E2E2E6;">Client</th>
                <th style="font-size:11px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;padding:12px 20px;text-align:left;border-bottom:1px solid #E2E2E6;">Ville</th>
                <th style="font-size:11px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;padding:12px 20px;text-align:left;border-bottom:1px solid #E2E2E6;">Livreur actuel</th>
                <th style="font-size:11px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;padding:12px 20px;text-align:left;border-bottom:1px solid #E2E2E6;">Affecter récupération</th>
            </tr>
        </thead>
        <tbody>
        <?php $__currentLoopData = $commandes_refusees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cmd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr style="border-bottom:1px solid #F0F0F2;">
                <td style="padding:14px 20px; font-weight:700; color:#FF4D00; font-size:13px;"><?php echo e($cmd->numero_commande); ?></td>
                <td style="padding:14px 20px; font-size:14px; font-weight:600;"><?php echo e($cmd->commercant->nom ?? '—'); ?></td>
                <td style="padding:14px 20px; font-size:13px;">
                    <div style="font-weight:600;"><?php echo e($cmd->nom_client); ?></div>
                    <div style="color:#888899; font-size:12px;"><?php echo e($cmd->telephone_client); ?></div>
                </td>
                <td style="padding:14px 20px; font-size:13px;"><?php echo e($cmd->ville->nom ?? '—'); ?></td>
                <td style="padding:14px 20px; font-size:13px;"><?php echo e($cmd->livreur->nom ?? '—'); ?></td>
                <td style="padding:14px 20px;">
                    <form method="POST" action="<?php echo e(route('admin.retours.affecterCommande', $cmd->id)); ?>" style="display:flex;gap:6px;align-items:center;">
                        <?php echo csrf_field(); ?>
                        <select name="livreur_id" style="border:1px solid #E2E2E6;border-radius:8px;padding:6px 10px;font-size:12px;font-family:'Barlow',sans-serif;background:#fff;" required>
                            <option value="">— Livreur —</option>
                            <?php $__currentLoopData = \App\Models\User::where('role','livreur')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($l->id); ?>"><?php echo e($l->nom); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <button type="submit" style="padding:6px 14px;font-size:12px;border-radius:8px;background:#e1f5ee;border:1px solid #5dcaa5;color:#085041;cursor:pointer;font-family:'Barlow',sans-serif;font-weight:700;white-space:nowrap;">
                            <i class="fas fa-check"></i> Affecter
                        </button>
                    </form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<div style="background:#fff; border:1px solid #E2E2E6; border-radius:16px; overflow:hidden;">
    <div style="padding:16px 24px; border-bottom:1px solid #E2E2E6;">
        <p style="font-family:'Syne',sans-serif; font-size:16px; font-weight:700; margin:0;">
            <i class="fas fa-arrow-rotate-left" style="color:#FF4D00; margin-right:8px;"></i>
            Demandes de retour commerçants
        </p>
    </div>
    <table style="width:100%; border-collapse:collapse;">
        <thead>
            <tr style="background:#F8F8FA;">
                <th style="font-size:11px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;padding:12px 20px;text-align:left;border-bottom:1px solid #E2E2E6;">Code</th>
                <th style="font-size:11px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;padding:12px 20px;text-align:left;border-bottom:1px solid #E2E2E6;">Commerçant</th>
                <th style="font-size:11px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;padding:12px 20px;text-align:left;border-bottom:1px solid #E2E2E6;">Commande</th>
                <th style="font-size:11px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;padding:12px 20px;text-align:left;border-bottom:1px solid #E2E2E6;">Statut</th>
                <th style="font-size:11px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;padding:12px 20px;text-align:left;border-bottom:1px solid #E2E2E6;">Livreur</th>
                <th style="font-size:11px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;padding:12px 20px;text-align:left;border-bottom:1px solid #E2E2E6;">Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $retours; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $retour): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $colors = \App\Models\Retour::$badgeColors[$retour->statut] ?? ['bg'=>'#eee','color'=>'#888'];
                $label  = \App\Models\Retour::$statuts[$retour->statut] ?? $retour->statut;
            ?>
            <tr style="border-bottom:1px solid #F0F0F2;">
                <td style="padding:14px 20px; font-weight:700; color:#FF4D00; font-size:13px;"><?php echo e($retour->code_retour); ?></td>
                <td style="padding:14px 20px; font-size:14px; font-weight:600;"><?php echo e($retour->commercant->nom ?? '—'); ?></td>
                <td style="padding:14px 20px; font-size:13px; color:#888899;"><?php echo e($retour->commande->numero_commande ?? '—'); ?></td>
                <td style="padding:14px 20px;">
                    <span style="background:<?php echo e($colors['bg']); ?>;color:<?php echo e($colors['color']); ?>;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;display:inline-flex;align-items:center;gap:5px;">
                        <span style="width:5px;height:5px;border-radius:50%;background:<?php echo e($colors['color']); ?>;display:inline-block;"></span>
                        <?php echo e($label); ?>

                    </span>
                </td>
                <td style="padding:14px 20px; font-size:13px;"><?php echo e($retour->livreur->nom ?? '—'); ?></td>
                <td style="padding:14px 20px;">
                    <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                        <?php if($retour->statut === 'en_attente'): ?>
                        <form method="POST" action="<?php echo e(route('admin.retours.affecter', $retour->id)); ?>" style="display:flex;gap:6px;align-items:center;">
                            <?php echo csrf_field(); ?>
                            <select name="livreur_id" style="border:1px solid #E2E2E6;border-radius:8px;padding:6px 10px;font-size:12px;font-family:'Barlow',sans-serif;background:#fff;" required>
                                <option value="">— Livreur —</option>
                                <?php $__currentLoopData = \App\Models\User::where('role','livreur')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($l->id); ?>"><?php echo e($l->nom); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <button type="submit" style="padding:6px 14px;font-size:12px;border-radius:8px;background:#e1f5ee;border:1px solid #5dcaa5;color:#085041;cursor:pointer;font-family:'Barlow',sans-serif;font-weight:700;white-space:nowrap;">
                                <i class="fas fa-check"></i> Affecter
                            </button>
                        </form>
                        <?php endif; ?>

                        <?php if($retour->statut === 'au_depot'): ?>
                        <form method="POST" action="<?php echo e(route('admin.retours.retourne', $retour->id)); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" style="padding:6px 14px;font-size:12px;border-radius:8px;background:rgba(34,197,94,.1);border:1px solid #059669;color:#059669;cursor:pointer;font-family:'Barlow',sans-serif;font-weight:700;white-space:nowrap;">
                                <i class="fas fa-box-open"></i> Récupéré
                            </button>
                        </form>
                        <?php endif; ?>

                        <?php if(in_array($retour->statut, ['en_attente', 'confirme'])): ?>
                        <form method="POST" action="<?php echo e(route('admin.retours.annuler', $retour->id)); ?>"
                              onsubmit="return confirm('Annuler ce retour ?')">
                            <?php echo csrf_field(); ?>
                            <button type="submit" style="width:32px;height:32px;border-radius:8px;background:#fcebeb;border:1px solid #f5c6c6;color:#dc2626;cursor:pointer;display:flex;align-items:center;justify-content:center;">
                                <i class="fas fa-times"></i>
                            </button>
                        </form>
                        <?php endif; ?>

                        <?php if(in_array($retour->statut, ['retourne', 'annule'])): ?>
                        <span style="font-size:12px;color:#888899;">—</span>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="6" style="text-align:center;padding:40px 20px;color:#888899;">
                    Aucune demande de retour.
                </td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Documents\swiftdrop\resources\views/admin/retours/index.blade.php ENDPATH**/ ?>