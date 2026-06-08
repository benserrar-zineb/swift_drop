<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title'); ?> — SwiftDrop</title>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;600;700;900&family=Barlow+Condensed:wght@700;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <style>
        :root { --bg:#F5F5F7; --surface:#FFFFFF; --surface2:#F0F0F2; --border:#E2E2E6; --orange:#f04e1a; --orange2:#ff6b35; --text:#1A1A2E; --muted:#888899; --green:#22c55e; --red:#ef4444; --blue:#3b82f6; --yellow:#eab308; --purple:#a855f7; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Barlow',sans-serif; background:var(--bg); color:var(--text); display:flex; min-height:100vh; }

        /* SIDEBAR */
        .sidebar { width:260px; height:100vh; background:var(--surface); border-right:1px solid var(--border); position:fixed; top:0; left:0; display:flex; flex-direction:column; z-index:100; box-shadow:2px 0 12px rgba(0,0,0,0.05); overflow:hidden; }
        .sidebar-logo { padding:24px; border-bottom:1px solid var(--border); font-family:'Barlow Condensed',sans-serif; font-size:28px; font-weight:900; flex-shrink:0; }
        .sidebar-nav-wrap { flex:1; overflow-y:auto; min-height:0; }
        .sidebar-nav-wrap::-webkit-scrollbar { width:4px; }
        .sidebar-nav-wrap::-webkit-scrollbar-track { background:transparent; }
        .sidebar-nav-wrap::-webkit-scrollbar-thumb { background:#d0d0d8; border-radius:99px; }
        .sidebar-nav-wrap::-webkit-scrollbar-thumb:hover { background:#888899; }
        .sidebar-footer { padding:16px 12px; border-top:1px solid var(--border); flex-shrink:0; }
        .sidebar-logo b { color:var(--orange); }
        .sidebar-badge { font-size:10px; font-weight:700; background:var(--green); color:#fff; padding:2px 8px; border-radius:20px; margin-left:8px; vertical-align:middle; letter-spacing:1px; }
        .nav-section-title { font-size:10px; font-weight:700; color:var(--muted); letter-spacing:2px; text-transform:uppercase; padding:0 14px; margin:16px 0 8px; }
        .sidebar * { font-weight:700; }
        .nav-item { display:flex; align-items:center; gap:12px; padding:10px 14px; margin:2px 12px; border-radius:10px; color:#1A1A2E !important; text-decoration:none !important; font-weight:900 !important; font-size:15px; transition:all .2s; position:relative; }
        .nav-item i { width:18px; text-align:center; font-size:15px; color:#1A1A2E !important; font-weight:900 !important; }
        .nav-item:hover { background:var(--surface2); color:var(--orange) !important; }
        .nav-item:hover i { color:var(--orange) !important; }
        .nav-item.active { background:rgba(240,78,26,0.08); color:var(--orange) !important; }
        .nav-item.active i { color:var(--orange) !important; }
        .nav-item.active::before { content:''; position:absolute; left:-12px; top:20%; bottom:20%; width:3px; background:var(--orange); border-radius:0 3px 3px 0; }
        .nav-badge { margin-left:auto; background:var(--orange); color:#fff; font-size:11px; font-weight:700; padding:2px 8px; border-radius:20px; }
        .sidebar-footer { padding:16px 12px; border-top:1px solid var(--border); flex-shrink:0; }
        .admin-profile { display:flex; align-items:center; gap:10px; padding:10px 14px; border-radius:10px; background:var(--surface2); margin-bottom:10px; }
        .avatar { width:36px; height:36px; background:var(--orange); border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:900; font-size:14px; color:#fff; flex-shrink:0; }
        .logout-btn { width:100%; background:var(--surface2); border:1px solid var(--border); color:var(--muted); padding:10px 14px; border-radius:10px; font-size:13px; font-weight:600; cursor:pointer; font-family:'Barlow',sans-serif; display:flex; align-items:center; gap:8px; transition:all .2s; }
        .logout-btn:hover { background:rgba(239,68,68,0.08); border-color:rgba(239,68,68,0.3); color:#ef4444; }

        /* MAIN */
        .main-content { margin-left:260px; flex:1; min-height:100vh; }

        /* RESPONSIVE */
        .hamburger { display:none; background:none; border:none; cursor:pointer; padding:8px; color:var(--text); font-size:20px; }
        .sidebar-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); z-index:99; }
        @media (max-width: 768px) {
            .sidebar { transform:translateX(-100%); transition:transform .3s ease; z-index:200; }
            .sidebar.open { transform:translateX(0); }
            .sidebar-overlay.open { display:block; }
            .main-content { margin-left:0; width:100%; }
            .hamburger { display:flex; align-items:center; justify-content:center; }
            .page-content { padding:16px; }
            .topbar { padding:0 16px; }
        }
        .topbar { height:64px; background:var(--surface); border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; padding:0 32px; position:sticky; top:0; z-index:50; box-shadow:0 2px 8px rgba(0,0,0,0.04); }
        .topbar-title { font-family:'Barlow Condensed',sans-serif; font-size:22px; font-weight:900; color:var(--text); }
        .topbar-breadcrumb { font-size:12px; color:var(--muted); }
        .topbar-icon-btn { width:40px; height:40px; background:var(--surface2); border:1px solid var(--border); border-radius:10px; display:flex; align-items:center; justify-content:center; cursor:pointer; color:var(--muted); font-size:16px; transition:all .2s; text-decoration:none; position:relative; }
        .topbar-icon-btn:hover { color:var(--orange); border-color:var(--orange); }
        .notif-count { position:absolute; top:-6px; right:-6px; background:var(--red); color:#fff; border-radius:50%; width:18px; height:18px; font-size:10px; font-weight:700; display:flex; align-items:center; justify-content:center; border:2px solid #fff; }
        .page-content { padding:32px; }

        /* CARDS */
        .card { border:1px solid var(--border); border-radius:16px; background:var(--surface); box-shadow:none; }
        .card-header { background:var(--surface); border-bottom:1px solid var(--border); padding:20px 24px; border-radius:16px 16px 0 0; }
        .card-header h5 { font-family:'Barlow Condensed',sans-serif; font-size:18px; font-weight:900; color:var(--text); margin:0; }
        .card-body { padding:24px; }

        /* STAT CARDS */
        .stat-card { background:var(--surface); border:1px solid var(--border); border-radius:16px; padding:20px 22px; display:flex; align-items:center; gap:16px; transition:border-color .2s; }
        .stat-card:hover { border-color:var(--orange); }
        .stat-icon { width:50px; height:50px; border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0; }
        .stat-icon.orange { background:rgba(240,78,26,.15); color:var(--orange); }
        .stat-icon.green  { background:rgba(34,197,94,.15);  color:var(--green); }
        .stat-icon.blue   { background:rgba(59,130,246,.15); color:var(--blue); }
        .stat-icon.red    { background:rgba(239,68,68,.15);  color:var(--red); }
        .stat-icon.yellow { background:rgba(234,179,8,.15);  color:var(--yellow); }
        .stat-icon.purple { background:rgba(168,85,247,.15); color:var(--purple); }
        .stat-num { font-family:'Barlow Condensed',sans-serif; font-size:32px; font-weight:900; line-height:1; color:var(--text); }
        .stat-label { font-size:11px; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:1px; margin-bottom:4px; }

        /* BADGES */
        .badge { display:inline-flex; align-items:center; gap:5px; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:700; }
        .badge::before { content:''; width:5px; height:5px; border-radius:50%; background:currentColor; }
        .badge-attente   { background:rgba(234,179,8,.15);  color:var(--yellow); }
        .badge-confirmee { background:rgba(59,130,246,.15); color:var(--blue); }
        .badge-affectee  { background:rgba(168,85,247,.15); color:var(--purple); }
        .badge-en_cours  { background:rgba(240,78,26,.15);  color:var(--orange); }
        .badge-livree    { background:rgba(34,197,94,.15);  color:var(--green); }
        .badge-annulee   { background:rgba(239,68,68,.15);  color:var(--red); }
        .badge-refusee   { background:rgba(239,68,68,.15);  color:var(--red); }
        .badge-retournee { background:rgba(107,114,128,.15);color:#6b7280; }
        .badge-ramassee  { background:rgba(59,130,246,.15); color:var(--blue); }

        /* BUTTONS */
        .btn-primary { background:var(--orange); border-color:var(--orange); font-weight:700; font-family:'Barlow',sans-serif; }
        .btn-primary:hover { background:var(--orange2); border-color:var(--orange2); }
        .btn-secondary { background:var(--surface2); border-color:var(--border); color:var(--text); font-weight:600; font-family:'Barlow',sans-serif; }
        .btn-edit   { background:rgba(234,179,8,.15);  color:var(--yellow); border:1px solid rgba(234,179,8,.3); }
        .btn-delete { background:rgba(239,68,68,.15);  color:var(--red);    border:1px solid rgba(239,68,68,.3); }
        .btn-view   { background:rgba(34,197,94,.15);  color:var(--green);  border:1px solid rgba(34,197,94,.3); }
        .btn-icon   { width:32px; height:32px; padding:0; border-radius:8px; display:inline-flex; align-items:center; justify-content:center; font-weight:700; }

        /* FORMS */
        .form-control, .form-select { background:var(--surface2); border:1px solid var(--border); color:var(--text); font-family:'Barlow',sans-serif; }
        .form-control:focus, .form-select:focus { border-color:var(--orange); background:var(--surface); box-shadow:0 0 0 3px rgba(240,78,26,0.08); }
        .form-label { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:var(--muted); }

        /* TABLES */
        .table-card { background:var(--surface); border:1px solid var(--border); border-radius:16px; overflow:hidden; }
        .table-header { padding:20px 24px; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; }
        .table-title { font-family:'Barlow Condensed',sans-serif; font-size:20px; font-weight:900; }
        .table thead th { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:1.5px; color:var(--muted); background:var(--surface2); border-bottom:1px solid var(--border); padding:12px 24px; }
        .table tbody td { padding:14px 24px; font-size:14px; color:var(--text); border-bottom:1px solid var(--border); vertical-align:middle; }
        .table tbody tr:hover td { background:var(--surface2); }
        .table tbody tr:last-child td { border-bottom:none; }

        /* ALERTS */
        .alert-success { background:rgba(34,197,94,.08); border:1px solid rgba(34,197,94,.25); color:#059669; }
        .alert-danger  { background:rgba(239,68,68,.08); border:1px solid rgba(239,68,68,.25); color:#dc2626; }

        /* FILTER BAR */
        .filter-bar { display:flex; align-items:center; gap:12px; flex-wrap:wrap; }
        .search-wrap { position:relative; }
        .search-wrap i { position:absolute; left:14px; top:50%; transform:translateY(-50%); color:var(--muted); }
        .search-wrap input { padding-left:40px; background:var(--surface2); border:1px solid var(--border); border-radius:10px; color:var(--text); font-size:14px; font-family:'Barlow',sans-serif; height:40px; }

        /* EMPTY STATE */
        .empty-state { text-align:center; padding:60px 20px; }
        .empty-icon { font-size:48px; margin-bottom:16px; opacity:.3; }
        .empty-text { color:var(--muted); font-size:15px; margin-bottom:20px; }

        #toast-container { position:fixed; top:24px; right:24px; z-index:99999; }
        /* RESPONSIVE GLOBAL */
        @media (max-width: 991px) {
            .col-md-3 { flex: 0 0 50%; max-width: 50%; }
            .col-md-4, .col-md-8 { flex: 0 0 100%; max-width: 100%; }
        }
        @media (max-width: 576px) {
            .col-md-3 { flex: 0 0 100%; max-width: 100%; }
            .stat-card { padding: 14px 16px; }
            .stat-num { font-size: 24px; }
            .table thead th { padding: 10px 12px; font-size: 10px; }
            .table tbody td { padding: 10px 12px; font-size: 13px; }
            .page-content { padding: 12px; }
            .card-body { padding: 16px; }
            .filter-bar { gap: 8px; }
            .filter-bar .form-select, .filter-bar input { font-size: 13px; }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-logo">
        Swift<b>Drop</b>
        <div style="display:flex;align-items:center;gap:10px;margin-top:14px;padding-top:14px;border-top:1px solid var(--border);">
            <div class="avatar"><?php echo e(strtoupper(substr(Auth::user()->nom ?? Auth::user()->name ?? 'C', 0, 2))); ?></div>
            <div>
                <div style="font-family:'Barlow',sans-serif;font-weight:700;font-size:14px;color:var(--text);"><?php echo e(Auth::user()->nom ?? Auth::user()->name ?? 'Commerçant'); ?></div>
                <div style="font-family:'Barlow',sans-serif;font-size:12px;color:var(--muted);">Commerçant</div>
            </div>
        </div>
    </div>
    <div class="sidebar-nav-wrap">
        <nav style="padding:20px 12px;">
            <div class="nav-section-title">Navigation</div>
        <a href="/commercant/dashboard" class="nav-item <?php echo e(request()->is('commercant/dashboard') ? 'active' : ''); ?>">
            <i class="fas fa-chart-line"></i> Dashboard
        </a>
        <a href="<?php echo e(route('commercant.produits.index')); ?>" class="nav-item <?php echo e(request()->is('commercant/produits*') ? 'active' : ''); ?>">
            <i class="fas fa-box-open"></i> Mes Produits
        </a>
        <a href="/commercant/commandes" class="nav-item <?php echo e(request()->is('commercant/commandes') ? 'active' : ''); ?>">
            <i class="fas fa-box"></i> Mes commandes
        </a>
        <a href="/commercant/commandes/create" class="nav-item <?php echo e(request()->is('commercant/commandes/create') ? 'active' : ''); ?>">
            <i class="fas fa-plus-circle"></i> Nouvelle commande
        </a>
        <a href="<?php echo e(route('notifications')); ?>" class="nav-item <?php echo e(request()->is('notifications') ? 'active' : ''); ?>">
            <i class="fas fa-bell"></i> Notifications
            <?php $unread = Auth::check() ? Auth::user()->unreadNotifications->count() : 0; ?>
            <?php if($unread > 0): ?><span class="nav-badge"><?php echo e($unread); ?></span><?php endif; ?>
        </a>
        <a href="<?php echo e(route('commercant.ramassages.create')); ?>" class="nav-item <?php echo e(request()->is('commercant/ramassages/create') ? 'active' : ''); ?>">
            <i class="fas fa-truck-ramp-box"></i> Demander un ramassage
        </a>
        <a href="<?php echo e(route('commercant.ramassages.index')); ?>" class="nav-item <?php echo e(request()->is('commercant/ramassages') ? 'active' : ''); ?>">
            <i class="fas fa-list"></i> Liste des ramassages
        </a>
        <a href="<?php echo e(route('commercant.retours.create')); ?>" class="nav-item <?php echo e(request()->is('commercant/retours/create') ? 'active' : ''); ?>">
            <i class="fas fa-rotate-left"></i> Demande des retours
        </a>
        <a href="<?php echo e(route('commercant.retours.index')); ?>" class="nav-item <?php echo e(request()->is('commercant/retours') ? 'active' : ''); ?>">
            <i class="fas fa-list-check"></i> Liste des retours
        </a>
        <a href="<?php echo e(route('commercant.factures.index')); ?>" class="nav-item <?php echo e(request()->is('commercant/factures') ? 'active' : ''); ?>">
            <i class="fas fa-file-invoice"></i> Liste des factures
        </a>
        <a href="<?php echo e(route('commercant.factures.non_factures')); ?>" class="nav-item <?php echo e(request()->is('commercant/factures/non-factures') ? 'active' : ''); ?>">
            <i class="fas fa-box-open"></i> Colis non facturés
        </a>
        <a href="<?php echo e(route('commercant.blacklist.index')); ?>" class="nav-item <?php echo e(request()->is('commercant/blacklist') ? 'active' : ''); ?>">
            <i class="fas fa-ban"></i> Black List
        </a>
        <a href="<?php echo e(route('commercant.aide')); ?>" class="nav-item <?php echo e(request()->is('commercant/aide') ? 'active' : ''); ?>">
            <i class="fas fa-circle-question"></i> Centre d'aide
        </a>
        <a href="<?php echo e(route('profil.show')); ?>" class="nav-item <?php echo e(request()->is('profil') ? 'active' : ''); ?>">
            <i class="fas fa-user"></i> Mon Compte
        </a>
        </nav>
    </div>
    <div class="sidebar-footer">
        <form method="POST" action="/logout">
            <?php echo csrf_field(); ?>
            <button type="submit" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </button>
        </form>
    </div>
</aside>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<div class="main-content">
    <header class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="hamburger" onclick="openSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <div>
                <div class="topbar-title"><?php echo $__env->yieldContent('title'); ?></div>
                <div class="topbar-breadcrumb">SwiftDrop › <?php echo $__env->yieldContent('title'); ?></div>
            </div>
        </div>
        
    </header>

    <div class="page-content">
        <?php if(session('success')): ?>
            <div class="alert alert-success d-flex align-items-center gap-2 mb-4">
                <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert alert-danger d-flex align-items-center gap-2 mb-4">
                <i class="fas fa-exclamation-circle"></i> <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="alert alert-danger d-flex align-items-center gap-2 mb-4">
                <i class="fas fa-exclamation-circle"></i> <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>
        <?php echo $__env->yieldContent('content'); ?>
    </div>
</div>

<div id="toast-container"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function openSidebar() {
    document.querySelector('.sidebar').classList.add('open');
    document.getElementById('sidebarOverlay').classList.add('open');
}
function closeSidebar() {
    document.querySelector('.sidebar').classList.remove('open');
    document.getElementById('sidebarOverlay').classList.remove('open');
}
setTimeout(() => {
    document.querySelectorAll('.alert').forEach(a => {
        a.style.transition = 'opacity 0.5s';
        a.style.opacity = '0';
        setTimeout(() => a.remove(), 500);
    });
}, 4000);
</script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\Users\Administrator\Documents\swiftdrop\resources\views/layouts/commercant.blade.php ENDPATH**/ ?>