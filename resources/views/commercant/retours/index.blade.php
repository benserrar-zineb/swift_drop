@extends('layouts.commercant')
@section('title', 'Liste des Retours')

@section('content')
<style>
    .table-card { background:var(--surface); border:1px solid #E2E2E6; border-radius:16px; overflow:hidden; }
    table { width:100%; border-collapse:collapse; }
    thead th { font-size:11px; font-weight:700; color:#888899; text-transform:uppercase; letter-spacing:1.5px; padding:12px 24px; text-align:left; background:#F0F0F2; }
    tbody tr { border-bottom:1px solid #E2E2E6; transition:background .15s; }
    tbody tr:last-child { border-bottom:none; }
    tbody tr:hover { background:#F0F0F2; }
    tbody td { padding:14px 24px; font-size:14px; }
    .code { font-weight:700; color:var(--primary); font-size:15px; }
    .badge { display:inline-flex; align-items:center; gap:5px; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:700; }
    .badge::before { content:''; width:5px; height:5px; border-radius:50%; background:currentColor; }
    .badge-attente  { background:rgba(234,179,8,.15);  color:#d97706; }
    .badge-confirme { background:rgba(59,130,246,.15); color:#2563eb; }
    .badge-en_cours { background:rgba(168,85,247,.15); color:#7c3aed; }
    .badge-au_depot { background:rgba(240,78,26,.15);  color:#FF4D00; }
    .badge-retourne { background:rgba(34,197,94,.15);  color:#059669; }
    .badge-annule   { background:rgba(239,68,68,.15);  color:#dc2626; }
    .type-badge { display:inline-flex; align-items:center; gap:6px; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:700; }
    .type-domicile { background:rgba(59,130,246,.15); color:#2563eb; }
    .type-entrepot { background:rgba(168,85,247,.15); color:#a855f7; }
    .empty-state { text-align:center; padding:60px 20px; }
    .empty-icon { font-size:48px; margin-bottom:16px; opacity:.3; }
    .empty-text { color:#888899; font-size:15px; margin-bottom:20px; }
    .btn-orange { background:var(--primary); color:#fff; border:none; padding:10px 20px; border-radius:10px; font-weight:700; font-size:14px; cursor:pointer; text-decoration:none; display:inline-flex; align-items:center; gap:8px; }
</style>

<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>Code retour</th>
                <th>Commande</th>
                <th>Ville</th>
                <th>Livreur</th>
                <th>Statut</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
        @forelse($retours as $retour)
            @php
                $badgeClass = match($retour->statut) {
                    'en_attente' => 'badge-attente',
                    'confirme'   => 'badge-confirme',
                    'en_cours'   => 'badge-en_cours',
                    'au_depot'   => 'badge-au_depot',
                    'retourne'   => 'badge-retourne',
                    'annule'     => 'badge-annule',
                    default      => 'badge-attente',
                };
                $badgeLabel = match($retour->statut) {
                    'en_attente' => 'En attente',
                    'confirme'   => 'Confirmé',
                    'en_cours'   => 'En cours',
                    'au_depot'   => 'Au dépôt',
                    'retourne'   => 'Retourné',
                    'annule'     => 'Annulé',
                    default      => $retour->statut,
                };
            @endphp
            <tr>
                <td><span class="code">{{ $retour->code_retour }}</span></td>
                <td style="color:var(--primary);font-weight:600;">
                    {{ $retour->commande->numero_commande ?? '—' }}
                </td>
                <td>{{ $retour->ville->nom ?? '—' }}</td>
                <td style="font-weight:600;">{{ $retour->livreur->nom ?? '—' }}</td>
                <td><span class="badge {{ $badgeClass }}">{{ $badgeLabel }}</span></td>
                <td style="color:#888899;font-size:13px;">{{ $retour->created_at->format('d/m/Y') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6">
                    <div class="empty-state">
                        <div class="empty-icon">📦</div>
                        <div class="empty-text">Aucune demande de retour.</div>
                        <a href="{{ route('commercant.retours.create') }}" class="btn-orange">
                            <i class="fa-solid fa-plus"></i> Demander un retour
                        </a>
                    </div>
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

@endsection