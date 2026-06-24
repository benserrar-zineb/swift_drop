<?php $__env->startSection('title', 'Commandes'); ?>

<?php $__env->startSection('content'); ?>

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
                <?php $__empty_1 = true; $__currentLoopData = $commandes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cmd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td style="font-weight:700;color:#FF4D00;"><?php echo e($cmd->numero_commande); ?></td>
                        <td>
                            <div style="font-weight:600;"><?php echo e($cmd->nom_client); ?></div>
                            <div style="font-size:12px;color:#888899;"><?php echo e($cmd->telephone_client); ?></div>
                        </td>
                        <td style="color:#888899;"><?php echo e($cmd->commercant->nom ?? '—'); ?></td>
                        <td><?php echo e($cmd->ville->nom ?? '—'); ?></td>
                        <td style="font-weight:700;color:#FF4D00;"><?php echo e(number_format($cmd->montant, 0)); ?> DH</td>
                        <td>
                            <?php if($cmd->livreur): ?>
                                <?php echo e($cmd->livreur->nom); ?>

                            <?php else: ?>
                                <span style="color:#888899;">Non affecté</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php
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
                            ?>
                            <span class="badge <?php echo e($badgeClass); ?>"><?php echo e($badgeLabel); ?></span>
                        </td>
                        <td style="color:#888899;font-size:13px;"><?php echo e($cmd->created_at->format('d/m/Y')); ?></td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="<?php echo e(route('admin.commandes.show', $cmd->id)); ?>" class="btn btn-view btn-icon btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <?php if(!in_array($cmd->statut, ['livree', 'facturee'])): ?>
                                <button type="button" class="btn btn-delete btn-icon btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modal-supprimer-<?php echo e($cmd->id); ?>">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" class="text-center py-5" style="color:#888899;">
                            Aucune commande.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $__currentLoopData = $commandes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cmd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<?php if(!in_array($cmd->statut, ['livree', 'facturee'])): ?>
<div class="modal fade" id="modal-supprimer-<?php echo e($cmd->id); ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-4">
            <div class="modal-icon mb-3">🗑️</div>
            <h5 class="fw-bold mb-2">Confirmer la suppression</h5>
            <p class="text-muted mb-4">
                Supprimer définitivement la commande
                <strong style="color:#dc2626;"><?php echo e($cmd->numero_commande); ?></strong> ?
                <br>Cette action est irréversible.
            </p>
            <div class="d-flex gap-2 justify-content-center">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Non, garder</button>
                <form method="POST" action="<?php echo e(route('admin.commandes.supprimer', $cmd->id)); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Oui, supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Pictures\swiftdrop\resources\views/admin/commandes/index.blade.php ENDPATH**/ ?>