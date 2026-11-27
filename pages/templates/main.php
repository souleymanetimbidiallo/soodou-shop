<?php
use App\App;
use App\Cart;
use App\Table\Categorie;
use App\Table\Client;

$currentClient = Client::current();
$cartCount = Cart::count();
$categoriesNav = Categorie::getAll();
$route = $route ?? 'home';
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Soodou Shop : smartphones, ordinateurs portables, tablettes et accessoires high-tech.">
    <title><?= e(App::getTitle()) ?></title>
    <link rel="icon" type="image/svg+xml" href="images/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= asset('css/shop.css') ?>" rel="stylesheet">
</head>
<body>
    <a class="visually-hidden-focusable skip-link" href="#contenu">Aller au contenu</a>

    <div class="topbar">
        <div class="container d-flex justify-content-between align-items-center gap-3">
            <span><i class="bi bi-info-circle me-1"></i> Boutique de démonstration : aucun paiement réel n'est effectué.</span>
            <span class="d-none d-md-inline"><i class="bi bi-truck me-1"></i> Livraison offerte · Retours sous 30 jours</span>
        </div>
    </div>

    <header class="site-header">
        <div class="container">
            <div class="header-row">
                <a href="index.php" class="brand" aria-label="Soodou Shop, accueil">
                    <span class="brand-mark"><i class="bi bi-bag-fill"></i></span>
                    <span class="brand-name">Soodou<span>Shop</span></span>
                </a>

                <form class="header-search" action="index.php" method="get" role="search">
                    <input type="hidden" name="p" value="catalogue">
                    <i class="bi bi-search"></i>
                    <input type="search" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Rechercher un produit, une marque…" aria-label="Rechercher un produit">
                    <button type="submit" class="btn btn-primary btn-sm">Rechercher</button>
                </form>

                <nav class="header-actions" aria-label="Compte et panier">
                    <?php if($currentClient): ?>
                        <div class="dropdown">
                            <button class="header-action dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="avatar"><?= e($currentClient->initials) ?></span>
                                <span class="d-none d-lg-inline"><?= e($currentClient->prenom) ?></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                <li><a class="dropdown-item" href="<?= url('account') ?>"><i class="bi bi-receipt me-2"></i>Mes commandes</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="<?= url('logout') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <button class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Se déconnecter</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="<?= url('login') ?>" class="header-action">
                            <i class="bi bi-person"></i><span class="d-none d-lg-inline">Se connecter</span>
                        </a>
                    <?php endif; ?>
                    <a href="<?= url('cart') ?>" class="header-action cart-link <?= $route === 'cart' ? 'active' : '' ?>">
                        <i class="bi bi-bag"></i><span class="d-none d-lg-inline">Panier</span>
                        <?php if($cartCount > 0): ?><span class="cart-count"><?= $cartCount ?></span><?php endif; ?>
                    </a>
                </nav>
            </div>
        </div>
        <nav class="category-nav" aria-label="Catégories">
            <div class="container">
                <a href="<?= url('catalogue') ?>" class="<?= $route === 'catalogue' && empty($_GET['cat']) ? 'active' : '' ?>">Tout le catalogue</a>
                <?php foreach($categoriesNav as $cat): ?>
                    <a href="<?= e($cat->url) ?>" class="<?= ($route === 'catalogue' && (int) ($_GET['cat'] ?? 0) === (int) $cat->id) ? 'active' : '' ?>">
                        <i class="bi <?= e($cat->icon) ?>"></i> <?= e($cat->titre) ?>
                    </a>
                <?php endforeach; ?>
                <a href="<?= url('catalogue', ['promo' => 1]) ?>" class="promo-link">
                    <i class="bi bi-lightning-charge-fill"></i> Promotions
                </a>
            </div>
        </nav>
    </header>

    <main id="contenu">
        <?php if($messages = flashes()): ?>
            <div class="container pt-4">
                <?php foreach($messages as $msg): ?>
                    <div class="alert alert-<?= e($msg['type']) ?> alert-dismissible fade show" role="alert">
                        <?= e($msg['message']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <a href="index.php" class="brand brand-light">
                        <span class="brand-mark"><i class="bi bi-bag-fill"></i></span>
                        <span class="brand-name">Soodou<span>Shop</span></span>
                    </a>
                    <p class="mt-3 mb-0">Le meilleur du high-tech, sélectionné pour vous : smartphones, ordinateurs, tablettes et accessoires.</p>
                </div>
                <div class="col-6 col-lg-2">
                    <h2 class="footer-title">Catalogue</h2>
                    <ul class="list-unstyled">
                        <?php foreach($categoriesNav as $cat): ?>
                            <li><a href="<?= e($cat->url) ?>"><?= e($cat->titre) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h2 class="footer-title">Mon compte</h2>
                    <ul class="list-unstyled">
                        <li><a href="<?= url('account') ?>">Mes commandes</a></li>
                        <li><a href="<?= url('cart') ?>">Mon panier</a></li>
                        <li><a href="<?= url('register') ?>">Créer un compte</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h2 class="footer-title">Projet de démonstration</h2>
                    <p class="mb-2">Site e-commerce en PHP orienté objet, sans framework. Les paiements passent par Stripe en mode test.</p>
                    <a href="admin.php" class="footer-admin"><i class="bi bi-speedometer2 me-1"></i> Accéder au back-office</a>
                </div>
            </div>
            <div class="footer-bottom">
                <span>&copy; 2020-<?= date('Y') ?> Soodou Shop</span>
                <span><i class="bi bi-shield-lock me-1"></i> Paiement sécurisé · <i class="bi bi-credit-card ms-1 me-1"></i> Carte bancaire</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="<?= asset('js/shop.js') ?>"></script>
</body>
</html>
