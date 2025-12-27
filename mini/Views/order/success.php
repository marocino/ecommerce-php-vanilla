<div class="text-center" style="padding: 4rem 0;">
    
    <div style="font-size: 6rem; margin-bottom: 2rem;">
        ✅
    </div>
    
    <h1 style="color: var(--secondary-color); margin-bottom: 1rem;">
        Commande validée avec succès !
    </h1>
    
    <p style="font-size: 1.25rem; color: var(--text-secondary); margin-bottom: 2rem;">
        Merci pour votre confiance. Votre commande a été enregistrée.
    </p>
    
    <?php if (isset($orderId)): ?>
    <div style="background-color: var(--bg-primary); border: 2px solid var(--secondary-color); border-radius: var(--border-radius-lg); padding: 2rem; max-width: 600px; margin: 0 auto 2rem;">
        <h3 style="margin-bottom: 1rem;">📋 Récapitulatif de votre commande</h3>
        <p style="font-size: 1.5rem; font-weight: 700; color: var(--primary-color);">
            Numéro de commande : #<?= htmlspecialchars($orderId) ?>
        </p>
        <p class="text-secondary">
            Vous recevrez un email de confirmation à l'adresse :
            <strong><?= htmlspecialchars($_SESSION['user']['email'] ?? '') ?></strong>
        </p>
    </div>
    <?php endif; ?>
    
    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
        <a href="orders" class="btn btn-primary btn-lg">
            📦 Voir mes commandes
        </a>
        <a href="./" class="btn btn-outline btn-lg">
            🛍️ Continuer mes achats
        </a>
    </div>
    
    <div style="margin-top: 3rem; padding: 2rem; background-color: var(--bg-secondary); border-radius: var(--border-radius-lg); max-width: 600px; margin-left: auto; margin-right: auto;">
        <h4 style="margin-bottom: 1rem;">📦 Que se passe-t-il maintenant ?</h4>
        <ul style="list-style: none; padding: 0; text-align: left;">
            <li style="padding: 0.75rem 0; border-bottom: 1px solid var(--border-color);">
                ✓ Vous recevrez un email de confirmation
            </li>
            <li style="padding: 0.75rem 0; border-bottom: 1px solid var(--border-color);">
                ✓ Votre commande sera préparée sous 24-48h
            </li>
            <li style="padding: 0.75rem 0; border-bottom: 1px solid var(--border-color);">
                ✓ Vous serez informé de l'expédition
            </li>
            <li style="padding: 0.75rem 0;">
                ✓ Livraison à l'adresse indiquée
            </li>
        </ul>
    </div>
    
</div>
