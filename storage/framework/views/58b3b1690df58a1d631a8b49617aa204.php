

<?php $__env->startSection('title', 'Notifications'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 style="font-weight:900; color:#1A1A2E;">Notifications</h4>
    <?php if($notifications->isNotEmpty()): ?>
    <form method="POST" action="<?php echo e(route('admin.notifications.markAllRead')); ?>">
        <?php echo csrf_field(); ?>
        <button type="submit" style="background:#f0f0f2; border:1px solid #E2E2E6; border-radius:8px; padding:8px 14px; font-size:12px; font-weight:700; cursor:pointer; font-family:'Barlow',sans-serif;">
            <i class="fa fa-check-double me-1"></i> Tout marquer comme lu
        </button>
    </form>
    <?php endif; ?>
</div>

<?php if($notifications->isEmpty()): ?>
    <div class="empty-state">
        <div class="empty-icon"><i class="fas fa-bell-slash"></i></div>
        <p class="empty-text">Aucune notification pour le moment.</p>
    </div>
<?php else: ?>
    <div style="background:#fff; border:1px solid #E2E2E6; border-radius:16px; overflow:hidden;">
        <?php $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $data     = $notif->data;
                $isUnread = is_null($notif->read_at);
                $isRamassage = isset($data['type']) && $data['type'] === 'ramassage';
                $icon     = $isRamassage ? 'fa-box' : 'fa-truck';
                $iconColor = $isRamassage ? '#f04e1a' : '#1A1A2E';
                $iconBg   = $isRamassage ? 'rgba(240,78,26,0.1)' : 'rgba(26,26,46,0.1)';
            ?>
            <div style="display:flex; align-items:flex-start; gap:14px; padding:18px 24px; border-bottom:1px solid #F0F0F2; background:<?php echo e($isUnread ? 'rgba(255,77,0,0.03)' : '#fff'); ?>;">

                
                <div style="width:42px; height:42px; border-radius:10px; background:<?php echo e($iconBg); ?>; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <i class="fa <?php echo e($icon); ?>" style="color:<?php echo e($iconColor); ?>; font-size:16px;"></i>
                </div>

                <div style="flex:1;">
                    <div style="font-size:14px; font-weight:<?php echo e($isUnread ? '700' : '400'); ?>; color:#1A1A2E; margin-bottom:4px;">
                        <?php echo e($data['message'] ?? 'Nouvelle notification'); ?>

                    </div>
                    <?php if($isRamassage): ?>
                        <div style="font-size:12px; color:#888899; margin-bottom:2px;">
                            <?php if(isset($data['commercant'])): ?> 👤 <?php echo e($data['commercant']); ?> <?php endif; ?>
                        </div>
                        <div style="font-size:12px; color:#888899; margin-bottom:2px;">
                            <?php if(isset($data['adresse'])): ?> 📍 <?php echo e($data['adresse']); ?><?php if(isset($data['ville'])): ?> — <?php echo e($data['ville']); ?><?php endif; ?> <?php endif; ?>
                        </div>
                        <?php if(isset($data['date_souhaitee'])): ?>
                        <div style="font-size:12px; color:#888899; margin-bottom:4px;">
                            📅 <?php echo e($data['date_souhaitee']); ?>

                        </div>
                        <?php endif; ?>
                    <?php endif; ?>
                    <div style="font-size:11px; color:#aaa;">
                        <i class="fa fa-clock" style="margin-right:4px;"></i><?php echo e($notif->created_at->diffForHumans()); ?>

                    </div>
                </div>

                <div style="display:flex; align-items:center; gap:8px; flex-shrink:0;">
                    <?php if($isUnread): ?>
                        <span style="width:8px; height:8px; border-radius:50%; background:#f04e1a; display:inline-block;"></span>
                    <?php endif; ?>
                    <form method="POST" action="<?php echo e(route('admin.notifications.markRead', $notif->id)); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" style="background:#f0f0f2; border:1px solid #E2E2E6; border-radius:8px; padding:6px 12px; font-size:11px; font-weight:700; cursor:pointer; font-family:'Barlow',sans-serif;">
                            <i class="fa fa-check"></i> Lu
                        </button>
                    </form>
                </div>

            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="mt-4">
        <?php echo e($notifications->links()); ?>

    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Documents\swiftdrop\resources\views/admin/notifications.blade.php ENDPATH**/ ?>