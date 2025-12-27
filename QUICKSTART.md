# 🚀 Guide de démarrage rapide

## Installation en 5 minutes

### 1. Copier le projet
Placez le dossier dans votre serveur web :
- **XAMPP** : `C:\xampp\htdocs\ecommerce`
- **WAMP** : `C:\wamp64\www\ecommerce`
- **MAMP** : `/Applications/MAMP/htdocs/ecommerce`

### 2. Créer la base de données

1. Démarrez Apache + MySQL
2. Ouvrez phpMyAdmin : http://localhost/phpmyadmin
3. Créez la base `ecommerce_projet` (utf8mb4_unicode_ci)
4. Allez dans l'onglet SQL et exécutez :
   - `database/schema.sql` (structure)
   - `database/fixtures.sql` (données de test)

### 3. Configurer la connexion

Éditez `mini/config.ini` si nécessaire :
```ini
DB_NAME = "ecommerce_projet"
DB_HOST = "localhost"
DB_USERNAME = "root"
DB_PASSWORD = ""
```

### 4. Lancer l'application

Ouvrez votre navigateur :
```
http://localhost/ecommerce/public/
```

### 5. Se connecter

Utilisez un compte de test :
- **Email** : jean.dupont@test.com
- **Mot de passe** : password123

## ✅ C'est prêt !

Vous pouvez maintenant :
- 🛍️ Parcourir les produits
- 🛒 Ajouter au panier
- 📦 Passer des commandes
- 👤 Voir votre historique

## 🆘 Problème ?

Consultez le fichier README.md complet pour plus de détails.

---

**Bonne découverte ! 🎉**
