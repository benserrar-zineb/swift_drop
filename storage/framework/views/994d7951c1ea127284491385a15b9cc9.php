
<?php $__env->startSection('title', 'Notifications'); ?>

<?php $__env->startSection('content'); ?>

<div style="background:#fff; border:1px solid #E2E2E6; border-radius:16px; overflow:hidden;">
    <div style="padding:20px 24px; border-bottom:1px solid #E2E2E6; display:flex; align-items:center; justify-content:space-between;">
        <p style="font-family:'Syne',sans-serif; font-size:18px; font-weight:700; margin:0;">
            <i class="fas fa-bell" style="color:#FF4D00; margin-right:8px;"></i>
            Mes Notifications
        </p>
        <?php if($notifications->count() > 0): ?>
        <form method="POST" action="<?php echo e(route('commercant.notifications.markAllRead')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" style="background:#f0f0f2; border:1px solid #E2E2E6; border-radius:8px; padding:8px 14px; font-size:12px; font-weight:700; cursor:pointer; font-family:'Barlow',sans-serif;">
                <i class="fas fa-check-double"></i> Tout marquer comme lu
            </button>
        </form>
        <?php endif; ?>
    </div>

    <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <?php
        $data   = $notif->data;
        $isRead = $notif->read_at !== null;
        $type   = $data['type'] ?? '';

        if ($type === 'retour_confirme') {
            $icon = 'fa-truck'; $iconColor = '#185fa5'; $iconBg = 'rgba(59,130,246,.1)';
        } elseif ($type === 'colis_au_depot') {
            $icon = 'fa-warehouse'; $iconColor = '#FF4D00'; $iconBg = 'rgba(255,77,0,.1)';
        } else {
            $statut = $data['nouveau_statut'] ?? '';
            if (str_contains($statut, 'livr'))       { $icon = 'fa-circle-check'; $iconColor = '#059669'; $iconBg = 'rgba(34,197,94,.1)'; }
            elseif (str_contains($statut, 'annul'))  { $icon = 'fa-circle-xmark'; $iconColor = '#dc2626'; $iconBg = 'rgba(239,68,68,.1)'; }
            elseif (str_contains($statut, 'retour')) { $icon = 'fa-rotate-left';  $iconColor = '#d97706'; $iconBg = 'rgba(234,179,8,.1)'; }
            else                                     { $icon = 'fa-box';           $iconColor = '#FF4D00'; $iconBg = 'rgba(255,77,0,.1)'; }
        }
    ?>

    <div style="display:flex; align-items:flex-start; gap:14px; padding:18px 24px; border-bottom:1px solid #F0F0F2; background:<?php echo e($isRead ? '#fff' : 'rgba(255,77,0,0.03)'); ?>;">

        <div style="width:42px; height:42px; border-radius:10px; background:<?php echo e($iconBg); ?>; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
            <i class="fas <?php echo e($icon); ?>" style="color:<?php echo e($iconColor); ?>; font-size:16px;"></i>
        </div>

        <div style="flex:1;">
            <div style="font-size:14px; font-weight:<?php echo e($isRead ? '400' : '700'); ?>; color:#1A1A2E; margin-bottom:6px;">
                <?php echo e($data['message'] ?? 'Nouvelle notification'); ?>

            </div>

            <?php if($type === 'colis_au_depot' && isset($data['depot_adresse'])): ?>
            <div style="background:#f8f8fa; border:1px solid #E2E2E6; border-radius:8px; padding:10px 14px; margin-bottom:6px; font-size:13px;">
                <div style="font-weight:700; margin-bottom:4px; color:#1A1A2E;">
                    <i class="fas fa-warehouse" style="color:#FF4D00; margin-right:4px;"></i>
                    <?php echo e($data['depot_nom'] ?? 'Dépôt Principal'); ?>

                </div>
                <div style="color:#888899;">📍 <?php echo e($data['depot_adresse']); ?></div>
                <?php if(!empty($data['depot_tel'])): ?>
                <div style="color:#888899;">📞 <?php echo e($data['depot_tel']); ?></div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php if(isset($data['commande'])): ?>
            <div style="font-size:12px; color:#FF4D00; margin-bottom:4px;">
                <i class="fas fa-box" style="margin-right:4px;"></i> Commande : <?php echo e($data['commande']); ?>

            </div>
            <?php elseif(isset($data['numero'])): ?>
            <div style="font-size:12px; color:#FF4D00; margin-bottom:4px;">
                <i class="fas fa-box" style="margin-right:4px;"></i> Commande : <?php echo e($data['numero']); ?>

            </div>
            <?php endif; ?>

            <?php if($type === 'retour_confirme' && isset($data['livreur'])): ?>
            <div style="font-size:12px; color:#888899; margin-bottom:4px;">
                <i class="fas fa-person-biking" style="margin-right:4px;"></i> Livreur : <?php echo e($data['livreur']); ?>

            </div>
            <?php endif; ?>

            <div style="font-size:11px; color:#aaa;">
                <i class="fas fa-clock" style="margin-right:4px;"></i><?php echo e($notif->created_at->diffForHumans()); ?>

            </div>
        </div>

        <div style="display:flex; align-items:center; gap:8px; flex-shrink:0; margin-top:4px;">
            <?php if(!$isRead): ?>
                <span style="width:8px; height:8px; border-radius:50%; background:#FF4D00; display:inline-block;"></span>
                <form method="POST" action="<?php echo e(route('commercant.notifications.markRead', $notif->id)); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" style="background:#f0f0f2; border:1px solid #E2E2E6; border-radius:8px; padding:6px 12px; font-size:11px; font-weight:700; cursor:pointer; font-family:'Barlow',sans-serif; color:#1A1A2E;">
                        <i class="fas fa-check"></i> Lu
                    </button>
                </form>
            <?php endif; ?>
        </div>

    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div style="text-align:center; padding:60px 20px;">
        <div style="font-size:48px; margin-bottom:16px; opacity:.3;">🔕</div>
        <div style="color:#888899; font-size:15px;">Aucune notification pour le moment</div>
    </div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.commercant', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Documents\swiftdrop\resources\views/commercant/notifications.blade.php ENDPATH**/ ?>