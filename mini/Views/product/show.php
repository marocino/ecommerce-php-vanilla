<?php if (!$product): ?>
    <div class="alert alert-error">
        <h3>❌ Produit introuvable</h3>
        <p>Le produit que vous recherchez n'existe pas ou a été supprimé.</p>
        <a href="./" class="btn btn-primary mt-2">Retour à la boutique</a>
    </div>
<?php else: ?>

<div class="mb-3">
    <a href="./" class="btn btn-outline">← Retour à la boutique</a>
</div>

<div class="product-detail">
    <div class="product-detail-container">
        
        <!-- Image du produit -->
        <div>
            <?php if (!empty($product['image_url'])): ?>
                <img src="<?= htmlspecialchars($product['image_url']) ?>" 
                     alt="<?= htmlspecialchars($product['nom']) ?>" 
                     class="product-detail-image">
            <?php else: ?>
                <div class="product-detail-image" style="display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; font-size: 6rem; min-height: 400px;">
                    📦
                </div>
            <?php endif; ?>
        </div>

        <!-- Informations du produit -->
        <div class="product-detail-info">
            
            <?php if (isset($product['categorie_nom'])): ?>
                <p class="badge badge-primary mb-2">
                    <?= htmlspecialchars($product['categorie_nom']) ?>
                </p>
            <?php endif; ?>
            
            <h1><?= htmlspecialchars($product['nom']) ?></h1>
            
            <div class="product-detail-price">
                <?= number_format((float)$product['prix'], 2, ',', ' ') ?> €
            </div>
            
            <?php 
            $stock = (int)$product['stock'];
            if ($stock > 10): 
            ?>
                <div class="badge badge-success">
                    ✓ En stock (<?= $stock ?> disponibles)
                </div>
            <?php elseif ($stock > 0): ?>
                <div class="badge badge-danger">
                    ⚠️ Stock limité - Plus que <?= $stock ?> en stock !
                </div>
            <?php else: ?>
                <div class="badge badge-danger">
                    ✗ Rupture de stock
                </div>
            <?php endif; ?>
            
            <?php if (!empty($product['description'])): ?>
                <div class="mt-4">
                    <h3>Description</h3>
                    <p style="line-height: 1.8; color: var(--text-secondary);">
                        <?= nl2br(htmlspecialchars($product['description'])) ?>
                    </p>
                </div>
            <?php endif; ?>
            
            <!-- Actions -->
            <?php if ($stock > 0): ?>
                <div class="product-detail-actions">
                    <form action="cart-add" method="POST" style="display: flex; gap: 1rem; align-items: center; width: 100%;">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        
                        <div class="form-group" style="margin: 0; flex: 1; max-width: 150px;">
                            <label for="qty" class="form-label">Quantité</label>
                            <input 
                                type="number" 
                                name="qty" 
                                id="qty" 
                                class="form-control" 
                                value="1" 
                                min="1" 
                                max="<?= $stock ?>"
                                required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg" style="flex: 1; margin-top: auto;">
                            🛒 Ajouter au panier
                        </button>
                    </form>
                </div>
            <?php else: ?>
                <div class="alert alert-warning mt-4">
                    <p>Ce produit est actuellement en rupture de stock. Revenez plus tard !</p>
                </div>
            <?php endif; ?>
            
            <!-- Informations supplémentaires -->
            <div class="mt-4" style="padding: 1.5rem; background-color: var(--bg-secondary); border-radius: var(--border-radius);">
                <h4 style="margin-bottom: 1rem;">📦 Informations de livraison</h4>
                <ul style="list-style: none; padding: 0; color: var(--text-secondary);">
                    <li style="padding: 0.5rem 0; border-bottom: 1px solid var(--border-color);">
                        ✓ Livraison gratuite dès 50€ d'achat
                    </li>
                    <li style="padding: 0.5rem 0; border-bottom: 1px solid var(--border-color);">
                        ✓ Expédition sous 24-48h
                    </li>
                    <li style="padding: 0.5rem 0; border-bottom: 1px solid var(--border-color);">
                        ✓ Retour gratuit sous 30 jours
                    </li>
                    <li style="padding: 0.5rem 0;">
                        ✓ Paiement sécurisé
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php endif; ?>
