<h1 class="text-center"><?= htmlspecialchars($title ?? 'Boutique') ?></h1>

<!-- Filtres -->
<div class="filter-section">
    <form action="" method="GET" class="filter-form">
        
        <div class="filter-group">
            <label for="cat">Catégorie</label>
            <select name="cat" id="cat">
                <option value="">Toutes les catégories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($filters['cat'] == $cat['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="filter-group">
            <label for="min">Prix Min (€)</label>
            <input type="number" name="min" id="min" value="<?= $filters['min'] ?>" placeholder="0" min="0" step="0.01">
        </div>

        <div class="filter-group">
            <label for="max">Prix Max (€)</label>
            <input type="number" name="max" id="max" value="<?= $filters['max'] ?>" placeholder="Max" min="0" step="0.01">
        </div>

        <div class="filter-group">
            <button type="submit" class="btn btn-primary">
                🔍 Filtrer
            </button>
        </div>

        <div class="filter-group">
            <a href="./" class="filter-reset">
                ↺ Réinitialiser
            </a>
        </div>
    </form>
</div>

<!-- Grille de produits -->
<?php if (empty($products)): ?>
    <div class="text-center mt-4">
        <div class="alert alert-warning">
            <h3>⚠️ Aucun produit trouvé</h3>
            <p>Aucun produit ne correspond à vos critères de recherche.</p>
            <a href="./" class="btn btn-primary mt-2">Voir tous les produits</a>
        </div>
    </div>
<?php else: ?>
    
    <div class="products-grid">
        <?php foreach ($products as $product): ?>
            <div class="product-card fade-in">
                
                <?php if (!empty($product['image_url'])): ?>
                    <img src="<?= htmlspecialchars($product['image_url']) ?>" 
                         alt="<?= htmlspecialchars($product['nom']) ?>" 
                         class="product-image"
                         loading="lazy">
                <?php else: ?>
                    <div class="product-image" style="display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; font-size: 3rem;">
                        📦
                    </div>
                <?php endif; ?>
                
                <div class="product-content">
                    <h3 class="product-title">
                        <?= htmlspecialchars($product['nom']) ?>
                    </h3>
                    
                    <?php if (!empty($product['description'])): ?>
                        <p class="product-description">
                            <?= htmlspecialchars(substr($product['description'], 0, 100)) ?>
                            <?= strlen($product['description']) > 100 ? '...' : '' ?>
                        </p>
                    <?php endif; ?>
                    
                    <?php if (isset($product['categorie_nom'])): ?>
                        <p class="badge badge-primary mb-2">
                            <?= htmlspecialchars($product['categorie_nom']) ?>
                        </p>
                    <?php endif; ?>
                    
                    <div class="product-footer">
                        <div>
                            <div class="product-price">
                                <?= number_format((float)$product['prix'], 2, ',', ' ') ?> €
                            </div>
                            <?php 
                            $stock = (int)$product['stock'];
                            if ($stock > 10): 
                            ?>
                                <div class="product-stock in-stock">
                                    ✓ En stock
                                </div>
                            <?php elseif ($stock > 0): ?>
                                <div class="product-stock low-stock">
                                    ⚠️ Stock limité (<?= $stock ?>)
                                </div>
                            <?php else: ?>
                                <div class="product-stock out-of-stock">
                                    ✗ Rupture de stock
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <a href="product?id=<?= $product['id'] ?>" class="btn btn-primary">
                            Voir détails
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

<?php endif; ?>
