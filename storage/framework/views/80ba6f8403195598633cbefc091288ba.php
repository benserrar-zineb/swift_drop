
<?php $__env->startSection('title', 'Mes Produits'); ?>

<?php $__env->startSection('content'); ?>


<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
    <div>
        <h4 style="font-family:'Syne',sans-serif;font-weight:700;margin:0;">Mes Produits</h4>
        <p style="color:#888899;font-size:13px;margin:0;"><?php echo e($produits->count()); ?> produit(s) enregistré(s)</p>
    </div>
    <a href="<?php echo e(route('commercant.produits.create')); ?>"
        style="background:#FF4D00;color:#fff;border:none;padding:10px 20px;border-radius:10px;font-weight:700;font-size:14px;text-decoration:none;display:inline-flex;align-items:center;gap:8px;font-family:'Barlow',sans-serif;">
        <i class="fas fa-plus"></i> Ajouter Produit
    </a>
</div>


<?php if($produits->count() > 0): ?>
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:20px;">
    <?php $__currentLoopData = $produits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div style="background:#fff;border:1px solid #E2E2E6;border-radius:16px;overflow:hidden;">
        
        <div style="height:180px;background:#F8F8FA;display:flex;align-items:center;justify-content:center;overflow:hidden;">
            <?php if($produit->image): ?>
                <img src="<?php echo e(asset('storage/'.$produit->image)); ?>" alt="<?php echo e($produit->nom); ?>"
                    style="width:100%;height:100%;object-fit:cover;">
            <?php else: ?>
                <i class="fas fa-box" style="font-size:48px;color:#E2E2E6;"></i>
            <?php endif; ?>
        </div>
        
        <div style="padding:14px 16px;">
            <div style="font-weight:700;font-size:15px;color:#1A1A2E;margin-bottom:4px;"><?php echo e($produit->nom); ?></div>
            <?php if($produit->description): ?>
            <div style="font-size:12px;color:#888899;margin-bottom:8px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?php echo e($produit->description); ?></div>
            <?php endif; ?>
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
                <span style="font-weight:700;font-size:16px;color:#FF4D00;"><?php echo e(number_format($produit->prix, 0)); ?> DH</span>
                <span style="font-size:12px;color:#888899;background:#F0F0F2;padding:3px 10px;border-radius:20px;">
                    Stock: <?php echo e($produit->stockTotal()); ?>

                </span>
            </div>
            <?php if($produit->variantes->count() > 0): ?>
            <div style="margin-bottom:10px;display:flex;flex-wrap:wrap;gap:4px;">
                <?php $__currentLoopData = $produit->variantes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span style="background:#F0F0F2;border-radius:6px;padding:3px 8px;font-size:11px;color:#1A1A2E;">
                    <?php echo e($v->taille); ?><?php echo e($v->couleur ? ' / '.$v->couleur : ''); ?>: <?php echo e($v->stock); ?>

                </span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php endif; ?>
            <div style="display:flex;gap:8px;">
                <a href="<?php echo e(route('commercant.produits.edit', $produit->id)); ?>"
                    style="flex:1;background:#F0F0F2;border:1px solid #E2E2E6;color:#1A1A2E;padding:8px;border-radius:8px;font-size:12px;font-weight:700;text-align:center;text-decoration:none;display:flex;align-items:center;justify-content:center;gap:6px;">
                    <i class="fas fa-edit"></i> Modifier
                </a>
                <form method="POST" action="<?php echo e(route('commercant.produits.destroy', $produit->id)); ?>"
                      onsubmit="return confirm('Supprimer ce produit ?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button type="submit"
                        style="background:#fcebeb;border:1px solid #f5c6c6;color:#dc2626;padding:8px 12px;border-radius:8px;font-size:12px;cursor:pointer;">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php else: ?>
<div style="background:#fff;border:1px solid #E2E2E6;border-radius:16px;padding:60px;text-align:center;">
    <div style="font-size:56px;margin-bottom:16px;opacity:.2;">📦</div>
    <div style="font-size:16px;color:#888899;margin-bottom:20px;">Aucun produit enregistré</div>
    <a href="<?php echo e(route('commercant.produits.create')); ?>"
        style="background:#FF4D00;color:#fff;padding:12px 24px;border-radius:10px;font-weight:700;font-size:14px;text-decoration:none;display:inline-flex;align-items:center;gap:8px;">
        <i class="fas fa-plus"></i> Ajouter votre premier produit
    </a>
</div>
<?php endif; ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.commercant', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Documents\swiftdrop\resources\views/commercant/produits/index.blade.php ENDPATH**/ ?>