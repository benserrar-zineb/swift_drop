
<?php $__env->startSection('title', 'Black List'); ?>

<?php $__env->startSection('content'); ?>

<br>
<div class="card mb-3">
    <div class="card-body py-3">
        <div style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;">
            <div style="position:relative;display:flex;align-items:center;">
                <i class="fas fa-search" style="position:absolute;left:12px;color:var(--muted);font-size:13px;"></i>
                <input type="text" id="searchInput" class="form-control form-control-sm"
                    placeholder="Rechercher par téléphone, nom..."
                    autocomplete="off" style="padding-left:36px;width:240px;height:36px;">
            </div>
            <button class="btn btn-secondary btn-sm" onclick="resetFilters()">
                <i class="fas fa-undo"></i> Réinitialiser
            </button>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modal-ajouter">
                <i class="fas fa-plus"></i> Ajouter
            </button>
        </div>
    </div>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if(session('error')): ?>
    <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo e(session('error')); ?></div>
<?php endif; ?>

<div class="mb-3">
    <span style="font-size:13px;color:#888899;">
        <span id="visibleCount"><?php echo e(count($blacklists)); ?></span> numéro(s) bloqué(s)
    </span>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0" id="blacklistTable">
            <thead>
                <tr>
                    <th>Téléphone</th>
                    <th>Nom</th>
                    <th>Raison</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <?php $__empty_1 = true; $__currentLoopData = $blacklists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="bl-row"
                    data-search="<?php echo e(strtolower($bl->telephone . ' ' . $bl->nom)); ?>">
                    <td>
                        <span style="background:rgba(239,68,68,0.1);color:#fca5a5;padding:4px 12px;border-radius:20px;font-weight:600;font-size:13px;">
                            <i class="fas fa-ban" style="margin-right:6px;"></i><?php echo e($bl->telephone); ?>

                        </span>
                    </td>
                    <td style="font-weight:500;"><?php echo e($bl->nom ?? '—'); ?></td>
                    <td style="color:#888899;font-size:13px;"><?php echo e($bl->raison ?? '—'); ?></td>
                    <td style="color:#888899;font-size:13px;"><?php echo e($bl->created_at->format('d/m/Y')); ?></td>
                    <td>
                        <form method="POST" action="<?php echo e(route('commercant.blacklist.destroy', $bl->id)); ?>"
                            onsubmit="return confirm('Supprimer ce numéro ?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-icon btn-sm"
                                style="background:rgba(239,68,68,.15);color:#dc2626;border:1px solid rgba(239,68,68,.2);">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <?php endif; ?>
            </tbody>
        </table>

        <?php if($blacklists->isEmpty()): ?>
        <div class="empty-state">
            <div class="empty-icon">🚫</div>
            <div class="empty-text">Aucun numéro dans la black list.</div>
        </div>
        <?php endif; ?>

        <div id="noResults" style="display:none;" class="empty-state">
            <div class="empty-icon">🔍</div>
            <div class="empty-text">Aucun résultat pour votre recherche</div>
        </div>
    </div>
</div>


<div class="modal fade" id="modal-ajouter" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="fw-bold mb-0"><i class="fas fa-ban" style="color:var(--danger);margin-right:8px;"></i> Ajouter un numéro</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?php echo e(route('commercant.blacklist.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label class="form-label">Téléphone *</label>
                    <input type="text" name="telephone" class="form-control"
                        placeholder="06XXXXXXXX" value="<?php echo e(old('telephone')); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nom (optionnel)</label>
                    <input type="text" name="nom" class="form-control"
                        placeholder="Nom du client" value="<?php echo e(old('nom')); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Raison (optionnel)</label>
                    <input type="text" name="raison" class="form-control"
                        placeholder="Raison du blocage" value="<?php echo e(old('raison')); ?>">
                </div>
                <div class="d-flex gap-2 justify-content-end">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Ajouter
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
const searchInput = document.getElementById('searchInput');

function filterTable() {
    const search = searchInput.value.toLowerCase();
    const rows = document.querySelectorAll('.bl-row');
    let visible = 0;

    rows.forEach(row => {
        const match = !search || row.dataset.search.includes(search);
        row.style.display = match ? '' : 'none';
        if (match) visible++;
    });

    document.getElementById('visibleCount').textContent = visible;
    document.getElementById('noResults').style.display = visible === 0 && rows.length > 0 ? 'block' : 'none';
}

function resetFilters() {
    searchInput.value = '';
    filterTable();
}

searchInput.addEventListener('input', filterTable);
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.commercant', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Pictures\swiftdrop\resources\views/commercant/blacklist/index.blade.php ENDPATH**/ ?>