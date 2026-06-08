@extends('layouts.commercant')
@section('title', 'Documentation API')

@section('content')

<div style="margin-bottom:32px;">
    <h2 style="font-family:'Syne',sans-serif;font-size:22px;font-weight:700;margin-bottom:8px;">
        <i class="fas fa-code" style="color:var(--primary);margin-right:10px;"></i>Documentation API
    </h2>
    <p style="color:var(--text-muted);font-size:14px;">Intégrez SwiftDrop directement dans votre site e-commerce</p>
</div>

@if(session('success'))
    <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
@endif

<div class="card" style="margin-bottom:24px;">
    <div class="card-header">
        <h5><i class="fas fa-key" style="color:var(--warning);margin-right:8px;"></i> Votre API Key</h5>
    </div>
    <div class="card-body">
        <p style="color:var(--text-muted);font-size:14px;margin-bottom:16px;">
            Utilisez cette clé pour authentifier vos requêtes API. Ne la partagez jamais !
        </p>
        @if(auth()->user()->api_key)
            <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                <code id="apiKey" style="background:var(--dark3);border:1px solid var(--border);padding:12px 20px;border-radius:10px;font-size:14px;color:var(--primary);flex:1;word-break:break-all;">
                    {{ auth()->user()->api_key }}
                </code>
                <button onclick="copyApiKey()" class="btn btn-secondary">
                    <i class="fas fa-copy"></i> Copier
                </button>
            </div>
        @else
            <p style="color:var(--text-muted);font-size:14px;margin-bottom:16px;">
                Vous n'avez pas encore de API Key. Générez-en une maintenant !
            </p>
        @endif
        <form method="POST" action="{{ route('commercant.generate.api.key') }}" style="margin-top:16px;">
            @csrf
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-rotate"></i>
                {{ auth()->user()->api_key ? 'Régénérer' : 'Générer' }} API Key
            </button>
        </form>
    </div>
</div>

