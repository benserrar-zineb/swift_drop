
<?php $__env->startSection('title', 'Black List'); ?>

<?php $__env->startSection('content'); ?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;">
    <div>
        <h2 style="font-family:'Syne',sans-serif;font-size:22px;font-weight:700;">Black List</h2>
        <p style="color:var(--text-muted);font-size:14px;margin-top:4px;">Gérez les numéros bloqués</p>
    </div>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if(session('error')): ?>
    <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo e(session('error')); ?></div>
<?php endif; ?>

<div class="card" style="margin-bottom:24px;">
    <div class="card-header">
        <h5><i class="fas fa-ban" style="color:var(--danger);margin-right:8px;"></i> Ajouter un numéro</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="<?php echo e(route('commercant.blacklist.store')); ?>">
            <?php echo csrf_field(); ?>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr auto;gap:16px;align-items:end;">
                <div>
                    <label class="form-label">Téléphone *</label>
                    <input type="text" name="telephone" class="form-control"
                        placeholder="06XXXXXXXX" value="<?php echo e(old('telephone')); ?>" required>
                </div>
                <div>
                    <label class="form-label">Nom (optionnel)</label>
                    <input type="text" name="nom" class="form-control"
                        placeholder="Nom du client" value="<?php echo e(old('nom')); ?>">
                </div>
                <div>
                    <label class="form-label">Raison (optionnel)</label>
                    <input type="text" name="raison" class="form-control"
                        placeholder="Raison du blocage" value="<?php echo e(old('raison')); ?>">
                </div>
                <div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Ajouter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-list" style="color:var(--primary);margin-right:8px;"></i> Liste des numéros bloqués</h5>
        <form method="GET" action="<?php echo e(route('commercant.blacklist.index')); ?>">
            <div class="search-input-wrap">
                <i class="fas fa-search"></i>
                <input type="text" name="telephone" placeholder="Rechercher par téléphone..."
                    value="<?php echo e(request('telephone')); ?>"
                    onchange="this.form.submit()">
            </div>
        </form>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Téléphone</th>
                    <th>Nom</th>
                    <th>Raison</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $blacklists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <span style="background:rgba(239,68,68,0.1);color:#fca5a5;padding:4px 12px;border-radius:20px;font-weight:600;font-size:13px;">
                            <i class="fas fa-ban" style="margin-right:6px;"></i><?php echo e($bl->telephone); ?>

                        </span>
                    </td>
                    <td style="font-weight:500;"><?php echo e($bl->nom ?? '—'); ?></td>
                    <td style="color:var(--text-muted);font-size:13px;"><?php echo e($bl->raison ?? '—'); ?></td>
                    <td style="color:var(--text-muted);font-size:13px;"><?php echo e($bl->created_at->format('d/m/Y')); ?></td>
                    <td>
                        <form method="POST" action="<?php echo e(route('commercant.blacklist.destroy', $bl->id)); ?>"
                            onsubmit="return confirm('Supprimer ce numéro ?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-icon btn-delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <div class="empty-icon">🚫</div>
                            <div class="empty-text">Aucun numéro dans la black list.</div>
                        </div>
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.commercant', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Documents\swiftdrop\resources\views/commercant/blacklist/index.blade.php ENDPATH**/ ?>