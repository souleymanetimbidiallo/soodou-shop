<?php
use App\App;
use App\Stats;
use App\Table\Commande;

App::setTitle('Commandes');
$filters = ['statut' => (string) ($_GET['statut'] ?? ''), 'q' => trim((string) ($_GET['q'] ?? ''))];
$orders = Commande::search($filters);
$counts = Stats::ordersByStatus();
?>
<div class="page-header">
    <div>
        <h1>Commandes</h1>
        <p><?= count($orders) ?> commande<?= count($orders) > 1 ? 's' : '' ?><?= $filters['statut'] || $filters['q'] ? ' correspondant aux filtres' : '' ?></p>
    </div>
</div>

<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="<?= admin_url('orders.index') ?>" class="btn btn-sm <?= $filters['statut'] === '' ? 'btn-dark' : 'btn-light' ?>">Toutes <span class="opacity-75 ms-1"><?= array_sum($counts) ?></span></a>
    <?php foreach($counts as $statut => $n): ?>
        <a href="<?= admin_url('orders.index', ['statut' => $statut]) ?>" class="btn btn-sm <?= $filters['statut'] === $statut ? 'btn-dark' : 'btn-light' ?>">
            <?= e(order_status($statut)[0]) ?> <span class="opacity-75 ms-1"><?= $n ?></span>
        </a>
    <?php endforeach; ?>
</div>

<div class="panel">
    <form class="filters-bar" method="get">
        <input type="hidden" name="p" value="orders.index">
        <?php if($filters['statut']): ?><input type="hidden" name="statut" value="<?= e($filters['statut']) ?>"><?php endif; ?>
        <input type="search" name="q" class="form-control" placeholder="N° de commande, client ou e-mail" value="<?= e($filters['q']) ?>">
        <button class="btn btn-light">Rechercher</button>
        <?php if($filters['q']): ?><a href="<?= admin_url('orders.index', $filters['statut'] ? ['statut' => $filters['statut']] : []) ?>" class="small">Effacer</a><?php endif; ?>
    </form>
    <div class="table-responsive">
        <table class="table table-admin table-hover">
            <thead><tr><th>Commande</th><th>Client</th><th>Date</th><th class="text-center">Articles</th><th>Statut</th><th class="text-end">Total</th><th></th></tr></thead>
            <tbody>
                <?php foreach($orders as $order): ?>
                    <tr>
                        <td><a href="<?= admin_url('orders.show', ['id' => $order->id]) ?>" class="cell-title"><?= e($order->number) ?></a></td>
                        <td>
                            <div><?= e($order->client ?: 'Client supprimé') ?></div>
                            <div class="cell-sub"><?= e($order->email) ?></div>
                        </td>
                        <td class="text-muted text-nowrap"><?= e(date_fr($order->date_commande, true)) ?></td>
                        <td class="text-center"><?= (int) $order->articles ?></td>
                        <td><?= order_badge($order->statut) ?></td>
                        <td class="text-end fw-semibold text-nowrap"><?= money($order->total) ?></td>
                        <td><div class="actions"><a href="<?= admin_url('orders.show', ['id' => $order->id]) ?>" class="btn btn-sm btn-light">Détails</a></div></td>
                    </tr>
                <?php endforeach; ?>
                <?php if(!$orders): ?><tr><td colspan="7" class="empty">Aucune commande trouvée.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
