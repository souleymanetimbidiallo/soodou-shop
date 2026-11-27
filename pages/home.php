<?php
use App\Table\Categorie;
use App\Table\Marque;
use App\Table\Produit;

$categories = Categorie::withCounts();
$promos = Produit::promos(4);
$bestSellers = Produit::bestSellers(4);
$latest = Produit::latest(4);
$brands = Marque::withCounts();
$topPromo = $promos[0] ?? null;

$slides = [
    ['img' => 'images/slider-1.jpg', 'eyebrow' => 'Nouvelle collection', 'title' => 'Le meilleur du high-tech, sans compromis.', 'text' => 'Smartphones, ordinateurs et accessoires sélectionnés parmi les plus grandes marques.', 'cta' => 'Découvrir le catalogue', 'href' => url('catalogue')],
    ['img' => 'images/slider-2.jpg', 'eyebrow' => 'Smartphones', 'title' => 'Commandez où que vous soyez.', 'text' => 'Les derniers iPhone et Galaxy, livrés rapidement chez vous.', 'cta' => 'Voir les smartphones', 'href' => url('catalogue', ['cat' => 2])],
    ['img' => 'images/slider-3.jpg', 'eyebrow' => 'Bons plans', 'title' => $topPromo ? 'Jusqu\'à -'.$topPromo->discount.' % sur une sélection.' : 'Des promotions toute l\'année.', 'text' => 'Profitez de nos promotions sur les ordinateurs, écrans et montres connectées.', 'cta' => 'Voir les promotions', 'href' => url('catalogue', ['promo' => 1])],
];
?>
<section class="hero">
    <div class="container">
        <div id="heroCarousel" class="carousel slide carousel-fade hero-carousel" data-bs-ride="carousel" data-bs-interval="6000">
            <div class="carousel-indicators">
                <?php foreach($slides as $i => $slide): ?>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?= $i ?>" class="<?= $i === 0 ? 'active' : '' ?>" <?= $i === 0 ? 'aria-current="true"' : '' ?> aria-label="Diapositive <?= $i + 1 ?>"></button>
                <?php endforeach; ?>
            </div>
            <div class="carousel-inner">
                <?php foreach($slides as $i => $slide): ?>
                    <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                        <div class="hero-slide">
                            <img src="<?= e($slide['img']) ?>" alt="" <?= $i > 0 ? 'loading="lazy"' : 'fetchpriority="high"' ?>>
                            <div class="hero-content">
                                <span class="eyebrow"><?= e($slide['eyebrow']) ?></span>
                                <?php if($i === 0): ?>
                                    <h1><?= e($slide['title']) ?></h1>
                                <?php else: ?>
                                    <h2 class="h1"><?= e($slide['title']) ?></h2>
                                <?php endif; ?>
                                <p><?= e($slide['text']) ?></p>
                                <div><a href="<?= e($slide['href']) ?>" class="btn btn-light btn-lg"><?= e($slide['cta']) ?> <i class="bi bi-arrow-right ms-1"></i></a></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="perks">
            <div class="perk"><i class="bi bi-truck"></i><div><strong>Livraison offerte</strong><span>Sur toutes les commandes</span></div></div>
            <div class="perk"><i class="bi bi-arrow-counterclockwise"></i><div><strong>30 jours pour changer d'avis</strong><span>Retours simples</span></div></div>
            <div class="perk"><i class="bi bi-shield-check"></i><div><strong>Paiement sécurisé</strong><span>Carte bancaire via Stripe</span></div></div>
            <div class="perk"><i class="bi bi-award"></i><div><strong>Garantie 2 ans</strong><span>Sur tous les produits</span></div></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">Rayons</span>
                <h2>Parcourir par catégorie</h2>
            </div>
            <a href="<?= url('catalogue') ?>" class="link-arrow">Tout le catalogue <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="category-grid">
            <?php foreach($categories as $cat): ?>
                <a href="<?= e($cat->url) ?>" class="category-card">
                    <i class="bi <?= e($cat->icon) ?>"></i>
                    <div>
                        <strong class="d-block"><?= e($cat->titre) ?></strong>
                        <small><?= (int) $cat->nb_produits ?> produit<?= $cat->nb_produits > 1 ? 's' : '' ?></small>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if($bestSellers): ?>
<section class="section section-muted">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow"><i class="bi bi-fire"></i> Tendances</span>
                <h2>Les meilleures ventes</h2>
                <p>Les produits préférés de nos clients.</p>
            </div>
            <a href="<?= url('catalogue', ['sort' => 'ventes']) ?>" class="link-arrow">Voir tout <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="product-grid">
            <?php foreach($bestSellers as $product) partial('product-card', ['product' => $product]); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if($topPromo): ?>
<section class="section-sm">
    <div class="container">
        <div class="promo-banner">
            <span class="eyebrow text-white-50">Offre du moment</span>
            <h2 class="mt-2"><?= e($topPromo->designation) ?></h2>
            <p class="lead mb-4">
                <?= money($topPromo->price) ?> au lieu de <del><?= money($topPromo->prix) ?></del>,
                soit <?= $topPromo->discount ?> % de réduction.
            </p>
            <a href="<?= e($topPromo->url) ?>" class="btn btn-light btn-lg">J'en profite <i class="bi bi-arrow-right ms-1"></i></a>
            <img src="<?= e($topPromo->image) ?>" alt="">
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow"><i class="bi bi-lightning-charge-fill"></i> Promotions</span>
                <h2>Les bons plans</h2>
                <p>Les meilleures réductions du moment.</p>
            </div>
            <a href="<?= url('catalogue', ['promo' => 1]) ?>" class="link-arrow">Toutes les promotions <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="product-grid">
            <?php foreach($promos as $product) partial('product-card', ['product' => $product]); ?>
        </div>
    </div>
</section>

<section class="section section-muted">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">Nouveautés</span>
                <h2>Derniers arrivages</h2>
            </div>
            <a href="<?= url('catalogue', ['sort' => 'nouveautes']) ?>" class="link-arrow">Voir les nouveautés <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="product-grid">
            <?php foreach($latest as $product) partial('product-card', ['product' => $product]); ?>
        </div>
    </div>
</section>

<section class="section-sm">
    <div class="container text-center">
        <h2 class="h4 mb-4">Nos marques</h2>
        <div class="brand-strip">
            <?php foreach($brands as $brand): ?>
                <a href="<?= e($brand->url) ?>"><?= e($brand->nom) ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
