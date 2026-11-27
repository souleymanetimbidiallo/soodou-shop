# Soodou Shop

Boutique en ligne de produits high-tech (smartphones, ordinateurs, tablettes, écrans, audio) développée en **PHP 8 orienté objet, sans framework**, avec **MySQL/MariaDB**.

Le projet comprend une vitrine complète (catalogue filtrable, panier, compte client, commande et paiement **Stripe** en mode test) et un **back-office** avec tableau de bord statistique et gestion de tout le catalogue.

> Projet créé en 2020, puis repris et redessiné : nouvelle interface, parcours d'achat complet, paiement, statistiques réelles et sécurisation.

![Page d'accueil](docs/screenshots/accueil.jpg)

## Fonctionnalités

### Boutique
- **Catalogue** avec recherche plein texte (désignation, caractéristiques, marque, catégorie), **filtres** combinables (catégorie, marques, fourchette de prix, promotions, stock), tri (nouveautés, meilleures ventes, prix, nom) et pagination
- **Fiche produit** : prix promotionnel et économie réalisée, état du stock, sélecteur de quantité, caractéristiques détaillées, produits similaires
- **Panier** en session, avec plafonnement automatique au stock disponible
- **Compte client** : inscription, connexion, historique et suivi des commandes
- **Commande** : adresse de livraison, création de la commande et **réservation du stock dans une transaction**
- **Paiement par Stripe Checkout** (mode test), vérifié côté serveur auprès de l'API Stripe. Sans clé configurée, un **paiement simulé** permet de tester le parcours complet.
- Reprise du paiement ou annulation d'une commande en attente (les articles sont remis en stock)
- Interface responsive, du mobile au grand écran

### Back-office
- **Tableau de bord** calculé à partir des commandes réglées : chiffre d'affaires, nombre de commandes et panier moyen sur 30 jours avec évolution, ventes mensuelles sur 12 mois, répartition par catégorie, meilleures ventes, top pays, alertes de stock faible
- **Commandes** : filtres par statut et recherche, fiche détaillée, cycle de vie (en attente → payée → expédiée → livrée, ou annulée), encaissement manuel
- **CRUD complet** : produits (avec envoi de photo), catégories, marques, clients (fiche avec historique d'achats), fournisseurs, administrateurs

| Catalogue filtrable | Fiche produit |
|---|---|
| ![Catalogue](docs/screenshots/catalogue.jpg) | ![Fiche produit](docs/screenshots/produit.jpg) |

| Panier | Suivi de commande |
|---|---|
| ![Panier](docs/screenshots/panier.jpg) | ![Commande client](docs/screenshots/compte.jpg) |

| Tableau de bord | Détail d'une commande |
|---|---|
| ![Tableau de bord](docs/screenshots/admin-dashboard.jpg) | ![Commande](docs/screenshots/admin-commande.jpg) |

| Gestion des produits | Mobile |
|---|---|
| ![Produits](docs/screenshots/admin-produits.jpg) | ![Mobile](docs/screenshots/mobile.jpg) |

## Stack technique

- **Back-end :** PHP 8.3 (POO, namespaces, autoloader, PDO et requêtes préparées, transactions), sans framework ni dépendance Composer
- **Base de données :** MariaDB / MySQL : clés étrangères, contraintes `CHECK`, prix figés sur les lignes de commande
- **Front-end :** HTML5, CSS (Bootstrap 5.3 et thème sur mesure), JavaScript natif, Chart.js, Bootstrap Icons
- **Paiement :** API Stripe Checkout (client HTTP minimal en cURL)
- **Environnement :** Docker / Docker Compose (Apache + MariaDB)

## Sécurité

- Mots de passe hachés avec `password_hash()` (les anciens hachages SHA1 des administrateurs sont convertis à leur première connexion)
- Jeton **CSRF** sur tous les formulaires POST, régénération de l'identifiant de session à la connexion, cookies `HttpOnly` et `SameSite`
- Échappement systématique des sorties (protection XSS) et requêtes préparées (protection contre l'injection SQL)
- Envoi de photos contrôlé : type MIME réel, taille, nom de fichier généré
- Seul le dossier `public/` est exposé par le serveur web
- Le montant payé est vérifié côté serveur auprès de Stripe, jamais transmis par le navigateur

## Architecture

```
app/
  App.php            Configuration (.env / variables d'environnement), session
  Database.php       Accès aux données (PDO), transactions
  Cart.php           Panier en session
  Stats.php          Indicateurs du tableau de bord
  Payment/Stripe.php Client de l'API Stripe Checkout
  Table/             Un modèle par table (Produit, Commande, Client…)
  helpers.php        Échappement, formatage, CSRF, messages flash
core/                Authentification des administrateurs, générateur de formulaires
pages/               Vues de la boutique, du back-office et gabarits
public/              Racine web : index.php (boutique), admin.php (back-office), CSS, JS, images
database/            Schéma et jeu de données de démonstration
```

Chaque point d'entrée route vers une page via le paramètre `?p=` (liste blanche de routes).

**Modèle de données :** `produits` → `marques`, `categories`, `fournisseurs` · `commandes` → `clients` · `contenir` (lignes de commande avec prix unitaire figé) · `clients`, `fournisseurs` → `pays` · `users` (administrateurs)

## Lancer le projet

### Avec Docker (recommandé)

```bash
git clone https://github.com/souleymanetimbidiallo/soodou-shop.git
cd soodou-shop
docker compose up -d --build
```

- Boutique : <http://localhost:8080>
- Back-office : <http://localhost:8080/admin.php>

La base est créée et remplie automatiquement au premier démarrage. Les dates des commandes de démonstration sont calculées par rapport à la date d'import, pour que le tableau de bord affiche toujours des données récentes. Pour repartir de zéro : `docker compose down -v && docker compose up -d`.

### Sans Docker

Prérequis : PHP 8.1 ou plus avec les extensions `pdo_mysql` et `curl`, MySQL ou MariaDB.

```bash
mysql -u root -p -e "CREATE DATABASE soodou_shop CHARACTER SET utf8mb4;
  CREATE USER 'soodou'@'localhost' IDENTIFIED BY 'soodou';
  GRANT ALL ON soodou_shop.* TO 'soodou'@'localhost';"
mysql -u soodou -psoodou soodou_shop < database/soodou-shop.sql

cp .env.example .env      # à adapter si besoin
php -S localhost:8080 -t public
```

### Comptes de démonstration

| Espace | Identifiant | Mot de passe |
|---|---|---|
| Client | `client@example.com` | `demo1234` |
| Back-office | `demo` | `demo` |

### Activer le paiement Stripe (mode test)

1. Créer un compte Stripe et copier la **clé secrète de test** (`sk_test_...`) depuis <https://dashboard.stripe.com/test/apikeys>
2. La fournir à l'application :
   ```bash
   STRIPE_SECRET_KEY=sk_test_xxx docker compose up -d
   ```
   (ou la renseigner dans `.env` sans Docker)
3. Payer avec la carte de test `4242 4242 4242 4242`, n'importe quelle date future et n'importe quel CVC.

Sans clé, la boutique utilise un paiement simulé.

## Crédits

Toutes les données (clients, commandes, fournisseurs) sont fictives.

Photos libres de droits issues de Wikimedia Commons, recadrées pour le site. Les adaptations des photos sous licence CC BY-SA sont diffusées sous la même licence.

| Fichier | Source | Auteur | Licence |
|---|---|---|---|
| `slider-1.jpg` | [Man with smartphone and laptop](https://commons.wikimedia.org/wiki/File:Man_with_smartphone_and_laptop_(Unsplash).jpg) | Alejandro Escamilla | CC0 |
| `slider-2.jpg` | [Smartphone photographer](https://commons.wikimedia.org/wiki/File:Smartphone_photographer_(Unsplash).jpg) | James Sutton | CC0 |
| `slider-3.jpg` | [Shopping for gifts](https://commons.wikimedia.org/wiki/File:Shopping_for_gifts_(Unsplash).jpg) | rawpixel.com | CC0 |
| `macbook-air.jpg` | [M2 Macbook Air Midnight model](https://commons.wikimedia.org/wiki/File:M2_Macbook_Air_Midnight_model_-_1.jpg) | KKPCW (Kyu3) | CC BY-SA 4.0 |
| `ipad-air.jpg` | [Apple iPad Air 2 vs iPad Air](https://commons.wikimedia.org/wiki/File:Apple_iPad_Air_2_vs_iPad_Air_(15462494089).jpg) | Maurizio Pesce | CC BY 2.0 |
| `dell-xps-13.jpg` | [DELL XPS 13 and 15](https://commons.wikimedia.org/wiki/File:DELL_XPS_13_and_15_(37080596413).jpg) | Tinh tế Photo | CC0 |
| `galaxy-tab.jpg` | [Galaxy Tab S11 Ultra](https://commons.wikimedia.org/wiki/File:Galaxy_Tab_S11_Ultra_2026-08-09_Samsung_Galaxy_Tab_S_series_01.jpg) | P1898 | CC BY 4.0 |
| `thinkpad-x1.jpg` | [Lenovo ThinkPad X1 Carbon](https://commons.wikimedia.org/wiki/File:Lenovo_ThinkPad_X1_Carbon_014_(10774123843).jpg) | TAKA@P.P.R.S | CC BY-SA 2.0 |
| `airpods.jpg` | [AirPods](https://commons.wikimedia.org/wiki/File:AirPods_(cropped).jpg) | Maurizio Pesce | CC BY 2.0 |
| `airpods-max.jpg` | [Apple AirPods Max](https://commons.wikimedia.org/wiki/File:Apple_AirPods_Max.jpg) | SimonWaldherr | CC BY-SA 4.0 |
| `galaxy-watch.jpg` | [SAMSUNG Galaxy Watch](https://commons.wikimedia.org/wiki/File:SAMSUNG_Galaxy_Watch_(10).jpg) | Dinkun Chen | CC BY-SA 4.0 |
| `iphone-12-pro.jpg` | [Apple iPhone 12 Pro - Cameras](https://commons.wikimedia.org/wiki/File:Apple_iPhone_12_Pro_-_Cameras_(50535314721).jpg) | ajay_suresh | CC BY 2.0 |

Les visuels `galaxy-s10.jpg`, `iphone-11.jpg`, `ideapad-330.jpg` et `msi-optix.jpg` proviennent de la version de 2020 du projet. Les marques citées appartiennent à leurs propriétaires respectifs.
