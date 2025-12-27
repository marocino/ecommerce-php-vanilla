<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'E-Commerce') ?> - Mon E-Shop</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-brand">
                <a href="./">🛒 Mon E-Shop</a>
            </div>

            <div class="navbar-menu">
                <?php if (isset($_SESSION['user'])): ?>
                    <span class="navbar-user">
                        👋 Bonjour, <?= htmlspecialchars($_SESSION['user']['nom']) ?>
                    </span>
                    
                    <a href="cart" class="navbar-link">🛒 Mon Panier</a>
                    <a href="orders" class="navbar-link">📦 Mes Commandes</a>
                    <a href="logout" class="btn btn-danger btn-sm">Se déconnecter</a>

                <?php else: ?>
                    <a href="login" class="navbar-link">Se connecter</a>
                    <a href="register" class="btn btn-secondary btn-sm">Créer un compte</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main>
        <div class="container">
            <?= $content ?>
        </div>
    </main>

    <footer class="footer">
        <div class="footer-container">
            <p>&copy; <?= date('Y') ?> Mon E-Shop - Tous droits réservés</p>
            <p>Projet E-Commerce PHP Vanilla</p>
        </div>
    </footer>
</body>
</html>
