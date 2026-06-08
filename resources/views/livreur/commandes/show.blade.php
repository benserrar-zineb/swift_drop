<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwiftDrop — Détail Commande</title>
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
        .sidebar-footer { padding:16px 12px; border-top:1px solid var(--border); margin-top:auto; }
        .main { margin-left:260px; flex:1; }
        .topbar { height:64px; background:var(--surface); border-bottom:1px solid var(--border); display:flex; align-items:center; gap:16px; padding:0 32px; }
        .topbar-title { font-family:'Barlow Condensed',sans-serif; font-size:22px; font-weight:900; }
        .btn-back { background:var(--surface2); border:1px solid var(--border); color:var(--muted); padding:8px 16px; border-radius:8px; font-size:13px; font-weight:600; text-decoration:none; display:inline-flex; align-items:center; gap:8px; }
        .content { padding:32px; max-width:800px; }
        .info-card { background:var(--surface); border:1px solid var(--border); border-radius:16px; padding:28px; margin-bottom:20px; }
        .info-card-title { font-family:'Barlow Condensed',sans-serif; font-size:18px; font-weight:900; margin-bottom:20px; display:flex; align-items:center; gap:10px; }
        .info-card-title i { color:var(--orange); }
        .info-grid { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
        .info-item label { font-size:11px; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:1px; display:block; margin-bottom:6px; }
        .info-item .value { font-size:15px; font-weight:600; }
        .badge { display:inline-flex; padding:6px 16px; border-radius:20px; font-size:13px; font-weight:700; }
        .badge-cours   { background:rgba(168,85,247,.15); color:#a855f7; }
        .badge-livree  { background:rgba(34,197,94,.15);  color:var(--green); }
        .badge-refusee { background:rgba(239,68,68,.15);  color:var(--red); }
        .badge-attente { background:rgba(234,179,8,.15);  color:var(--yellow); }
        .tel-link { color:var(--orange); text-decoration:none; font-size:16px; font-weight:700; display:flex; align-items:center; gap:8px; }
        .tel-link:hover { text-decoration:underline; }
    
    </style>
</head>
<body>

<aside class="sidebar">
        <div class="sidebar-logo">
        Swift<b>Drop</b>
        <div style="display:flex;align-items:center;gap:10px;margin-top:14px;padding-top:14px;border-top:1px solid var(--border);">
            <div class="avatar" style="width:36px;height:36px;font-size:14px;flex-shrink:0;">{{ strtoupper(substr(auth()->user()->nom ?? auth()->user()->name, 0, 2)) }}</div>
            <div>
                <div style="font-family:'Barlow',sans-serif;font-weight:700;font-size:14px;color:var(--text);">{{ auth()->user()->nom ?? auth()->user()->name }}</div>
                <div style="font-family:'Barlow',sans-serif;font-size:12px;color:var(--muted);">Livreur</div>
            </div>
        </div>
    </div>
    <div class="sidebar-nav-wrap">
        <nav style="padding:20px 12px;">
        <a href="{{ route('livreur.dashboard') }}" class="nav-item {{ request()->is('livreur/dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-gauge-high"></i> Dashboard
        </a>
        <a href="{{ route('livreur.commandes') }}" class="nav-item {{ request()->is('livreur/commandes*') ? 'active' : '' }}">
            <i class="fa-solid fa-box"></i> Mes Commandes
        </a>
        <a href="{{ route('livreur.historique') }}" class="nav-item {{ request()->is('livreur/historique') ? 'active' : '' }}">
            <i class="fa-solid fa-clock-rotate-left"></i> Historique
        </a>
        <a href="{{ route('livreur.gains') }}" class="nav-item {{ request()->is('livreur/gains') ? 'active' : '' }}">
            <i class="fa-solid fa-coins"></i> Mes Gains
        </a>
        <a href="{{ route('profil.show') }}" class="nav-item {{ request()->is('profil') ? 'active' : '' }}">
            <i class="fa-solid fa-user"></i> Mon Profil
        </a>
            </nav>
    </div>
    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
            </button>
        </form>
    </div>
</aside>

<div class="main">
    <header class="topbar">
        <div class="topbar-title">Détail Commande</div>
        <div style="display:flex;align-items:center;gap:12px;">
        </div>
    </header>
    <div class="content">
        @if(session('success'))
            <div class="alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        <div class="info-card">
            <div class="info-card-title"><i class="fas fa-box"></i> Commande {{ $commande->numero_commande }}</div>
            <div class="info-grid">
                <div class="info-item">
                    <label>Statut</label>
                    @php
                        $bc = match($commande->statut) {
                            'en_cours'   => 'badge-cours',
                            'livree'     => 'badge-livree',
                            'refusee'    => 'badge-refusee',
                            default      => 'badge-attente',
                        };
                        $bl = match($commande->statut) {
                            'en_cours'   => 'En cours',
                            'livree'     => 'Livrée',
                            'refusee'    => 'Refusée',
                            'affectee'   => 'Affectée',
                            default      => ucfirst($commande->statut),
                        };
                    @endphp
                    <span class="badge {{ $bc }}">{{ $bl }}</span>
                </div>
                <div class="info-item">
                    <label>Montant</label>
                    <div class="value" style="color:var(--orange);font-size:22px;">{{ number_format($commande->montant,0) }} DH</div>
                </div>
                <div class="info-item">
                    <label>Date</label>
                    <div class="value">{{ $commande->created_at->format('d/m/Y à H:i') }}</div>
                </div>
                <div class="info-item">
                    <label>Frais livraison</label>
                    <div class="value">{{ number_format($commande->prix_livraison,0) }} DH</div>
                </div>
            </div>
        </div>

        <div class="info-card">
            <div class="info-card-title"><i class="fas fa-user"></i> Informations client</div>
            <div class="info-grid">
                <div class="info-item">
                    <label>Nom client</label>
                    <div class="value">{{ $commande->nom_client }}</div>
                </div>
                <div class="info-item">
                    <label>Téléphone</label>
                    <a href="tel:{{ $commande->telephone ?? $commande->telephone_client }}" class="tel-link">
                        <i class="fas fa-phone"></i>
                        {{ $commande->telephone ?? $commande->telephone_client }}
                    </a>
                </div>
                <div class="info-item">
                    <label>Ville</label>
                    <div class="value">{{ $commande->ville->nom ?? '—' }}</div>
                </div>
                <div class="info-item">
                    <label>Adresse complète</label>
                    <div class="value">{{ $commande->adresse ?? '—' }}</div>
                </div>
            </div>
            @if($commande->note)
            <div style="margin-top:16px;padding-top:16px;border-top:1px solid var(--border);">
                <label style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:1px;display:block;margin-bottom:8px;">Note</label>
                <p style="color:var(--text-muted,#888);font-size:14px;line-height:1.7;">{{ $commande->note }}</p>
            </div>
            @endif
        </div>

        <div class="info-card">
            <div class="info-card-title"><i class="fas fa-store"></i> Commerçant</div>
            <div class="info-grid">
                <div class="info-item">
                    <label>Nom</label>
                    <div class="value">{{ $commande->commercant->nom ?? '—' }}</div>
                </div>
                <div class="info-item">
                    <label>Téléphone</label>
                    @if($commande->commercant->telephone)
                        <a href="tel:{{ $commande->commercant->telephone }}" class="tel-link">
                            <i class="fas fa-phone"></i> {{ $commande->commercant->telephone }}
                        </a>
                    @else
                        <div class="value">—</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>