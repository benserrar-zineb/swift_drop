
<?php $__env->startSection('title', 'Paramètres'); ?>

<?php $__env->startSection('content'); ?>

<?php if(session('success')): ?>
    <div class="alert alert-success d-flex align-items-center gap-2 mb-4">
        <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>

<form method="POST" action="<?php echo e(route('admin.settings.update')); ?>">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>

    <div style="background:#fff; border:1px solid #E2E2E6; border-radius:16px; padding:28px; margin-bottom:24px;">
        <p style="font-family:'Syne',sans-serif; font-size:17px; font-weight:700; margin:0 0 6px;">
            <i class="fas fa-warehouse" style="color:#FF4D00; margin-right:8px;"></i>
            Dépôt Principal
        </p>
        <p style="font-size:13px; color:#888899; margin:0 0 24px;">Adresse de destination pour les retours de colis.</p>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div>
                <label style="font-size:12px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;display:block;margin-bottom:6px;">Nom du dépôt</label>
                <input type="text" name="depot_nom" value="<?php echo e($depot_nom); ?>"
                    style="width:100%;border:1px solid #E2E2E6;border-radius:10px;padding:10px 14px;font-size:14px;font-family:'Barlow',sans-serif;outline:none;"
                    placeholder="Ex: Dépôt Principal SwiftDrop" required>
            </div>
            <div>
                <label style="font-size:12px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;display:block;margin-bottom:6px;">Ville</label>
                <input type="text" name="depot_ville" value="<?php echo e($depot_ville); ?>"
                    style="width:100%;border:1px solid #E2E2E6;border-radius:10px;padding:10px 14px;font-size:14px;font-family:'Barlow',sans-serif;outline:none;"
                    placeholder="Ex: Casablanca" required>
            </div>
            <div>
                <label style="font-size:12px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;display:block;margin-bottom:6px;">Adresse</label>
                <input type="text" name="depot_adresse" value="<?php echo e($depot_adresse); ?>"
                    style="width:100%;border:1px solid #E2E2E6;border-radius:10px;padding:10px 14px;font-size:14px;font-family:'Barlow',sans-serif;outline:none;"
                    placeholder="Ex: 12 Rue Mohammed V" required>
            </div>
            <div>
                <label style="font-size:12px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;display:block;margin-bottom:6px;">Téléphone</label>
                <input type="text" name="depot_telephone" value="<?php echo e($depot_telephone); ?>"
                    style="width:100%;border:1px solid #E2E2E6;border-radius:10px;padding:10px 14px;font-size:14px;font-family:'Barlow',sans-serif;outline:none;"
                    placeholder="Ex: 0600000000" required>
            </div>
        </div>
    </div>


    <div style="background:#fff; border:1px solid #E2E2E6; border-radius:16px; padding:28px; margin-bottom:24px;">
        <p style="font-family:'Syne',sans-serif; font-size:17px; font-weight:700; margin:0 0 6px;">
            <i class="fas fa-file-invoice" style="color:#FF4D00; margin-right:8px;"></i>
            Informations de facturation
        </p>
        <p style="font-size:13px; color:#888899; margin:0 0 24px;">Ces informations apparaîtront sur les factures des commerçants.</p>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div>
                <label style="font-size:12px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;display:block;margin-bottom:6px;">Nom de la société</label>
                <input type="text" name="company_nom" value="<?php echo e($company_nom); ?>"
                    style="width:100%;border:1px solid #E2E2E6;border-radius:10px;padding:10px 14px;font-size:14px;font-family:'Barlow',sans-serif;outline:none;"
                    placeholder="Ex: SwiftDrop SARL">
            </div>
            <div>
                <label style="font-size:12px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;display:block;margin-bottom:6px;">Téléphone</label>
                <input type="text" name="company_telephone" value="<?php echo e($company_telephone); ?>"
                    style="width:100%;border:1px solid #E2E2E6;border-radius:10px;padding:10px 14px;font-size:14px;font-family:'Barlow',sans-serif;outline:none;"
                    placeholder="Ex: 0600000000">
            </div>
            <div>
                <label style="font-size:12px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;display:block;margin-bottom:6px;">Adresse</label>
                <input type="text" name="company_adresse" value="<?php echo e($company_adresse); ?>"
                    style="width:100%;border:1px solid #E2E2E6;border-radius:10px;padding:10px 14px;font-size:14px;font-family:'Barlow',sans-serif;outline:none;"
                    placeholder="Ex: 12 Rue Mohammed V, Casablanca">
            </div>
            <div>
                <label style="font-size:12px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;display:block;margin-bottom:6px;">Email</label>
                <input type="email" name="company_email" value="<?php echo e($company_email); ?>"
                    style="width:100%;border:1px solid #E2E2E6;border-radius:10px;padding:10px 14px;font-size:14px;font-family:'Barlow',sans-serif;outline:none;"
                    placeholder="Ex: contact@swiftdrop.ma">
            </div>
            <div>
                <label style="font-size:12px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;display:block;margin-bottom:6px;">ICE</label>
                <input type="text" name="company_ice" value="<?php echo e($company_ice); ?>"
                    style="width:100%;border:1px solid #E2E2E6;border-radius:10px;padding:10px 14px;font-size:14px;font-family:'Barlow',sans-serif;outline:none;"
                    placeholder="Ex: 001234567000089">
            </div>
            <div>
                <label style="font-size:12px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;display:block;margin-bottom:6px;">RIB Bancaire</label>
                <input type="text" name="company_rib" value="<?php echo e($company_rib); ?>"
                    style="width:100%;border:1px solid #E2E2E6;border-radius:10px;padding:10px 14px;font-size:14px;font-family:'Barlow',sans-serif;outline:none;"
                    placeholder="Ex: 123 456 1234567890123456 78">
            </div>
        </div>
    </div>

    <button type="submit"
        style="background:#FF4D00;color:#fff;border:none;border-radius:10px;padding:12px 28px;font-size:14px;font-weight:700;cursor:pointer;font-family:'Barlow',sans-serif;">
        <i class="fas fa-save" style="margin-right:6px;"></i> Enregistrer tout
    </button>
</form>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Documents\swiftdrop\resources\views/admin/settings/index.blade.php ENDPATH**/ ?>