<?php
use App\App;
use App\Table\Client;
use App\Table\Commande;

$client = Client::current();
if(!$client){
    redirect(url('login', ['next' => 'account']));
}
$order = Commande::find((int) ($_GET['id'] ?? 0));
if(!$order || (int) $order->id_client !== (int) $client->id){
    App::notFound();
}

// Le client peut annuler une commande tant qu'elle n'est pas payée
if(is_post() && ($_POST['action'] ?? '') === 'cancel'){
    csrf_verify();
    if($order->statut === 'en_attente'){
        Commande::setStatus($order->id, 'annulee');
        flash('info', 'La commande '.$order->number.' a été annulée.');
    }
    redirect(url('order', ['id' => $order->id]));
}

$lines = Commande::lines($order->id);
App::setTitle('Commande '.$order->number);

$steps = ['payee' => 'Payée', 'expediee' => 'Expédiée', 'livree' => 'Livrée'];
$reached = array_search($order->statut, array_keys($steps), true);
?>
<div class="container">
    <div class="page-head">
        <nav aria-label="Fil d'Ariane">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= url('account') ?>">Mes commandes</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= e($order->number) ?></li>
            </ol>
        </nav>
        <div class="d-flex flex-wrap align-items-center gap-3 mt-1">
            <h1 class="mb-0">Commande <?= e($order->number) ?></h1>
            <?= order_badge($order->statut) ?>
        </div>
        <p>Passée le <?= e(date_fr($order->date_commande, true)) ?></p>
    </div>

    <?php if($order->statut === 'en_attente'): ?>
        <div class="alert alert-warning d-flex flex-wrap align-items-center justify-content-between gap-3">
            <span><i class="bi bi-hourglass-split me-1"></i> Cette commande attend votre paiement. Les articles sont réservés.</span>
            <div class="d-flex gap-2">
                <form method="post" onsubmit="return confirm('Annuler cette commande ?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="cancel">
                    <button class="btn btn-sm btn-outline-dark">Annuler la commande</button>
                </form>
                <a href="<?= url('pay', ['order' => $order->id]) ?>" class="btn btn-sm btn-primary">Payer <?= money($order->total) ?></a>
            </div>
        </div>
    <?php elseif($order->statut !== 'annulee'): ?>
        <div class="card-soft p-4 mb-4">
            <div class="steps mb-0">
                <?php $i = 0; foreach($steps as $key => $label): ?>
                    <?php if($i > 0): ?><span class="sep"></span><?php endif; ?>
                    <span class="<?= $i <= $reached ? 'done' : '' ?>"><b><?= $i <= $reached ? '<i class="bi bi-check"></i>' : $i + 1 ?></b> <?= e($label) ?></span>
                <?php $i++; endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card-soft">
                <?php foreach($lines as $line): ?>
                    <div class="cart-item">
                        <a href="<?= url('product', ['id' => $line->id_produit]) ?>"><img src="<?= e(product_image($line->photo)) ?>" alt=""></a>
                        <div>
                            <a href="<?= url('product', ['id' => $line->id_produit]) ?>" class="cart-item-title d-block"><?= e($line->designation) ?></a>
                            <div class="small text-muted"><?= (int) $line->quantite ?> × <?= money($line->prix_unitaire) ?></div>
                        </div>
                        <strong><?= money($line->sous_total) ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card-soft summary">
                <div class="summary-row"><span>Sous-total</span><span><?= money($order->total) ?></span></div>
                <div class="summary-row"><span>Livraison</span><span class="text-success fw-semibold">Offerte</span></div>
                <div class="summary-total"><span>Total TTC</span><strong><?= money($order->total) ?></strong></div>
                <?php if($order->isPaid): ?>
                    <p class="small text-muted mt-3 mb-0"><i class="bi bi-credit-card me-1"></i><?= e($order->mode_paiement) ?> le <?= e(date_fr($order->date_reg)) ?></p>
                <?php endif; ?>
                <h2 class="h6 mt-4">Adresse de livraison</h2>
                <p class="small text-muted mb-0"><?= nl2br(e($order->adresse_livraison)) ?></p>
            </div>
        </div>
    </div>
</div>
