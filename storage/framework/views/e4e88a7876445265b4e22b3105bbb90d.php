<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwiftDrop — Mes Commandes</title>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;600;700;900&family=Barlow+Condensed:wght@700;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root { --bg:#F5F5F7; --surface:#FFFFFF; --surface2:#F0F0F2; --border:#E2E2E6; --orange:#f04e1a; --text:#1A1A2E; --muted:#888899; --green:#22c55e; --red:#ef4444; --blue:#3b82f6; --yellow:#eab308; --purple:#a855f7; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Barlow',sans-serif; background:var(--bg); color:var(--text); display:flex; min-height:100vh; }
        .sidebar { width:260px; min-height:100vh; background:var(--surface); border-right:1px solid var(--border); position:fixed; top:0; left:0; display:flex; flex-direction:column; box-shadow:2px 0 12px rgba(0,0,0,0.05); }
        .sidebar-logo { padding:24px; border-bottom:1px solid var(--border); font-family:'Barlow Condensed',sans-serif; font-size:28px; font-weight:900; color:var(--text); }
        .sidebar-logo b { color:var(--orange); }
        .sidebar-badge { font-size:10px; font-weight:700; background:var(--blue); color:#fff; padding:2px 8px; border-radius:20px; margin-left:8px; vertical-align:middle; }
        .nav-item { display:flex; align-items:center; gap:12px; padding:10px 14px; margin:2px 12px; border-radius:10px; color:#1A1A2E !important; text-decoration:none !important; font-weight:900 !important; font-size:15px; transition:all .2s; position:relative; }
        .nav-item i { width:18px; text-align:center; font-size:15px; color:#1A1A2E !important; }
        .nav-item:hover { background:var(--surface2); color:var(--orange) !important; }
        .nav-item:hover i { color:var(--orange) !important; }
        .nav-item.active { background:rgba(240,78,26,0.08); color:var(--orange) !important; }
        .nav-item.active i { color:var(--orange) !important; }
        .nav-item.active::before { content:''; position:absolute; left:-12px; top:20%; bottom:20%; width:3px; background:var(--orange); border-radius:0 3px 3px 0; }
        .nav-item i { width:18px; text-align:center; }
        .sidebar-footer { padding:16px 12px; border-top:1px solid var(--border); margin-top:auto; }
        .s-profile { display:flex; align-items:center; gap:10px; padding:10px 14px; border-radius:10px; background:var(--surface2); }
        .s-avatar { width:36px; height:36px; background:var(--orange); border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:900; font-size:14px; color:#fff; }
        .main { margin-left:260px; flex:1; }
        .topbar { height:64px; background:var(--surface); border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; padding:0 32px; box-shadow:0 2px 8px rgba(0,0,0,0.04); }
        .topbar-title { font-family:'Barlow Condensed',sans-serif; font-size:22px; font-weight:900; color:var(--text); }
        .content { padding:32px; }
        table { width:100%; border-collapse:collapse; }
        thead th { font-size:11px; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:1.5px; padding:12px 24px; text-align:left; background:var(--surface2); }
        tbody tr { border-bottom:1px solid var(--border); transition:background .15s; }
        tbody tr:last-child { border-bottom:none; }
        tbody tr:hover { background:var(--surface2); }
        tbody td { padding:14px 24px; font-size:14px; color:var(--text); }
        .badge { display:inline-flex; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:700; }
        .badge-attente { background:rgba(234,179,8,.1); color:var(--yellow); }
        .badge-affectee { background:rgba(59,130,246,.1); color:var(--blue); }
        .badge-cours { background:rgba(168,85,247,.1); color:var(--purple); }
        .badge-livree { background:rgba(34,197,94,.1); color:var(--green); }
        .badge-refusee { background:rgba(239,68,68,.1); color:var(--red); }
        .badge-retour { background:rgba(107,114,128,.1); color:#6b7280; }
        .btn { display:inline-flex; align-items:center; gap:7px; padding:9px 18px; border-radius:9px; font-size:13px; font-weight:600; cursor:pointer; border:none; text-decoration:none; transition:all .2s; font-family:'Barlow',sans-serif; }
        .btn-primary { background:var(--orange); color:#fff; }
        .btn-secondary { background:var(--surface2); border:1px solid var(--border); color:var(--muted); }
        .btn-sm { padding:6px 12px; font-size:12px; border-radius:7px; }
        .card { background:var(--surface); border:1px solid var(--border); border-radius:16px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.04); }
        .alert-success { background:rgba(34,197,94,.08); border:1px solid rgba(34,197,94,.25); color:#059669; padding:14px 18px; border-radius:10px; margin-bottom:20px; display:flex; align-items:center; gap:10px; }
        
        :root { --bg:#F5F5F7; --surface:#FFFFFF; --surface2:#F0F0F2; --border:#E2E2E6; --orange:#f04e1a; --text:#1A1A2E; --muted:#888899899; --green:#22c55e; --red:#ef4444; --blue:#3b82f6; --yellow:#eab308; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Barlow',sans-serif; background:var(--bg); color:var(--text); display:flex; min-height:100vh; }
        .sidebar { width:260px; height:100vh; background:var(--surface); border-right:1px solid var(--border); position:fixed; top:0; left:0; display:flex; flex-direction:column; overflow:hidden; }
        .sidebar-logo { padding:24px; border-bottom:1px solid var(--border); font-family:'Barlow Condensed',sans-serif; font-size:28px; font-weight:900; flex-shrink:0; }
        .sidebar-nav-wrap { flex:1; overflow-y:auto; min-height:0; }
        .sidebar-nav-wrap::-webkit-scrollbar { width:4px; }
        .sidebar-nav-wrap::-webkit-scrollbar-thumb { background:#d0d0d8; border-radius:99px; }
        .sidebar-footer { padding:16px 12px; border-top:1px solid var(--border); flex-shrink:0; }
        .logout-btn { width:100%; background:var(--surface2); border:1px solid var(--border); color:var(--muted); padding:10px 14px; border-radius:10px; font-size:13px; font-weight:600; cursor:pointer; display:flex; align-items:center; gap:8px; transition:all .2s; }
        .logout-btn:hover { background:rgba(239,68,68,0.08); border-color:rgba(239,68,68,0.3); color:#ef4444; }
        .sidebar-logo { padding:24px; border-bottom:1px solid var(--border); font-family:'Barlow Condensed',sans-serif; font-size:28px; font-weight:900; }
        .sidebar-logo b { color:var(--orange); }
        .sidebar-badge { font-size:10px; font-weight:700; background:var(--blue); color:#fff; padding:2px 8px; border-radius:20px; margin-left:8px; }
        .nav-item { display:flex; align-items:center; gap:12px; padding:10px 14px; margin:2px 12px; border-radius:10px; color:#1A1A2E !important; text-decoration:none !important; font-weight:900 !important; font-size:15px; transition:all .2s; position:relative; }
        .nav-item i { width:18px; text-align:center; font-size:15px; color:#1A1A2E !important; }
        .nav-item:hover { background:var(--surface2); color:var(--orange) !important; }
        .nav-item:hover i { color:var(--orange) !important; }
        .nav-item.active { background:rgba(240,78,26,0.08); color:var(--orange) !important; }
        .nav-item.active i { color:var(--orange) !important; }
        .nav-item.active::before { content:''; position:absolute; left:-12px; top:20%; bottom:20%; width:3px; background:var(--orange); border-radius:0 3px 3px 0; }
        .nav-item i { width:18px; text-align:center; }
        .sidebar-footer { padding:16px 12px; border-top:1px solid var(--border); }
        .admin-profile { display:flex; align-items:center; gap:10px; padding:10px 14px; border-radius:10px; background:var(--surface2); }
        .avatar { width:36px; height:36px; background:var(--orange); border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:900; font-size:14px; color:#fff; }
        .main { margin-left:260px; flex:1; }
        .topbar { height:64px; background:var(--surface); border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; padding:0 32px; }
        .topbar-title { font-family:'Barlow Condensed',sans-serif; font-size:22px; font-weight:900; }
        .content { padding:32px; }
        .table-card { background:var(--surface); border:1px solid var(--border); border-radius:16px; overflow:hidden; }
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
        .badge-cours    { background:rgba(168,85,247,.15); color:#a855f7; }
        .badge-livree   { background:rgba(34,197,94,.15);  color:var(--green); }
        .badge-refusee  { background:rgba(239,68,68,.15);  color:var(--red); }
        .badge-retour   { background:rgba(107,114,128,.15);color:#6b7280; }
        .badge-annulee  { background:rgba(239,68,68,.15);  color:#dc2626; }
        .alert { padding:14px 20px; border-radius:10px; margin-bottom:20px; font-weight:600; background:rgba(34,197,94,.15); color:var(--green); border:1px solid rgba(34,197,94,.3); }
        select { background:var(--surface2); border:1px solid var(--border); color:var(--text); padding:6px 12px; border-radius:8px; font-size:13px; font-family:'Barlow',sans-serif; cursor:pointer; }
        .btn-statut { background:var(--orange); color:#fff; border:none; padding:6px 14px; border-radius:8px; font-size:12px; font-weight:700; cursor:pointer; }
    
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
        <a href="<?php echo e(route('livreur.dashboard')); ?>" class="nav-item <?php echo e(request()->is('livreur/dashboard') ? 'active' : ''); ?>">
            <i class="fa-solid fa-gauge-high"></i> Dashboard
        </a>
        <a href="<?php echo e(route('livreur.commandes')); ?>" class="nav-item <?php echo e(request()->is('livreur/commandes*') ? 'active' : ''); ?>">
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
        <div class="topbar-title">Mes Commandes</div>
        <div style="display:flex;align-items:center;gap:12px;">
        </div>
    </header>
    <div class="content">
        <?php if(session('success')): ?>
            <div class="alert-success" style="background:rgba(34,197,94,.1);border:1px solid rgba(34,197,94,.3);color:#059669;padding:14px 18px;border-radius:10px;margin-bottom:20px;display:flex;align-items:center;gap:10px;">
                <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>
        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Client</th>
                        <th>Ville</th>
                        <th>Montant</th>
                        <th>Statut actuel</th>
                        <th>Changer statut</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $commandes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cmd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><span class="cmd-num"><?php echo e($cmd->numero_commande); ?></span></td>
                        <td>
                            <div style="font-weight:600;"><?php echo e($cmd->nom_client); ?></div>
                            <div style="font-size:12px;color:var(--muted);"><?php echo e($cmd->telephone_client); ?></div>
                            <div style="font-size:12px;color:var(--muted);"><?php echo e($cmd->adresse_client); ?></div>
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
                                    'annulee'    => 'badge-annulee',
                                    default      => 'badge-attente',
                                };
                                $badgeLabel = match($cmd->statut) {
                                    'en_attente' => 'En attente',
                                    'affectee'   => 'Affectée',
                                    'en_cours'   => 'En cours',
                                    'livree'     => 'Livrée',
                                    'refusee'    => 'Refusée',
                                    'retournee'  => 'Retournée',
                                    'annulee'    => 'Annulée',
                                    default      => $cmd->statut,
                                };
                            ?>
                            <span class="badge <?php echo e($badgeClass); ?>"><?php echo e($badgeLabel); ?></span>
                        </td>
                        <td>
                            <?php if($cmd->statut === 'annulee'): ?>
                                <span style="font-size:12px; color:#dc2626; font-weight:700;">
                                    <i class="fas fa-ban"></i> Commande annulée
                                </span>
                            <?php elseif(in_array($cmd->statut, ['livree', 'retournee'])): ?>
                                <span style="font-size:12px; color:#888899;">—</span>
                            <?php else: ?>
                            <form method="POST" action="<?php echo e(route('livreur.changerStatut', $cmd->id)); ?>" style="display:flex;gap:8px;align-items:center;">
                                <?php echo csrf_field(); ?>
                                <select name="statut">
                                    <option value="ramassee"  <?php echo e($cmd->statut=='ramassee'  ? 'selected':''); ?>>Ramassée</option>
                                    <option value="en_cours"  <?php echo e($cmd->statut=='en_cours'  ? 'selected':''); ?>>En cours</option>
                                    <option value="livree"    <?php echo e($cmd->statut=='livree'    ? 'selected':''); ?>>Livrée</option>
                                    <option value="refusee"   <?php echo e($cmd->statut=='refusee'   ? 'selected':''); ?>>Refusée</option>
                                </select>
                                <button type="submit" class="btn-statut">
                                    <i class="fa-solid fa-check"></i>
                                </button>
                            </form>
                            <?php endif; ?>
                        </td>
                        <td style="color:var(--muted);font-size:13px;"><?php echo e($cmd->created_at->format('d/m/Y')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7" style="text-align:center;padding:32px;color:var(--muted)">Aucune commande affectée.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\Users\Administrator\Documents\swiftdrop\resources\views/livreur/commandes/index.blade.php ENDPATH**/ ?>