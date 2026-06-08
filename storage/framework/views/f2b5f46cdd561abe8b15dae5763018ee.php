<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Compte — SwiftDrop</title>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;600;700;900&family=Barlow+Condensed:wght@700;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --bg:#F5F5F7; --surface:#FFFFFF; --surface2:#F0F0F2; --border:#E2E2E6; --orange:#f04e1a; --text:#1A1A2E; --muted:#888899; --blue:#3b82f6; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Barlow',sans-serif; background:var(--bg); color:var(--text); display:flex; min-height:100vh; }
        .sidebar { width:260px; height:100vh; background:var(--surface); border-right:1px solid var(--border); position:fixed; top:0; left:0; display:flex; flex-direction:column; overflow:hidden; }
        .sidebar-logo { padding:24px; border-bottom:1px solid var(--border); font-family:'Barlow Condensed',sans-serif; font-size:28px; font-weight:900; flex-shrink:0; }
        .sidebar-logo b { color:var(--orange); }
        .sidebar-nav-wrap { flex:1; overflow-y:auto; min-height:0; }
        .sidebar-nav-wrap::-webkit-scrollbar { width:4px; }
        .sidebar-nav-wrap::-webkit-scrollbar-thumb { background:#d0d0d8; border-radius:99px; }
        .sidebar-footer { padding:16px 12px; border-top:1px solid var(--border); flex-shrink:0; }
        .logout-btn { width:100%; background:var(--surface2); border:1px solid var(--border); color:var(--muted); padding:10px 14px; border-radius:10px; font-size:13px; font-weight:600; cursor:pointer; display:flex; align-items:center; gap:8px; transition:all .2s; }
        .logout-btn:hover { background:rgba(239,68,68,0.08); border-color:rgba(239,68,68,0.3); color:#ef4444; }
        .avatar { width:36px; height:36px; background:var(--orange); border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:900; font-size:14px; color:#fff; flex-shrink:0; }
        .nav-item { display:flex; align-items:center; gap:12px; padding:10px 14px; margin:2px 12px; border-radius:10px; color:#1A1A2E !important; text-decoration:none !important; font-weight:900 !important; font-size:15px; transition:all .2s; position:relative; }
        .nav-item i { width:18px; text-align:center; font-size:15px; color:#1A1A2E !important; }
        .nav-item:hover { background:var(--surface2); color:var(--orange) !important; }
        .nav-item:hover i { color:var(--orange) !important; }
        .nav-item.active { background:rgba(240,78,26,0.08); color:var(--orange) !important; }
        .nav-item.active i { color:var(--orange) !important; }
        .nav-item.active::before { content:''; position:absolute; left:-12px; top:20%; bottom:20%; width:3px; background:var(--orange); border-radius:0 3px 3px 0; }
        .main { margin-left:260px; flex:1; }
        .topbar { height:64px; background:var(--surface); border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; padding:0 32px; }
        .topbar-title { font-family:'Barlow Condensed',sans-serif; font-size:22px; font-weight:900; }
        .content { padding:32px; }
        .profil-grid { display:grid; grid-template-columns:280px 1fr; gap:24px; align-items:start; }
        .profil-card { background:#fff; border:1px solid #e5e7eb; border-radius:16px; padding:28px; text-align:center; box-shadow:0 2px 8px rgba(0,0,0,.06); }
        .avatar-big { width:90px; height:90px; background:linear-gradient(135deg,#cc0000,#ff4444); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:38px; font-weight:900; color:#fff; margin:0 auto 14px; }
        .profil-name { font-size:20px; font-weight:800; color:#1a1a2e; margin-bottom:4px; }
        .profil-role { display:inline-block; background:rgba(204,0,0,.1); color:#cc0000; font-size:12px; font-weight:700; padding:4px 14px; border-radius:20px; margin-bottom:20px; }
        .info-row { display:flex; align-items:center; gap:10px; padding:9px 0; border-bottom:1px solid #f0f0f0; text-align:left; font-size:13px; }
        .info-row:last-child { border-bottom:none; }
        .info-row i { color:#cc0000; width:16px; flex-shrink:0; }
        .info-row span { color:#666; word-break:break-all; }
        .form-card { background:#fff; border:1px solid #e5e7eb; border-radius:16px; padding:28px; margin-bottom:20px; box-shadow:0 2px 8px rgba(0,0,0,.06); }
        .form-card-title { font-size:18px; font-weight:800; color:#1a1a2e; margin-bottom:20px; display:flex; align-items:center; gap:10px; border-bottom:1px solid #f0f0f0; padding-bottom:14px; }
        .form-card-title i { color:#cc0000; }
        .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
        .form-group { display:flex; flex-direction:column; gap:6px; }
        .form-group.full { grid-column:1/-1; }
        .form-group label { font-size:11px; font-weight:700; color:#888; text-transform:uppercase; letter-spacing:1px; }
        .form-group input { background:#f9f9f9; border:1px solid #e5e7eb; color:#1a1a2e; padding:11px 14px; border-radius:10px; font-size:14px; font-family:'Barlow',sans-serif; transition:border-color .2s; }
        .form-group input:focus { outline:none; border-color:#cc0000; background:#fff; }
        .btn-save { background:#cc0000; color:#fff; border:none; padding:11px 26px; border-radius:10px; font-size:14px; font-weight:700; cursor:pointer; margin-top:16px; display:inline-flex; align-items:center; gap:8px; font-family:'Barlow',sans-serif; }
        .btn-save:hover { opacity:.85; }
        .alert-success { background:rgba(34,197,94,.1); border:1px solid rgba(34,197,94,.3); color:#15803d; padding:12px 16px; border-radius:10px; margin-bottom:20px; display:flex; align-items:center; gap:10px; }
        .alert-error { background:rgba(239,68,68,.1); border:1px solid rgba(239,68,68,.3); color:#dc2626; padding:12px 16px; border-radius:10px; margin-bottom:16px; font-size:13px; }
        .section-divider { font-size:11px; font-weight:700; color:#888; text-transform:uppercase; letter-spacing:2px; margin:8px 0 16px; display:flex; align-items:center; gap:10px; grid-column:1/-1; }
        .section-divider::after { content:''; flex:1; height:1px; background:#e5e7eb; }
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
        <div class="topbar-title">Mon Compte</div>
        <div style="font-size:12px;color:var(--muted);">SwiftDrop › Mon Compte</div>
    </header>
    <div class="content">
        <?php if(session('success')): ?><div class="alert-success"><i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?></div><?php endif; ?>
        <?php if(session('success_password')): ?><div class="alert-success"><i class="fas fa-check-circle"></i> <?php echo e(session('success_password')); ?></div><?php endif; ?>
        <div class="profil-grid">
            <div class="profil-card">
                <div class="avatar-big"><?php echo e(strtoupper(substr($user->nom ?? $user->name, 0, 1))); ?></div>
                <div class="profil-name"><?php echo e($user->nom ?? $user->name); ?></div>
                <span class="profil-role">🚴 Livreur</span>
                <div class="info-row"><i class="fas fa-envelope"></i><span><?php echo e($user->email); ?></span></div>
                <div class="info-row"><i class="fas fa-phone"></i><span><?php echo e($user->telephone ?? '—'); ?></span></div>
                <div class="info-row"><i class="fas fa-city"></i><span><?php echo e($user->ville ?? '—'); ?></span></div>
                <div class="info-row"><i class="fas fa-map-marker-alt"></i><span><?php echo e($user->adresse ?? '—'); ?></span></div>
                <div class="info-row"><i class="fas fa-university"></i><span><?php echo e($user->nom_banque ?? '—'); ?></span></div>
                <div class="info-row"><i class="fas fa-hashtag"></i><span><?php echo e($user->numero_compte ?? '—'); ?></span></div>
            </div>
            <div>
                <div class="form-card">
                    <div class="form-card-title"><i class="fas fa-edit"></i> Informations personnelles</div>
                    <form method="POST" action="<?php echo e(route('profil.update')); ?>">
                        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                        <div class="form-grid">
                            <div class="form-group"><label>Nom complet</label><input type="text" name="nom" value="<?php echo e(old('nom', $user->nom ?? $user->name)); ?>" required></div>
                            <div class="form-group"><label>Adresse électronique</label><input type="email" name="email" value="<?php echo e(old('email', $user->email)); ?>" required></div>
                            <div class="form-group"><label>Numéro de téléphone</label><input type="text" name="telephone" value="<?php echo e(old('telephone', $user->telephone)); ?>"></div>
                            <div class="form-group"><label>Ville</label><input type="text" name="ville" value="<?php echo e(old('ville', $user->ville)); ?>"></div>
                            <div class="form-group full"><label>Adresse</label><input type="text" name="adresse" value="<?php echo e(old('adresse', $user->adresse)); ?>"></div>
                            <div class="section-divider">Informations bancaires</div>
                            <div class="form-group"><label>Nom de banque</label><input type="text" name="nom_banque" value="<?php echo e(old('nom_banque', $user->nom_banque)); ?>"></div>
                            <div class="form-group"><label>Numéro de compte</label><input type="text" name="numero_compte" value="<?php echo e(old('numero_compte', $user->numero_compte)); ?>"></div>
                        </div>
                        <button type="submit" class="btn-save"><i class="fas fa-save"></i> Enregistrer</button>
                    </form>
                </div>
                <div class="form-card">
                    <div class="form-card-title"><i class="fas fa-lock"></i> Changer le mot de passe</div>
                    <?php if($errors->has('current_password')): ?><div class="alert-error"><i class="fas fa-times-circle"></i> <?php echo e($errors->first('current_password')); ?></div><?php endif; ?>
                    <form method="POST" action="<?php echo e(route('profil.password')); ?>">
                        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                        <div class="form-grid">
                            <div class="form-group full"><label>Mot de passe actuel</label><input type="password" name="current_password" required></div>
                            <div class="form-group"><label>Nouveau mot de passe</label><input type="password" name="password" required></div>
                            <div class="form-group"><label>Confirmer</label><input type="password" name="password_confirmation" required></div>
                        </div>
                        <button type="submit" class="btn-save"><i class="fas fa-key"></i> Changer le mot de passe</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\Users\Administrator\Documents\swiftdrop\resources\views/livreur/profil.blade.php ENDPATH**/ ?>