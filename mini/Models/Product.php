<?php

namespace Mini\Models;

use Mini\Core\Database;
use PDO;

class Product
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = Database::getPDO();
    }

    public function findAll(?int $categoryId = null, ?float $minPrice = null, ?float $maxPrice = null)
    {
        $sql = "SELECT p.*, c.nom as categorie_nom 
                FROM produit p 
                LEFT JOIN categorie c ON p.categorie_id = c.id 
                WHERE 1=1"; 
        $params = [];

        if ($categoryId) {
            $sql .= " AND p.categorie_id = :cat_id";
            $params['cat_id'] = $categoryId;
        }

        if ($minPrice !== null && $minPrice > 0) {
            $sql .= " AND p.prix >= :min_price";
            $params['min_price'] = $minPrice;
        }

        if ($maxPrice !== null && $maxPrice > 0) {
            $sql .= " AND p.prix <= :max_price";
            $params['max_price'] = $maxPrice;
        }

        $sql .= " ORDER BY p.created_at DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id)
    {
        $sql = "SELECT p.*, c.nom as categorie_nom 
                FROM produit p 
                LEFT JOIN categorie c ON p.categorie_id = c.id 
                WHERE p.id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findByCategory(int $categoryId)
    {
        $sql = "SELECT p.*, c.nom as categorie_nom 
                FROM produit p 
                LEFT JOIN categorie c ON p.categorie_id = c.id 
                WHERE p.categorie_id = :cat_id 
                ORDER BY p.nom ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['cat_id' => $categoryId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function hasStock(int $productId, int $quantity): bool
    {
        $sql = "SELECT stock FROM produit WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $productId]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        return $product && $product['stock'] >= $quantity;
    }

    public function decrementStock(int $productId, int $quantity): bool
    {
        $sql = "UPDATE produit SET stock = stock - :qty WHERE id = :id AND stock >= :qty";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['qty' => $quantity, 'id' => $productId]);
    }

    public function incrementStock(int $productId, int $quantity): bool
    {
        $sql = "UPDATE produit SET stock = stock + :qty WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['qty' => $quantity, 'id' => $productId]);
    }
}
