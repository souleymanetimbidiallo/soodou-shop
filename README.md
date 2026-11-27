# Soodou-Shop

Site de commerce électronique de produits high-tech (smartphones, ordinateurs portables, écrans…), réalisé en 2020 en **PHP orienté objet sans framework**, avec une base **MySQL/MariaDB**.

Le projet comprend une vitrine publique (catalogue par catégories, fiches produits) et un **back-office** complet pour gérer les produits, commandes, catégories, marques, clients, fournisseurs et utilisateurs.

![Page d'accueil](docs/screenshots/accueil.png)

## Fonctionnalités

**Vitrine**
- Navigation par catégories chargées depuis la base de données
- Liste des produits par catégorie et fiche détaillée (marque, description, prix, prix promo, photo)

**Back-office** (accès protégé par authentification)
- Tableau de bord
- CRUD complet : produits (avec upload de photo), commandes, catégories, marques, clients, fournisseurs, utilisateurs
- Validation des formulaires côté client

| Catégorie | Fiche produit |
|---|---|
| ![Catégorie](docs/screenshots/categorie.png) | ![Produit](docs/screenshots/produit.png) |

| Tableau de bord | Gestion des produits |
|---|---|
| ![Tableau de bord](docs/screenshots/admin-dashboard.png) | ![Admin produits](docs/screenshots/admin-produits.png) |

## Stack technique

- **Back-end :** PHP 8 (POO, namespaces, autoloader maison, PDO avec requêtes préparées)
- **Base de données :** MySQL / MariaDB (modèle relationnel avec clés étrangères)
- **Front-end :** HTML5, CSS3, Bootstrap 4, jQuery, Chart.js
- **Environnement :** Docker / Docker Compose

## Architecture

```
app/            Classes de l'application
  App.php         Configuration et accès à la base
  Database.php    Couche d'accès aux données (PDO)
  Table/          Un modèle par table (Produit, Commande, Client…)
core/           Composants réutilisables
  Auth/           Authentification par session
  HTML/           Générateur de formulaires Bootstrap
pages/          Vues (vitrine, back-office, templates)
public/         Point d'entrée web (index.php, admin.php) et assets
soodafwe-ventes.sql   Schéma et jeu de données
```

Le routage est assuré par `public/index.php` (vitrine) et `public/admin.php` (back-office) via le paramètre `?p=`.

### Modèle de données

`produits` → `marques`, `categories`, `fournisseurs` · `commandes` → `clients` · `contenir` (lignes de commande : commande × produit × quantité) · `clients` / `fournisseurs` → `pays` · `users` (comptes du back-office)

## Lancer le projet

### Avec Docker (recommandé)

```bash
git clone https://github.com/souleymanetimbidiallo/soodou-shop.git
cd soodou-shop
docker compose up -d --build
```

Puis ouvrir <http://localhost:8080>. La base est créée et remplie automatiquement au premier démarrage.

Pour réinitialiser les données : `docker compose down -v && docker compose up -d`.

### Sans Docker

Prérequis : PHP 8 avec l'extension `pdo_mysql`, MySQL ou MariaDB.

```bash
# 1. Créer la base et l'utilisateur
mysql -u root -p -e "CREATE DATABASE soodou_shop CHARACTER SET utf8mb4;
  CREATE USER 'soodou'@'localhost' IDENTIFIED BY 'soodou';
  GRANT ALL ON soodou_shop.* TO 'soodou'@'localhost';"

# 2. Importer le schéma et les données
mysql -u soodou -psoodou soodou_shop < soodafwe-ventes.sql

# 3. (optionnel) Adapter la configuration
cp .env.example .env

# 4. Démarrer le serveur
php -S localhost:8080
```

### Compte de démonstration (back-office)

| Identifiant | Mot de passe |
|---|---|
| `demo` | `demo` |

Le back-office est accessible via **Authentification → Connexion**, ou directement sur `/public/admin.php`.

## Contexte

Projet réalisé en 2020 dans le but d'étudier, concevoir et réaliser un site de commerce électronique de bout en bout : modélisation de la base de données, architecture MVC simplifiée, authentification et interface d'administration.

## Crédits

Photos du slider : images Unsplash sous licence CC0, via Wikimedia Commons.
- [Man with smartphone and laptop](https://commons.wikimedia.org/wiki/File:Man_with_smartphone_and_laptop_(Unsplash).jpg) — Alejandro Escamilla
- [Smartphone photographer](https://commons.wikimedia.org/wiki/File:Smartphone_photographer_(Unsplash).jpg) — James Sutton
- [Shopping for gifts](https://commons.wikimedia.org/wiki/File:Shopping_for_gifts_(Unsplash).jpg) — rawpixel.com
