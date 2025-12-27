<?php

declare(strict_types=1);

namespace Mini\Controllers;

use Mini\Core\Controller;
use Mini\Models\User;

class AuthController extends Controller
{
    // ============================================================
    // PARTIE INSCRIPTION (REGISTER)
    // ============================================================

    // 1. Affiche le formulaire d'inscription
    public function register(): void
    {
        $this->render('auth/register', [
            'title' => 'Inscription'
        ]);
    }

    // 2. Traite le formulaire d'inscription
    public function registerPost(): void
    {
        // Récupération et nettoyage des données
        $nom = htmlspecialchars($_POST['nom'] ?? '');
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';

        // Validation basique
        if (empty($nom) || empty($email) || empty($password)) {
            die("Erreur : Tous les champs sont obligatoires.");
        }

        // Vérifier si l'email existe déjà
        if (User::findByEmail($email)) {
            die("Erreur : Cet email est déjà utilisé ! <a href='login'>Se connecter</a>");
        }

        // Création de l'objet User
        $user = new User();
        $user->setNom($nom);
        $user->setEmail($email);
        
        // Hachage du mot de passe (Sécurité)
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $user->setMotDePasse($hashedPassword);

        // Sauvegarde en BDD
        if ($user->save()) {
            // Succès : redirection vers la page de connexion (ou accueil)
            header('Location: ./login'); 
            exit;
        } else {
            die("Erreur technique lors de l'enregistrement.");
        }
    }

    // ============================================================
    // PARTIE CONNEXION (LOGIN) - C'est ici que j'ai ajouté le code
    // ============================================================

    // 3. Affiche le formulaire de connexion
    public function login(): void
    {
        $this->render('auth/login', [
            'title' => 'Se connecter'
        ]);
    }

    // 4. Traite le formulaire de connexion
    public function loginPost(): void
    {
        // Récupération
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';

        // On cherche l'utilisateur en base de données
        // (Note : findByEmail retourne un tableau associatif ou false)
        $userArray = User::findByEmail($email);

        // Vérification :
        // 1. Est-ce que l'utilisateur existe ? ($userArray n'est pas false)
        // 2. Est-ce que le mot de passe correspond au hachage ? (password_verify)
        if ($userArray && password_verify($password, $userArray['mot_de_passe'])) {
            
            // SUCCÈS : On remplit la session
            // On ne stocke jamais le mot de passe en session !
            $_SESSION['user'] = [
                'id'    => $userArray['id'],
                'nom'   => $userArray['nom'],
                'email' => $userArray['email'],
                'role'  => $userArray['role']
            ];

            // Redirection vers l'accueil
            header('Location: ./');
            exit;

        } else {
            // ÉCHEC
            die("Identifiants incorrects (Email ou mot de passe invalide). <a href='login'>Réessayer</a>");
        }
    }

    // ============================================================
    // PARTIE DÉCONNEXION (LOGOUT)
    // ============================================================

    public function logout(): void
    {
        // On détruit la session pour déconnecter l'utilisateur
        session_destroy();
        
        // On redirige vers l'accueil
        header('Location: ./');
        exit;
    }
}