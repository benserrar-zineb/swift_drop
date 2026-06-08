<?php $__env->startSection('title', 'Factures'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .table-card { background:#fff; border:1px solid #E2E2E6; border-radius:16px; overflow:hidden; }
    table { width:100%; border-collapse:collapse; }
    thead th { font-size:11px; font-weight:700; color:#888899; text-transform:uppercase; letter-spacing:1.5px; padding:14px 24px; text-align:left; background:#F8F8FA; border-bottom:1px solid #E2E2E6; }
    tbody tr { border-bottom:1px solid #F0F0F2; transition:background .15s; }
    tbody tr:last-child { border-bottom:none; }
    tbody tr:hover { background:#F8F8FA; }
    tbody td { padding:16px 24px; font-size:14px; }
</style>

<div style="margin-bottom:16px;">
    <input type="text" id="searchInput" onkeyup="filterTable()" placeholder="Recherche..."
        style="border:1px solid #E2E2E6;border-radius:10px;padding:10px 16px;font-size:14px;font-family:'Barlow',sans-serif;width:220px;outline:none;">
</div>

<div class="table-card">
    <table id="facturesTable">
        <thead>
            <tr>
                <th>Code</th>
                <th>Date</th>
                <th>Statut</th>
                <th>Montant</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $factures; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $facture): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $badgeColor = match($facture->statut) {
                    'payee'   => ['bg'=>'rgba(34,197,94,.15)', 'color'=>'#059669'],
                    'annulee' => ['bg'=>'rgba(239,68,68,.15)', 'color'=>'#dc2626'],
                    default   => ['bg'=>'rgba(234,179,8,.15)', 'color'=>'#d97706'],
                };
                $badgeLabel = match($facture->statut) {
                    'payee'   => 'Facturé',
                    'annulee' => 'Annulée',
                    default   => 'En cours',
                };
            ?>
            <tr>
                <td style="font-weight:700;color:#FF4D00;"><?php echo e($facture->numero_facture); ?></td>
                <td style="color:#888899;"><?php echo e($facture->date_facture->format('d/m/Y')); ?></td>
                <td>
                    <span style="background:<?php echo e($badgeColor['bg']); ?>;color:<?php echo e($badgeColor['color']); ?>;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;display:inline-flex;align-items:center;gap:5px;">
                        <span style="width:5px;height:5px;border-radius:50%;background:<?php echo e($badgeColor['color']); ?>;display:inline-block;"></span>
                        <?php echo e($badgeLabel); ?>

                    </span>
                </td>
                <td style="font-weight:700;color:#1A1A2E;"><?php echo e(number_format($facture->net_a_payer, 0)); ?> DH</td>
                <td>
                    <a href="<?php echo e(route('commercant.factures.show', $facture->id)); ?>"
                        style="width:36px;height:36px;border-radius:8px;background:#F0F0F2;border:1px solid #E2E2E6;color:#888899;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;transition:all .2s;"
                        onmouseover="this.style.borderColor='#FF4D00';this.style.color='#FF4D00';"
                        onmouseout="this.style.borderColor='#E2E2E6';this.style.color='#888899';"
                        title="Voir la facture">
                        <i class="fas fa-eye"></i>
                    </a>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="5" style="text-align:center;padding:60px 20px;">
                    <div style="font-size:48px;margin-bottom:16px;opacity:.3;">🧾</div>
                    <div style="color:#888899;font-size:15px;">Aucune facture disponible.</div>
                </td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
function filterTable() {
    const input = document.getElementById('searchInput').value.toLowerCase();
    document.querySelectorAll('#facturesTable tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(input) ? '' : 'none';
    });
}
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.commercant', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Documents\swiftdrop\resources\views/commercant/factures/index.blade.php ENDPATH**/ ?>