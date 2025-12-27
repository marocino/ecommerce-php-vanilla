# 📚 Documentation Technique

## Architecture du projet

### Pattern MVC (Model-View-Controller)

```
┌─────────────┐
│   Browser   │
└──────┬──────┘
       │
       ▼
┌─────────────────────────────────────┐
│  public/index.php (Front Controller)│
└──────┬──────────────────────────────┘
       │
       ▼
┌─────────────────┐
│  Router         │ ◄── Analyse l'URL et route vers le bon contrôleur
└──────┬──────────┘
       │
       ▼
┌─────────────────┐
│  Controller     │ ◄── Gère la logique métier
└──────┬──────────┘
       │
       ├──► Model      ◄── Accède aux données (BDD)
       │
       └──► View       ◄── Génère le HTML
```

## Classes principales

### Core/Database.php

Classe Singleton pour la connexion à la base de données.

```php
$pdo = Database::getPDO(); // Retourne une instance PDO unique
```

### Core/Router.php

Gère le routage des URLs vers les contrôleurs.

**Routes disponibles :**
- `/` → HomeController::index()
- `/product?id=X` → ProductController::show()
- `/login` → AuthController::login()
- `/register` → AuthController::register()
- `/cart` → CartController::index()
- `/cart-add` → CartController::add()
- `/cart-update` → CartController::update()
- `/cart-remove` → CartController::remove()
- `/orders` → OrderController::history()
- `/order-validate` → OrderController::validate()
- `/order-cancel` → OrderController::cancel()
- `/logout` → AuthController::logout()

### Core/Controller.php

Classe de base pour tous les contrôleurs.

```php
protected function render($view, $data = [])
```
Méthode pour afficher une vue avec des données.

## Modèles

### User.php

Gère les utilisateurs (table `utilisateur`)

**Méthodes principales :**
- `findByEmail($email)` : Trouve un utilisateur par email
- `findById($id)` : Trouve un utilisateur par ID
- `save()` : Enregistre un nouvel utilisateur
- `update()` : Met à jour un utilisateur

### Product.php

Gère les produits (table `produit`)

**Méthodes principales :**
- `findAll($categoryId, $minPrice, $maxPrice)` : Récupère tous les produits avec filtres
- `find($id)` : Récupère un produit par ID
- `hasStock($productId, $quantity)` : Vérifie le stock
- `decrementStock($productId, $quantity)` : Décrémente le stock

### Category.php

Gère les catégories (table `categorie`)

**Méthodes principales :**
- `findAll()` : Récupère toutes les catégories
- `find($id)` : Récupère une catégorie par ID

### Order.php

Gère les commandes (tables `commande` et `order_item`)

**Méthodes principales :**
- `create($userId, $total, $cartItems)` : Crée une commande avec transaction
- `findAllByUserId($userId)` : Récupère l'historique des commandes
- `find($id)` : Récupère une commande par ID
- `getOrderItems($commandeId)` : Récupère les items d'une commande
- `updateStatus($id, $statut)` : Met à jour le statut
- `cancel($id)` : Annule une commande et remet le stock

## Contrôleurs

### HomeController.php

Affiche la page d'accueil avec la liste des produits.

**Actions :**
- `index()` : Affiche tous les produits avec filtres optionnels

### ProductController.php

Gère l'affichage des détails d'un produit.

**Actions :**
- `show()` : Affiche le détail d'un produit

### AuthController.php

Gère l'authentification des utilisateurs.

**Actions :**
- `login()` : Connexion
- `register()` : Inscription
- `logout()` : Déconnexion

### CartController.php

Gère le panier d'achat (stocké en session).

**Actions :**
- `index()` : Affiche le panier
- `add()` : Ajoute un produit au panier
- `update()` : Met à jour la quantité
- `remove()` : Supprime un produit du panier

**Structure du panier en session :**
```php
$_SESSION['cart'] = [
    [
        'product' => [...], // Données du produit
        'qty' => 2          // Quantité
    ],
    // ...
];
```

### OrderController.php

Gère les commandes.

**Actions :**
- `validate()` : Valide le panier et crée la commande
- `history()` : Affiche l'historique des commandes
- `cancel()` : Annule une commande

## Vues

Les vues sont organisées par contrôleur :

```
Views/
├── layout.php          # Template principal
├── auth/
│   ├── login.php
│   └── register.php
├── cart/
│   └── index.php
├── home/
│   └── index.php
├── order/
│   ├── history.php
│   └── success.php
└── product/
    └── show.php
```

