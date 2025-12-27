# 🛒 Projet E-Commerce PHP Vanilla

Application web d'e-commerce complète développée en **PHP pur** (sans framework) avec une base de données **MySQL**.

## 📋 Table des matières

- [Fonctionnalités](#-fonctionnalités)
- [Technologies utilisées](#-technologies-utilisées)
- [Prérequis](#-prérequis)
- [Installation](#-installation)
- [Configuration](#-configuration)
- [Structure du projet](#-structure-du-projet)
- [Utilisation](#-utilisation)
- [Comptes de test](#-comptes-de-test)
- [Captures d'écran](#-captures-décran)

## ✨ Fonctionnalités

### Fonctionnalités principales

- ✅ **Page d'accueil** avec liste de produits
- ✅ **Page détail produit** avec informations complètes
- ✅ **Système de panier** complet (ajout, modification, suppression)
- ✅ **Authentification utilisateur** (inscription + connexion)
- ✅ **Passage de commande** avec validation du panier
- ✅ **Historique des commandes** dans l'espace client
- ✅ **Gestion du stock** automatique
- ✅ **Filtrage des produits** (catégories, prix min/max)
- ✅ **Interface responsive** adaptée mobile/tablette/desktop

### Fonctionnalités techniques

- Architecture **MVC** (Model-View-Controller)
- Utilisation de **PDO** pour la sécurité (requêtes préparées)
- **Sessions PHP** pour l'authentification et le panier
- **Transactions SQL** pour garantir l'intégrité des commandes
- Hachage sécurisé des mots de passe avec **password_hash()**
- Validation des données côté serveur
- Protection contre les injections SQL et XSS
- Design moderne avec **CSS3** et animations

## 🛠 Technologies utilisées

- **PHP 7.4+** (PHP pur, sans framework)
- **MySQL 5.7+** ou **MariaDB 10.3+**
- **HTML5** / **CSS3**
- **PDO** (PHP Data Objects)
- Architecture **MVC**

## 📦 Prérequis

Avant de commencer, assurez-vous d'avoir installé :

- **XAMPP**, **WAMP**, **MAMP** ou **Laragon** (incluant PHP et MySQL)
  - Ou **PHP 7.4+** et **MySQL 5.7+** installés séparément
- Un navigateur web moderne
- Un éditeur de code (VS Code, PhpStorm, etc.)

### Vérifier les versions

```bash
php --version    # Doit être >= 7.4
mysql --version  # Doit être >= 5.7
```

## 🚀 Installation

### Étape 1 : Télécharger le projet

Téléchargez et extrayez le projet dans votre dossier web :

- **XAMPP** : `C:\xampp\htdocs\ecommerce`
- **WAMP** : `C:\wamp64\www\ecommerce`
- **MAMP** : `/Applications/MAMP/htdocs/ecommerce`
- **Laragon** : `C:\laragon\www\ecommerce`

### Étape 2 : Créer la base de données

1. Démarrez **Apache** et **MySQL** depuis votre stack (XAMPP/WAMP/etc.)

2. Ouvrez **phpMyAdmin** dans votre navigateur :
   ```
   http://localhost/phpmyadmin
   ```

3. Créez une nouvelle base de données :
   - Cliquez sur "Nouvelle base de données"
   - Nom : `ecommerce_projet`
   - Interclassement : `utf8mb4_unicode_ci`
   - Cliquez sur "Créer"

4. Sélectionnez la base de données `ecommerce_projet`

5. Allez dans l'onglet "SQL"

6. Copiez-collez le contenu du fichier `database/schema.sql` et exécutez-le

7. Ensuite, copiez-collez le contenu du fichier `database/fixtures.sql` et exécutez-le

✅ Votre base de données est maintenant créée et remplie avec des données de test !

### Étape 3 : Configuration

1. Ouvrez le fichier `mini/config.ini`

2. Vérifiez et modifiez si nécessaire les paramètres de connexion :

```ini
DB_NAME = "ecommerce_projet"
DB_HOST = "localhost"
DB_USERNAME = "root"
DB_PASSWORD = ""  ; Laissez vide pour XAMPP/WAMP par défaut
```

> **Note** : Sur MAMP, le mot de passe par défaut est souvent "root"

### Étape 4 : Lancer le projet

1. Assurez-vous qu'Apache et MySQL sont démarrés

2. Ouvrez votre navigateur et accédez à :
   ```
   http://localhost/ecommerce/public/
   ```

3. Vous devriez voir la page d'accueil avec la liste des produits ! 🎉

## ⚙️ Configuration

### Fichier de configuration : `mini/config.ini`

```ini
; Nom de la base de données
DB_NAME = "ecommerce_projet"

; Hôte (généralement localhost)
DB_HOST = "localhost"

; Nom d'utilisateur MySQL
DB_USERNAME = "root"

; Mot de passe MySQL
DB_PASSWORD = ""
```

### Structure de la base de données

La base de données contient 5 tables :

1. **utilisateur** : Gestion des utilisateurs (clients et admins)
2. **categorie** : Catégories de produits
3. **produit** : Catalogue de produits
4. **commande** : En-têtes des commandes
5. **order_item** : Lignes de commandes (détails)

## 📁 Structure du projet

```
ecommerce/
├── database/
│   ├── schema.sql          # Schéma de la base de données
│   └── fixtures.sql        # Données de test
├── mini/
│   ├── Core/               # Classes du framework maison
│   │   ├── Controller.php
│   │   ├── Database.php
│   │   ├── Model.php
│   │   └── Router.php
│   ├── Controllers/        # Contrôleurs de l'application
│   │   ├── AuthController.php
│   │   ├── CartController.php
│   │   ├── HomeController.php
│   │   ├── OrderController.php
│   │   └── ProductController.php
│   ├── Models/            # Modèles de données
│   │   ├── Category.php
│   │   ├── Order.php
│   │   ├── Product.php
│   │   └── User.php
│   ├── Views/             # Vues (templates HTML)
│   │   ├── auth/
│   │   │   ├── login.php
│   │   │   └── register.php
│   │   ├── cart/
│   │   │   └── index.php
│   │   ├── home/
│   │   │   └── index.php
│   │   ├── order/
│   │   │   ├── history.php
│   │   │   └── success.php
│   │   ├── product/
│   │   │   └── show.php
│   │   └── layout.php
│   └── config.ini         # Configuration de la BDD
└── public/
    ├── css/
    │   └── style.css      # Feuille de style principale
    ├── index.php          # Point d'entrée de l'application
    └── .htaccess          # Réécriture d'URL

```

### Architecture MVC

```
Utilisateur
    ↓
public/index.php (Point d'entrée)
    ↓
Router (Analyse l'URL)
    ↓
Controller (Traite la demande)
    ↓
Model (Accède aux données)
    ↓
View (Affiche le résultat)
    ↓
Utilisateur
```

## 🎯 Utilisation

### Naviguer sur le site

1. **Page d'accueil** : Voir tous les produits
2. **Filtrer** : Utilisez les filtres (catégorie, prix min/max)
3. **Détail produit** : Cliquez sur "Voir détails"
4. **Ajouter au panier** : Sélectionnez la quantité et ajoutez
5. **Panier** : Modifiez les quantités ou supprimez des articles
6. **Commander** : Validez votre panier
7. **Mes commandes** : Consultez l'historique

### Se connecter

1. Cliquez sur "Se connecter" dans la navigation
2. Utilisez un des comptes de test (voir ci-dessous)
3. Ou créez un nouveau compte avec "Créer un compte"

### Créer un compte

1. Cliquez sur "Créer un compte"
2. Remplissez le formulaire :
   - Nom complet
   - Email
   - Adresse de livraison
   - Mot de passe (minimum 6 caractères)
3. Cliquez sur "Créer mon compte"

### Passer une commande

1. **Connectez-vous** (obligatoire pour commander)
2. Ajoutez des produits à votre panier
3. Allez dans "Mon Panier"
4. Vérifiez les articles et quantités
5. Cliquez sur "Valider la commande"
6. Votre commande est enregistrée !

### Voir l'historique des commandes

1. Connectez-vous
2. Cliquez sur "📦 Mes Commandes"
3. Consultez vos commandes passées avec leur statut

## 👤 Comptes de test

### Compte client 1

- **Email** : `jean.dupont@test.com`
- **Mot de passe** : `password123`
- A déjà passé 2 commandes

### Compte client 2

- **Email** : `marie.martin@test.com`
- **Mot de passe** : `password123`
- A passé 1 commande

### Compte client 3

- **Email** : `pierre.durand@test.com`
- **Mot de passe** : `password123`
- A passé 1 commande

### Compte administrateur

- **Email** : `admin@test.com`
- **Mot de passe** : `password123`
- Rôle : admin

## 🎨 Fonctionnalités CSS

Le projet utilise un système CSS moderne avec :

- **Variables CSS** pour une personnalisation facile
- **Design responsive** (mobile, tablette, desktop)
- **Animations** et transitions fluides
- **Grid** et **Flexbox** pour les layouts
- **Composants réutilisables** (boutons, cartes, formulaires)
- **Dark mode ready** (variables de couleurs)

### Personnaliser les couleurs

Éditez le fichier `public/css/style.css` et modifiez les variables CSS :

```css
:root {
    --primary-color: #2563eb;      /* Bleu principal */
    --secondary-color: #10b981;    /* Vert secondaire */
    --danger-color: #dc2626;       /* Rouge pour les erreurs */
    /* ... autres couleurs ... */
}
```

## 🔒 Sécurité

Le projet implémente plusieurs mesures de sécurité :

- ✅ **Requêtes préparées PDO** (protection contre les injections SQL)
- ✅ **Hachage des mots de passe** avec `password_hash()`
- ✅ **Échappement des données** avec `htmlspecialchars()`
- ✅ **Sessions sécurisées** pour l'authentification
- ✅ **Validation des données** côté serveur
- ✅ **Transactions SQL** pour l'intégrité des données
- ✅ **Vérification du stock** avant commande
- ✅ **Protection CSRF** possible avec tokens (à implémenter si besoin)

## 📊 Base de données

### Schéma relationnel

```
utilisateur (1) ----< (*) commande (*) >---- (*) order_item (*) >---- (1) produit
                                                                             |
                                                                             |
                                                                        categorie
```

### Relations

- Un **utilisateur** peut avoir plusieurs **commandes**
- Une **commande** contient plusieurs **order_item** (lignes)
- Un **order_item** référence un **produit**
- Un **produit** appartient à une **catégorie**

## 🐛 Dépannage

### La page ne s'affiche pas

1. Vérifiez qu'Apache est démarré
2. Vérifiez l'URL : `http://localhost/ecommerce/public/`
3. Vérifiez les logs Apache (xampp/apache/logs/error.log)

### Erreur de connexion à la base de données

1. Vérifiez que MySQL est démarré
2. Vérifiez `mini/config.ini` (nom d'utilisateur, mot de passe)
3. Vérifiez que la base `ecommerce_projet` existe

### Les produits ne s'affichent pas

1. Vérifiez que vous avez exécuté `fixtures.sql`
2. Vérifiez dans phpMyAdmin que la table `produit` contient des données

### Erreur "Class not found"

1. Vérifiez que tous les fichiers sont bien présents
2. Vérifiez les namespaces dans les fichiers PHP
3. Videz le cache du navigateur

## 📝 TODO / Améliorations possibles

- [ ] Panel d'administration (CRUD produits, gestion commandes)
- [ ] Système de paiement (Stripe, PayPal)
- [ ] Envoi d'emails de confirmation
- [ ] Recherche de produits
- [ ] Système d'avis/notes sur les produits
- [ ] Système de favoris/wishlist
- [ ] Upload d'images produits
- [ ] Gestion des adresses multiples
- [ ] Export PDF des factures
- [ ] API REST pour mobile

## 👨‍💻 Développeur

Projet développé dans le cadre d'un TP E-Commerce PHP Vanilla.

## 📄 Licence

Ce projet est un projet éducatif libre d'utilisation.

---

**Bon développement ! 🚀**
