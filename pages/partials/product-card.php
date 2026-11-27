<?php /** @var App\Table\Produit $product */ ?>
<article class="product-card">
    <a href="<?= e($product->url) ?>" class="product-media" tabindex="-1" aria-hidden="true">
        <div class="product-badges">
            <?php if(!$product->inStock): ?>
                <span class="badge-soldout">Épuisé</span>
            <?php elseif($product->discount): ?>
                <span class="badge-promo">-<?= $product->discount ?> %</span>
            <?php endif; ?>
            <?php if(strtotime($product->date_ajout) > strtotime('-60 days')): ?>
                <span class="badge-new">Nouveau</span>
            <?php endif; ?>
        </div>
        <img src="<?= e($product->image) ?>" alt="" loading="lazy">
    </a>
    <div class="product-body">
        <span class="product-brand"><?= e($product->marque) ?></span>
        <h3 class="product-title"><a href="<?= e($product->url) ?>"><?= e($product->designation) ?></a></h3>
        <p class="product-extract"><?= e($product->extract) ?></p>
        <div class="product-footer">
            <div>
                <span class="price <?= $product->prix_promo ? 'price-promo' : '' ?>"><?= money($product->price) ?></span>
                <?php if($product->prix_promo): ?><span class="price-old"><?= money($product->prix) ?></span><?php endif; ?>
            </div>
            <?php if($product->inStock): ?>
                <form action="<?= url('cart') ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?= (int) $product->id ?>">
                    <button class="btn btn-dark btn-cart" type="submit" aria-label="Ajouter « <?= e($product->designation) ?> » au panier" title="Ajouter au panier">
                        <i class="bi bi-bag-plus"></i>
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</article>
