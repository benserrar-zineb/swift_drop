@extends('layouts.commercant')
@section('title', 'Suivi Commande')

@section('content')
@php
    $labels = [
        'en_attente' => 'En attente',
        'confirmee'  => 'Confirmée',
        'affectee'   => 'Affectée',
        'ramassee'   => 'Ramassée',
        'en_cours'   => 'En cours de livraison',
        'livree'     => 'Livrée',
        'annulee'    => 'Annulée',
        'refusee'    => 'Refusée',
        'retournee'  => 'Retournée',
    ];
    $badgeClass = 'badge-' . ($commande->statut === 'en_attente' ? 'attente' : $commande->statut);
@endphp

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
    <div>
        <h2 style="font-family:'Syne',sans-serif; font-size:20px; font-weight:700;">
            Suivi — {{ $commande->numero_commande }}
        </h2>
    </div>
    <a href="/commercant/commandes" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>
                    <i class="fas fa-info-circle" style="color:var(--primary);"></i>
                    Détails de la commande
                </h5>
                <span class="badge {{ $badgeClass }}">
                    {{ $labels[$commande->statut] ?? $commande->statut }}
                </span>
            </div>
            <div class="card-body">
                <table style="width:100%; border-collapse:collapse;">
                    <tr>
                        <td style="color:var(--text-muted); padding:10px 0; font-size:13px; width:40%;">Client</td>
                        <td style="font-weight:600; font-size:14px;">{{ $commande->nom_client }}</td>
                    </tr>
                    <tr>
                        <td style="color:var(--text-muted); padding:10px 0; font-size:13px; border-top:1px solid var(--border);">Téléphone</td>
                        <td style="font-weight:600; font-size:14px; border-top:1px solid var(--border);">{{ $commande->telephone_client }}</td>
                    </tr>
                    <tr>
                        <td style="color:var(--text-muted); padding:10px 0; font-size:13px; border-top:1px solid var(--border);">Adresse</td>
                        <td style="font-weight:600; font-size:14px; border-top:1px solid var(--border);">{{ $commande->adresse_client }}</td>
                    </tr>
                    <tr>
                        <td style="color:var(--text-muted); padding:10px 0; font-size:13px; border-top:1px solid var(--border);">Ville</td>
                        <td style="font-weight:600; font-size:14px; border-top:1px solid var(--border);">{{ $commande->ville->nom ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="color:var(--text-muted); padding:10px 0; font-size:13px; border-top:1px solid var(--border);">Montant</td>
                        <td style="font-weight:600; font-size:14px; border-top:1px solid var(--border);">{{ $commande->montant }} DH</td>
                    </tr>
                    <tr>
                        <td style="color:var(--text-muted); padding:10px 0; font-size:13px; border-top:1px solid var(--border);">Prix livraison</td>
                        <td style="font-weight:600; font-size:14px; border-top:1px solid var(--border);">{{ $commande->prix_livraison }} DH</td>
                    </tr>
                    <tr>
                        <td style="color:var(--text-muted); padding:10px 0; font-size:13px; border-top:1px solid var(--border);">Total</td>
                        <td style="font-weight:700; font-size:16px; color:var(--primary); border-top:1px solid var(--border);">{{ $commande->total }} DH</td>
                    </tr>
                    <tr>
                        <td style="color:var(--text-muted); padding:10px 0; font-size:13px; border-top:1px solid var(--border);">Livreur</td>
                        <td style="font-weight:600; font-size:14px; border-top:1px solid var(--border);">
                            {{ $commande->livreur->name ?? 'Non affecté' }}
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>
                    <i class="fas fa-history" style="color:var(--primary);"></i>
                    Historique
                </h5>
            </div>
            <div class="card-body">
                @forelse($commande->historique as $h)
                    <div class="timeline-item">
                        <div class="timeline-dot">
                            <i class="fas fa-circle" style="font-size:8px; color:var(--primary);"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-header">
                                <div class="timeline-title">
                                    <strong>{{ $labels[$h->ancien_statut] ?? $h->ancien_statut }}</strong>
                                    <i class="fas fa-arrow-right" style="color:var(--text-muted); margin:0 6px; font-size:11px;"></i>
                                    <strong style="color:var(--primary);">{{ $labels[$h->nouveau_statut] ?? $h->nouveau_statut }}</strong>
                                </div>
                                <div class="timeline-date">{{ $h->created_at->format('d/m/Y H:i') }}</div>
                            </div>
                            <div class="timeline-by">Par {{ $h->user->name ?? '-' }}</div>
                            @if($h->commentaire)
                                <div class="timeline-comment">{{ $h->commentaire }}</div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-history"></i>
                        </div>
                        <div class="empty-text">Aucun historique pour l'instant.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection