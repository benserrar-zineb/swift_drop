
<?php $__env->startSection('title', 'Modifier Commande'); ?>

<?php $__env->startSection('content'); ?>
<div style="max-width:700px;">

    <div class="card">
        <div class="card-header">
            <h5><i class="fas fa-edit" style="color:var(--primary);"></i> Modifier — <?php echo e($commande->numero_commande); ?></h5>
        </div>
        <div class="card-body">
            <form method="POST" action="/commercant/commandes/<?php echo e($commande->id); ?>">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Téléphone du client</label>
                        <input type="text" name="telephone_client" class="form-control"
                               value="<?php echo e($commande->telephone_client); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Ville</label>
                        <select name="ville_id" class="form-select" required>
                            <?php $__currentLoopData = $villes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ville): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($ville->id); ?>"
                                    <?php echo e($commande->ville_id == $ville->id ? 'selected' : ''); ?>>
                                    <?php echo e($ville->nom); ?> — <?php echo e($ville->prix_livraison); ?> DH
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Adresse du client</label>
                        <input type="text" name="adresse_client" class="form-control"
                               value="<?php echo e($commande->adresse_client); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Montant (DH)</label>
                        <input type="number" name="montant" class="form-control"
                               value="<?php echo e($commande->montant); ?>" step="1" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Remarque</label>
                        <textarea name="remarque" class="form-control"
                                  rows="3"><?php echo e($commande->remarque); ?></textarea>
                    </div>
                    <div class="col-12 d-flex gap-2 mt-4">
                        <a href="/commercant/commandes" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Enregistrer
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.commercant', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Documents\swiftdrop\resources\views/commercant/commandes/edit.blade.php ENDPATH**/ ?>