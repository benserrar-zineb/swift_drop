@extends('layouts.admin')

@section('title', 'Tableau de Bord')

@section('content')

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon orange"><i class="fas fa-box"></i></div>
            <div class="stat-num">{{ $stats['total_commandes'] }}</div>
            <div class="stat-label">Total Commandes</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-circle-check"></i></div>
            <div class="stat-num">{{ $stats['livrees'] }}</div>
            <div class="stat-label">Livrées</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-motorcycle"></i></div>
            <div class="stat-num">{{ $stats['total_livreurs'] }}</div>
            <div class="stat-label">Livreurs</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon yellow"><i class="fas fa-store"></i></div>
            <div class="stat-num">{{ $stats['total_commercants'] }}</div>
            <div class="stat-label">Commerçants</div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">

    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">
                <h5>État des commandes</h5>
            </div>
            <div class="card-body">
                @php
                    $total = $stats['total_commandes'] ?: 1;
                    $statusList = [
                        ['label' => 'En attente',  'count' => $stats['en_attente'], 'color' => '#f59e0b'],
                        ['label' => 'En cours',    'count' => $stats['en_cours'],   'color' => '#FF4D00'],
                        ['label' => 'Livrées',     'count' => $stats['livrees'],    'color' => '#10b981'],
                        ['label' => 'Annulées',    'count' => $stats['annulees'],   'color' => '#ef4444'],
                        ['label' => 'Retournées',  'count' => $stats['retournees'], 'color' => '#6b7280'],
                    ];
                @endphp

                @foreach($statusList as $s)
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <div class="d-flex align-items-center gap-2" style="font-size:14px; color:#1A1A2E;">
                        <span style="width:8px;height:8px;border-radius:50%;background:{{ $s['color'] }};display:inline-block;"></span>
                        {{ $s['label'] }}
                    </div>
                    <span style="font-weight:600; font-size:14px;">{{ $s['count'] }}</span>
                </div>
                <div style="height:6px;background:#F0F0F2;border-radius:99px;margin-bottom:14px;overflow:hidden;">
                    <div style="height:100%;border-radius:99px;background:{{ $s['color'] }};width:{{ round($s['count']/$total*100) }}%;transition:width 1s;"></div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5>Livreurs</h5>
                <a href="{{ route('admin.livreurs.index') }}" style="font-size:13px;color:#FF4D00;text-decoration:none;">Voir tous →</a>
            </div>
            <div class="card-body p-0">
                @forelse($livreurs->take(5) as $livreur)
                @php
                    $nbCmd = \App\Models\Commande::where('livreur_id', $livreur->id)
                                ->whereIn('statut', ['affectee','en_cours'])->count();
                @endphp
                <div class="d-flex align-items-center gap-3 px-4 py-3" style="border-bottom:1px solid #E2E2E6;">
                    <div style="width:38px;height:38px;background:#F0F0F2;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;color:#FF4D00;flex-shrink:0;">
                        {{ strtoupper(substr($livreur->nom, 0, 2)) }}
                    </div>
                    <div class="flex-grow-1">
                        <div style="font-weight:600;font-size:14px;color:#1A1A2E;">{{ $livreur->nom }}</div>
                        <div style="font-size:12px;color:#888899;">{{ $livreur->telephone ?? '—' }}</div>
                    </div>
                    <span class="badge {{ $nbCmd > 0 ? 'badge-en_cours' : 'badge-livree' }}">
                        {{ $nbCmd > 0 ? $nbCmd.' en cours' : 'Disponible' }}
                    </span>
                </div>
                @empty
                <div class="empty-state">
                    <div class="empty-icon">🏍️</div>
                    <div class="empty-text">Aucun livreur enregistré.</div>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5>Dernières Commandes</h5>
        <a href="{{ route('admin.commandes.index') }}" style="font-size:13px;color:#FF4D00;text-decoration:none;">Voir toutes →</a>
    </div>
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
                        <th>Statut</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($dernieres_commandes as $cmd)
                    <tr>
                        <td style="font-weight:700;color:#FF4D00;">{{ $cmd->numero_commande }}</td>
                        <td>
                            <div style="font-weight:600;">{{ $cmd->nom_client }}</div>
                            <div style="font-size:12px;color:#888899;">{{ $cmd->telephone_client }}</div>
                        </td>
                        <td>{{ $cmd->commercant->nom ?? '—' }}</td>
                        <td>{{ $cmd->ville->nom ?? '—' }}</td>
                        <td style="font-weight:700;color:#FF4D00;">{{ number_format($cmd->montant, 0) }} DH</td>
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
                            <a href="{{ route('admin.commandes.show', $cmd->id) }}" class="btn btn-view btn-icon btn-sm">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5" style="color:#888899;">
                            Aucune commande pour le moment.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection