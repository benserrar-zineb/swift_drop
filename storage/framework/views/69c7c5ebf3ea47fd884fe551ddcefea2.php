<!DOCTYPE html>
<html lang="fr">
<head> 
    <meta charset="UTF-8">
    <title>SwiftDrop — Livreur Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;600;700;900&family=Barlow+Condensed:wght@700;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root { --bg:#F5F5F7; --surface:#FFFFFF; --surface2:#F0F0F2; --border:#E2E2E6; --orange:#f04e1a; --text:#1A1A2E; --muted:#888899899; --green:#22c55e; --red:#ef4444; --blue:#3b82f6; --yellow:#eab308; --purple:#a855f7; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Barlow',sans-serif; background:var(--bg); color:var(--text); display:flex; min-height:100vh; }

        /* SIDEBAR */
        .sidebar { width:260px; height:100vh; background:var(--surface); border-right:1px solid var(--border); position:fixed; top:0; left:0; display:flex; flex-direction:column; overflow:hidden; }
        .sidebar-logo { padding:24px; border-bottom:1px solid var(--border); font-family:'Barlow Condensed',sans-serif; font-size:28px; font-weight:900; flex-shrink:0; }
        .sidebar-logo b { color:var(--orange); }
        .sidebar-badge { font-size:10px; font-weight:700; background:var(--blue); color:#fff; padding:2px 8px; border-radius:20px; margin-left:8px; vertical-align:middle; }
        .sidebar-nav-wrap { flex:1; overflow-y:auto; min-height:0; }
        .sidebar-nav-wrap::-webkit-scrollbar { width:4px; }
        .sidebar-nav-wrap::-webkit-scrollbar-thumb { background:#d0d0d8; border-radius:99px; }
        .nav-item { display:flex; align-items:center; gap:12px; padding:10px 14px; margin:2px 12px; border-radius:10px; color:#1A1A2E !important; text-decoration:none !important; font-weight:900 !important; font-size:15px; transition:all .2s; position:relative; }
        .nav-item i { width:18px; text-align:center; font-size:15px; color:#1A1A2E !important; }
        .nav-item:hover { background:var(--surface2); color:var(--orange) !important; }
        .nav-item:hover i { color:var(--orange) !important; }
        .nav-item.active { background:rgba(240,78,26,0.08); color:var(--orange) !important; }
        .nav-item.active i { color:var(--orange) !important; }
        .nav-item.active::before { content:''; position:absolute; left:-12px; top:20%; bottom:20%; width:3px; background:var(--orange); border-radius:0 3px 3px 0; }
        .sidebar-footer { padding:16px 12px; border-top:1px solid var(--border); flex-shrink:0; }
        .avatar { width:36px; height:36px; background:var(--orange); border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:900; font-size:14px; color:#fff; flex-shrink:0; }
        .logout-btn { width:100%; background:var(--surface2); border:1px solid var(--border); color:var(--muted); padding:10px 14px; border-radius:10px; font-size:13px; font-weight:600; cursor:pointer; display:flex; align-items:center; gap:8px; transition:all .2s; }
        .logout-btn:hover { background:rgba(239,68,68,0.08); border-color:rgba(239,68,68,0.3); color:#ef4444; }

        /* MAIN */
        .main { margin-left:260px; flex:1; }
        .topbar { height:64px; background:var(--surface); border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; padding:0 32px; }
        .topbar-title { font-family:'Barlow Condensed',sans-serif; font-size:22px; font-weight:900; }
        .topbar-date { font-size:13px; color:var(--muted); display:flex; align-items:center; gap:8px; }
        .content { padding:32px; }

        /* STATS */
        .stats-grid { display:grid; grid-template-columns:repeat(5,1fr); gap:16px; margin-bottom:28px; }
        .stat-card { background:var(--surface); border:1px solid var(--border); border-radius:16px; padding:20px 22px; display:flex; align-items:center; gap:16px; transition:border-color .2s; }
        .stat-card:hover { border-color:var(--orange); }
        .stat-icon { width:50px; height:50px; border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0; }
        .stat-icon.orange { background:rgba(240,78,26,.15); color:var(--orange); }
        .stat-icon.blue   { background:rgba(59,130,246,.15); color:var(--blue); }
        .stat-icon.green  { background:rgba(34,197,94,.15);  color:var(--green); }
        .stat-icon.red    { background:rgba(239,68,68,.15);  color:var(--red); }
        .stat-icon.purple { background:rgba(168,85,247,.15); color:var(--purple); }
        .stat-label { font-size:11px; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:1px; margin-bottom:4px; }
        .stat-value { font-family:'Barlow Condensed',sans-serif; font-size:28px; font-weight:900; line-height:1; }

        /* GRID */
        .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:24px; }

        /* CHART */
        .chart-card { background:var(--surface); border:1px solid var(--border); border-radius:16px; padding:24px; }
        .card-title { font-family:'Barlow Condensed',sans-serif; font-size:18px; font-weight:900; margin-bottom:20px; display:flex; align-items:center; gap:8px; }
        .card-title i { color:var(--orange); }

        /* TABLE */
        .table-card { background:var(--surface); border:1px solid var(--border); border-radius:16px; overflow:hidden; }
        .table-header { padding:20px 24px; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; }
        .section-title { font-family:'Barlow Condensed',sans-serif; font-size:20px; font-weight:900; }
        .section-link { font-size:13px; font-weight:600; color:var(--orange); text-decoration:none; }
        table { width:100%; border-collapse:collapse; }
        thead th { font-size:11px; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:1.5px; padding:12px 24px; text-align:left; background:var(--surface2); }
        tbody tr { border-bottom:1px solid var(--border); transition:background .15s; }
        tbody tr:last-child { border-bottom:none; }
        tbody tr:hover { background:var(--surface2); }
        tbody td { padding:14px 24px; font-size:14px; }
        .cmd-num { font-family:'Barlow Condensed',sans-serif; font-weight:700; color:var(--orange); font-size:15px; }
        .badge { display:inline-flex; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:700; }
        .badge-attente  { background:rgba(234,179,8,.15);  color:var(--yellow); }
        .badge-affectee { background:rgba(59,130,246,.15); color:var(--blue); }
        .badge-cours    { background:rgba(168,85,247,.15); color:var(--purple); }
        .badge-livree   { background:rgba(34,197,94,.15);  color:var(--green); }
        .badge-refusee  { background:rgba(239,68,68,.15);  color:var(--red); }
        .badge-retour   { background:rgba(107,114,128,.15);color:#6b7280; }
        .btn-voir { background:var(--surface2); border:1px solid var(--border); color:var(--muted); padding:6px 14px; border-radius:8px; font-size:12px; font-weight:600; text-decoration:none; display:inline-flex; align-items:center; gap:6px; transition:all .2s; }
        .btn-voir:hover { color:var(--text); border-color:var(--orange); }

        /* NOTIFICATIONS */
        .notif-btn { position:relative; background:var(--surface2); border:1px solid var(--border); color:var(--muted); width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; cursor:pointer; font-size:16px; transition:all .2s; }
        .notif-btn:hover { color:var(--orange); border-color:var(--orange); }
        .notif-dot { position:absolute; top:-6px; right:-6px; background:var(--red); color:#fff; font-size:10px; font-weight:700; width:18px; height:18px; border-radius:50%; display:flex; align-items:center; justify-content:center; }
        .notif-dropdown { display:none; position:absolute; top:52px; right:0; width:340px; background:var(--surface); border:1px solid var(--border); border-radius:14px; z-index:999; box-shadow:0 10px 40px rgba(0,0,0,.5); overflow:hidden; }
        .notif-dropdown.open { display:block; }
        .notif-dropdown-header { padding:14px 18px; border-bottom:1px solid var(--border); font-family:'Barlow Condensed',sans-serif; font-size:16px; font-weight:900; }
        .notif-item { padding:14px 18px; border-bottom:1px solid var(--border); display:flex; flex-direction:column; gap:4px; background:rgba(240,78,26,.04); }
        .notif-item:last-child { border-bottom:none; }
        .notif-item-title { font-size:13px; font-weight:700; color:var(--text); }
        .notif-item-sub { font-size:12px; color:var(--muted); }
        .notif-item-action { margin-top:6px; }
        .btn-lue { background:var(--surface2); border:1px solid var(--border); color:var(--muted); padding:4px 10px; border-radius:6px; font-size:11px; font-weight:600; cursor:pointer; transition:all .2s; }
        .btn-lue:hover { color:var(--orange); border-color:var(--orange); }
        .notif-empty { padding:24px; text-align:center; color:var(--muted); font-size:13px; }

        /* Perf bars */
        .perf-item { margin-bottom:16px; }
        .perf-label { display:flex; justify-content:space-between; font-size:13px; margin-bottom:6px; }
        .perf-bar { height:8px; background:var(--surface2); border-radius:20px; overflow:hidden; }
        .perf-fill { height:100%; border-radius:20px; transition:width .6s; }
    </style>
</head>
<body>

<aside class="sidebar">
        <div class="sidebar-logo">
        Swift<b>Drop</b>
        <div style="display:flex;align-items:center;gap:10px;margin-top:14px;padding-top:14px;border-top:1px solid var(--border);">
            <div class="avatar" style="width:36px;height:36px;font-size:14px;flex-shrink:0;"><?php echo e(strtoupper(substr(auth()->user()->nom ?? auth()->user()->name, 0, 2))); ?></div>
            <div>
                <div style="font-family:'Barlow',sans-serif;font-weight:700;font-size:14px;color:var(--text);"><?php echo e(auth()->user()->nom ?? auth()->user()->name); ?></div>
                <div style="font-family:'Barlow',sans-serif;font-size:12px;color:var(--muted);">Livreur</div>
            </div>
        </div>
    </div>
    <div class="sidebar-nav-wrap">
        <nav style="padding:20px 12px;">
        <a href="<?php echo e(route('livreur.dashboard')); ?>" class="nav-item active">
            <i class="fa-solid fa-gauge-high"></i> Dashboard
        </a>
        <a href="<?php echo e(route('livreur.commandes')); ?>" class="nav-item">
            <i class="fa-solid fa-box"></i> Mes Commandes
        </a>
        <a href="<?php echo e(route('livreur.retours')); ?>" class="nav-item <?php echo e(request()->is('livreur/retours') ? 'active' : ''); ?>">
            <i class="fa-solid fa-rotate-left"></i> Mes Retours
            <?php $nbRetours = \App\Models\Retour::where('livreur_id', auth()->id())->whereIn('statut',['confirme','en_cours'])->count(); ?>
            <?php if($nbRetours > 0): ?>
                <span style="background:#dc2626;color:#fff;font-size:10px;font-weight:700;padding:2px 7px;border-radius:20px;margin-left:auto;"><?php echo e($nbRetours); ?></span>
            <?php endif; ?>
        </a>
        <a href="<?php echo e(route('livreur.notifications')); ?>" class="nav-item <?php echo e(request()->is('livreur/notifications') ? 'active' : ''); ?>">
            <i class="fa-solid fa-bell"></i> Notifications
            <?php $unread = auth()->user()->unreadNotifications->count(); ?>
            <?php if($unread > 0): ?>
                <span style="background:#dc2626; color:#fff; font-size:10px; font-weight:700; padding:2px 7px; border-radius:20px; margin-left:auto;"><?php echo e($unread); ?></span>
            <?php endif; ?>
        </a>
        <a href="<?php echo e(route('livreur.historique')); ?>" class="nav-item <?php echo e(request()->is('livreur/historique') ? 'active' : ''); ?>">
            <i class="fa-solid fa-clock-rotate-left"></i> Historique
        </a>
        <a href="<?php echo e(route('livreur.gains')); ?>" class="nav-item <?php echo e(request()->is('livreur/gains') ? 'active' : ''); ?>">
            <i class="fa-solid fa-coins"></i> Mes Gains
        </a>
        <a href="<?php echo e(route('profil.show')); ?>" class="nav-item <?php echo e(request()->is('profil') ? 'active' : ''); ?>">
            <i class="fa-solid fa-user"></i> Mon Profil
        </a>
        </nav>
    </div>
    <div class="sidebar-footer">
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="logout-btn">
                <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
            </button>
        </form>
    </div>
</aside>

<div class="main">

    
    <header class="topbar">
        <div class="topbar-title">Mon Dashboard</div>
        <div style="display:flex;align-items:center;gap:16px;">
        </div>
    </header>

    <div class="content">

        <?php if(session('success')): ?>
            <div style="background:rgba(34,197,94,.1);border:1px solid rgba(34,197,94,.3);color:#6ee7b7;padding:14px 18px;border-radius:10px;margin-bottom:20px;display:flex;align-items:center;gap:10px;">
                <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon orange"><i class="fa-solid fa-box"></i></div>
                <div>
                    <div class="stat-label">Total</div>
                    <div class="stat-value"><?php echo e($stats['total']); ?></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fa-solid fa-truck"></i></div>
                <div>
                    <div class="stat-label">En cours</div>
                    <div class="stat-value"><?php echo e($stats['en_cours']); ?></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green"><i class="fa-solid fa-circle-check"></i></div>
                <div>
                    <div class="stat-label">Livrées</div>
                    <div class="stat-value"><?php echo e($stats['livrees']); ?></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon red"><i class="fa-solid fa-circle-xmark"></i></div>
                <div>
                    <div class="stat-label">Refusées</div>
                    <div class="stat-value"><?php echo e($stats['refusees']); ?></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon purple"><i class="fa-solid fa-coins"></i></div>
                <div>
                    <div class="stat-label">Gains</div>
                    <div class="stat-value" style="font-size:20px;"><?php echo e(number_format($stats['gains'], 0)); ?> DH</div>
                </div>
            </div>
        </div>

        <!-- Chart + Performance -->
        <div class="grid-2">
            <div class="chart-card">
                <div class="card-title"><i class="fas fa-chart-pie"></i> Répartition des commandes</div>
                <div style="max-width:260px;margin:0 auto;">
                    <canvas id="doughnutChart"></canvas>
                </div>
                <div style="display:flex;justify-content:center;gap:20px;margin-top:20px;flex-wrap:wrap;">
                    <span style="font-size:12px;color:var(--muted);display:flex;align-items:center;gap:6px;"><span style="width:10px;height:10px;border-radius:50%;background:#22c55e;display:inline-block;"></span> Livrées</span>
                    <span style="font-size:12px;color:var(--muted);display:flex;align-items:center;gap:6px;"><span style="width:10px;height:10px;border-radius:50%;background:#a855f7;display:inline-block;"></span> En cours</span>
                    <span style="font-size:12px;color:var(--muted);display:flex;align-items:center;gap:6px;"><span style="width:10px;height:10px;border-radius:50%;background:#ef4444;display:inline-block;"></span> Refusées</span>
                </div>
            </div>

            <div class="chart-card">
                <div class="card-title"><i class="fas fa-chart-bar"></i> Ma performance</div>
                <?php
                    $total = $stats['total'] > 0 ? $stats['total'] : 1;
                    $pctLivrees  = round(($stats['livrees']  / $total) * 100);
                    $pctEnCours  = round(($stats['en_cours'] / $total) * 100);
                    $pctRefusees = round(($stats['refusees'] / $total) * 100);
                ?>
                <div class="perf-item">
                    <div class="perf-label">
                        <span>Taux de livraison</span>
                        <span style="color:var(--green);font-weight:700;"><?php echo e($pctLivrees); ?>%</span>
                    </div>
                    <div class="perf-bar"><div class="perf-fill" style="width:<?php echo e($pctLivrees); ?>%;background:var(--green);"></div></div>
                </div>
                <div class="perf-item">
                    <div class="perf-label">
                        <span>En cours</span>
                        <span style="color:var(--purple);font-weight:700;"><?php echo e($pctEnCours); ?>%</span>
                    </div>
                    <div class="perf-bar"><div class="perf-fill" style="width:<?php echo e($pctEnCours); ?>%;background:var(--purple);"></div></div>
                </div>
                <div class="perf-item">
                    <div class="perf-label">
                        <span>Taux de refus</span>
                        <span style="color:var(--red);font-weight:700;"><?php echo e($pctRefusees); ?>%</span>
                    </div>
                    <div class="perf-bar"><div class="perf-fill" style="width:<?php echo e($pctRefusees); ?>%;background:var(--red);"></div></div>
                </div>
                <div style="margin-top:28px;padding-top:20px;border-top:1px solid var(--border);">
                    <div style="font-size:12px;color:var(--muted);margin-bottom:8px;">Total gains</div>
                    <div style="font-family:'Barlow Condensed',sans-serif;font-size:36px;font-weight:900;color:var(--orange);">
                        <?php echo e(number_format($stats['gains'], 0)); ?> <span style="font-size:18px;">DH</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dernières commandes -->
        <div class="table-card">
            <div class="table-header">
                <div class="section-title">Mes dernières commandes</div>
                <a href="<?php echo e(route('livreur.commandes')); ?>" class="section-link">Voir toutes →</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Client</th>
                        <th>Ville</th>
                        <th>Montant</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $commandes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cmd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><span class="cmd-num"><?php echo e($cmd->numero_commande); ?></span></td>
                        <td>
                            <div style="font-weight:600;"><?php echo e($cmd->nom_client); ?></div>
                            <div style="font-size:12px;color:var(--muted);"><?php echo e($cmd->telephone_client ?? $cmd->telephone ?? '—'); ?></div>
                        </td>
                        <td><?php echo e($cmd->ville->nom ?? '—'); ?></td>
                        <td style="font-weight:700;color:var(--orange);"><?php echo e(number_format($cmd->montant,0)); ?> DH</td>
                        <td>
                            <?php
                                $badgeClass = match($cmd->statut) {
                                    'en_attente' => 'badge-attente',
                                    'affectee'   => 'badge-affectee',
                                    'en_cours'   => 'badge-cours',
                                    'livree'     => 'badge-livree',
                                    'refusee'    => 'badge-refusee',
                                    'retournee'  => 'badge-retour',
                                    default      => 'badge-attente',
                                };
                                $badgeLabel = match($cmd->statut) {
                                    'en_attente' => 'En attente',
                                    'affectee'   => 'Affectée',
                                    'en_cours'   => 'En cours',
                                    'livree'     => 'Livrée',
                                    'refusee'    => 'Refusée',
                                    'retournee'  => 'Retournée',
                                    default      => $cmd->statut,
                                };
                            ?>
                            <span class="badge <?php echo e($badgeClass); ?>"><?php echo e($badgeLabel); ?></span>
                        </td>
                        <td style="color:var(--muted);font-size:13px;"><?php echo e($cmd->created_at->format('d/m/Y')); ?></td>
                        <td>
                            <a href="<?php echo e(route('livreur.commandes')); ?>" class="btn-voir">
                                <i class="fa-solid fa-eye"></i> Voir
                            </a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" style="text-align:center;padding:40px;color:var(--muted);">
                            <i class="fas fa-box-open" style="font-size:32px;margin-bottom:10px;display:block;opacity:.3;"></i>
                            Aucune commande affectée.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('doughnutChart').getContext('2d');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Livrées', 'En cours', 'Refusées'],
        datasets: [{
            data: [<?php echo e($stats['livrees']); ?>, <?php echo e($stats['en_cours']); ?>, <?php echo e($stats['refusees']); ?>],
            backgroundColor: ['#22c55e', '#a855f7', '#ef4444'],
            borderColor: '#161616',
            borderWidth: 3,
        }]
    },
    options: {
        responsive: true,
        cutout: '70%',
        plugins: { legend: { display: false } }
    }
});

// Toggle notification dropdown
function toggleNotif() {
    document.getElementById('notifDropdown').classList.toggle('open');
}
document.addEventListener('click', function(e) {
    if (!e.target.closest('.notif-btn') && !e.target.closest('#notifDropdown')) {
        document.getElementById('notifDropdown').classList.remove('open');
    }
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\Users\Administrator\Documents\swiftdrop\resources\views/livreur/dashboard.blade.php ENDPATH**/ ?>