
<?php $__env->startSection('title', 'Nouvelle Commande'); ?>

<?php $__env->startSection('content'); ?>

<div class="row g-4">
   
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-plus-circle" style="color:var(--primary);margin-right:8px;"></i> Informations de la commande</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="/commercant/commandes" id="createForm" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label">Nom du client *</label>
                            <input type="text" name="nom_client" class="form-control"
                                   value="<?php echo e(old('nom_client')); ?>"
                                   placeholder="Nom complet"
                                   oninput="updatePreview()"
                                   required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Téléphone *</label>
                            <input type="text" name="telephone_client" id="telephoneField" class="form-control"
                                   value="<?php echo e(old('telephone_client')); ?>"
                                   placeholder="06XXXXXXXX"
                                   oninput="validatePhone(this); updatePreview(); checkBlacklist(this.value)"
                                   required>
                            <div id="phone-error" style="color:#fca5a5;font-size:12px;margin-top:4px;display:none;">
                                Format invalide (ex: 06XXXXXXXX)
                            </div>
                            <div id="blacklist-warning" style="display:none;background:rgba(239,68,68,.12);border:1px solid #ef4444;color:#dc2626;padding:10px 14px;border-radius:8px;margin-top:8px;font-size:13px;font-weight:700;">
                                <i class="fas fa-ban"></i> ⚠️ Ce client est dans votre liste noire !
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Adresse du client *</label>
                            <input type="text" name="adresse_client" class="form-control"
                                   value="<?php echo e(old('adresse_client')); ?>"
                                   placeholder="Rue, quartier, ville..."
                                   oninput="updatePreview()"
                                   required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Ville *</label>
                            <select name="ville_id" class="form-select" required onchange="updateVille(this)">
                                <option value="">-- Choisir une ville --</option>
                                <?php $__currentLoopData = $villes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ville): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($ville->id); ?>"
                                        data-prix="<?php echo e($ville->prix_livraison); ?>"
                                        <?php echo e(old('ville_id') == $ville->id ? 'selected' : ''); ?>>
                                        <?php echo e($ville->nom); ?> — <?php echo e($ville->prix_livraison); ?> DH
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Montant à encaisser (DH) *</label>
                            <input type="number" name="montant" id="montantField" class="form-control"
                                   value="<?php echo e(old('montant')); ?>"
                                   placeholder="0.00"
                                   step="1" min="0"
                                   oninput="updateTotal()"
                                   required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Remarque</label>
                            <textarea name="remarque" class="form-control" rows="2"
                                      placeholder="Instructions spéciales pour le livreur..."><?php echo e(old('remarque')); ?></textarea>
                        </div>

                        <!-- PRODUITS -->
                        <div class="col-12">
                            <label class="form-label">
                                <i class="fas fa-box" style="color:var(--primary);margin-right:6px;"></i>
                                Produits
                            </label>
                            <div id="produits-list" style="display:flex;flex-direction:column;gap:12px;margin-bottom:12px;">
                                <div class="produit-row" style="background:var(--dark3);padding:14px;border-radius:10px;border:1px solid var(--border);">
                                    <div style="display:grid;grid-template-columns:1fr 1fr 80px 36px;gap:10px;align-items:center;">
                                        <select name="produits[0][produit_id]" class="form-control" onchange="onProduitChange(this, 0)" required>
                                            <option value="">— Choisir un produit —</option>
                                            <?php $__currentLoopData = $produits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($p->id); ?>"
                                                    data-nom="<?php echo e($p->nom); ?>"
                                                    data-prix="<?php echo e($p->prix); ?>"
                                                    data-stock="<?php echo e($p->stock); ?>">
                                                    <?php echo e($p->nom); ?> — <?php echo e(number_format($p->prix, 0)); ?> DH
                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                        <select name="produits[0][variante_id]" class="form-control taille-select" id="taille-0" style="display:none;">
                                            <option value="">— Taille —</option>
                                        </select>
                                        <input type="number" name="produits[0][quantite]" class="form-control" placeholder="Qté" value="1" min="1" oninput="updateTotal()" onchange="updateTotal()">
                                        <button type="button" onclick="this.closest('.produit-row').remove(); updateTotal();" style="background:rgba(239,68,68,.15);border:1px solid rgba(239,68,68,.2);color:#fca5a5;width:36px;height:36px;border-radius:8px;cursor:pointer;font-size:16px;display:flex;align-items:center;justify-content:center;">✕</button>
                                    </div>
                                    <div class="stock-info" id="stock-info-0" style="font-size:12px;color:#888899;margin-top:6px;display:none;"></div>
                                </div>
                            </div>

                            <button type="button" onclick="ajouterProduit()" style="background:rgba(255,77,0,.1);border:1px dashed var(--primary);color:var(--primary);padding:10px 20px;border-radius:10px;cursor:pointer;width:100%;font-size:13px;font-weight:600;margin-bottom:8px;">
                                <i class="fas fa-plus"></i> Ajouter un autre produit
                            </button>

                            <?php if($produits->count() === 0): ?>
                            <div style="font-size:13px;color:#d97706;background:rgba(234,179,8,.1);padding:10px 14px;border-radius:8px;border:1px solid rgba(234,179,8,.2);">
                                <i class="fas fa-exclamation-triangle"></i>
                                Aucun produit disponible. <a href="<?php echo e(route('commercant.produits.create')); ?>" style="color:#FF4D00;">Ajoutez des produits d'abord</a>.
                            </div>
                            <?php endif; ?>
                        </div>

                        <div class="col-12 d-flex gap-2 mt-2">
                            <a href="/commercant/commandes" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Retour
                            </a>
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="fas fa-save"></i> Créer la commande
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    
    <div class="col-md-4">
        <div class="card" style="position:sticky;top:90px;">
            <div class="card-header">
                <h5>👁 Aperçu en temps réel</h5>
            </div>
            <div class="card-body">
                <div style="text-align:center;margin-bottom:20px;">
                    <span class="badge badge-attente" style="font-size:13px;padding:6px 16px;">• En attente</span>
                </div>
                <div style="display:flex;flex-direction:column;gap:12px;">
                    <div style="display:flex;justify-content:space-between;padding-bottom:12px;border-bottom:1px solid var(--border);">
                        <span style="font-size:12px;color:var(--text-muted);">Client</span>
                        <span style="font-size:13px;font-weight:500;" id="prev-client">—</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding-bottom:12px;border-bottom:1px solid var(--border);">
                        <span style="font-size:12px;color:var(--text-muted);">Adresse</span>
                        <span style="font-size:13px;max-width:160px;text-align:right;" id="prev-adresse">—</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding-bottom:12px;border-bottom:1px solid var(--border);">
                        <span style="font-size:12px;color:var(--text-muted);">Ville</span>
                        <span style="font-size:13px;" id="prev-ville">—</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding-bottom:12px;border-bottom:1px solid var(--border);">
                        <span style="font-size:12px;color:var(--text-muted);">Montant</span>
                        <span style="font-size:13px;font-weight:600;" id="prev-montant">— DH</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding-bottom:12px;border-bottom:1px solid var(--border);">
                        <span style="font-size:12px;color:var(--text-muted);">Livraison</span>
                        <span style="font-size:13px;color:var(--primary);" id="prev-livraison">— DH</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;background:var(--dark3);border-radius:8px;padding:12px;">
                        <span style="font-size:14px;font-weight:600;">Total</span>
                        <span style="font-size:18px;font-weight:700;color:var(--primary);" id="prev-total">— DH</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
