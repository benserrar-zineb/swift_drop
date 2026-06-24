
<?php $__env->startSection('title', 'Mes Commandes'); ?>

<?php $__env->startSection('content'); ?>

<br>
<div class="card mb-3">
    <div class="card-body py-3">
        <div style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;">
            <div style="position:relative;display:flex;align-items:center;">
                <i class="fas fa-search" style="position:absolute;left:12px;color:var(--muted);font-size:13px;"></i>
                <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Rechercher par N°, client, téléphone..." autocomplete="off" style="padding-left:36px;width:240px;height:36px;">
            </div>
            <select class="form-select form-select-sm" id="filterStatut" style="width:160px;">
                <option value="">Tous les statuts</option>
                <option value="en_attente">En attente</option>
                <option value="confirmee">Confirmée</option>
                <option value="affectee">Affectée</option>
                <option value="ramassee">Ramassée</option>
                <option value="en_cours">En cours</option>
                <option value="livree">Livrée</option>
                <option value="annulee">Annulée</option>
                <option value="refusee">Refusée</option>
                <option value="facturee">Facturée</option>
                <option value="non_facturee">Non facturée</option>
            </select>
            <select class="form-select form-select-sm" id="filterDate" style="width:160px;">
                <option value="">Toutes les dates</option>
                <option value="today">Aujourd'hui</option>
                <option value="week">Cette semaine</option>
                <option value="month">Ce mois</option>
            </select>
            <button class="btn btn-primary btn-sm" onclick="filterTable()">
                <i class="fas fa-filter"></i> Filtrer
            </button>
            <button class="btn btn-secondary btn-sm" onclick="resetFilters()">
                <i class="fas fa-undo"></i> Réinitialiser
            </button>
            <a href="/commercant/commandes/create" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Nouvelle
            </a>
        </div>
    </div>
</div>

<div class="mb-3">
    <span style="font-size:13px;color:#888899;">
        <span id="visibleCount"><?php echo e(count($commandes)); ?></span> commande(s) affichée(s)
    </span>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0" id="commandesTable">
            <thead>
                <tr>
                    <th>N° Commande</th>
                    <th>Client</th>
                    <th>Téléphone</th>
                    <th>Ville</th>
                    <th>Total</th>
                    <th>Statut</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <?php $__empty_1 = true; $__currentLoopData = $commandes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $commande): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $labels = [
                        'en_attente' => 'En attente', 'confirmee' => 'Confirmée',
                        'affectee' => 'Affectée', 'ramassee' => 'Ramassée',
                        'en_cours' => 'En cours', 'livree' => 'Livrée',
                        'annulee' => 'Annulée', 'refusee' => 'Refusée',
                        'retournee' => 'Retournée', 'facturee' => 'Facturée',
                        'non_facturee' => 'Non facturée',
                    ];
                    $bc = 'badge-' . ($commande->statut === 'en_attente' ? 'attente' : $commande->statut);
                ?>
                <tr class="commande-row"
                    data-search="<?php echo e(strtolower($commande->numero_commande . ' ' . $commande->nom_client . ' ' . $commande->telephone_client)); ?>"
                    data-statut="<?php echo e($commande->statut); ?>"
                    data-date="<?php echo e($commande->created_at->format('Y-m-d')); ?>">
                    <td>
                        <span style="font-family:'Syne',sans-serif;font-weight:600;font-size:13px;color:var(--primary);">
                            <?php echo e($commande->numero_commande); ?>

                        </span>
                    </td>
                    <td style="font-weight:500;"><?php echo e($commande->nom_client); ?></td>
                    <td style="color:#888899;font-size:13px;"><?php echo e($commande->telephone_client); ?></td>
                    <td style="font-size:13px;"><?php echo e($commande->ville->nom ?? '-'); ?></td>
                    <td><span style="font-weight:700;color:var(--primary);"><?php echo e($commande->total); ?> DH</span></td>
                    <td><span class="badge <?php echo e($bc); ?>"><?php echo e($labels[$commande->statut] ?? $commande->statut); ?></span></td>
                    <td style="font-size:13px;color:#888899;"><?php echo e($commande->created_at->format('d/m/Y')); ?></td>
                    <td>
                        <div class="d-flex gap-1">
                            <button type="button"
                                class="btn btn-icon btn-sm"
                                style="background:rgba(59,130,246,.15);color:#2563eb;border:1px solid rgba(59,130,246,.2);"
                                title="Informations"
                                onclick="openInfo(<?php echo e($commande->id); ?>)">
                                <i class="fas fa-info-circle"></i>
                            </button>

                            <?php if(!in_array($commande->statut, ['livree', 'annulee', 'retournee', 'refusee'])): ?>
                                <a href="/commercant/commandes/<?php echo e($commande->id); ?>/edit"
                                   class="btn btn-icon btn-edit btn-sm" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button"
                                    class="btn btn-icon btn-sm"
                                    style="background:rgba(245,158,11,.15);color:#d97706;border:1px solid rgba(245,158,11,.2);"
                                    title="Annuler"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modal-annuler-<?php echo e($commande->id); ?>">
                                    <i class="fas fa-times"></i>
                                </button>
                            <?php endif; ?>

                            <button type="button"
                                class="btn btn-icon btn-sm"
                                style="background:rgba(239,68,68,.15);color:#dc2626;border:1px solid rgba(239,68,68,.2);"
                                title="Supprimer"
                                data-bs-toggle="modal"
                                data-bs-target="#modal-supprimer-<?php echo e($commande->id); ?>">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <?php endif; ?>
            </tbody>
        </table>

        <?php if($commandes->isEmpty()): ?>
        <div class="empty-state">
            <div class="empty-icon">📦</div>
            <div class="empty-text">Aucune commande pour l'instant</div>
            <a href="/commercant/commandes/create" class="btn btn-primary">
                <i class="fas fa-plus"></i> Créer votre première commande
            </a>
        </div>
        <?php endif; ?>

        <div id="noResults" style="display:none;" class="empty-state">
            <div class="empty-icon">🔍</div>
            <div class="empty-text">Aucun résultat pour votre recherche</div>
        </div>
    </div>
