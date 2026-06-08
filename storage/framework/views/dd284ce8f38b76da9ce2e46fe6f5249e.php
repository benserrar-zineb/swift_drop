
<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon orange"><i class="fas fa-box"></i></div>
            <div class="stat-num"><?php echo e($total); ?></div>
            <div class="stat-label">Total Commandes</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-circle-check"></i></div>
            <div class="stat-num"><?php echo e($livrees); ?></div>
            <div class="stat-label">Livrées</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-truck"></i></div>
            <div class="stat-num"><?php echo e($en_cours); ?></div>
            <div class="stat-label">En cours</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon red"><i class="fas fa-times-circle"></i></div>
            <div class="stat-num"><?php echo e($annulees); ?></div>
            <div class="stat-label">Annulées</div>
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
                    $tot = $total ?: 1;
                    $statusList = [
                        ['label' => 'En attente',  'count' => $attente,    'color' => '#f59e0b'],
                        ['label' => 'En cours',    'count' => $en_cours,   'color' => '#FF4D00'],
                        ['label' => 'Livrées',     'count' => $livrees,    'color' => '#10b981'],
                        ['label' => 'Refusées',    'count' => $refusees,   'color' => '#ef4444'],
                        ['label' => 'Annulées',    'count' => $annulees,   'color' => '#dc2626'],
                        ['label' => 'Retournées',  'count' => $retournees, 'color' => '#6b7280'],
                    ];
                ?>
                <?php $__currentLoopData = $statusList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <div class="d-flex align-items-center gap-2" style="font-size:14px;color:#1A1A2E;">
                        <span style="width:8px;height:8px;border-radius:50%;background:<?php echo e($s['color']); ?>;display:inline-block;"></span>
                        <?php echo e($s['label']); ?>

                    </div>
                    <span style="font-weight:600;font-size:14px;"><?php echo e($s['count']); ?></span>
                </div>
                <div style="height:6px;background:#F0F0F2;border-radius:99px;margin-bottom:14px;overflow:hidden;">
                    <div style="height:100%;border-radius:99px;background:<?php echo e($s['color']); ?>;width:<?php echo e(round($s['count']/$tot*100)); ?>%;transition:width 1s;"></div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">
                <h5>⚡ Actions rapides</h5>
            </div>
            <div class="card-body" style="display:flex;flex-direction:column;gap:10px;">
                <a href="/commercant/commandes/create" class="btn btn-primary" style="justify-content:center;padding:14px 20px;font-size:13px;">
                    <i class="fas fa-plus"></i> Nouvelle commande
                </a>
                <a href="/commercant/commandes" class="btn btn-secondary" style="justify-content:center;padding:14px 20px;font-size:13px;">
                    <i class="fas fa-list"></i> Toutes les commandes
                </a>
                <a href="<?php echo e(route('commercant.ramassages.create')); ?>" class="btn btn-secondary" style="justify-content:center;padding:14px 20px;font-size:13px;">
                    <i class="fas fa-truck-ramp-box"></i> Demander un ramassage
                </a>
                <a href="<?php echo e(route('commercant.retours.create')); ?>" class="btn btn-secondary" style="justify-content:center;padding:14px 20px;font-size:13px;">
                    <i class="fas fa-rotate-left"></i> Demande de retour
                </a>
                <a href="<?php echo e(route('commercant.factures.non_factures')); ?>" class="btn btn-secondary" style="justify-content:center;padding:14px 20px;font-size:13px;">
                    <i class="fas fa-file-invoice"></i> Colis non facturés
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">

    <div class="col-md-5">
        <div class="card h-100">
            <div class="card-header">
                <h5><i class="fas fa-chart-bar" style="color:var(--primary);margin-right:8px;"></i>Statistiques 12 derniers mois</h5>
            </div>
            <div class="card-body">
                <canvas id="monthChart" height="220"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5>🕐 Dernières commandes</h5>
                <a href="/commercant/commandes" style="font-size:12px;color:var(--primary);text-decoration:none;">Voir tout →</a>
            </div>
            <div class="card-body" style="padding:0;">
                <?php $__empty_1 = true; $__currentLoopData = $dernieres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cmd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $labels = [
                        'en_attente' => 'En attente', 'confirmee' => 'Confirmée',
                        'affectee'   => 'Affectée',   'ramassee'  => 'Ramassée',
                        'en_cours'   => 'En cours',   'livree'    => 'Livrée',
                        'annulee'    => 'Annulée',     'refusee'   => 'Refusée',
                        'retournee'  => 'Retournée'
                    ];
                    $bc = 'badge-'.($cmd->statut === 'en_attente' ? 'attente' : $cmd->statut);
                ?>
                <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 20px;border-bottom:1px solid var(--border);">
                    <div style="display:flex;align-items:center;gap:12px;">
                        <div style="width:36px;height:36px;background:#F0F0F2;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:14px;">📦</div>
                        <div>
                            <div style="font-size:13px;font-weight:600;color:#FF4D00;"><?php echo e($cmd->numero_commande); ?></div>
                            <div style="font-size:12px;color:#888899;"><?php echo e($cmd->nom_client); ?> · <?php echo e($cmd->ville->nom ?? '—'); ?></div>
                        </div>
                    </div>
                    <div style="text-align:right;">
                        <span class="badge <?php echo e($bc); ?>"><?php echo e($labels[$cmd->statut] ?? $cmd->statut); ?></span>
                        <div style="font-size:11px;color:#888899;margin-top:4px;"><?php echo e($cmd->created_at->diffForHumans()); ?></div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div style="text-align:center;padding:40px;color:#888899;">
                    <div style="font-size:40px;margin-bottom:10px;opacity:.3;">📭</div>
                    Aucune commande récente
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('monthChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($mois->pluck('label')); ?>,
        datasets: [
            {
                label: 'Livrée',
                data: <?php echo json_encode($mois->pluck('livrees')); ?>,
                backgroundColor: 'rgba(16,185,129,0.75)',
                borderRadius: 5,
                borderSkipped: false,
            },
            {
                label: 'En cours',
                data: <?php echo json_encode($mois->pluck('en_cours')); ?>,
                backgroundColor: 'rgba(245,158,11,0.75)',
                borderRadius: 5,
                borderSkipped: false,
            },
            {
                label: 'Retourné',
                data: <?php echo json_encode($mois->pluck('retournees')); ?>,
                backgroundColor: 'rgba(239,68,68,0.75)',
                borderRadius: 5,
                borderSkipped: false,
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: { color: '#888899', font: { family: 'Barlow', size: 12 }, padding: 16 }
            }
        },
        scales: {
            x: { grid: { display: false }, ticks: { color: '#888899', font: { family: 'Barlow' } } },
            y: { grid: { color: '#F0F0F2' }, ticks: { color: '#888899', font: { family: 'Barlow' }, stepSize: 1 }, beginAtZero: true }
        }
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.commercant', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Documents\swiftdrop\resources\views/commercant/dashboard.blade.php ENDPATH**/ ?>