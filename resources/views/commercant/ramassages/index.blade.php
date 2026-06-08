@extends('layouts.commercant')
@section('title', 'Mes Ramassages')

@section('content')
<style>
    .table-card { background:var(--surface); border:1px solid #E2E2E6; border-radius:16px; overflow:hidden; }
    table { width:100%; border-collapse:collapse; }
    thead th { font-size:11px; font-weight:700; color:#888899; text-transform:uppercase; letter-spacing:1.5px; padding:12px 24px; text-align:left; background:#F0F0F2; }
    tbody tr { border-bottom:1px solid #E2E2E6; transition:background .15s; }
    tbody tr:hover { background:#F0F0F2; }
    tbody td { padding:14px 24px; font-size:14px; }
    .badge { display:inline-flex; align-items:center; gap:5px; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:700; }
    .badge::before { content:''; width:5px; height:5px; border-radius:50%; background:currentColor; }
    .badge-attente  { background:rgba(234,179,8,.15);  color:#d97706; }
    .badge-confirme { background:rgba(59,130,246,.15); color:#2563eb; }
    .badge-ramasse  { background:rgba(34,197,94,.15);  color:#059669; }
    .badge-annule   { background:rgba(239,68,68,.15);  color:#dc2626; }
</style>

<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Adresse</th>
                <th>Ville</th>
                <th>Date souhaitée</th>
                <th>Livreur</th>
                <th>Statut</th>
                <th>Remarque</th>
            </tr>
        </thead>
        <tbody>
        @forelse($ramassages as $ram)
            <tr>
                <td style="color:var(--primary);font-weight:700;">{{ $loop->iteration }}</td>
                <td style="font-weight:600;">{{ $ram->adresse }}</td>
                <td>{{ $ram->ville->nom ?? '—' }}</td>
                <td style="color:#888899;">{{ \Carbon\Carbon::parse($ram->date_souhaitee)->format('d/m/Y') }}</td>
                <td>
                    @if($ram->livreur)
                        {{ $ram->livreur->nom }}
                    @else
                        <span style="color:#888899">Non affecté</span>
                    @endif
                </td>
                <td>
                    @php
                        $badgeClass = match($ram->statut) {
                            'en_attente' => 'badge-attente',
                            'confirme'   => 'badge-confirme',
                            'ramasse'    => 'badge-ramasse',
                            'annule'     => 'badge-annule',
                            default      => 'badge-attente',
                        };
                        $badgeLabel = match($ram->statut) {
                            'en_attente' => 'En attente',
                            'confirme'   => 'Confirmé',
                            'ramasse'    => 'Ramassé',
                            'annule'     => 'Annulé',
                            default      => $ram->statut,
                        };
                    @endphp
                    <span class="badge {{ $badgeClass }}">{{ $badgeLabel }}</span>
                </td>
                <td style="color:#888899;font-size:13px;">{{ $ram->remarque ?? '—' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7" style="text-align:center;padding:32px;color:#888899;">
                    Aucun ramassage.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

@endsection