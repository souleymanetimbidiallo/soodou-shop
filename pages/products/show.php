<?php
use App\App;
use App\Cart;
use App\Table\Produit;

$product = Produit::find((int) ($_GET['id'] ?? 0));
if(!$product){
    App::notFound();
}
App::setTitle($product->designation);
$related = Produit::related($product, 4);
$maxQty = min((int) $product->stock, Cart::MAX_QTY);
?>
<div class="container">
    <div class="page-head pb-3">
        <nav aria-label="Fil d'Ariane">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                <li class="breadcrumb-item"><a href="<?= url('catalogue', ['cat' => $product->id_categorie]) ?>"><?= e($product->categorie) ?></a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= e($product->designation) ?></li>
            </ol>
        </nav>
    </div>

    <div class="row g-5">
        <div class="col-lg-7">
            <div class="product-gallery">
                <div class="product-badges">
                    <?php if($product->discount): ?><span class="badge-promo">-<?= $product->discount ?> %</span><?php endif; ?>
                    <?php if(!$product->inStock): ?><span class="badge-soldout">Épuisé</span><?php endif; ?>
                </div>
                <img src="<?= e($product->image) ?>" alt="<?= e($product->designation) ?>">
            </div>
        </div>

        <div class="col-lg-5">
            <div class="product-info">
                <a href="<?= url('catalogue', ['brands' => [$product->id_marque]]) ?>" class="product-brand"><?= e($product->marque) ?></a>
                <h1><?= e($product->designation) ?></h1>

                <div class="product-price">
                    <span class="price <?= $product->prix_promo ? 'price-promo' : '' ?>"><?= money($product->price) ?></span>
                    <?php if($product->prix_promo): ?>
                        <span class="price-old fs-5"><?= money($product->prix) ?></span>
                        <span class="saving">Vous économisez <?= money($product->prix - $product->prix_promo) ?></span>
                    <?php endif; ?>
                </div>
                <p class="text-muted small mb-0">TVA incluse · Livraison offerte</p>

                <div class="buy-box">
                    <?php if($product->stock > 5): ?>
                        <span class="stock stock-ok">En stock, expédié sous 24 h</span>
                    <?php elseif($product->stock > 0): ?>
                        <span class="stock stock-low">Plus que <?= (int) $product->stock ?> en stock</span>
                    <?php else: ?>
                        <span class="stock stock-out">Épuisé pour le moment</span>
                    <?php endif; ?>

                    <?php if($product->inStock): ?>
                        <form action="<?= url('cart') ?>" method="post" class="d-flex flex-wrap gap-2 mt-3">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="<?= (int) $product->id ?>">
                            <div class="qty-input">
                                <button type="button" data-step="-1" aria-label="Diminuer la quantité">−</button>
                                <input type="number" name="qty" value="1" min="1" max="<?= $maxQty ?>" aria-label="Quantité">
                                <button type="button" data-step="1" aria-label="Augmenter la quantité">+</button>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg flex-grow-1">
                                <i class="bi bi-bag-plus me-1"></i> Ajouter au panier
                            </button>
                        </form>
                    <?php else: ?>
                        <button class="btn btn-outline-dark btn-lg w-100 mt-3" disabled>Indisponible</button>
                    <?php endif; ?>
                </div>

                <div class="reassurance mb-4">
                    <div><i class="bi bi-truck"></i> Livraison offerte</div>
                    <div><i class="bi bi-arrow-counterclockwise"></i> Retours 30 jours</div>
                    <div><i class="bi bi-award"></i> Garantie 2 ans</div>
                </div>

                <h2 class="h5 mb-3">Caractéristiques</h2>
                <ul class="spec-list">
                    <?php foreach($product->specs as $spec): ?>
                        <li><i class="bi bi-check2"></i><span><?= e($spec) ?></span></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>

    <?php if($related): ?>
        <section class="section pb-0">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Dans la même catégorie</span>
                    <h2>Vous aimerez aussi</h2>
                </div>
                <a href="<?= url('catalogue', ['cat' => $product->id_categorie]) ?>" class="link-arrow">Voir la catégorie <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="product-grid">
                <?php foreach($related as $p) partial('product-card', ['product' => $p]); ?>
            </div>
        </section>
    <?php endif; ?>
</div>