### Layout

Le fichier `layout.php` est le template principal qui inclut :
- La navigation
- Le contenu de la page (`$content`)
- Le footer

### Variables disponibles dans les vues

Chaque vue reçoit des variables du contrôleur via la méthode `render()`.

**Exemple dans HomeController :**
```php
$this->render('home/index', [
    'title' => 'Boutique',
    'products' => $products,
    'categories' => $categories,
    'filters' => $filters
]);
```

## Base de données

### Schéma

```sql
utilisateur
├── id (PK)
├── nom
├── email (UNIQUE)
├── mot_de_passe
├── adresse
└── role

categorie
├── id (PK)
├── nom (UNIQUE)
└── description

produit
├── id (PK)
├── nom
├── description
├── prix
├── stock
├── image_url
└── categorie_id (FK)

commande
├── id (PK)
├── date
├── statut
├── total
└── utilisateur_id (FK)

order_item
├── id (PK)
├── quantite
├── prix_unitaire
├── commande_id (FK)
└── produit_id (FK)
```

### Contraintes

- **Clés étrangères avec CASCADE** pour les suppressions
- **Contraintes CHECK** sur les prix et stocks
- **Index** sur les colonnes fréquemment recherchées

## Sécurité

### Protection contre les injections SQL

Utilisation systématique de requêtes préparées PDO :

```php
$stmt = $pdo->prepare("SELECT * FROM produit WHERE id = :id");
$stmt->execute(['id' => $id]);
```

### Hachage des mots de passe

```php
// Inscription
$hash = password_hash($password, PASSWORD_DEFAULT);

// Connexion
if (password_verify($password, $hash)) {
    // OK
}
```

### Protection XSS

Échappement systématique dans les vues :

```php
<?= htmlspecialchars($user['nom']) ?>
```

### Sessions sécurisées

```php
session_start();
$_SESSION['user'] = [...]; // Données utilisateur
```

## Gestion des transactions

Pour garantir l'intégrité des données lors de la création d'une commande :

```php
try {
    $pdo->beginTransaction();
    
    // 1. Créer la commande
    // 2. Créer les lignes de commande
    // 3. Décrémenter le stock
    
    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
}
```

## CSS et Design

### Variables CSS

Le fichier `public/css/style.css` utilise des variables CSS pour faciliter la personnalisation :

```css
:root {
    --primary-color: #2563eb;
    --secondary-color: #10b981;
    --border-radius: 0.5rem;
    /* ... */
}
```

### Classes utilitaires

- `.container` : Conteneur centré max-width 1200px
- `.btn`, `.btn-primary`, `.btn-secondary` : Boutons
- `.alert`, `.alert-success`, `.alert-error` : Alertes
- `.product-card` : Carte produit
- `.form-group`, `.form-control` : Formulaires
- `.text-center`, `.mt-2`, `.mb-3` : Utilitaires

### Responsive

Le design s'adapte automatiquement :
- **Mobile** : < 768px
- **Tablette** : 768px - 992px
- **Desktop** : > 992px

## Bonnes pratiques

### Nommage

- **Variables** : `$camelCase`
- **Constantes** : `SCREAMING_SNAKE_CASE`
- **Classes** : `PascalCase`
- **Méthodes** : `camelCase()`
- **Tables BDD** : `snake_case`

### Commentaires

```php
/**
 * Description de la méthode
 * @param int $id ID du produit
 * @return array|false Produit ou false
 */
public function find(int $id) { ... }
```

### Gestion des erreurs

```php
try {
    // Code susceptible de générer une erreur
} catch (Exception $e) {
    error_log($e->getMessage());
    // Afficher un message utilisateur
}
```

## Extensions possibles

### Ajouter une nouvelle page

1. Créer une nouvelle méthode dans un contrôleur
2. Créer la vue correspondante
3. Ajouter la route dans `Router.php`

### Ajouter un champ en base

1. Modifier `database/schema.sql`
2. Ajouter la propriété dans le modèle
3. Créer les getters/setters
4. Mettre à jour les requêtes SQL

### Personnaliser le design

Modifier les variables CSS dans `public/css/style.css` :
```css
:root {
    --primary-color: #votre-couleur;
}
```

---

**Documentation maintenue pour le projet E-Commerce PHP Vanilla**
