@extends('layouts.admin')

@section('title', 'Nouveau livreur')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.livreurs.index') }}" class="btn btn-sm" style="background:#f1f1f1;color:#333;">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
    <h5 class="mb-0" style="font-weight:700;">Nouveau livreur</h5>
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
        <form method="POST" action="{{ route('admin.livreurs.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-600">Nom *</label>
                    <input type="text" name="nom" class="form-control"
                        value="{{ old('nom') }}"
                        required placeholder="Nom du livreur">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-600">Email *</label>
                    <input type="email" name="email" class="form-control"
                        value="{{ old('email') }}"
                        required placeholder="email@exemple.com">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-600">Téléphone *</label>
                    <input type="text" name="telephone" class="form-control"
                        value="{{ old('telephone') }}"
                        required placeholder="06XXXXXXXX">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-600">Mot de passe *</label>
                    <input type="password" name="password" class="form-control"
                        required placeholder="Minimum 6 caractères">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-600">Confirmer le mot de passe *</label>
                    <input type="password" name="password_confirmation" class="form-control"
                        required placeholder="Répéter le mot de passe">
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Créer le livreur
                </button>
                <a href="{{ route('admin.livreurs.index') }}" class="btn" style="background:#f1f1f1;color:#333;">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>

@endsection