let prixLivraison = 0;
let produitIndex  = 1;

const blacklistNums = [
    <?php $__currentLoopData = $blacklist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        "<?php echo e($num); ?>",
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
];

function checkBlacklist(val) {
    const tel     = val.replace(/\s/g, '');
    const warning = document.getElementById('blacklist-warning');
    let found = false;
    for (let i = 0; i < blacklistNums.length; i++) {
        if (blacklistNums[i] === tel) { found = true; break; }
    }
    warning.style.display = found ? 'block' : 'none';
}

const produitsDisponibles = <?php echo json_encode($produits->map(function($p) {
    return [
        'id'       => $p->id,
        'nom'      => $p->nom,
        'prix'     => (float)$p->prix,
        'stock'    => (int)$p->stock,
        'variantes'=> $p->variantes->map(function($v) {
            return [
                'id'     => $v->id,
                'taille' => $v->taille,
                'couleur'=> $v->couleur,
                'stock'  => (int)$v->stock
            ];
        })->values()->toArray()
    ];
})->values()); ?>;

function ajouterProduit() {
    const idx  = produitIndex++;
    const list = document.getElementById('produits-list');
    const div  = document.createElement('div');
    div.className = 'produit-row';
    div.setAttribute('style', 'background:var(--dark3);padding:14px;border-radius:10px;border:1px solid var(--border);');

    const options = produitsDisponibles.map(p =>
        `<option value="${p.id}">${p.nom} — ${p.prix} DH</option>`
    ).join('');

    div.innerHTML = `
        <div style="display:grid;grid-template-columns:1fr 1fr 80px 36px;gap:10px;align-items:center;">
            <select name="produits[${idx}][produit_id]" class="form-control" onchange="onProduitChange(this, ${idx})" required>
                <option value="">— Choisir un produit —</option>
                ${options}
            </select>
            <select name="produits[${idx}][variante_id]" class="form-control taille-select" id="taille-${idx}" style="display:none;">
                <option value="">— Taille —</option>
            </select>
            <input type="number" name="produits[${idx}][quantite]" class="form-control" placeholder="Qté" value="1" min="1" oninput="updateTotal()" onchange="updateTotal()">
            <button type="button" onclick="this.closest('.produit-row').remove(); updateTotal();" style="background:rgba(239,68,68,.15);border:1px solid rgba(239,68,68,.2);color:#fca5a5;width:36px;height:36px;border-radius:8px;cursor:pointer;font-size:16px;display:flex;align-items:center;justify-content:center;">✕</button>
        </div>
        <div class="stock-info" id="stock-info-${idx}" style="font-size:12px;color:#888899;margin-top:6px;display:none;"></div>
    `;
    list.appendChild(div);
}

