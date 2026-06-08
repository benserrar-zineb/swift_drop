@extends('layouts.commercant')
@section('title', 'Modifier Commande')

@section('content')
<div style="max-width:700px;">

    <div class="card">
        <div class="card-header">
            <h5><i class="fas fa-edit" style="color:var(--primary);"></i> Modifier — {{ $commande->numero_commande }}</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="/commercant/commandes/{{ $commande->id }}">
                @csrf @method('PUT')
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Téléphone du client</label>
                        <input type="text" name="telephone_client" class="form-control"
                               value="{{ $commande->telephone_client }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Ville</label>
                        <select name="ville_id" class="form-select" required>
                            @foreach($villes as $ville)
                                <option value="{{ $ville->id }}"
                                    {{ $commande->ville_id == $ville->id ? 'selected' : '' }}>
                                    {{ $ville->nom }} — {{ $ville->prix_livraison }} DH
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Adresse du client</label>
                        <input type="text" name="adresse_client" class="form-control"
                               value="{{ $commande->adresse_client }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Montant (DH)</label>
                        <input type="number" name="montant" class="form-control"
                               value="{{ $commande->montant }}" step="1" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Remarque</label>
                        <textarea name="remarque" class="form-control"
                                  rows="3">{{ $commande->remarque }}</textarea>
                    </div>
                    <div class="col-12 d-flex gap-2 mt-4">
                        <a href="/commercant/commandes" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Enregistrer
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection