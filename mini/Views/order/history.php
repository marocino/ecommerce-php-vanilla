<h1>📦 Mes Commandes</h1>

<?php if (empty($orders)): ?>
    
    <div class="cart-empty">
        <div class="cart-empty-icon">📦</div>
        <h2>Vous n'avez pas encore de commandes</h2>
        <p>Commandez vos produits préférés et retrouvez-les ici !</p>
        <a href="./" class="btn btn-primary btn-lg mt-3">
            Découvrir nos produits
        </a>
    </div>

<?php else: ?>

    <div class="mb-3">
        <a href="./" class="btn btn-outline">← Continuer mes achats</a>
    </div>

    <?php foreach ($orders as $order): ?>
    <div class="order-card">
        
        <!-- En-tête de la commande -->
        <div class="order-header">
            <div>
                <div class="order-number">
                    Commande #<?= htmlspecialchars($order['id']) ?>
                </div>
                <small class="text-secondary">
                    <?= date('d/m/Y à H:i', strtotime($order['date'])) ?>
                </small>
            </div>
            
            <div class="order-status <?= htmlspecialchars($order['statut']) ?>">
                <?php
                $statuts = [
                    'en_attente' => '⏳ En attente',
                    'validee' => '✓ Validée',
                    'expediee' => '🚚 Expédiée',
                    'livree' => '✓ Livrée',
                    'annulee' => '✗ Annulée'
                ];
                echo $statuts[$order['statut']] ?? htmlspecialchars($order['statut']);
                ?>
            </div>
        </div>
        
        <!-- Items de la commande -->
        <?php 
        $orderModel = new \Mini\Models\Order();
        $items = $orderModel->getOrderItems($order['id']);
        ?>
        
        <?php if (!empty($items)): ?>
            <div class="order-items">
                <h4 style="margin-bottom: 1rem; font-size: 1rem;">Articles commandés :</h4>
                <?php foreach ($items as $item): ?>
                <div class="order-item">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <?php if (!empty($item['image_url'])): ?>
                            <img src="<?= htmlspecialchars($item['image_url']) ?>" 
                                 alt="<?= htmlspecialchars($item['produit_nom']) ?>" 
                                 style="width: 50px; height: 50px; object-fit: cover; border-radius: 0.25rem;">
                        <?php endif; ?>
                        <span>
                            <strong><?= htmlspecialchars($item['produit_nom']) ?></strong>
                            <small class="text-secondary" style="display: block;">
                                Quantité: <?= $item['quantite'] ?>
                            </small>
                        </span>
                    </div>
                    <span>
                        <?= number_format($item['prix_unitaire'] * $item['quantite'], 2, ',', ' ') ?> €
                    </span>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <!-- Pied de la commande -->
        <div class="order-footer">
            <div>
                <?php if ($order['statut'] === 'en_attente'): ?>
                    <form action="order-cancel" method="POST" style="display: inline;">
                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir annuler cette commande ?')">
                            Annuler la commande
                        </button>
                    </form>
                <?php endif; ?>
            </div>
            
            <div class="order-total">
                Total: <?= number_format((float)$order['total'], 2, ',', ' ') ?> €
            </div>
        </div>
    </div>
    <?php endforeach; ?>

<?php endif; ?>