</div>

<?php $__currentLoopData = $commandes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $commande): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<?php if(!in_array($commande->statut, ['livree', 'annulee', 'retournee', 'refusee'])): ?>
<div class="modal fade" id="modal-annuler-<?php echo e($commande->id); ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-4">
            <div class="fs-1 mb-3">⚠️</div>
            <h5 class="fw-bold mb-2">Confirmer l'annulation</h5>
            <p class="text-muted mb-4">
                Êtes-vous sûr de vouloir annuler la commande
                <strong style="color:var(--primary);"><?php echo e($commande->numero_commande); ?></strong> ?
                <br>Cette action est irréversible.
            </p>
            <div class="d-flex gap-2 justify-content-center">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Non, garder</button>
                <form method="POST" action="/commercant/commandes/<?php echo e($commande->id); ?>/annuler">
                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                    <button type="submit" class="btn" style="background:rgba(245,158,11,.15);color:#d97706;border:1px solid rgba(245,158,11,.2);">
                        <i class="fas fa-times"></i> Oui, annuler
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="modal fade" id="modal-supprimer-<?php echo e($commande->id); ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-4">
            <div class="fs-1 mb-3">🗑️</div>
            <h5 class="fw-bold mb-2">Confirmer la suppression</h5>
            <p class="text-muted mb-4">
                Êtes-vous sûr de vouloir supprimer définitivement la commande
                <strong style="color:#dc2626;"><?php echo e($commande->numero_commande); ?></strong> ?
                <br>Cette action est irréversible.
            </p>
            <div class="d-flex gap-2 justify-content-center">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Non, garder</button>
                <form method="POST" action="<?php echo e(route('commercant.commandes.supprimer', $commande->id)); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Oui, supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<div id="modal-info" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);z-index:9999;align-items:center;justify-content:center;" onclick="if(event.target===this)closeInfo()">
    <div style="background:#fff;border-radius:16px;padding:36px;max-width:800px;width:95%;max-height:90vh;overflow-y:auto;position:relative;">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h3 style="font-size:22px;font-weight:800;color:#1a1a2e;margin:0;">Information du colis.</h3>
            <button onclick="closeInfo()" style="background:none;border:none;font-size:24px;cursor:pointer;color:#888;">×</button>
        </div>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div style="border:1px solid #e5e7eb;border-radius:10px;padding:20px;">
                    <div class="mb-2" style="font-size:14px;"><span style="color:#cc0000;font-weight:700;">Commerçant : </span><span id="info-commercant"></span></div>
                    <div style="font-size:14px;"><span style="color:#cc0000;font-weight:700;">Téléphone : </span><span id="info-tel-commercant"></span></div>
                </div>
            </div>
            <div class="col-md-6">
                <div style="border:1px solid #e5e7eb;border-radius:10px;padding:20px;">
                    <div class="mb-2" style="font-size:14px;"><span style="color:#cc0000;font-weight:700;">Code d'envoi : </span><span id="info-numero" style="font-weight:700;"></span></div>
                    <div class="mb-2" style="font-size:14px;"><span style="color:#cc0000;font-weight:700;">Destinataire : </span><span id="info-client"></span></div>
                    <div class="mb-2" style="font-size:14px;"><span style="color:#cc0000;font-weight:700;">Téléphone : </span><span id="info-tel"></span></div>
                    <div class="mb-2" style="font-size:14px;"><span style="color:#cc0000;font-weight:700;">Ville : </span><span id="info-ville"></span></div>
                    <div class="mb-2" style="font-size:14px;"><span style="color:#cc0000;font-weight:700;">Adresse : </span><span id="info-adresse"></span></div>
                    <div class="mb-2" style="font-size:14px;"><span style="color:#cc0000;font-weight:700;">Remarque : </span><span id="info-remarque"></span></div>
                    <div style="font-size:14px;"><span style="color:#cc0000;font-weight:700;">Montant : </span><span id="info-montant" style="font-weight:700;"></span></div>
                </div>
            </div>
        </div>
        <table class="table">
            <thead>
                <tr style="background:#f9f9f9;">
                    <th style="color:#cc0000;">Photo</th>
                    <th style="color:#cc0000;">Nom du produit</th>
                    <th style="color:#cc0000;">Prix</th>
                </tr>
            </thead>
            <tbody id="info-produits-list"></tbody>
        </table>
    </div>
