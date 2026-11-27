<?php
App\App::setTitle('Page introuvable');
http_response_code(404);
?>
<div class="container">
    <div class="error-page">
        <div class="code">404</div>
        <h1 class="h3 mt-3">Cette page est introuvable</h1>
        <p class="text-muted">Le produit ou la page que vous cherchez n'existe pas ou n'est plus disponible.</p>
        <div class="d-flex justify-content-center gap-2 mt-4">
            <a href="index.php" class="btn btn-dark">Retour à l'accueil</a>
            <a href="<?= url('catalogue') ?>" class="btn btn-outline-dark">Voir le catalogue</a>
        </div>
    </div>
</div>
