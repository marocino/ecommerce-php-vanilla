INSERT INTO utilisateur (nom, email, mot_de_passe, adresse, role) VALUES
('Admin Test', 'admin@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '1 Rue de l\'Admin, Paris', 'admin'),
('Jean Dupont', 'jean.dupont@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '10 Avenue des Champs, Lyon', 'client'),
('Marie Martin', 'marie.martin@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '5 Place de la République, Marseille', 'client'),
('Pierre Durand', 'pierre.durand@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '20 Boulevard Saint-Michel, Toulouse', 'client');

INSERT INTO categorie (nom, description) VALUES
('Électronique', 'Smartphones, ordinateurs, tablettes et accessoires high-tech'),
('Vêtements', 'Mode homme, femme et enfant pour toutes les saisons'),
('Maison & Jardin', 'Décoration, meubles et outils de jardinage'),
('Sports & Loisirs', 'Équipements sportifs et articles de loisirs'),
('Livres', 'Romans, BD, livres techniques et scolaires');

INSERT INTO produit (nom, description, prix, stock, image_url, categorie_id) VALUES
('Smartphone Galaxy S23', 'Dernier smartphone Samsung avec écran AMOLED 6.1" et caméra 50MP', 899.99, 25, 'https://images.unsplash.com/photo-1610945415295-d9bbf067e59c?w=400', 1),
('MacBook Air M2', 'Ordinateur portable Apple avec puce M2, 8Go RAM, 256Go SSD', 1299.99, 15, 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=400', 1),
('iPad Pro 11"', 'Tablette Apple avec écran Liquid Retina et puce M2', 949.99, 20, 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=400', 1),
('AirPods Pro 2', 'Écouteurs sans fil avec réduction de bruit active', 279.99, 50, 'https://images.unsplash.com/photo-1606841837239-c5a1a4a07af7?w=400', 1),
('Montre connectée Galaxy Watch', 'Montre intelligente Samsung avec suivi santé complet', 349.99, 30, 'https://images.unsplash.com/photo-1579586337278-3befd40fd17a?w=400', 1),
('T-shirt Coton Bio', 'T-shirt unisexe 100% coton biologique, disponible en plusieurs couleurs', 24.99, 100, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400', 2),
('Jean Slim Noir', 'Jean slim confortable, coupe moderne, 98% coton 2% élasthanne', 59.99, 75, 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=400', 2),
('Veste en Cuir', 'Veste en cuir véritable, doublure polyester, style biker', 189.99, 20, 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=400', 2),
('Robe d\'été fleurie', 'Robe légère à motifs floraux, parfaite pour l\'été', 44.99, 40, 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=400', 2),
('Sneakers Sport', 'Baskets de sport respirantes avec semelle amortissante', 79.99, 60, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400', 2),
('Canapé 3 places', 'Canapé confortable en tissu gris, structure en bois massif', 699.99, 10, 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=400', 3),
('Lampe de bureau LED', 'Lampe moderne avec bras articulé et intensité réglable', 45.99, 35, 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=400', 3),
('Set de 6 chaises', 'Chaises de salle à manger design scandinave en bois', 299.99, 15, 'https://images.unsplash.com/photo-1503602642458-232111445657?w=400', 3),
('Tondeuse électrique', 'Tondeuse à gazon électrique 1600W avec bac de ramassage', 159.99, 12, 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400', 3),
('Set d\'outils jardinage', 'Kit complet de 5 outils essentiels pour le jardin', 39.99, 45, 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=400', 3),
('Vélo VTT 27.5"', 'VTT semi-rigide avec suspension avant et 21 vitesses', 449.99, 18, 'https://images.unsplash.com/photo-1576435728678-68d0fbf94e91?w=400', 4),
('Tapis de yoga', 'Tapis de yoga antidérapant 180cm x 60cm, épaisseur 6mm', 29.99, 80, 'https://images.unsplash.com/photo-1601925260368-ae2f83cf8b7f?w=400', 4),
('Raquette de tennis', 'Raquette professionnelle en graphite, poids 285g', 129.99, 25, 'https://images.unsplash.com/photo-1622279457486-62dcc4a431d6?w=400', 4),
('Ballon de football', 'Ballon officiel taille 5, couture thermocollée', 34.99, 90, 'https://images.unsplash.com/photo-1614632537197-38a17061efd9?w=400', 4),
('Tente de camping 4 places', 'Tente familiale imperméable avec double toit', 189.99, 12, 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?w=400', 4),
('Le Petit Prince', 'Roman classique d\'Antoine de Saint-Exupéry, édition illustrée', 12.99, 150, 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=400', 5),
('Harry Potter - Intégrale', 'Coffret intégral des 7 tomes de la saga Harry Potter', 79.99, 40, 'https://images.unsplash.com/photo-1621351183012-e2f9972dd9bf?w=400', 5),
('Guide de programmation Python', 'Manuel complet pour apprendre Python de zéro à expert', 44.99, 65, 'https://images.unsplash.com/photo-1516979187457-637abb4f9353?w=400', 5),
('Atlas du Monde', 'Atlas géographique grand format avec cartes détaillées', 39.99, 30, 'https://images.unsplash.com/photo-1569982175971-d92b01cf8694?w=400', 5),
('BD Astérix - Tome 1', 'Première aventure d\'Astérix le Gaulois en bande dessinée', 11.99, 120, 'https://images.unsplash.com/photo-1632501641765-e568d28b0015?w=400', 5);

INSERT INTO commande (utilisateur_id, date, statut, total) VALUES
(2, '2024-12-15 10:30:00', 'livree', 1229.98);

INSERT INTO order_item (commande_id, produit_id, quantite, prix_unitaire) VALUES
(1, 1, 1, 899.99),
(1, 4, 1, 279.99),
(1, 6, 2, 24.99);

INSERT INTO commande (utilisateur_id, date, statut, total) VALUES
(3, '2024-12-18 14:20:00', 'expediee', 789.97);

INSERT INTO order_item (commande_id, produit_id, quantite, prix_unitaire) VALUES
(2, 11, 1, 699.99),
(2, 13, 3, 29.99);

INSERT INTO commande (utilisateur_id, date, statut, total) VALUES
(4, '2024-12-20 09:15:00', 'en_attente', 319.97);

INSERT INTO order_item (commande_id, produit_id, quantite, prix_unitaire) VALUES
(3, 8, 1, 189.99),
(3, 10, 1, 79.99),
(3, 6, 2, 24.99);

INSERT INTO commande (utilisateur_id, date, statut, total) VALUES
(2, '2024-12-22 16:45:00', 'validee', 529.96);

INSERT INTO order_item (commande_id, produit_id, quantite, prix_unitaire) VALUES
(4, 16, 1, 449.99),
(4, 17, 2, 29.99),
(4, 19, 1, 34.99);
