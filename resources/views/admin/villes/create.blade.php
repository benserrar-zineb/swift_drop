@extends('layouts.admin')

@section('title', 'Nouvelle Ville')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5>Nouvelle ville</h5>
                <a href="{{ route('admin.villes.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.villes.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nom de la ville</label>
                        <input type="text" name="nom" class="form-control"
                            value="{{ old('nom') }}" placeholder="Ex: Casablanca">
                        @error('nom')
                            <div style="color:#dc2626;font-size:12px;margin-top:4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Prix de livraison (DH)</label>
                        <input type="number" name="prix_livraison" class="form-control"
                            value="{{ old('prix_livraison') }}" placeholder="Ex: 35">
                        @error('prix_livraison')
                            <div style="color:#dc2626;font-size:12px;margin-top:4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-plus"></i> Créer la ville
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection