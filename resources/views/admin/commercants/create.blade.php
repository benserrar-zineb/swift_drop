@extends('layouts.admin')

@section('title', isset($commercant) ? 'Modifier commerçant' : 'Nouveau commerçant')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.commercants.index') }}" class="btn btn-sm" style="background:#f1f1f1;color:#333;">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
    <h5 class="mb-0" style="font-weight:700;">
        {{ isset($commercant) ? 'Modifier : ' . ($commercant->nom ?? $commercant->name) : 'Nouveau commerçant' }}
    </h5>
</div>

@if(session('success'))
<div class="alert alert-success mb-4">{{ session('success') }}</div>
@endif

@if($errors->any())
<div class="alert alert-danger mb-4">
    <ul class="mb-0">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ isset($commercant) ? route('admin.commercants.update', $commercant->id) : route('admin.commercants.store') }}">
            @csrf
            @if(isset($commercant))
                @method('PUT')
            @endif
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-600">Nom *</label>
                    <input type="text" name="name" class="form-control"
                        value="{{ old('name', isset($commercant) ? ($commercant->nom ?? $commercant->name) : '') }}"
                        required placeholder="Nom du commerçant">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-600">Email *</label>
                    <input type="email" name="email" class="form-control"
                        value="{{ old('email', isset($commercant) ? $commercant->email : '') }}"
                        required placeholder="email@exemple.com">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-600">Téléphone</label>
                    <input type="text" name="telephone" class="form-control"
                        value="{{ old('telephone', isset($commercant) ? $commercant->telephone : '') }}"
                        placeholder="06XXXXXXXX">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-600">
                        {{ isset($commercant) ? 'Nouveau mot de passe' : 'Mot de passe *' }}
                        @if(isset($commercant))
                            <small class="text-muted">(laisser vide pour ne pas changer)</small>
                        @endif
                    </label>
                    <div style="position:relative;">
                        <input type="password" id="password" name="password" class="form-control"
                            placeholder="Minimum 6 caractères"
                            style="padding-right:40px;"
                            {{ isset($commercant) ? '' : 'required' }}>
                        <span onclick="togglePassword('password', this)"
                              style="position:absolute;right:12px;top:50%;transform:translateY(-50%);cursor:pointer;color:#888899;">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-600">Confirmer le mot de passe</label>
                    <div style="position:relative;">
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control"
                            placeholder="Répéter le mot de passe"
                            style="padding-right:40px;"
                            {{ isset($commercant) ? '' : 'required' }}>
                        <span onclick="togglePassword('password_confirmation', this)"
                              style="position:absolute;right:12px;top:50%;transform:translateY(-50%);cursor:pointer;color:#888899;">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    {{ isset($commercant) ? 'Enregistrer les modifications' : 'Créer le commerçant' }}
                </button>
                <a href="{{ route('admin.commercants.index') }}" class="btn" style="background:#f1f1f1;color:#333;">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function togglePassword(fieldId, icon) {
    const input = document.getElementById(fieldId);
    const i = icon.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        i.classList.remove('fa-eye');
        i.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        i.classList.remove('fa-eye-slash');
        i.classList.add('fa-eye');
    }
}
</script>

@endsection