<?php

namespace Mini\Models;

use Mini\Core\Database;
use PDO;

class User
{
    private $id;
    private $nom;
    private $email;
    private $mot_de_passe;
    private $adresse;
    private $role;

    public function setId($id) { $this->id = $id; return $this; }
    public function getId() { return $this->id; }

    public function setNom($nom) { $this->nom = $nom; return $this; }
    public function getNom() { return $this->nom; }

    public function setEmail($email) { $this->email = $email; return $this; }
    public function getEmail() { return $this->email; }

    public function setMotDePasse($mdp) { $this->mot_de_passe = $mdp; return $this; }
    public function getMotDePasse() { return $this->mot_de_passe; }

    public function setAdresse($adresse) { $this->adresse = $adresse; return $this; }
    public function getAdresse() { return $this->adresse; }

    public function setRole($role) { $this->role = $role; return $this; }
    public function getRole() { return $this->role; }

    public static function findByEmail($email)
    {
        $pdo = Database::getPDO();
        $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function findById($id)
    {
        $pdo = Database::getPDO();
        $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function save()
    {
        $pdo = Database::getPDO();
        
        if (empty($this->role)) {
            $this->role = 'client';
        }

        $sql = "INSERT INTO utilisateur (nom, email, mot_de_passe, adresse, role) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        
        return $stmt->execute([
            $this->nom, 
            $this->email, 
            $this->mot_de_passe, 
            $this->adresse,
            $this->role
        ]);
    }

    public function update()
    {
        $pdo = Database::getPDO();
        $sql = "UPDATE utilisateur SET nom = ?, email = ?, adresse = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$this->nom, $this->email, $this->adresse, $this->id]);
    }

    public static function findAll()
    {
        $pdo = Database::getPDO();
        $stmt = $pdo->query("SELECT * FROM utilisateur ORDER BY nom ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
