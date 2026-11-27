-- =====================================================================
-- Soodou-Shop : schéma et jeu de données de démonstration
-- Les dates des commandes sont relatives à la date d'import (CURDATE()),
-- pour que le tableau de bord affiche toujours des statistiques récentes.
-- Comptes de démonstration :
--   back-office : demo / demo
--   client      : client@example.com / demo1234
-- =====================================================================
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS contenir;
DROP TABLE IF EXISTS commandes;
DROP TABLE IF EXISTS produits;
DROP TABLE IF EXISTS clients;
DROP TABLE IF EXISTS fournisseurs;
DROP TABLE IF EXISTS pays;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS marques;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE marques (
    id INT AUTO_INCREMENT NOT NULL,
    nom VARCHAR(100) NOT NULL,
    description TEXT,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE categories (
    id INT AUTO_INCREMENT NOT NULL,
    titre VARCHAR(80) NOT NULL,
    description TEXT,
    icone VARCHAR(50),
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE pays (
    id VARCHAR(2) NOT NULL,
    nom VARCHAR(255) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE clients (
    id INT AUTO_INCREMENT NOT NULL,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(255),
    email VARCHAR(255) NOT NULL,
    mdp VARCHAR(255) NOT NULL,
    tel VARCHAR(100),
    cp VARCHAR(100),
    ville VARCHAR(255),
    adresse TEXT,
    id_pays VARCHAR(2) NOT NULL,
    date_inscription DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY UQ_Client_email (email),
    CONSTRAINT FK_Client_id_pays FOREIGN KEY (id_pays) REFERENCES pays (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE fournisseurs (
    id INT AUTO_INCREMENT NOT NULL,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    telfixe VARCHAR(255),
    telport VARCHAR(100),
    cp VARCHAR(100),
    adresse VARCHAR(255),
    ville VARCHAR(255),
    id_pays VARCHAR(2) NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT FK_Fournisseur_id_pays FOREIGN KEY (id_pays) REFERENCES pays (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE produits (
    id INT AUTO_INCREMENT NOT NULL,
    designation VARCHAR(255) NOT NULL,
    description TEXT,
    prix DECIMAL(10,2) NOT NULL,
    prix_promo DECIMAL(10,2),
    photo VARCHAR(255),
    stock INT NOT NULL DEFAULT 0,
    date_ajout DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_marque INT NOT NULL,
    id_categorie INT NOT NULL,
    id_fournisseur INT NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT CK_prix CHECK (prix > 0),
    CONSTRAINT CK_prix_promo CHECK (prix_promo IS NULL OR (prix_promo > 0 AND prix_promo < prix)),
    CONSTRAINT CK_stock CHECK (stock >= 0),
    CONSTRAINT FK_Produit_id_marque FOREIGN KEY (id_marque) REFERENCES marques (id),
    CONSTRAINT FK_Produit_id_categorie FOREIGN KEY (id_categorie) REFERENCES categories (id),
    CONSTRAINT FK_Produit_id_fournisseur FOREIGN KEY (id_fournisseur) REFERENCES fournisseurs (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- statut : en_attente (paiement attendu), payee, expediee, livree, annulee
CREATE TABLE commandes (
    id INT AUTO_INCREMENT NOT NULL,
    date_commande DATETIME NOT NULL,
    date_reg DATETIME,
    montant_reg DECIMAL(10,2),
    mode_paiement VARCHAR(100),
    statut VARCHAR(20) NOT NULL DEFAULT 'en_attente',
    reference_paiement VARCHAR(255),
    adresse_livraison TEXT,
    id_client INT,
    PRIMARY KEY (id),
    KEY IDX_Commande_statut (statut),
    CONSTRAINT FK_Commande_id_cli FOREIGN KEY (id_client) REFERENCES clients (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Lignes de commande (le prix est figé au moment de la commande)
CREATE TABLE contenir (
    id_commande INT NOT NULL,
    id_produit INT NOT NULL,
    quantite INT NOT NULL,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    PRIMARY KEY (id_commande, id_produit),
    CONSTRAINT CK_quantite CHECK (quantite > 0),
    CONSTRAINT FK_contenir_id_commande FOREIGN KEY (id_commande) REFERENCES commandes (id) ON DELETE CASCADE,
    CONSTRAINT FK_contenir_id_produit FOREIGN KEY (id_produit) REFERENCES produits (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Comptes du back-office (mots de passe hachés avec password_hash)
CREATE TABLE users (
    id INT AUTO_INCREMENT NOT NULL,
    username VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY UQ_User_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================================
-- Données
-- =====================================================================

INSERT INTO marques (nom, description) VALUES
('Apple', 'Apple : un esprit unique et des produits inimitables. L''alliance de la performance, de l''esthétisme et de l''ergonomie, des iPhone aux MacBook en passant par l''iPad.'),
('Samsung', 'Samsung est l''un des premiers groupes industriels coréens : smartphones Galaxy, tablettes, montres connectées et écrans.'),
('Dell', 'Depuis 1984, Dell est resté fidèle à son cœur de métier : la fabrication d''ordinateurs et de périphériques pour les particuliers et les professionnels.'),
('Lenovo', 'Fabricant d''ordinateurs, de tablettes et de smartphones, Lenovo est à l''origine de l''un des ordinateurs portables les plus connus au monde : le ThinkPad.'),
('MSI', 'MSI conçoit du matériel informatique orienté performance : cartes graphiques, ordinateurs portables et écrans gaming.');

INSERT INTO categories (titre, description, icone) VALUES
('Ordinateurs portables', 'Ultraportables, PC polyvalents et machines professionnelles.', 'laptop'),
('Smartphones', 'Les derniers smartphones Apple et Samsung.', 'phone'),
('Tablettes', 'Tablettes tactiles pour le travail, les études et les loisirs.', 'tablet'),
('Écrans', 'Écrans bureautiques et gaming pour tous les usages.', 'display'),
('Audio & montres', 'Écouteurs, casques et montres connectées.', 'smartwatch');

INSERT INTO pays (id, nom) VALUES
('FR', 'France'),
('GN', 'Guinée'),
('BI', 'Burundi'),
('US', 'États-Unis'),
('RU', 'Russie'),
('BE', 'Belgique'),
('LU', 'Luxembourg'),
('DE', 'Allemagne'),
('SN', 'Sénégal'),
('CI', 'Côte d''Ivoire'),
('CA', 'Canada'),
('CH', 'Suisse');

INSERT INTO fournisseurs (nom, email, telfixe, adresse, cp, ville, id_pays) VALUES
('BigBuy', 'contact@bigbuy.example', '+33 4 25 37 89 54', '42 rue de l''Impasse', '13013', 'Marseille', 'FR'),
('Emtrion GmbH', 'mail@emtrion.example', '+49 721 62 72 50', 'Alter Schlachthof 45', '76131', 'Karlsruhe', 'DE'),
('Abakus', 'contact@abakus.example', '+32 87 59 35 50', 'Euregiostrasse 8', '4700', 'Eupen', 'BE'),
('Accès Infoservices', 'contact@accesinfo.example', '+352 24 55 98 56', '142 rue de l''Alzette', '4010', 'Esch-sur-Alzette', 'LU');

-- Clients fictifs. Seul le compte client@example.com a un mot de passe connu (demo1234).
INSERT INTO clients (nom, prenom, email, mdp, tel, adresse, cp, ville, id_pays, date_inscription) VALUES
('Martin', 'Léa', 'lea.martin@example.com', '$2y$12$.LE6VT/26mx2iOf7RtBTbu.N1wya1IfI7Z0QKmdly9ZZEABt8fGuS', '+33 6 12 34 56 78', '12 rue des Lilas', '75011', 'Paris', 'FR', DATE_SUB(NOW(), INTERVAL 687 DAY)),
('Bah', 'Mamadou', 'mamadou.bah@example.com', '$2y$12$.LE6VT/26mx2iOf7RtBTbu.N1wya1IfI7Z0QKmdly9ZZEABt8fGuS', '+224 620 00 00 01', 'Quartier Kaloum', 'BP-4184', 'Conakry', 'GN', DATE_SUB(NOW(), INTERVAL 687 DAY)),
('Niyonzima', 'Aline', 'aline.niyonzima@example.com', '$2y$12$.LE6VT/26mx2iOf7RtBTbu.N1wya1IfI7Z0QKmdly9ZZEABt8fGuS', NULL, 'Avenue de la Mission 110', 'BP-1095', 'Bujumbura', 'BI', DATE_SUB(NOW(), INTERVAL 459 DAY)),
('Dubois', 'Thomas', 'thomas.dubois@example.com', '$2y$12$.LE6VT/26mx2iOf7RtBTbu.N1wya1IfI7Z0QKmdly9ZZEABt8fGuS', '+32 470 12 34 56', 'Rue Neuve 24', '1000', 'Bruxelles', 'BE', DATE_SUB(NOW(), INTERVAL 606 DAY)),
('Petrova', 'Anna', 'anna.petrova@example.com', '$2y$12$.LE6VT/26mx2iOf7RtBTbu.N1wya1IfI7Z0QKmdly9ZZEABt8fGuS', NULL, 'Tverskaya 7', '125009', 'Moscou', 'RU', DATE_SUB(NOW(), INTERVAL 596 DAY)),
('Weber', 'Julia', 'julia.weber@example.com', '$2y$12$.LE6VT/26mx2iOf7RtBTbu.N1wya1IfI7Z0QKmdly9ZZEABt8fGuS', '+49 151 2345 6789', 'Hauptstraße 5', '10115', 'Berlin', 'DE', DATE_SUB(NOW(), INTERVAL 612 DAY)),
('Schmit', 'Paul', 'paul.schmit@example.com', '$2y$12$.LE6VT/26mx2iOf7RtBTbu.N1wya1IfI7Z0QKmdly9ZZEABt8fGuS', NULL, 'Grand-Rue 18', '1660', 'Luxembourg', 'LU', DATE_SUB(NOW(), INTERVAL 558 DAY)),
('Johnson', 'Emily', 'emily.johnson@example.com', '$2y$12$.LE6VT/26mx2iOf7RtBTbu.N1wya1IfI7Z0QKmdly9ZZEABt8fGuS', '+1 614 555 0100', 'Medina Road 120', '43201', 'Columbus', 'US', DATE_SUB(NOW(), INTERVAL 584 DAY)),
('Diop', 'Awa', 'awa.diop@example.com', '$2y$12$.LE6VT/26mx2iOf7RtBTbu.N1wya1IfI7Z0QKmdly9ZZEABt8fGuS', '+221 77 000 00 00', 'Rue 10, Point E', '10700', 'Dakar', 'SN', DATE_SUB(NOW(), INTERVAL 648 DAY)),
('Leroy', 'Hugo', 'hugo.leroy@example.com', '$2y$12$.LE6VT/26mx2iOf7RtBTbu.N1wya1IfI7Z0QKmdly9ZZEABt8fGuS', '+33 6 98 76 54 32', '48 cité du Corail', '53000', 'Laval', 'FR', DATE_SUB(NOW(), INTERVAL 451 DAY)),
('Démo', 'Client', 'client@example.com', '$2y$12$hfg32xn0w2O3caRmrF5LGuFXkgU4EUij8srrdXeH.ryn36Hgw0p56', '+33 6 00 00 00 00', '1 place de la République', '35000', 'Rennes', 'FR', DATE_SUB(NOW(), INTERVAL 400 DAY));

INSERT INTO produits (designation, description, prix, prix_promo, photo, stock, id_marque, id_categorie, id_fournisseur, date_ajout) VALUES
('Samsung Galaxy S10 128 Go Noir - Double SIM', 'Écran Dynamic AMOLED 6,1"; Triple capteur photo 12 Mpx; Batterie 3400 mAh; Stockage 128 Go; Processeur 8 cœurs; RAM 8 Go; 4G; Verre Corning Gorilla Glass 6', 649.00, 549.00, 'galaxy-s10.jpg', 12, 2, 2, 4, DATE_SUB(NOW(), INTERVAL 400 DAY)),
('Apple iPhone 11 Blanc 128 Go', 'Écran Liquid Retina 6,1"; Double capteur photo 12 Mpx; Stockage 128 Go; Puce A13 Bionic; 4G; Revêtement oléophobe anti-traces; iOS', 839.99, NULL, 'iphone-11.jpg', 8, 1, 2, 1, DATE_SUB(NOW(), INTERVAL 400 DAY)),
('Lenovo IdeaPad 330 15,6"', 'Usage : bureautique et multimédia; Processeur AMD A4-9125 2,3 GHz; RAM 4 Go; Écran HD+ 1600 x 900 anti-reflets; Disque dur 1 To; Carte graphique AMD Radeon R3; Autonomie jusqu''à 6 h; Windows 10 Famille', 370.00, 299.99, 'ideapad-330.jpg', 5, 4, 1, 2, DATE_SUB(NOW(), INTERVAL 400 DAY)),
('MSI Optix MAG271C 27" incurvé', 'Écran incurvé 27"; Dalle VA Full HD 1920 x 1080; Fréquence 144 Hz; Temps de réponse 1 ms; Compatible AMD FreeSync; Pied réglable en hauteur', 299.90, 249.90, 'msi-optix.jpg', 7, 5, 4, 3, DATE_SUB(NOW(), INTERVAL 380 DAY)),
('Apple MacBook Air 13,6" M2 256 Go Minuit', 'Écran Liquid Retina 13,6"; Puce Apple M2 (CPU 8 cœurs, GPU 8 cœurs); RAM 8 Go; SSD 256 Go; Autonomie jusqu''à 18 h; Poids 1,24 kg; macOS', 1199.00, NULL, 'macbook-air.jpg', 6, 1, 1, 1, DATE_SUB(NOW(), INTERVAL 300 DAY)),
('Apple iPad Air 2 64 Go Wi-Fi Or', 'Écran Retina 9,7"; Puce A8X; Touch ID; Stockage 64 Go; Wi-Fi; Appareil photo 8 Mpx; Épaisseur 6,1 mm', 399.00, 349.00, 'ipad-air.jpg', 10, 1, 3, 1, DATE_SUB(NOW(), INTERVAL 390 DAY)),
('Dell XPS 13 Core i7 16 Go 512 Go', 'Écran 13,4" FHD+ InfinityEdge; Processeur Intel Core i7; RAM 16 Go; SSD 512 Go NVMe; Châssis en aluminium; Poids 1,2 kg; Windows 11', 1449.00, NULL, 'dell-xps-13.jpg', 4, 3, 1, 2, DATE_SUB(NOW(), INTERVAL 250 DAY)),
('Samsung Galaxy Tab S11 Ultra 256 Go', 'Écran AMOLED 14,6"; Stockage 256 Go; S Pen inclus; Clavier compatible; Wi-Fi; Android', 1299.00, NULL, 'galaxy-tab.jpg', 3, 2, 3, 4, DATE_SUB(NOW(), INTERVAL 40 DAY)),
('Lenovo ThinkPad X1 Carbon 14"', 'Écran 14"; Processeur Intel Core i7; RAM 16 Go; SSD 512 Go; Châssis en fibre de carbone; Clavier rétroéclairé; Windows 11 Pro', 1690.00, 1490.00, 'thinkpad-x1.jpg', 2, 4, 1, 2, DATE_SUB(NOW(), INTERVAL 200 DAY)),
('Apple AirPods (2e génération)', 'Écouteurs sans fil; Puce H1; Jusqu''à 5 h d''écoute; Boîtier de charge Lightning; Activation de Siri à la voix', 149.00, 129.00, 'airpods.jpg', 25, 1, 5, 1, DATE_SUB(NOW(), INTERVAL 380 DAY)),
('Apple AirPods Max Gris sidéral', 'Casque circum-auriculaire; Réduction active du bruit; Audio spatial; Jusqu''à 20 h d''autonomie; Mode Transparence', 579.00, NULL, 'airpods-max.jpg', 0, 1, 5, 1, DATE_SUB(NOW(), INTERVAL 150 DAY)),
('Samsung Galaxy Watch 46 mm', 'Écran Super AMOLED 1,3"; Lunette rotative; GPS intégré; Cardiofréquencemètre; Étanche 5 ATM; Autonomie jusqu''à 80 h', 329.00, 279.00, 'galaxy-watch.jpg', 9, 2, 5, 4, DATE_SUB(NOW(), INTERVAL 280 DAY)),
('Apple iPhone 12 Pro 128 Go Argent', 'Écran Super Retina XDR 6,1"; Puce A14 Bionic; Triple capteur photo 12 Mpx; 5G; Stockage 128 Go; Face ID; iOS', 1159.00, 999.00, 'iphone-12-pro.jpg', 6, 1, 2, 1, DATE_SUB(NOW(), INTERVAL 90 DAY));

INSERT INTO commandes (date_commande, date_reg, montant_reg, mode_paiement, statut, adresse_livraison, id_client) VALUES
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 317 DAY), INTERVAL '19:42' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 317 DAY), INTERVAL '19:42' HOUR_MINUTE), 349.00, 'Carte bancaire', 'livree', 'Mamadou Bah
Quartier Kaloum
BP-4184 Conakry', 2),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 304 DAY), INTERVAL '13:16' HOUR_MINUTE), NULL, NULL, NULL, 'annulee', 'Paul Schmit
Grand-Rue 18
1660 Luxembourg', 7),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 288 DAY), INTERVAL '19:40' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 288 DAY), INTERVAL '19:40' HOUR_MINUTE), 1457.00, 'Carte bancaire', 'livree', 'Paul Schmit
Grand-Rue 18
1660 Luxembourg', 7),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 268 DAY), INTERVAL '8:14' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 268 DAY), INTERVAL '8:14' HOUR_MINUTE), 299.99, 'Carte bancaire', 'livree', 'Léa Martin
12 rue des Lilas
75011 Paris', 1),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 267 DAY), INTERVAL '20:26' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 267 DAY), INTERVAL '20:26' HOUR_MINUTE), 549.00, 'Carte bancaire', 'livree', 'Awa Diop
Rue 10, Point E
10700 Dakar', 9),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 251 DAY), INTERVAL '16:24' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 251 DAY), INTERVAL '16:24' HOUR_MINUTE), 129.00, 'Carte bancaire', 'livree', 'Léa Martin
12 rue des Lilas
75011 Paris', 1),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 231 DAY), INTERVAL '19:46' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 231 DAY), INTERVAL '19:46' HOUR_MINUTE), 249.90, 'Carte bancaire', 'livree', 'Client Démo
1 place de la République
35000 Rennes', 11),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 211 DAY), INTERVAL '15:56' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 211 DAY), INTERVAL '15:56' HOUR_MINUTE), 1517.99, 'Carte bancaire', 'livree', 'Emily Johnson
Medina Road 120
43201 Columbus', 8),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 205 DAY), INTERVAL '20:35' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 205 DAY), INTERVAL '20:35' HOUR_MINUTE), 378.90, 'Carte bancaire', 'livree', 'Hugo Leroy
48 cité du Corail
53000 Laval', 10),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 198 DAY), INTERVAL '13:05' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 198 DAY), INTERVAL '13:05' HOUR_MINUTE), 1449.00, 'Carte bancaire', 'livree', 'Anna Petrova
Tverskaya 7
125009 Moscou', 5),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 197 DAY), INTERVAL '13:22' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 197 DAY), INTERVAL '13:22' HOUR_MINUTE), 349.00, 'Carte bancaire', 'livree', 'Aline Niyonzima
Avenue de la Mission 110
BP-1095 Bujumbura', 3),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 197 DAY), INTERVAL '20:22' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 197 DAY), INTERVAL '20:22' HOUR_MINUTE), 1457.00, 'Carte bancaire', 'livree', 'Client Démo
1 place de la République
35000 Rennes', 11),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 186 DAY), INTERVAL '13:43' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 186 DAY), INTERVAL '13:43' HOUR_MINUTE), 129.00, 'Carte bancaire', 'livree', 'Thomas Dubois
Rue Neuve 24
1000 Bruxelles', 4),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 185 DAY), INTERVAL '20:56' HOUR_MINUTE), NULL, NULL, NULL, 'annulee', 'Hugo Leroy
48 cité du Corail
53000 Laval', 10),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 184 DAY), INTERVAL '18:25' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 184 DAY), INTERVAL '18:25' HOUR_MINUTE), 129.00, 'Carte bancaire', 'livree', 'Aline Niyonzima
Avenue de la Mission 110
BP-1095 Bujumbura', 3),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 175 DAY), INTERVAL '21:25' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 175 DAY), INTERVAL '21:25' HOUR_MINUTE), 349.00, 'Carte bancaire', 'livree', 'Emily Johnson
Medina Road 120
43201 Columbus', 8),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 171 DAY), INTERVAL '18:38' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 171 DAY), INTERVAL '18:38' HOUR_MINUTE), 378.90, 'Carte bancaire', 'livree', 'Julia Weber
Hauptstraße 5
10115 Berlin', 6),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 164 DAY), INTERVAL '14:24' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 164 DAY), INTERVAL '14:24' HOUR_MINUTE), 129.00, 'Carte bancaire', 'livree', 'Awa Diop
Rue 10, Point E
10700 Dakar', 9),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 160 DAY), INTERVAL '21:25' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 160 DAY), INTERVAL '21:25' HOUR_MINUTE), 2398.00, 'Carte bancaire', 'livree', 'Mamadou Bah
Quartier Kaloum
BP-4184 Conakry', 2),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 152 DAY), INTERVAL '14:48' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 152 DAY), INTERVAL '14:48' HOUR_MINUTE), 1490.00, 'Carte bancaire', 'livree', 'Anna Petrova
Tverskaya 7
125009 Moscou', 5),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 150 DAY), INTERVAL '11:13' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 150 DAY), INTERVAL '11:13' HOUR_MINUTE), 1427.80, 'Carte bancaire', 'livree', 'Awa Diop
Rue 10, Point E
10700 Dakar', 9),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 146 DAY), INTERVAL '15:05' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 146 DAY), INTERVAL '15:05' HOUR_MINUTE), 129.00, 'Carte bancaire', 'livree', 'Mamadou Bah
Quartier Kaloum
BP-4184 Conakry', 2),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 143 DAY), INTERVAL '8:11' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 143 DAY), INTERVAL '8:11' HOUR_MINUTE), 249.90, 'Carte bancaire', 'livree', 'Client Démo
1 place de la République
35000 Rennes', 11),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 124 DAY), INTERVAL '19:55' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 124 DAY), INTERVAL '19:55' HOUR_MINUTE), 549.00, 'Carte bancaire', 'livree', 'Thomas Dubois
Rue Neuve 24
1000 Bruxelles', 4),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 121 DAY), INTERVAL '12:44' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 121 DAY), INTERVAL '12:44' HOUR_MINUTE), 1199.00, 'Carte bancaire', 'livree', 'Mamadou Bah
Quartier Kaloum
BP-4184 Conakry', 2),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 119 DAY), INTERVAL '18:51' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 119 DAY), INTERVAL '18:51' HOUR_MINUTE), 249.90, 'Carte bancaire', 'livree', 'Awa Diop
Rue 10, Point E
10700 Dakar', 9),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 118 DAY), INTERVAL '19:14' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 118 DAY), INTERVAL '19:14' HOUR_MINUTE), 1698.90, 'Carte bancaire', 'livree', 'Paul Schmit
Grand-Rue 18
1660 Luxembourg', 7),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 116 DAY), INTERVAL '19:34' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 116 DAY), INTERVAL '19:34' HOUR_MINUTE), 2398.00, 'Carte bancaire', 'livree', 'Thomas Dubois
Rue Neuve 24
1000 Bruxelles', 4),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 114 DAY), INTERVAL '21:30' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 114 DAY), INTERVAL '21:30' HOUR_MINUTE), 279.00, 'Carte bancaire', 'livree', 'Anna Petrova
Tverskaya 7
125009 Moscou', 5),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 111 DAY), INTERVAL '19:59' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 111 DAY), INTERVAL '19:59' HOUR_MINUTE), 839.99, 'Carte bancaire', 'livree', 'Client Démo
1 place de la République
35000 Rennes', 11),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 105 DAY), INTERVAL '9:23' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 105 DAY), INTERVAL '9:23' HOUR_MINUTE), 1098.00, 'Carte bancaire', 'livree', 'Léa Martin
12 rue des Lilas
75011 Paris', 1),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 93 DAY), INTERVAL '20:30' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 93 DAY), INTERVAL '20:30' HOUR_MINUTE), 1929.88, 'Carte bancaire', 'livree', 'Emily Johnson
Medina Road 120
43201 Columbus', 8),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 90 DAY), INTERVAL '16:28' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 90 DAY), INTERVAL '16:28' HOUR_MINUTE), 558.00, 'Carte bancaire', 'livree', 'Awa Diop
Rue 10, Point E
10700 Dakar', 9),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 87 DAY), INTERVAL '14:05' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 87 DAY), INTERVAL '14:05' HOUR_MINUTE), 478.00, 'Carte bancaire', 'livree', 'Julia Weber
Hauptstraße 5
10115 Berlin', 6),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 79 DAY), INTERVAL '10:39' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 79 DAY), INTERVAL '10:39' HOUR_MINUTE), 129.00, 'Carte bancaire', 'livree', 'Hugo Leroy
48 cité du Corail
53000 Laval', 10),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 79 DAY), INTERVAL '13:58' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 79 DAY), INTERVAL '13:58' HOUR_MINUTE), 1199.00, 'Carte bancaire', 'livree', 'Julia Weber
Hauptstraße 5
10115 Berlin', 6),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 76 DAY), INTERVAL '8:17' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 76 DAY), INTERVAL '8:17' HOUR_MINUTE), 1328.00, 'Carte bancaire', 'livree', 'Client Démo
1 place de la République
35000 Rennes', 11),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 75 DAY), INTERVAL '15:38' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 75 DAY), INTERVAL '15:38' HOUR_MINUTE), 249.90, 'Carte bancaire', 'livree', 'Emily Johnson
Medina Road 120
43201 Columbus', 8),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 72 DAY), INTERVAL '17:58' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 72 DAY), INTERVAL '17:58' HOUR_MINUTE), 129.00, 'Carte bancaire', 'livree', 'Paul Schmit
Grand-Rue 18
1660 Luxembourg', 7),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 71 DAY), INTERVAL '13:41' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 71 DAY), INTERVAL '13:41' HOUR_MINUTE), 1248.90, 'Carte bancaire', 'livree', 'Hugo Leroy
48 cité du Corail
53000 Laval', 10),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 64 DAY), INTERVAL '12:27' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 64 DAY), INTERVAL '12:27' HOUR_MINUTE), 757.00, 'Carte bancaire', 'livree', 'Awa Diop
Rue 10, Point E
10700 Dakar', 9),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 61 DAY), INTERVAL '12:45' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 61 DAY), INTERVAL '12:45' HOUR_MINUTE), 1448.90, 'Carte bancaire', 'livree', 'Anna Petrova
Tverskaya 7
125009 Moscou', 5),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 53 DAY), INTERVAL '10:53' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 53 DAY), INTERVAL '10:53' HOUR_MINUTE), 1490.00, 'Carte bancaire', 'livree', 'Aline Niyonzima
Avenue de la Mission 110
BP-1095 Bujumbura', 3),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 53 DAY), INTERVAL '14:15' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 53 DAY), INTERVAL '14:15' HOUR_MINUTE), 1397.99, 'Carte bancaire', 'livree', 'Emily Johnson
Medina Road 120
43201 Columbus', 8),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 47 DAY), INTERVAL '15:06' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 47 DAY), INTERVAL '15:06' HOUR_MINUTE), 1388.99, 'Carte bancaire', 'livree', 'Hugo Leroy
48 cité du Corail
53000 Laval', 10),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 46 DAY), INTERVAL '8:34' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 46 DAY), INTERVAL '8:34' HOUR_MINUTE), 249.90, 'Carte bancaire', 'livree', 'Thomas Dubois
Rue Neuve 24
1000 Bruxelles', 4),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 44 DAY), INTERVAL '11:38' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 44 DAY), INTERVAL '11:38' HOUR_MINUTE), 558.00, 'Carte bancaire', 'livree', 'Hugo Leroy
48 cité du Corail
53000 Laval', 10),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 37 DAY), INTERVAL '8:21' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 37 DAY), INTERVAL '8:21' HOUR_MINUTE), 1929.88, 'Carte bancaire', 'livree', 'Hugo Leroy
48 cité du Corail
53000 Laval', 10),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 34 DAY), INTERVAL '16:07' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 34 DAY), INTERVAL '16:07' HOUR_MINUTE), 349.00, 'Carte bancaire', 'livree', 'Paul Schmit
Grand-Rue 18
1660 Luxembourg', 7),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 33 DAY), INTERVAL '16:30' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 33 DAY), INTERVAL '16:30' HOUR_MINUTE), 839.99, 'Carte bancaire', 'livree', 'Awa Diop
Rue 10, Point E
10700 Dakar', 9),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 32 DAY), INTERVAL '10:15' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 32 DAY), INTERVAL '10:15' HOUR_MINUTE), 1299.00, 'Carte bancaire', 'livree', 'Emily Johnson
Medina Road 120
43201 Columbus', 8),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 30 DAY), INTERVAL '14:15' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 30 DAY), INTERVAL '14:15' HOUR_MINUTE), 1439.97, 'Carte bancaire', 'livree', 'Awa Diop
Rue 10, Point E
10700 Dakar', 9),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 9 DAY), INTERVAL '10:30' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 9 DAY), INTERVAL '10:30' HOUR_MINUTE), 129.00, 'Carte bancaire', 'expediee', 'Thomas Dubois
Rue Neuve 24
1000 Bruxelles', 4),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 8 DAY), INTERVAL '17:52' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 8 DAY), INTERVAL '17:52' HOUR_MINUTE), 579.00, 'Carte bancaire', 'livree', 'Hugo Leroy
48 cité du Corail
53000 Laval', 10),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 7 DAY), INTERVAL '19:30' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 7 DAY), INTERVAL '19:30' HOUR_MINUTE), 258.00, 'Carte bancaire', 'expediee', 'Emily Johnson
Medina Road 120
43201 Columbus', 8),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 4 DAY), INTERVAL '13:40' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 4 DAY), INTERVAL '13:40' HOUR_MINUTE), 2036.00, 'Carte bancaire', 'payee', 'Hugo Leroy
48 cité du Corail
53000 Laval', 10),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 1 DAY), INTERVAL '15:15' HOUR_MINUTE), NULL, NULL, NULL, 'en_attente', 'Client Démo
1 place de la République
35000 Rennes', 11),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 1 DAY), INTERVAL '16:57' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 1 DAY), INTERVAL '16:57' HOUR_MINUTE), 299.99, 'Carte bancaire', 'payee', 'Thomas Dubois
Rue Neuve 24
1000 Bruxelles', 4),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 0 DAY), INTERVAL '15:54' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 0 DAY), INTERVAL '15:54' HOUR_MINUTE), 839.99, 'Carte bancaire', 'payee', 'Julia Weber
Hauptstraße 5
10115 Berlin', 6),
(DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 0 DAY), INTERVAL '21:34' HOUR_MINUTE), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 0 DAY), INTERVAL '21:34' HOUR_MINUTE), 1158.00, 'Carte bancaire', 'payee', 'Julia Weber
Hauptstraße 5
10115 Berlin', 6);

INSERT INTO contenir (id_commande, id_produit, quantite, prix_unitaire) VALUES
(1, 6, 1, 349.00),
(2, 4, 1, 249.90),
(2, 6, 1, 349.00),
(3, 10, 2, 129.00),
(3, 5, 1, 1199.00),
(4, 3, 1, 299.99),
(5, 1, 1, 549.00),
(6, 10, 1, 129.00),
(7, 4, 1, 249.90),
(8, 10, 1, 129.00),
(8, 1, 1, 549.00),
(8, 2, 1, 839.99),
(9, 10, 1, 129.00),
(9, 4, 1, 249.90),
(10, 7, 1, 1449.00),
(11, 6, 1, 349.00),
(12, 5, 1, 1199.00),
(12, 10, 2, 129.00),
(13, 10, 1, 129.00),
(14, 2, 1, 839.99),
(14, 6, 1, 349.00),
(15, 10, 1, 129.00),
(16, 6, 1, 349.00),
(17, 10, 1, 129.00),
(17, 4, 1, 249.90),
(18, 10, 1, 129.00),
(19, 5, 2, 1199.00),
(20, 9, 1, 1490.00),
(21, 11, 1, 579.00),
(21, 6, 1, 349.00),
(21, 4, 2, 249.90),
(22, 10, 1, 129.00),
(23, 4, 1, 249.90),
(24, 1, 1, 549.00),
(25, 5, 1, 1199.00),
(26, 4, 1, 249.90),
(27, 7, 1, 1449.00),
(27, 4, 1, 249.90),
(28, 5, 2, 1199.00),
(29, 12, 1, 279.00),
(30, 2, 1, 839.99),
(31, 1, 2, 549.00),
(32, 4, 1, 249.90),
(32, 2, 2, 839.99),
(33, 12, 2, 279.00),
(34, 6, 1, 349.00),
(34, 10, 1, 129.00),
(35, 10, 1, 129.00),
(36, 5, 1, 1199.00),
(37, 10, 1, 129.00),
(37, 5, 1, 1199.00),
(38, 4, 1, 249.90),
(39, 10, 1, 129.00),
(40, 13, 1, 999.00),
(40, 4, 1, 249.90),
(41, 12, 1, 279.00),
(41, 6, 1, 349.00),
(41, 10, 1, 129.00),
(42, 4, 1, 249.90),
(42, 5, 1, 1199.00),
(43, 9, 1, 1490.00),
(44, 12, 2, 279.00),
(44, 2, 1, 839.99),
(45, 2, 1, 839.99),
(45, 1, 1, 549.00),
(46, 4, 1, 249.90),
(47, 12, 2, 279.00),
(48, 2, 2, 839.99),
(48, 4, 1, 249.90),
(49, 6, 1, 349.00),
(50, 2, 1, 839.99),
(51, 8, 1, 1299.00),
(52, 2, 1, 839.99),
(52, 3, 2, 299.99),
(53, 10, 1, 129.00),
(54, 11, 1, 579.00),
(55, 10, 2, 129.00),
(56, 11, 1, 579.00),
(56, 10, 2, 129.00),
(56, 5, 1, 1199.00),
(57, 8, 1, 1299.00),
(57, 10, 1, 129.00),
(57, 2, 1, 839.99),
(58, 3, 1, 299.99),
(59, 2, 1, 839.99),
(60, 11, 2, 579.00);

INSERT INTO users (username, password) VALUES ('demo', '$2y$12$oooZuyxLQORwjrnTV2NGnOKtCec0DFU4j492sl5wKBqE/8.CsHfTy');
