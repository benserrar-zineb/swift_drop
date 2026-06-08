<?php $__env->startSection('title', 'Factures'); ?>

<?php $__env->startSection('content'); ?>

<?php if(session('success')): ?>
    <div class="alert alert-success d-flex align-items-center gap-2 mb-4">
        <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>
<?php if(session('error')): ?>
    <div class="alert alert-danger d-flex align-items-center gap-2 mb-4">
        <i class="fas fa-exclamation-circle"></i> <?php echo e(session('error')); ?>

    </div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header">
        <h5><i class="fas fa-plus-circle" style="color:#FF4D00;"></i> Générer une facture</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="<?php echo e(route('admin.factures.generate')); ?>">
            <?php echo csrf_field(); ?>
            <div class="row g-3 align-items-end">
                <div class="col-md-8">
                    <label class="form-label">Commerçant</label>
                    <select name="commercant_id" class="form-select" required>
                        <option value="">— Choisir un commerçant —</option>
                        <?php $__currentLoopData = \App\Models\User::where('role','commercant')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($c->id); ?>"><?php echo e($c->nom); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-file-invoice"></i> Générer
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>N° Facture</th>
                        <th>Commerçant</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th>Montant total</th>
                        <th>Frais livraison</th>
                        <th>Net à payer</th>
                        <th>Colis</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $factures; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $facture): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td style="font-weight:700;color:#FF4D00;"><?php echo e($facture->numero_facture); ?></td>
                        <td style="font-weight:600;"><?php echo e($facture->commercant->nom ?? '—'); ?></td>
                        <td>
                            <?php
                                $badgeClass = match($facture->statut) {
                                    'payee'      => 'badge-livree',
                                    'en_attente' => 'badge-attente',
                                    'annulee'    => 'badge-annulee',
                                    default      => 'badge-attente',
                                };
                                $badgeLabel = match($facture->statut) {
                                    'payee'      => 'Payée',
                                    'en_attente' => 'En attente',
                                    'annulee'    => 'Annulée',
                                    default      => $facture->statut,
                                };
                            ?>
                            <span class="badge <?php echo e($badgeClass); ?>"><?php echo e($badgeLabel); ?></span>
                        </td>
                        <td style="color:#888899;"><?php echo e($facture->date_facture->format('d/m/Y')); ?></td>
                        <td style="font-weight:700;color:#FF4D00;"><?php echo e(number_format($facture->montant_total, 2)); ?> DH</td>
                        <td style="color:#ef4444;"><?php echo e(number_format($facture->frais_livraison, 2)); ?> DH</td>
                        <td style="font-weight:700;color:#10b981;"><?php echo e(number_format($facture->net_a_payer, 2)); ?> DH</td>
                        <td style="font-weight:600;"><?php echo e($facture->colis_livres); ?></td>
                        <td>
                            <div style="display:flex;gap:6px;align-items:center;">

                                
                                <?php if($facture->statut === 'en_attente'): ?>
                                <button onclick="openFraisModal(<?php echo e($facture->id); ?>, <?php echo e($facture->frais_packaging); ?>, <?php echo e($facture->frais_ramassage); ?>, <?php echo e($facture->frais_divers); ?>)"
                                    style="padding:5px 10px;font-size:12px;border-radius:8px;background:#e6f1fb;border:1px solid #a8d4f5;color:#185fa5;cursor:pointer;font-family:'Barlow',sans-serif;font-weight:700;">
                                    <i class="fas fa-edit"></i> Frais
                                </button>
                                <?php endif; ?>

                                
                                <?php if($facture->statut === 'en_attente'): ?>
                                <form method="POST" action="<?php echo e(route('admin.factures.payer', $facture->id)); ?>">
                                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                    <button type="submit" class="btn-icon btn-edit" title="Marquer payée">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                <?php endif; ?>

                                {
                                <form method="POST" action="<?php echo e(route('admin.factures.destroy', $facture->id)); ?>"
                                      onsubmit="return confirm('Supprimer cette facture ?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn-icon btn-delete" title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" class="text-center py-5" style="color:#888899;">
                            Aucune facture générée.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="fraisOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center;">
    <div style="background:#fff;border-radius:16px;padding:28px;width:440px;position:relative;">
        <button onclick="closeFraisModal()" style="position:absolute;top:14px;right:18px;background:none;border:none;font-size:22px;color:#888899;cursor:pointer;">×</button>
        <p style="font-family:'Syne',sans-serif;font-size:18px;font-weight:700;margin:0 0 20px;">
            <i class="fas fa-edit" style="color:#FF4D00;margin-right:8px;"></i> Modifier les frais
        </p>
        <form id="fraisForm" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div style="margin-bottom:14px;">
                <label style="font-size:12px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;display:block;margin-bottom:6px;">Frais de packaging (DH)</label>
                <input type="number" name="frais_packaging" id="inp_packaging" step="0.01" min="0"
                    style="width:100%;border:1px solid #E2E2E6;border-radius:10px;padding:10px 14px;font-size:14px;font-family:'Barlow',sans-serif;">
            </div>
            <div style="margin-bottom:14px;">
                <label style="font-size:12px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;display:block;margin-bottom:6px;">Frais de ramassage (DH)</label>
                <input type="number" name="frais_ramassage" id="inp_ramassage" step="0.01" min="0"
                    style="width:100%;border:1px solid #E2E2E6;border-radius:10px;padding:10px 14px;font-size:14px;font-family:'Barlow',sans-serif;">
            </div>
            <div style="margin-bottom:20px;">
                <label style="font-size:12px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;display:block;margin-bottom:6px;">Frais divers (DH)</label>
                <input type="number" name="frais_divers" id="inp_divers" step="0.01" min="0"
                    style="width:100%;border:1px solid #E2E2E6;border-radius:10px;padding:10px 14px;font-size:14px;font-family:'Barlow',sans-serif;">
            </div>
            <button type="submit"
                style="background:#FF4D00;color:#fff;border:none;border-radius:10px;padding:12px 24px;font-size:14px;font-weight:700;cursor:pointer;font-family:'Barlow',sans-serif;width:100%;">
                <i class="fas fa-save"></i> Enregistrer
            </button>
        </form>
    </div>
</div>

<script>
function openFraisModal(id, packaging, ramassage, divers) {
    document.getElementById('fraisForm').action = `/admin/factures/${id}/frais`;
    document.getElementById('inp_packaging').value = packaging;
    document.getElementById('inp_ramassage').value = ramassage;
    document.getElementById('inp_divers').value = divers;
    document.getElementById('fraisOverlay').style.display = 'flex';
}
function closeFraisModal() {
    document.getElementById('fraisOverlay').style.display = 'none';
}
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Documents\swiftdrop\resources\views/admin/factures/index.blade.php ENDPATH**/ ?>