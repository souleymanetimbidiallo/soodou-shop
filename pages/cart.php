<?php
use App\App;
use App\Cart;
use App\Table\Produit;

if(is_post()){
    csrf_verify();
    $action = $_POST['action'] ?? '';
    $product = Produit::find((int) ($_POST['product_id'] ?? 0));

    if($action === 'add' && $product){
        $before = $_SESSION['cart'][$product->id] ?? 0;
        $qty = Cart::add($product, (int) ($_POST['qty'] ?? 1));
        if($qty > $before){
            flash('success', '« '.$product->designation.' » a été ajouté à votre panier.');
        }elseif((int) $product->stock <= 0){
            flash('warning', '« '.$product->designation.' » est épuisé pour le moment.');
        }else{
            flash('warning', 'Vous avez déjà la quantité maximale disponible de « '.$product->designation.' » dans votre panier.');
        }
        // Retour sur la page d'origine si elle fait partie du site
        $back = $_SERVER['HTTP_REFERER'] ?? '';
        $sameSite = $back !== '' && parse_url($back, PHP_URL_HOST) === parse_url('//'.($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST);
        redirect($sameSite ? $back : url('cart'));
    }
    if($action === 'update' && $product){
        $wanted = (int) ($_POST['qty'] ?? 1);
        $qty = Cart::set($product, $wanted);
        if($qty < $wanted){
            flash('warning', 'Seulement '.$qty.' exemplaire(s) disponible(s) pour « '.$product->designation.' ».');
        }
    }
    if($action === 'remove'){
        Cart::remove((int) ($_POST['product_id'] ?? 0));
        flash('info', 'Le produit a été retiré de votre panier.');
    }
    redirect(url('cart'));
}

App::setTitle('Mon panier');
$items = Cart::items();
$total = Cart::total($items);
$count = array_sum(array_column($items, 'qty'));
?>
<div class="container">
    <div class="page-head">
        <h1>Mon panier</h1>
        <?php if($items): ?><p><?= $count ?> article<?= $count > 1 ? 's' : '' ?></p><?php endif; ?>
    </div>

    <?php if(!$items): ?>
        <div class="empty-state">
            <i class="bi bi-bag"></i>
            <h2 class="h5 mt-3">Votre panier est vide</h2>
            <p class="text-muted">Parcourez le catalogue pour trouver votre bonheur.</p>
            <a href="<?= url('catalogue') ?>" class="btn btn-primary">Découvrir le catalogue</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card-soft">
                    <?php foreach($items as $item): $p = $item['product']; ?>
                        <div class="cart-item">
                            <a href="<?= e($p->url) ?>"><img src="<?= e($p->image) ?>" alt=""></a>
                            <div>
                                <span class="product-brand"><?= e($p->marque) ?></span>
                                <a href="<?= e($p->url) ?>" class="cart-item-title d-block"><?= e($p->designation) ?></a>
                                <div class="small text-muted">
                                    <?= money($p->price) ?> l'unité
                                    <?php if($p->stock <= 3): ?> · <span class="text-warning-emphasis">plus que <?= (int) $p->stock ?> en stock</span><?php endif; ?>
                                </div>
                                <div class="cart-item-actions">
                                    <form action="<?= url('cart') ?>" method="post" data-autosubmit>
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="product_id" value="<?= (int) $p->id ?>">
                                        <div class="qty-input qty-sm">
                                            <button type="button" data-step="-1" aria-label="Diminuer la quantité">−</button>
                                            <input type="number" name="qty" value="<?= $item['qty'] ?>" min="1" max="<?= min((int) $p->stock, Cart::MAX_QTY) ?>" aria-label="Quantité">
                                            <button type="button" data-step="1" aria-label="Augmenter la quantité">+</button>
                                        </div>
                                        <noscript><button class="btn btn-sm btn-outline-dark">OK</button></noscript>
                                    </form>
                                    <form action="<?= url('cart') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="remove">
                                        <input type="hidden" name="product_id" value="<?= (int) $p->id ?>">
                                        <button class="btn-link-muted"><i class="bi bi-trash3 me-1"></i>Retirer</button>
                                    </form>
                                </div>
                            </div>
                            <strong class="text-end"><?= money($item['total']) ?></strong>
                        </div>
                    <?php endforeach; ?>
                </div>
                <a href="<?= url('catalogue') ?>" class="link-arrow d-inline-block mt-3"><i class="bi bi-arrow-left"></i> Continuer mes achats</a>
            </div>

            <div class="col-lg-4">
                <div class="card-soft summary">
                    <h2 class="h5 mb-3">Récapitulatif</h2>
                    <div class="summary-row"><span>Sous-total</span><span><?= money($total) ?></span></div>
                    <div class="summary-row"><span>Livraison</span><span class="text-success fw-semibold">Offerte</span></div>
                    <div class="summary-total"><span>Total TTC</span><strong><?= money($total) ?></strong></div>
                    <a href="<?= url('checkout') ?>" class="btn btn-primary btn-lg w-100 mt-4">Passer commande <i class="bi bi-arrow-right ms-1"></i></a>
                    <p class="small text-muted text-center mt-3 mb-0"><i class="bi bi-shield-lock me-1"></i>Paiement sécurisé par carte bancaire</p>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
