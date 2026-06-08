<?php $__env->startSection('title', 'Tableau de Bord'); ?>

<?php $__env->startSection('content'); ?>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon orange"><i class="fas fa-box"></i></div>
            <div class="stat-num"><?php echo e($stats['total_commandes']); ?></div>
            <div class="stat-label">Total Commandes</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-circle-check"></i></div>
            <div class="stat-num"><?php echo e($stats['livrees']); ?></div>
            <div class="stat-label">Livrées</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-motorcycle"></i></div>
            <div class="stat-num"><?php echo e($stats['total_livreurs']); ?></div>
            <div class="stat-label">Livreurs</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon yellow"><i class="fas fa-store"></i></div>
            <div class="stat-num"><?php echo e($stats['total_commercants']); ?></div>
            <div class="stat-label">Commerçants</div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">

    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">
                <h5>État des commandes</h5>
            </div>
            <div class="card-body">
                <?php
                    $total = $stats['total_commandes'] ?: 1;
                    $statusList = [
                        ['label' => 'En attente',  'count' => $stats['en_attente'], 'color' => '#f59e0b'],
                        ['label' => 'En cours',    'count' => $stats['en_cours'],   'color' => '#FF4D00'],
                        ['label' => 'Livrées',     'count' => $stats['livrees'],    'color' => '#10b981'],
                        ['label' => 'Annulées',    'count' => $stats['annulees'],   'color' => '#ef4444'],
                        ['label' => 'Retournées',  'count' => $stats['retournees'], 'color' => '#6b7280'],
                    ];
                ?>

                <?php $__currentLoopData = $statusList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <div class="d-flex align-items-center gap-2" style="font-size:14px; color:#1A1A2E;">
                        <span style="width:8px;height:8px;border-radius:50%;background:<?php echo e($s['color']); ?>;display:inline-block;"></span>
                        <?php echo e($s['label']); ?>

                    </div>
                    <span style="font-weight:600; font-size:14px;"><?php echo e($s['count']); ?></span>
                </div>
                <div style="height:6px;background:#F0F0F2;border-radius:99px;margin-bottom:14px;overflow:hidden;">
                    <div style="height:100%;border-radius:99px;background:<?php echo e($s['color']); ?>;width:<?php echo e(round($s['count']/$total*100)); ?>%;transition:width 1s;"></div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5>Livreurs</h5>
                <a href="<?php echo e(route('admin.livreurs.index')); ?>" style="font-size:13px;color:#FF4D00;text-decoration:none;">Voir tous →</a>
            </div>
            <div class="card-body p-0">
                <?php $__empty_1 = true; $__currentLoopData = $livreurs->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $livreur): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $nbCmd = \App\Models\Commande::where('livreur_id', $livreur->id)
                                ->whereIn('statut', ['affectee','en_cours'])->count();
                ?>
                <div class="d-flex align-items-center gap-3 px-4 py-3" style="border-bottom:1px solid #E2E2E6;">
                    <div style="width:38px;height:38px;background:#F0F0F2;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;color:#FF4D00;flex-shrink:0;">
                        <?php echo e(strtoupper(substr($livreur->nom, 0, 2))); ?>

                    </div>
                    <div class="flex-grow-1">
                        <div style="font-weight:600;font-size:14px;color:#1A1A2E;"><?php echo e($livreur->nom); ?></div>
                        <div style="font-size:12px;color:#888899;"><?php echo e($livreur->telephone ?? '—'); ?></div>
                    </div>
                    <span class="badge <?php echo e($nbCmd > 0 ? 'badge-en_cours' : 'badge-livree'); ?>">
                        <?php echo e($nbCmd > 0 ? $nbCmd.' en cours' : 'Disponible'); ?>

                    </span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="empty-state">
                    <div class="empty-icon">🏍️</div>
                    <div class="empty-text">Aucun livreur enregistré.</div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5>Dernières Commandes</h5>
        <a href="<?php echo e(route('admin.commandes.index')); ?>" style="font-size:13px;color:#FF4D00;text-decoration:none;">Voir toutes →</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Client</th>
                        <th>Commerçant</th>
                        <th>Ville</th>
                        <th>Montant</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $dernieres_commandes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cmd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td style="font-weight:700;color:#FF4D00;"><?php echo e($cmd->numero_commande); ?></td>
                        <td>
                            <div style="font-weight:600;"><?php echo e($cmd->nom_client); ?></div>
                            <div style="font-size:12px;color:#888899;"><?php echo e($cmd->telephone_client); ?></div>
                        </td>
                        <td><?php echo e($cmd->commercant->nom ?? '—'); ?></td>
                        <td><?php echo e($cmd->ville->nom ?? '—'); ?></td>
                        <td style="font-weight:700;color:#FF4D00;"><?php echo e(number_format($cmd->montant, 0)); ?> DH</td>
                        <td>
                            <?php
                                $badgeClass = match($cmd->statut) {
                                    'en_attente' => 'badge-attente',
                                    'confirmee'  => 'badge-confirmee',
                                    'affectee'   => 'badge-affectee',
                                    'ramassee'   => 'badge-ramassee',
                                    'en_cours'   => 'badge-en_cours',
                                    'livree'     => 'badge-livree',
                                    'annulee'    => 'badge-annulee',
                                    'retournee'  => 'badge-retournee',
                                    default      => 'badge-attente',
                                };
                                $badgeLabel = match($cmd->statut) {
                                    'en_attente' => 'En attente',
                                    'confirmee'  => 'Confirmée',
                                    'affectee'   => 'Affectée',
                                    'ramassee'   => 'Ramassée',
                                    'en_cours'   => 'En cours',
                                    'livree'     => 'Livrée',
                                    'annulee'    => 'Annulée',
                                    'retournee'  => 'Retournée',
                                    default      => $cmd->statut,
                                };
                            ?>
                            <span class="badge <?php echo e($badgeClass); ?>"><?php echo e($badgeLabel); ?></span>
                        </td>
                        <td style="color:#888899;font-size:13px;"><?php echo e($cmd->created_at->format('d/m/Y')); ?></td>
                        <td>
                            <a href="<?php echo e(route('admin.commandes.show', $cmd->id)); ?>" class="btn btn-view btn-icon btn-sm">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" class="text-center py-5" style="color:#888899;">
                            Aucune commande pour le moment.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Documents\swiftdrop\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>