function onProduitChange(sel, idx) {
    const produitId    = parseInt(sel.value);
    const produit      = produitsDisponibles.find(p => p.id === produitId);
    const tailleSelect = document.getElementById('taille-' + idx);
    const stockInfo    = document.getElementById('stock-info-' + idx);

    if (!produit) {
        if (tailleSelect) tailleSelect.style.display = 'none';
        if (stockInfo)    stockInfo.style.display    = 'none';
        updateTotal();
        return;
    }

    if (produit.variantes && produit.variantes.length > 0) {
        tailleSelect.innerHTML = '<option value="">— Choisir une taille —</option>';
        produit.variantes.forEach(function(v) {
            const opt     = document.createElement('option');
            opt.value     = v.id;
            const couleur = v.couleur ? ' / ' + v.couleur : '';
            opt.textContent = v.taille + couleur + ' — Stock: ' + v.stock;
            if (v.stock <= 0) { opt.disabled = true; opt.textContent += ' (Épuisé)'; }
            tailleSelect.appendChild(opt);
        });
        tailleSelect.style.display = 'block';
        if (stockInfo) stockInfo.style.display = 'none';
    } else {
        tailleSelect.style.display = 'none';
        if (stockInfo) {
            stockInfo.textContent   = 'Stock disponible : ' + produit.stock + ' unités';
            stockInfo.style.display = 'block';
            stockInfo.style.color   = produit.stock > 0 ? '#059669' : '#dc2626';
        }
    }

    updateTotal();
}

function updateVille(sel) {
    const opt     = sel.options[sel.selectedIndex];
    prixLivraison = parseFloat(opt.dataset.prix) || 0;
    document.getElementById('prev-ville').textContent     = opt.text.split(' —')[0] || '—';
    document.getElementById('prev-livraison').textContent = prixLivraison > 0 ? prixLivraison + ' DH' : '— DH';
    updateTotal();
}

function updateTotal() {
    let totalProduits = 0;
    document.querySelectorAll('.produit-row').forEach(function(row) {
        const sel = row.querySelector('select[name*="produit_id"]');
        const qte = parseInt(row.querySelector('input[name*="quantite"]').value) || 1;
        if (sel && sel.value) {
            const produit = produitsDisponibles.find(p => p.id === parseInt(sel.value));
            if (produit) totalProduits += produit.prix * qte;
        }
    });

    const montantField = document.getElementById('montantField');
    if (totalProduits > 0) {
        montantField.value = totalProduits.toFixed(0);
    }

    const montant = parseFloat(montantField.value) || 0;
    const total   = montant + prixLivraison;

    document.getElementById('prev-montant').textContent = montant > 0 ? montant + ' DH' : '— DH';
    document.getElementById('prev-total').textContent   = total > 0 ? total.toFixed(2) + ' DH' : '— DH';
}

function updatePreview() {
    document.getElementById('prev-client').textContent  = document.querySelector('[name="nom_client"]').value  || '—';
    document.getElementById('prev-adresse').textContent = document.querySelector('[name="adresse_client"]').value || '—';
}

function validatePhone(input) {
    const val   = input.value;
    const valid = /^(06|07|05)\d{8}$/.test(val);
    const err   = document.getElementById('phone-error');
    if (val.length >= 10) {
        err.style.display       = valid ? 'none' : 'block';
        input.style.borderColor = valid ? '' : '#ef4444';
    } else {
        err.style.display       = 'none';
        input.style.borderColor = '';
    }
}

document.getElementById('createForm').addEventListener('submit', function() {
    const btn     = document.getElementById('submitBtn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Création...';
    btn.disabled  = true;
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.commercant', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Pictures\swiftdrop\resources\views/commercant/commandes/create.blade.php ENDPATH**/ ?>