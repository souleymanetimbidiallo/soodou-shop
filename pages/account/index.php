<?php
use App\App;
use App\Table\Client;
use App\Table\Commande;

$client = Client::current();
if(!$client){
    redirect(url('login', ['next' => 'account']));
}
$orders = Commande::forClient($client->id);
App::setTitle('Mes commandes');
?>
<div class="container">
    <div class="page-head d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
            <span class="eyebrow">Espace client</span>
            <h1>Bonjour <?= e($client->prenom) ?></h1>
            <p><?= e($client->email) ?> · client depuis <?= e(date_fr($client->date_inscription)) ?></p>
        </div>
        <div class="d-flex gap-4 text-end">
            <div><div class="text-muted small">Commandes</div><div class="h4 mb-0"><?= (int) $client->nb_commandes ?></div></div>
            <div><div class="text-muted small">Total dépensé</div><div class="h4 mb-0"><?= money($client->total_depense) ?></div></div>
        </div>
    </div>

    <h2 class="h5 mb-3">Mes commandes</h2>
    <?php if(!$orders): ?>
        <div class="empty-state">
            <i class="bi bi-receipt"></i>
            <h3 class="h5 mt-3">Aucune commande pour le moment</h3>
            <a href="<?= url('catalogue') ?>" class="btn btn-primary mt-2">Découvrir le catalogue</a>
        </div>
    <?php else: ?>
        <div class="card-soft overflow-hidden">
            <?php foreach($orders as $order): $lines = Commande::lines($order->id); ?>
                <a href="<?= url('order', ['id' => $order->id]) ?>" class="order-row">
                    <div>
                        <div class="fw-semibold"><?= e($order->number) ?></div>
                        <div class="small text-muted"><?= e(date_fr($order->date_commande)) ?> · <?= (int) $order->articles ?> article<?= $order->articles > 1 ? 's' : '' ?></div>
                    </div>
                    <div class="order-thumbs hide-sm">
                        <?php foreach(array_slice($lines, 0, 4) as $line): ?>
                            <img src="<?= e(product_image($line->photo)) ?>" alt="" title="<?= e($line->designation) ?>">
                        <?php endforeach; ?>
                    </div>
                    <div class="hide-sm"><?= order_badge($order->statut) ?></div>
                    <div class="text-end">
                        <strong><?= money($order->total) ?></strong>
                        <i class="bi bi-chevron-right ms-2 text-muted"></i>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