<div class="card">
    <div style="display:flex;gap:4px;padding:16px 24px;border-bottom:1px solid var(--border);overflow-x:auto;">
        <button onclick="showTab('generation')" id="tab-generation" class="tab-btn active-tab">
            Génération API Key
        </button>
        <button onclick="showTab('nouveau')" id="tab-nouveau" class="tab-btn">
            Nouveau Colis
        </button>
        <button onclick="showTab('info')" id="tab-info" class="tab-btn">
            Information Colis
        </button>
        <button onclick="showTab('villes')" id="tab-villes" class="tab-btn">
            Liste des villes
        </button>
    </div>

    <div class="card-body">

        <div id="content-generation">
            <h3 style="font-size:18px;font-weight:700;margin-bottom:12px;">Génération API Key</h3>
            <p style="color:var(--text-muted);font-size:14px;line-height:1.7;margin-bottom:16px;">
                Pour utiliser nos APIs, générez votre clé API depuis la section ci-dessus. Incluez-la dans chaque requête via le header :
            </p>
            <pre style="background:var(--dark3);border:1px solid var(--border);border-radius:10px;padding:20px;font-size:13px;color:#6ee7b7;overflow-x:auto;">X-API-KEY: votre_api_key</pre>
        </div>

        <div id="content-nouveau" style="display:none;">
            <h3 style="font-size:18px;font-weight:700;margin-bottom:12px;">Créer un nouveau colis</h3>
            <div style="display:inline-flex;align-items:center;gap:8px;background:rgba(16,185,129,0.1);color:#6ee7b7;padding:6px 14px;border-radius:20px;font-size:13px;font-weight:600;margin-bottom:16px;">
                <span>POST</span> /api/commandes
            </div>
            <p style="color:var(--text-muted);font-size:14px;margin-bottom:16px;">Paramètres requis :</p>
            <div style="background:var(--dark3);border:1px solid var(--border);border-radius:10px;overflow:hidden;margin-bottom:16px;">
                <table style="width:100%;border-collapse:collapse;">
                    <thead>
                        <tr style="background:var(--dark4);">
                            <th style="padding:12px 16px;text-align:left;font-size:12px;color:var(--text-muted);">Paramètre</th>
                            <th style="padding:12px 16px;text-align:left;font-size:12px;color:var(--text-muted);">Type</th>
                            <th style="padding:12px 16px;text-align:left;font-size:12px;color:var(--text-muted);">Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="border-top:1px solid var(--border);">
                            <td style="padding:12px 16px;color:var(--primary);font-weight:600;">nom_client</td>
                            <td style="padding:12px 16px;color:var(--text-muted);">string</td>
                            <td style="padding:12px 16px;color:var(--text-muted);">Nom du destinataire</td>
                        </tr>
                        <tr style="border-top:1px solid var(--border);">
                            <td style="padding:12px 16px;color:var(--primary);font-weight:600;">telephone</td>
                            <td style="padding:12px 16px;color:var(--text-muted);">string</td>
                            <td style="padding:12px 16px;color:var(--text-muted);">Téléphone du client</td>
                        </tr>
                        <tr style="border-top:1px solid var(--border);">
                            <td style="padding:12px 16px;color:var(--primary);font-weight:600;">adresse</td>
                            <td style="padding:12px 16px;color:var(--text-muted);">string</td>
                            <td style="padding:12px 16px;color:var(--text-muted);">Adresse de livraison</td>
                        </tr>
                        <tr style="border-top:1px solid var(--border);">
                            <td style="padding:12px 16px;color:var(--primary);font-weight:600;">ville_id</td>
                            <td style="padding:12px 16px;color:var(--text-muted);">integer</td>
                            <td style="padding:12px 16px;color:var(--text-muted);">ID de la ville</td>
                        </tr>
                        <tr style="border-top:1px solid var(--border);">
                            <td style="padding:12px 16px;color:var(--primary);font-weight:600;">montant</td>
                            <td style="padding:12px 16px;color:var(--text-muted);">numeric</td>
                            <td style="padding:12px 16px;color:var(--text-muted);">Montant à encaisser (DH)</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p style="color:var(--text-muted);font-size:13px;margin-bottom:8px;">Exemple de requête :</p>
            <pre style="background:var(--dark3);border:1px solid var(--border);border-radius:10px;padding:20px;font-size:13px;color:#93c5fd;overflow-x:auto;">curl -X POST https://swiftdrop.ma/api/commandes \
  -H "X-API-KEY: votre_api_key" \
  -H "Content-Type: application/json" \
  -d '{
    "nom_client": "Ahmed Benali",
    "telephone": "0612345678",
    "adresse": "123 Rue Hassan II",
    "ville_id": 1,
    "montant": 250
  }'</pre>
        </div>

        <div id="content-info" style="display:none;">
            <h3 style="font-size:18px;font-weight:700;margin-bottom:12px;">Information d'un colis</h3>
            <div style="display:inline-flex;align-items:center;gap:8px;background:rgba(59,130,246,0.1);color:#93c5fd;padding:6px 14px;border-radius:20px;font-size:13px;font-weight:600;margin-bottom:16px;">
                <span>GET</span> /api/commandes/{numero_commande}
            </div>
            <p style="color:var(--text-muted);font-size:14px;margin-bottom:16px;">Récupérez le statut et les informations d'une commande.</p>
            <pre style="background:var(--dark3);border:1px solid var(--border);border-radius:10px;padding:20px;font-size:13px;color:#93c5fd;overflow-x:auto;">curl -X GET https://swiftdrop.ma/api/commandes/CMD123456 \
  -H "X-API-KEY: votre_api_key"</pre>
            <p style="color:var(--text-muted);font-size:13px;margin:16px 0 8px;">Réponse :</p>
            <pre style="background:var(--dark3);border:1px solid var(--border);border-radius:10px;padding:20px;font-size:13px;color:#6ee7b7;overflow-x:auto;">{
  "success": true,
  "numero_commande": "CMD123456",
  "nom_client": "Ahmed Benali",
  "statut": "en_cours",
  "montant": 250,
  "ville": "Casablanca"
}</pre>
        </div>

        <div id="content-villes" style="display:none;">
            <h3 style="font-size:18px;font-weight:700;margin-bottom:12px;">Liste des villes</h3>
            <div style="display:inline-flex;align-items:center;gap:8px;background:rgba(59,130,246,0.1);color:#93c5fd;padding:6px 14px;border-radius:20px;font-size:13px;font-weight:600;margin-bottom:16px;">
                <span>GET</span> /api/villes
            </div>
            <p style="color:var(--text-muted);font-size:14px;margin-bottom:16px;">Récupérez la liste de toutes les villes disponibles avec leurs tarifs.</p>
            <pre style="background:var(--dark3);border:1px solid var(--border);border-radius:10px;padding:20px;font-size:13px;color:#93c5fd;overflow-x:auto;">curl -X GET https://swiftdrop.ma/api/villes \
  -H "X-API-KEY: votre_api_key"</pre>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<style>
.tab-btn {
    background: none;
    border: none;
    color: var(--text-muted);
    padding: 8px 16px;
    border-radius: 8px;
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    font-weight: 500;
    white-space: nowrap;
    transition: all .2s;
}
.tab-btn:hover { background: var(--dark3); color: var(--text); }
.active-tab { background: var(--primary-light); color: var(--primary); font-weight: 600; }
</style>
<script>
function showTab(name) {
    ['generation','nouveau','info','villes'].forEach(t => {
        document.getElementById('content-' + t).style.display = 'none';
        document.getElementById('tab-' + t).classList.remove('active-tab');
    });
    document.getElementById('content-' + name).style.display = 'block';
    document.getElementById('tab-' + name).classList.add('active-tab');
}

function copyApiKey() {
    const key = document.getElementById('apiKey').textContent.trim();
    navigator.clipboard.writeText(key);
    alert('API Key copiée !');
}
</script>
@endpush