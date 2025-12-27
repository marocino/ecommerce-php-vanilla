<?php

declare(strict_types=1);

session_start();

// 1. CONFIGURATION DEBUG
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// 2. AUTOLOAD
// On remonte d'un niveau pour trouver le vendor
$autoloadPath = dirname(__DIR__) . '/vendor/autoload.php';

if (!file_exists($autoloadPath)) {
    die("❌ ERREUR : Fais 'composer install' dans le terminal.");
}
require $autoloadPath;

use Mini\Controllers\OrderController;
use Mini\Controllers\CartController;
use Mini\Controllers\ProductController;
use Mini\Controllers\AuthController;
use Mini\Core;
use Mini\Core\Database;
use Mini\Core\Router;
use Mini\Controllers\HomeController;

// 3. TEST VISUEL (Pour confirmer que tout marche)
echo "<div style='font-family:sans-serif; background:#e8f5e9; color:#2e7d32; padding:10px; border-bottom:2px solid #2e7d32;'>";
try {
    Database::getPDO();
    echo "<strong>✅ État système :</strong> Base de données connectée & Routeur actif.";
} catch (\Throwable $e) {
    echo "<strong>❌ Erreur BDD :</strong> " . $e->getMessage();
}
echo "</div>";

// ============================================================
// 4. ROUTAGE (SPÉCIAL SOUS-DOSSIER)
// ============================================================

$routes = [
    // Route Accueil
    ['GET', '/', [HomeController::class, 'index']],
    
    // Ajoute tes futures routes ici
    // ['GET', '/product', [ProductController::class, 'show']], 

    ['GET', '/orders', [OrderController::class, 'history']],
    ['GET', '/cart', [CartController::class, 'index']],       // Voir le panier
    ['POST', '/cart/add', [CartController::class, 'add']],    // Traitement formulaire ajout
    ['GET', '/cart/clear', [CartController::class, 'clear']], // Vider le panier
    ['GET', '/login', [AuthController::class, 'login']],
    ['POST', '/login', [AuthController::class, 'loginPost']],
    ['GET', '/logout', [AuthController::class, 'logout']],
    ['GET', '/register', [AuthController::class, 'register']],
    ['POST', '/register', [AuthController::class, 'registerPost']],
    ['GET', '/product', [ProductController::class, 'show']],
    ['GET', '/order/add', [OrderController::class, 'add']],
];

try {
    $router = new Router($routes);

    // --- LE CORRECTIF EST ICI ---
    
    // 1. On récupère l'URL demandée (ex: /ecom/public/)
    $uri = $_SERVER['REQUEST_URI'];
    
    // 2. On récupère le dossier où se trouve le script (ex: /ecom/public)
    $scriptDir = dirname($_SERVER['SCRIPT_NAME']);
    
    // Correction pour Windows (remplace les antislashs \ par des slashs /)
    $scriptDir = str_replace('\\', '/', $scriptDir);
    
    // 3. On enlève le nom du dossier de l'URL pour simuler qu'on est à la racine
    if (strpos($uri, $scriptDir) === 0) {
        $uri = substr($uri, strlen($scriptDir));
    }
    
    // 4. Si l'URI est vide après nettoyage, c'est la racine '/'
    if ($uri === '' || $uri === false) {
        $uri = '/';
    }
    
    // ----------------------------

    // On lance le routeur avec l'URL nettoyée
    $router->dispatch($_SERVER['REQUEST_METHOD'], $uri);

} catch (\Throwable $e) {
    echo "<h2 style='color:red; font-family:sans-serif;'>Erreur Fatale</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}