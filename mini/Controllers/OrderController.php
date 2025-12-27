<?php

declare(strict_types=1);

namespace Mini\Controllers;

use Mini\Core\Controller;
use Mini\Models\Order;
use Mini\Models\Product;

class OrderController extends Controller
{
    /**
     * TRAITEMENT DE LA COMMANDE
     */
    public function add(): void
    {
        // 1. Sécurité : Est-ce que l'utilisateur est connecté ?
        if (!isset($_SESSION['user'])) {
            header('Location: ../login');
            exit;
        }

        // 2. Est-ce que le panier est vide ?
        if (empty($_SESSION['panier'])) {
            header('Location: ../cart');
            exit;
        }

        // 3. Re-calculer le total et préparer les données (Sécurité prix)
        $productModel = new Product();
        $cartItems = [];
        $totalGeneral = 0;

        foreach ($_SESSION['panier'] as $id => $qty) {
            $product = $productModel->find($id);
            if ($product) {
                $totalLigne = $product['prix'] * $qty;
                $totalGeneral += $totalLigne;
                
                $cartItems[] = [
                    'product' => $product,
                    'qty' => $qty
                ];
            }
        }

        // 4. Sauvegarder la commande via le Modèle
        $orderModel = new Order();
        // CORRECTION : On force la conversion en entier avec (int)
        $userId = (int) $_SESSION['user']['id'];
        
        $orderId = $orderModel->create($userId, $totalGeneral, $cartItems);

        if ($orderId) {
            // SUCCÈS : On vide le panier
            unset($_SESSION['panier']);
            
            // On affiche la page de succès
            $this->render('order/success', [
                'title' => 'Commande validée',
                'orderId' => $orderId
            ]);
        } else {
            die("Erreur lors de l'enregistrement de la commande.");
        }
    }
    /**
     * HISTORIQUE DES COMMANDES
     */
    public function history(): void
    {
        // 1. Sécurité : Il faut être connecté
        if (!isset($_SESSION['user'])) {
            header('Location: ../login');
            exit;
        }

        // 2. Récupérer l'ID
        $userId = (int) $_SESSION['user']['id'];

        // 3. Chercher les commandes
        $orderModel = new Order();
        $orders = $orderModel->findAllByUserId($userId);

        // 4. Afficher la vue
        $this->render('order/history', [
            'title' => 'Mes Commandes',
            'orders' => $orders
        ]);
    }
}