</div>

<script>
const commandesData = {
    <?php $__currentLoopData = $commandes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $commande): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php echo e($commande->id); ?>: {
        numero: "<?php echo e(addslashes($commande->numero_commande)); ?>",
        client: "<?php echo e(addslashes($commande->nom_client)); ?>",
        tel: "<?php echo e($commande->telephone_client); ?>",
        ville: "<?php echo e(addslashes($commande->ville->nom ?? '-')); ?>",
        adresse: "<?php echo e(addslashes($commande->adresse_client)); ?>",
        remarque: "<?php echo e(addslashes($commande->remarque ?? '-')); ?>",
        montant: "<?php echo e($commande->total); ?> DH",
        commercant: "<?php echo e(addslashes(auth()->user()->nom ?? auth()->user()->name)); ?>",
        tel_commercant: "<?php echo e(auth()->user()->telephone ?? '-'); ?>",
        produits: [
            <?php $__currentLoopData = $commande->produits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            {
                nom: "<?php echo e(addslashes($produit->nom)); ?>",
                prix: "<?php echo e($produit->prix); ?> DH",
                image: "<?php echo e($produit->image ? asset('storage/' . $produit->image) : ''); ?>"
            },
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        ]
    },
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
};
</script>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
const searchInput = document.getElementById('searchInput');
const filterStatut = document.getElementById('filterStatut');
const filterDate   = document.getElementById('filterDate');

function filterTable() {
    const search     = searchInput.value.toLowerCase();
    const statut     = filterStatut.value;
    const dateFilter = filterDate.value;
    const rows       = document.querySelectorAll('.commande-row');
    let visible      = 0;
    const today      = new Date();

    rows.forEach(row => {
        const rowSearch = row.dataset.search;
        const rowStatut = row.dataset.statut;
        const rowDate   = new Date(row.dataset.date);
        let show        = true;

        if (search && !rowSearch.includes(search)) show = false;
        if (statut && rowStatut !== statut) show = false;
        if (dateFilter === 'today') {
            if (rowDate.toDateString() !== today.toDateString()) show = false;
        } else if (dateFilter === 'week') {
            const w = new Date(today); w.setDate(today.getDate() - 7);
            if (rowDate < w) show = false;
        } else if (dateFilter === 'month') {
            if (rowDate.getMonth() !== today.getMonth() || rowDate.getFullYear() !== today.getFullYear()) show = false;
        }

        row.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    document.getElementById('visibleCount').textContent = visible;
    document.getElementById('noResults').style.display = visible === 0 && rows.length > 0 ? 'block' : 'none';
}

function resetFilters() {
    searchInput.value  = '';
    filterStatut.value = '';
    filterDate.value   = '';
    filterTable();
}

function openInfo(id) {
    const cmd = commandesData[id];
    if (!cmd) return;
    document.getElementById('info-numero').textContent         = cmd.numero;
    document.getElementById('info-client').textContent         = cmd.client;
    document.getElementById('info-tel').textContent            = cmd.tel;
    document.getElementById('info-ville').textContent          = cmd.ville;
    document.getElementById('info-adresse').textContent        = cmd.adresse;
    document.getElementById('info-remarque').textContent       = cmd.remarque;
    document.getElementById('info-montant').textContent        = cmd.montant;
    document.getElementById('info-commercant').textContent     = cmd.commercant;
    document.getElementById('info-tel-commercant').textContent = cmd.tel_commercant;

    const tbody = document.getElementById('info-produits-list');
    tbody.innerHTML = '';
    if (cmd.produits.length === 0) {
        tbody.innerHTML = '<tr><td colspan="3" class="text-center text-muted p-4">Aucun produit</td></tr>';
    } else {
        cmd.produits.forEach(p => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${p.image ? `<img src="${p.image}" style="width:80px;height:80px;object-fit:contain;border-radius:8px;border:1px solid #e5e7eb;">` : '<div style="width:80px;height:80px;border-radius:8px;background:#f0f0f0;display:flex;align-items:center;justify-content:center;font-size:28px;">📦</div>'}</td>
                <td style="font-weight:500;">${p.nom}</td>
                <td style="color:var(--primary);font-weight:600;">${p.prix}</td>
            `;
            tbody.appendChild(tr);
        });
    }
    document.getElementById('modal-info').style.display = 'flex';
}

function closeInfo() {
    document.getElementById('modal-info').style.display = 'none';
}
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.commercant', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Pictures\swiftdrop\resources\views/commercant/commandes/index.blade.php ENDPATH**/ ?>