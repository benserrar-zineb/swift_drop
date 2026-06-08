@extends('layouts.admin')

@section('title', 'Modifier Ville')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5>Modifier : {{ $ville->nom }}</h5>
                <a href="{{ route('admin.villes.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.villes.update', $ville->id) }}">
                    @csrf @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nom de la ville</label>
                        <input type="text" name="nom" class="form-control"
                            value="{{ old('nom', $ville->nom) }}">
                        @error('nom')
                            <div style="color:#dc2626;font-size:12px;margin-top:4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Prix de livraison (DH)</label>
                        <input type="number" name="prix_livraison" class="form-control"
                            value="{{ old('prix_livraison', $ville->prix_livraison) }}">
                        @error('prix_livraison')
                            <div style="color:#dc2626;font-size:12px;margin-top:4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save"></i> Enregistrer les modifications
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection