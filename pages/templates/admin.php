<?php
use App\App;
use App\Stats;

$statusCounts = Stats::ordersByStatus();
$pendingCount = $statusCounts['en_attente'] + $statusCounts['payee'];
$nav = [
    'home'       => ['Tableau de bord', 'bi-grid-1x2', 'admin.php'],
    'orders'     => ['Commandes', 'bi-receipt', admin_url('orders.index')],
    'products'   => ['Produits', 'bi-box-seam', admin_url('products.index')],
    'categories' => ['Catégories', 'bi-tags', admin_url('categories.index')],
    'brands'     => ['Marques', 'bi-award', admin_url('brands.index')],
    'customers'  => ['Clients', 'bi-people', admin_url('customers.index')],
    'providers'  => ['Fournisseurs', 'bi-truck', admin_url('providers.index')],
    'users'      => ['Administrateurs', 'bi-shield-lock', admin_url('users.index')],
];
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title><?= e(App::getTitle()) ?></title>
    <link rel="icon" type="image/svg+xml" href="images/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= asset('css/admin.css') ?>" rel="stylesheet">
</head>
<body class="admin">
    <aside class="sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar" aria-label="Navigation du back-office">
        <div class="sidebar-brand">
            <a href="admin.php" class="brand">
                <span class="brand-mark"><i class="bi bi-bag-fill"></i></span>
                <span class="brand-name">Soodou<span>Shop</span></span>
            </a>
            <span class="badge-admin">Admin</span>
            <button type="button" class="btn-close btn-close-white d-lg-none ms-auto" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Fermer"></button>
        </div>
        <nav class="sidebar-nav">
            <?php foreach($nav as $key => [$label, $icon, $href]): ?>
                <a href="<?= e($href) ?>" class="<?= $section === $key ? 'active' : '' ?>">
                    <i class="bi <?= $icon ?>"></i> <?= e($label) ?>
                    <?php if($key === 'orders' && $pendingCount > 0): ?><span class="nav-count"><?= $pendingCount ?></span><?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar-footer">
            <a href="index.php" target="_blank" rel="noopener"><i class="bi bi-shop"></i> Voir la boutique <i class="bi bi-box-arrow-up-right ms-auto small"></i></a>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <button class="btn btn-icon d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar" aria-label="Menu">
                <i class="bi bi-list"></i>
            </button>
            <form class="topbar-search d-none d-md-flex" action="admin.php" method="get" role="search">
                <input type="hidden" name="p" value="orders.index">
                <i class="bi bi-search"></i>
                <input type="search" name="q" placeholder="Rechercher une commande, un client…" aria-label="Rechercher une commande">
            </form>
            <div class="ms-auto d-flex align-items-center gap-2">
                <span class="text-muted small d-none d-sm-inline"><?= e(date_fr(time())) ?></span>
                <div class="dropdown">
                    <button class="btn btn-user dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="avatar"><?= e(mb_strtoupper(mb_substr($_SESSION['username'] ?? '?', 0, 1))) ?></span>
                        <span class="d-none d-sm-inline"><?= e(ucfirst($_SESSION['username'] ?? '')) ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li><a class="dropdown-item" href="index.php" target="_blank"><i class="bi bi-shop me-2"></i>Voir la boutique</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="admin.php?p=logout" method="post">
                                <?= csrf_field() ?>
                                <button class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Se déconnecter</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="admin-content">
            <?php foreach(flashes() as $msg): ?>
                <div class="alert alert-<?= e($msg['type']) ?> alert-dismissible fade show" role="alert">
                    <?= e($msg['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            <?php endforeach; ?>
            <?= $content ?>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <?php if($section === 'home'): ?>
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <?php endif; ?>
    <script src="<?= asset('js/admin.js') ?>"></script>
</body>
</html>
