
<?php $__env->startSection('title', "Centre d'aide"); ?>

<?php $__env->startSection('content'); ?>

<div style="text-align:center;margin-bottom:48px;">
    <div style="width:72px;height:72px;background:var(--primary-light);border-radius:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:32px;color:var(--primary);">
        <i class="fas fa-circle-question"></i>
    </div>
    <h2 style="font-family:'Syne',sans-serif;font-size:28px;font-weight:700;margin-bottom:8px;">Centre d'aide</h2>
    <p style="color:var(--text-muted);font-size:15px;">Trouvez rapidement les réponses à vos questions</p>
</div>

<div style="max-width:600px;margin:0 auto 48px;position:relative;">
    <i class="fas fa-search" style="position:absolute;left:18px;top:50%;transform:translateY(-50%);color:var(--text-muted);"></i>
    <input type="text" id="searchFaq" placeholder="Rechercher une question..."
        style="width:100%;background:var(--dark3);border:1px solid var(--border);color:var(--text);padding:16px 18px 16px 48px;border-radius:12px;font-size:15px;font-family:'DM Sans',sans-serif;outline:none;">
</div>

<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:48px;">
    <div style="background:var(--dark2);border:1px solid var(--border);border-radius:14px;padding:24px;text-align:center;cursor:pointer;transition:all .2s;" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='var(--border)'">
        <div style="font-size:28px;margin-bottom:10px;">📦</div>
        <div style="font-weight:600;font-size:14px;">Commandes</div>
        <div style="color:var(--text-muted);font-size:12px;margin-top:4px;">8 articles</div>
    </div>
    <div style="background:var(--dark2);border:1px solid var(--border);border-radius:14px;padding:24px;text-align:center;cursor:pointer;transition:all .2s;" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='var(--border)'">
        <div style="font-size:28px;margin-bottom:10px;">🚚</div>
        <div style="font-weight:600;font-size:14px;">Livraison</div>
        <div style="color:var(--text-muted);font-size:12px;margin-top:4px;">6 articles</div>
    </div>
    <div style="background:var(--dark2);border:1px solid var(--border);border-radius:14px;padding:24px;text-align:center;cursor:pointer;transition:all .2s;" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='var(--border)'">
        <div style="font-size:28px;margin-bottom:10px;">💰</div>
        <div style="font-weight:600;font-size:14px;">Facturation</div>
        <div style="color:var(--text-muted);font-size:12px;margin-top:4px;">5 articles</div>
    </div>
</div>

