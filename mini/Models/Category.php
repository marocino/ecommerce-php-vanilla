<?php

namespace Mini\Models;

use Mini\Core\Database;
use PDO;

class Category
{
    public static function findAll()
    {
        $pdo = Database::getPDO();
        $stmt = $pdo->query("SELECT * FROM categorie ORDER BY nom ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find(int $id)
    {
        $pdo = Database::getPDO();
        $stmt = $pdo->prepare("SELECT * FROM categorie WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function findAllWithProductCount()
    {
        $pdo = Database::getPDO();
        $sql = "SELECT c.*, COUNT(p.id) as nb_produits 
                FROM categorie c 
                LEFT JOIN produit p ON c.id = p.categorie_id 
                GROUP BY c.id 
                ORDER BY c.nom ASC";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
