@extends('layouts.admin')

@section('title', 'Commandes')

@section('content')

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Client</th>
                        <th>Commerçant</th>
                        <th>Ville</th>
                        <th>Montant</th>
                        <th>Livreur</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($commandes as $cmd)
                    <tr>
                        <td style="font-weight:700;color:#FF4D00;">{{ $cmd->numero_commande }}</td>
                        <td>
                            <div style="font-weight:600;">{{ $cmd->nom_client }}</div>
                            <div style="font-size:12px;color:#888899;">{{ $cmd->telephone_client }}</div>
                        </td>
                        <td style="color:#888899;">{{ $cmd->commercant->nom ?? '—' }}</td>
                        <td>{{ $cmd->ville->nom ?? '—' }}</td>
                        <td style="font-weight:700;color:#FF4D00;">{{ number_format($cmd->montant, 0) }} DH</td>
                        <td>
                            @if($cmd->livreur)
                                {{ $cmd->livreur->nom }}
                            @else
                                <span style="color:#888899;">Non affecté</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $badgeClass = match($cmd->statut) {
                                    'en_attente' => 'badge-attente',
                                    'confirmee'  => 'badge-confirmee',
                                    'affectee'   => 'badge-affectee',
                                    'ramassee'   => 'badge-ramassee',
                                    'en_cours'   => 'badge-en_cours',
                                    'livree'     => 'badge-livree',
                                    'annulee'    => 'badge-annulee',
                                    'retournee'  => 'badge-retournee',
                                    default      => 'badge-attente',
                                };
                                $badgeLabel = match($cmd->statut) {
                                    'en_attente' => 'En attente',
                                    'confirmee'  => 'Confirmée',
                                    'affectee'   => 'Affectée',
                                    'ramassee'   => 'Ramassée',
                                    'en_cours'   => 'En cours',
                                    'livree'     => 'Livrée',
                                    'annulee'    => 'Annulée',
                                    'retournee'  => 'Retournée',
                                    default      => $cmd->statut,
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ $badgeLabel }}</span>
                        </td>
                        <td style="color:#888899;font-size:13px;">{{ $cmd->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.commandes.show', $cmd->id) }}" class="btn btn-view btn-icon btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if(!in_array($cmd->statut, ['livree', 'facturee']))
                                <button type="button" class="btn btn-delete btn-icon btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modal-supprimer-{{ $cmd->id }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5" style="color:#888899;">
                            Aucune commande.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@foreach($commandes as $cmd)
@if(!in_array($cmd->statut, ['livree', 'facturee']))
<div class="modal fade" id="modal-supprimer-{{ $cmd->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-4">
            <div class="modal-icon mb-3">🗑️</div>
            <h5 class="fw-bold mb-2">Confirmer la suppression</h5>
            <p class="text-muted mb-4">
                Supprimer définitivement la commande
                <strong style="color:#dc2626;">{{ $cmd->numero_commande }}</strong> ?
                <br>Cette action est irréversible.
            </p>
            <div class="d-flex gap-2 justify-content-center">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Non, garder</button>
                <form method="POST" action="{{ route('admin.commandes.supprimer', $cmd->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Oui, supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif
@endforeach

@endsection