<div style="max-width:800px;margin:0 auto;" id="faqList">

    <?php
    $faqs = [
        ['q' => 'Comment créer une nouvelle commande ?', 'a' => 'Allez dans "Nouvelle commande" depuis le menu sidebar ou le dashboard. Remplissez les informations du client (nom, téléphone, adresse, ville) et le montant à encaisser, puis cliquez sur "Créer la commande".'],
        ['q' => 'Comment modifier une commande ?', 'a' => 'Vous pouvez modifier une commande uniquement si elle est encore en attente ou non affectée à un livreur. Allez dans "Mes commandes", cliquez sur le bouton modifier (icône crayon).'],
        ['q' => 'Comment annuler une commande ?', 'a' => 'Dans la liste de vos commandes, cliquez sur le bouton annuler (icône X). Une confirmation vous sera demandée. L\'annulation est irréversible.'],
        ['q' => 'Quels sont les délais de livraison ?', 'a' => 'Les délais varient selon la ville : 24h pour Casablanca, Rabat et les grandes villes. 24-48h pour Fès, Marrakech, Tanger. 48-72h pour les villes plus éloignées.'],
        ['q' => 'Comment demander un ramassage ?', 'a' => 'Allez dans "Demander un ramassage" depuis le menu. Sélectionnez le colis à ramasser, indiquez l\'adresse et la date souhaitée, puis validez votre demande.'],
        ['q' => 'Comment suivre l\'état de mes commandes ?', 'a' => 'Dans "Mes commandes", vous pouvez voir le statut de chaque commande en temps réel : En attente, Affectée, Ramassée, En cours, Livrée, etc.'],
        ['q' => 'Comment fonctionne la facturation ?', 'a' => 'Les factures sont générées par l\'admin à la fin de chaque période. Vous pouvez consulter vos factures dans "Liste des factures" et voir les colis non encore facturés dans "Colis non facturés".'],
        ['q' => 'Comment faire une demande de retour ?', 'a' => 'Si une commande est refusée ou retournée, allez dans "Demande des retours". Choisissez le type de retour (domicile ou entrepôt), remplissez les informations et validez.'],
        ['q' => 'Que faire si mon colis est perdu ?', 'a' => 'Contactez notre support via le formulaire ci-dessous ou appelez-nous au +212 645286651. Notre équipe traitera votre réclamation dans les 24h.'],
        ['q' => 'Comment contacter le support ?', 'a' => 'Vous pouvez nous contacter par email à contact@expresslivraison.ma ou par téléphone au +212 645286651 / +212 665000373. Nous sommes disponibles du Lundi au Samedi de 8h à 18h.'],
    ];
    ?>

    <?php $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="faq-item" style="background:var(--dark2);border:1px solid var(--border);border-radius:12px;margin-bottom:12px;overflow:hidden;">
        <button onclick="toggleFaq(<?php echo e($index); ?>)"
            style="width:100%;display:flex;align-items:center;justify-content:space-between;padding:20px 24px;background:none;border:none;color:var(--text);cursor:pointer;font-family:'DM Sans',sans-serif;font-size:15px;font-weight:500;text-align:left;">
            <span><?php echo e($faq['q']); ?></span>
            <i class="fas fa-chevron-down faq-icon-<?php echo e($index); ?>" style="color:var(--primary);transition:transform .3s;flex-shrink:0;margin-left:16px;"></i>
        </button>
        <div id="faq-<?php echo e($index); ?>" style="display:none;padding:0 24px 20px;">
            <p style="color:var(--text-muted);font-size:14px;line-height:1.7;"><?php echo e($faq['a']); ?></p>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div style="max-width:800px;margin:48px auto 0;background:var(--primary-light);border:1px solid rgba(255,77,0,0.2);border-radius:16px;padding:32px;display:flex;align-items:center;justify-content:space-between;gap:20px;flex-wrap:wrap;">
    <div>
        <h3 style="font-family:'Syne',sans-serif;font-size:18px;font-weight:700;margin-bottom:8px;">Vous n'avez pas trouvé votre réponse ?</h3>
        <p style="color:var(--text-muted);font-size:14px;">Notre équipe support est disponible pour vous aider.</p>
    </div>
    <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <a href="tel:+212645286651" style="background:var(--primary);color:#fff;padding:12px 20px;border-radius:10px;text-decoration:none;font-weight:600;font-size:14px;display:flex;align-items:center;gap:8px;">
            <i class="fas fa-phone"></i> Appeler
        </a>
        <a href="mailto:contact@expresslivraison.ma" style="background:var(--dark3);color:var(--text);border:1px solid var(--border);padding:12px 20px;border-radius:10px;text-decoration:none;font-weight:600;font-size:14px;display:flex;align-items:center;gap:8px;">
            <i class="fas fa-envelope"></i> Email
        </a>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function toggleFaq(index) {
    const content = document.getElementById('faq-' + index);
    const icon = document.querySelector('.faq-icon-' + index);
    const isOpen = content.style.display === 'block';
    content.style.display = isOpen ? 'none' : 'block';
    icon.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
}

document.getElementById('searchFaq').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.faq-item').forEach(item => {
        const text = item.querySelector('button span').textContent.toLowerCase();
        item.style.display = text.includes(q) ? 'block' : 'none';
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.commercant', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Documents\swiftdrop\resources\views/commercant/aide.blade.php ENDPATH**/ ?>