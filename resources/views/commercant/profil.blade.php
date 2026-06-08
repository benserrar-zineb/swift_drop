@extends('layouts.commercant')
@section('title', 'Mon Compte')

@section('content')
<style>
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
    .form-group input { background:#f9f9f9; border:1px solid #e5e7eb; color:#1a1a2e; padding:11px 14px; border-radius:10px; font-size:14px; transition:border-color .2s; }
    .form-group input:focus { outline:none; border-color:#cc0000; background:#fff; }
    .btn-save { background:#cc0000; color:#fff; border:none; padding:11px 26px; border-radius:10px; font-size:14px; font-weight:700; cursor:pointer; margin-top:16px; display:inline-flex; align-items:center; gap:8px; }
    .btn-save:hover { opacity:.85; }
    .alert-success { background:rgba(34,197,94,.1); border:1px solid rgba(34,197,94,.3); color:#15803d; padding:12px 16px; border-radius:10px; margin-bottom:20px; display:flex; align-items:center; gap:10px; }
    .alert-error { background:rgba(239,68,68,.1); border:1px solid rgba(239,68,68,.3); color:#dc2626; padding:12px 16px; border-radius:10px; margin-bottom:16px; font-size:13px; }
    .section-divider { font-size:11px; font-weight:700; color:#888; text-transform:uppercase; letter-spacing:2px; margin:8px 0 16px; display:flex; align-items:center; gap:10px; }
    .section-divider::after { content:''; flex:1; height:1px; background:#e5e7eb; }
</style>

@if(session('success'))<div class="alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>@endif
@if(session('success_password'))<div class="alert-success"><i class="fas fa-check-circle"></i> {{ session('success_password') }}</div>@endif

<div class="profil-grid">
    <div class="profil-card">
        <div class="avatar-big">{{ strtoupper(substr($user->nom ?? $user->name, 0, 1)) }}</div>
        <div class="profil-name">{{ $user->nom ?? $user->name }}</div>
        <span class="profil-role">🏪 Commerçant</span>
        <div class="info-row"><i class="fas fa-envelope"></i><span>{{ $user->email }}</span></div>
        <div class="info-row"><i class="fas fa-phone"></i><span>{{ $user->telephone ?? '—' }}</span></div>
        <div class="info-row"><i class="fas fa-city"></i><span>{{ $user->ville ?? '—' }}</span></div>
        <div class="info-row"><i class="fas fa-map-marker-alt"></i><span>{{ $user->adresse ?? '—' }}</span></div>
        <div class="info-row"><i class="fas fa-university"></i><span>{{ $user->nom_banque ?? '—' }}</span></div>
        <div class="info-row"><i class="fas fa-hashtag"></i><span>{{ $user->numero_compte ?? '—' }}</span></div>
    </div>
    <div>
        <div class="form-card">
            <div class="form-card-title"><i class="fas fa-edit"></i> Informations personnelles</div>
            <form method="POST" action="{{ route('profil.update') }}">
                @csrf @method('PUT')
                <div class="form-grid">
                    <div class="form-group"><label>Nom complet</label><input type="text" name="nom" value="{{ old('nom', $user->nom ?? $user->name) }}" required></div>
                    <div class="form-group"><label>Adresse électronique</label><input type="email" name="email" value="{{ old('email', $user->email) }}" required></div>
                    <div class="form-group"><label>Numéro de téléphone</label><input type="text" name="telephone" value="{{ old('telephone', $user->telephone) }}"></div>
                    <div class="form-group"><label>Ville</label><input type="text" name="ville" value="{{ old('ville', $user->ville) }}"></div>
                    <div class="form-group full"><label>Adresse</label><input type="text" name="adresse" value="{{ old('adresse', $user->adresse) }}"></div>
                    <div class="section-divider full">Informations bancaires</div>
                    <div class="form-group"><label>Nom de banque</label><input type="text" name="nom_banque" value="{{ old('nom_banque', $user->nom_banque) }}"></div>
                    <div class="form-group"><label>Numéro de compte</label><input type="text" name="numero_compte" value="{{ old('numero_compte', $user->numero_compte) }}"></div>
                </div>
                <button type="submit" class="btn-save"><i class="fas fa-save"></i> Enregistrer</button>
            </form>
        </div>
        <div class="form-card">
            <div class="form-card-title"><i class="fas fa-lock"></i> Changer le mot de passe</div>
            @if($errors->has('current_password'))<div class="alert-error"><i class="fas fa-times-circle"></i> {{ $errors->first('current_password') }}</div>@endif
            <form method="POST" action="{{ route('profil.password') }}">
                @csrf @method('PUT')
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
@endsection