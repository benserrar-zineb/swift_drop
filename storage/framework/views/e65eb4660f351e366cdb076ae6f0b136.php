<?php $__env->startSection('title', 'Mes Ramassages'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .table-card { background:var(--surface); border:1px solid #E2E2E6; border-radius:16px; overflow:hidden; }
    table { width:100%; border-collapse:collapse; }
    thead th { font-size:11px; font-weight:700; color:#888899; text-transform:uppercase; letter-spacing:1.5px; padding:12px 24px; text-align:left; background:#F0F0F2; }
    tbody tr { border-bottom:1px solid #E2E2E6; transition:background .15s; }
    tbody tr:hover { background:#F0F0F2; }
    tbody td { padding:14px 24px; font-size:14px; }
    .badge { display:inline-flex; align-items:center; gap:5px; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:700; }
    .badge::before { content:''; width:5px; height:5px; border-radius:50%; background:currentColor; }
    .badge-attente  { background:rgba(234,179,8,.15);  color:#d97706; }
    .badge-confirme { background:rgba(59,130,246,.15); color:#2563eb; }
    .badge-ramasse  { background:rgba(34,197,94,.15);  color:#059669; }
    .badge-annule   { background:rgba(239,68,68,.15);  color:#dc2626; }
</style>

<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Adresse</th>
                <th>Ville</th>
                <th>Date souhaitée</th>
                <th>Livreur</th>
                <th>Statut</th>
                <th>Remarque</th>
            </tr>
        </thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $ramassages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ram): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td style="color:var(--primary);font-weight:700;"><?php echo e($loop->iteration); ?></td>
                <td style="font-weight:600;"><?php echo e($ram->adresse); ?></td>
                <td><?php echo e($ram->ville->nom ?? '—'); ?></td>
                <td style="color:#888899;"><?php echo e(\Carbon\Carbon::parse($ram->date_souhaitee)->format('d/m/Y')); ?></td>
                <td>
                    <?php if($ram->livreur): ?>
                        <?php echo e($ram->livreur->nom); ?>

                    <?php else: ?>
                        <span style="color:#888899">Non affecté</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php
                        $badgeClass = match($ram->statut) {
                            'en_attente' => 'badge-attente',
                            'confirme'   => 'badge-confirme',
                            'ramasse'    => 'badge-ramasse',
                            'annule'     => 'badge-annule',
                            default      => 'badge-attente',
                        };
                        $badgeLabel = match($ram->statut) {
                            'en_attente' => 'En attente',
                            'confirme'   => 'Confirmé',
                            'ramasse'    => 'Ramassé',
                            'annule'     => 'Annulé',
                            default      => $ram->statut,
                        };
                    ?>
                    <span class="badge <?php echo e($badgeClass); ?>"><?php echo e($badgeLabel); ?></span>
                </td>
                <td style="color:#888899;font-size:13px;"><?php echo e($ram->remarque ?? '—'); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="7" style="text-align:center;padding:32px;color:#888899;">
                    Aucun ramassage.
                </td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.commercant', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Documents\swiftdrop\resources\views/commercant/ramassages/index.blade.php ENDPATH**/ ?>