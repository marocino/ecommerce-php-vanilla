<h1>🛒 Mon Panier</h1>

<?php if (empty($cart)): ?>
    
    <div class="cart-empty">
        <div class="cart-empty-icon">🛒</div>
        <h2>Votre panier est vide</h2>
        <p>Découvrez nos produits et ajoutez-les à votre panier !</p>
        <a href="./" class="btn btn-primary btn-lg mt-3">
            Continuer mes achats
        </a>
    </div>

<?php else: ?>

    <?php if (isset($success)): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <div class="mb-3">
        <a href="./" class="btn btn-outline">← Continuer mes achats</a>
    </div>

    <!-- Table du panier -->
    <table class="cart-table">
        <thead>
            <tr>
                <th>Produit</th>
                <th>Prix unitaire</th>
                <th>Quantité</th>
                <th>Total</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cart as $item): ?>
            <tr>
                <td>
                    <div class="cart-product-info">
                        <?php if (!empty($item['product']['image_url'])): ?>
                            <img src="<?= htmlspecialchars($item['product']['image_url']) ?>" 
                                 alt="<?= htmlspecialchars($item['product']['nom']) ?>" 
                                 class="cart-product-image">
                        <?php else: ?>
                            <div class="cart-product-image" style="display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; font-size: 2rem;">
                                📦
                            </div>
                        <?php endif; ?>
                        
                        <div>
                            <div class="cart-product-name">
                                <?= htmlspecialchars($item['product']['nom']) ?>
                            </div>
                            <?php if (isset($item['product']['categorie_nom'])): ?>
                                <small class="text-secondary">
                                    <?= htmlspecialchars($item['product']['categorie_nom']) ?>
                                </small>
                            <?php endif; ?>
                        </div>
                    </div>
                </td>
                
                <td>
                    <strong><?= number_format((float)$item['product']['prix'], 2, ',', ' ') ?> €</strong>
                </td>
                
                <td>
                    <div class="cart-quantity">
                        <form action="cart-update" method="POST" style="display: flex; align-items: center; gap: 0.5rem;">
                            <input type="hidden" name="product_id" value="<?= $item['product']['id'] ?>">
                            <input type="hidden" name="action" value="decrease">
                            <button type="submit" class="cart-quantity-btn" <?= $item['qty'] <= 1 ? 'disabled' : '' ?>>
                                −
                            </button>
                        </form>
                        
                        <span class="cart-quantity-value"><?= $item['qty'] ?></span>
                        
                        <form action="cart-update" method="POST" style="display: flex; align-items: center; gap: 0.5rem;">
                            <input type="hidden" name="product_id" value="<?= $item['product']['id'] ?>">
                            <input type="hidden" name="action" value="increase">
                            <button type="submit" class="cart-quantity-btn" <?= $item['qty'] >= $item['product']['stock'] ? 'disabled' : '' ?>>
                                +
                            </button>
                        </form>
                    </div>
                    <?php if ($item['qty'] >= $item['product']['stock']): ?>
                        <small class="text-secondary">Stock max atteint</small>
                    <?php endif; ?>
                </td>
                
                <td>
                    <strong style="color: var(--secondary-color); font-size: 1.125rem;">
                        <?= number_format($item['product']['prix'] * $item['qty'], 2, ',', ' ') ?> €
                    </strong>
                </td>
                
                <td>
                    <form action="cart-remove" method="POST">
                        <input type="hidden" name="product_id" value="<?= $item['product']['id'] ?>">
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cet article du panier ?')">
                            🗑️ Retirer
                        </button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Récapitulatif -->
    <div class="cart-summary">
        <h3 style="margin-bottom: 1.5rem;">Récapitulatif</h3>
        
        <div class="cart-summary-row">
            <span>Sous-total</span>
            <strong><?= number_format($total, 2, ',', ' ') ?> €</strong>
        </div>
        
        <div class="cart-summary-row">
            <span>Livraison</span>
            <strong>
                <?= $total >= 50 ? 'GRATUITE 🎉' : number_format(4.99, 2, ',', ' ') . ' €' ?>
            </strong>
        </div>
        
        <?php if ($total < 50): ?>
            <small class="text-secondary" style="display: block; margin-top: 0.5rem;">
                Plus que <?= number_format(50 - $total, 2, ',', ' ') ?> € pour la livraison gratuite !
            </small>
        <?php endif; ?>
        
        <div class="cart-summary-row">
            <span>Total</span>
            <strong><?= number_format($total + ($total >= 50 ? 0 : 4.99), 2, ',', ' ') ?> €</strong>
        </div>
        
        <form action="order-validate" method="POST" style="margin-top: 1.5rem;">
            <button type="submit" class="btn btn-secondary btn-block btn-lg">
                ✓ Valider la commande
            </button>
        </form>
    </div>

<?php endif; ?>
