<?php

namespace Mini\Models;

use Mini\Core\Database;
use PDO;
use Exception;

class Order
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = Database::getPDO();
    }

    public function create(int $userId, float $total, array $cartItems)
    {
        try {
            $this->pdo->beginTransaction();

            $sql = "INSERT INTO commande (utilisateur_id, total, date, statut) 
                    VALUES (:uid, :total, NOW(), 'en_attente')";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['uid' => $userId, 'total' => $total]);

            $commandeId = $this->pdo->lastInsertId();

            $sqlItem = "INSERT INTO order_item (commande_id, produit_id, quantite, prix_unitaire) 
                        VALUES (:cid, :pid, :qty, :prix)";
            $stmtItem = $this->pdo->prepare($sqlItem);

            $sqlStock = "UPDATE produit SET stock = stock - :qty WHERE id = :pid AND stock >= :qty";
            $stmtStock = $this->pdo->prepare($sqlStock);

            foreach ($cartItems as $item) {
                $checkStock = $this->pdo->prepare("SELECT stock FROM produit WHERE id = :pid");
                $checkStock->execute(['pid' => $item['product']['id']]);
                $productStock = $checkStock->fetch(PDO::FETCH_ASSOC);

                if (!$productStock || $productStock['stock'] < $item['qty']) {
                    throw new Exception("Stock insuffisant pour le produit ID: " . $item['product']['id']);
                }

                $stmtItem->execute([
                    'cid' => $commandeId,
                    'pid' => $item['product']['id'],
                    'qty' => $item['qty'],
                    'prix' => $item['product']['prix']
                ]);

                $result = $stmtStock->execute([
                    'qty' => $item['qty'],
                    'pid' => $item['product']['id']
                ]);

                if (!$result) {
                    throw new Exception("Erreur lors de la mise à jour du stock");
                }
            }

            $this->pdo->commit();
            return $commandeId;

        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Erreur création commande: " . $e->getMessage());
            return false;
        }
    }

    public function findAllByUserId(int $userId): array
    {
        $sql = "SELECT * FROM commande WHERE utilisateur_id = :uid ORDER BY date DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id)
    {
        $sql = "SELECT c.*, u.nom as utilisateur_nom, u.email as utilisateur_email 
                FROM commande c 
                LEFT JOIN utilisateur u ON c.utilisateur_id = u.id 
                WHERE c.id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getOrderItems(int $commandeId): array
    {
        $sql = "SELECT oi.*, p.nom as produit_nom, p.image_url 
                FROM order_item oi 
                LEFT JOIN produit p ON oi.produit_id = p.id 
                WHERE oi.commande_id = :cid";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['cid' => $commandeId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus(int $id, string $statut): bool
    {
        $sql = "UPDATE commande SET statut = :statut WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['statut' => $statut, 'id' => $id]);
    }

    public function cancel(int $id): bool
    {
        try {
            $this->pdo->beginTransaction();

            $items = $this->getOrderItems($id);

            $sqlStock = "UPDATE produit SET stock = stock + :qty WHERE id = :pid";
            $stmtStock = $this->pdo->prepare($sqlStock);

            foreach ($items as $item) {
                $stmtStock->execute([
                    'qty' => $item['quantite'],
                    'pid' => $item['produit_id']
                ]);
            }

            $this->updateStatus($id, 'annulee');

            $this->pdo->commit();
            return true;

        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Erreur annulation commande: " . $e->getMessage());
            return false;
        }
    }
}
