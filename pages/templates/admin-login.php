<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Connexion · Back-office Soodou Shop</title>
    <link rel="icon" type="image/svg+xml" href="images/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= asset('css/admin.css') ?>" rel="stylesheet">
</head>
<body class="admin-login">
    <div class="login-split">
        <section class="login-visual" aria-hidden="true">
            <a href="index.php" class="brand brand-light">
                <span class="brand-mark"><i class="bi bi-bag-fill"></i></span>
                <span class="brand-name">Soodou<span>Shop</span></span>
            </a>
            <div>
                <h1>Pilotez votre boutique.</h1>
                <p>Commandes, catalogue, clients et statistiques de ventes, au même endroit.</p>
            </div>
            <ul class="login-features">
                <li><i class="bi bi-graph-up-arrow"></i> Chiffre d'affaires et tendances en temps réel</li>
                <li><i class="bi bi-box-seam"></i> Gestion du catalogue et des stocks</li>
                <li><i class="bi bi-receipt"></i> Suivi des commandes, du paiement à la livraison</li>
            </ul>
        </section>

        <section class="login-form">
            <form method="post" class="w-100" style="max-width: 380px">
                <?= csrf_field() ?>
                <h2 class="h3 mb-1">Connexion</h2>
                <p class="text-muted mb-4">Accès réservé aux administrateurs.</p>

                <?php if($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>

                <div class="mb-3">
                    <label for="username" class="form-label">Identifiant</label>
                    <input type="text" class="form-control form-control-lg" id="username" name="username" value="<?= e(old('username')) ?>" required autocomplete="username" autofocus>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" class="form-control form-control-lg" id="password" name="password" required autocomplete="current-password">
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100">Se connecter</button>

                <div class="demo-hint mt-4">
                    <i class="bi bi-person-badge me-1"></i> Compte de démonstration : <strong>demo</strong> / <strong>demo</strong>
                </div>
                <a href="index.php" class="d-inline-block mt-4 small text-muted"><i class="bi bi-arrow-left me-1"></i> Retour à la boutique</a>
            </form>
        </section>
    </div>
</body>
</html>
