<?php

declare(strict_types=1);

namespace Mini\Controllers;

use Mini\Core\Controller;
use Mini\Models\Product;
use Mini\Models\Category; // Indispensable pour la liste déroulante des filtres

final class HomeController extends Controller
{
    /**
     * Affiche la page d'accueil avec la liste des produits (filtrés ou non)
     */
    public function index(): void
    {
        // ============================================================
        // 1. RÉCUPÉRATION ET NETTOYAGE DES FILTRES (URL)
        // ============================================================
        // On vérifie si l'utilisateur a envoyé des paramètres via l'URL (ex: ?cat=1&min=10)
        // filter_input renvoie NULL si le paramètre n'existe pas, ou FALSE si invalide.
        
        $categoryId = filter_input(INPUT_GET, 'cat', FILTER_VALIDATE_INT);
        $minPrice   = filter_input(INPUT_GET, 'min', FILTER_VALIDATE_FLOAT);
        $maxPrice   = filter_input(INPUT_GET, 'max', FILTER_VALIDATE_FLOAT);

        // Si le champ est vide, filter_input renvoie FALSE. 
        // On le force à NULL pour que le modèle l'accepte.
        if ($categoryId === false) $categoryId = null;
        if ($minPrice === false)   $minPrice = null;
        if ($maxPrice === false)   $maxPrice = null;

        // ============================================================
        // 2. RÉCUPÉRATION DES DONNÉES (MODÈLES)
        // ============================================================
        
        // A. Récupérer les produits en appliquant les filtres
        // (Si les variables sont nulles, la méthode findAll renverra tout)
        $productModel = new Product();
        $products = $productModel->findAll($categoryId, $minPrice, $maxPrice);

        // B. Récupérer la liste des catégories pour le formulaire de filtre
        // (Méthode statique qu'on a créée dans Category.php)
        $categories = Category::findAll();

        // ============================================================
        // 3. ENVOI À LA VUE
        // ============================================================
        
        $this->render('home/index', [
            'title'      => 'Accueil - E-Shop',
            'products'   => $products,   // La liste des produits trouvés
            'categories' => $categories, // La liste des catégories pour le <select>
            
            // On renvoie les filtres actuels pour pré-remplir les champs du formulaire
            // (Pour que l'utilisateur voie ce qu'il a cherché)
            'filters'    => [
                'cat' => $categoryId,
                'min' => $minPrice,
                'max' => $maxPrice
            ]
        ]);
    }
}