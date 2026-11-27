<?php
use App\App;
use App\Stats;
use App\Table\Commande;

App::setTitle('Tableau de bord');
$kpis = Stats::kpis(30);
$monthly = Stats::revenueByMonth(12);
$categories = Stats::salesByCategory();
$topProducts = Stats::topProducts(5);
$countries = Stats::salesByCountry(5);
$statuses = Stats::ordersByStatus();
$lowStock = Stats::lowStock(3);
$latest = Commande::latest(6);
$yearRevenue = array_sum(array_column($monthly, 'ca'));
$maxCountry = $countries ? max(array_map(fn($c) => (float) $c->ca, $countries)) : 1;

$trend = function($value){
    if($value === null){
        return '<span class="kpi-trend text-muted">Pas de point de comparaison</span>';
    }
    $up = $value >= 0;
    return '<span class="kpi-trend '.($up ? 'trend-up' : 'trend-down').'"><i class="bi bi-arrow-'.($up ? 'up' : 'down').'-right"></i> '
        .($up ? '+' : '').number_format($value, 1, ',', ' ').' %</span> <span class="text-muted small">vs 30 jours précédents</span>';
};
?>
<div class="page-header">
    <div>
        <h1>Tableau de bord</h1>
        <p>Activité des 30 derniers jours, calculée sur les commandes réglées.</p>
    </div>
    <a href="<?= admin_url('orders.index', ['statut' => 'payee']) ?>" class="btn btn-primary">
        <i class="bi bi-box-seam me-1"></i> <?= $kpis['a_traiter'] ?> commande<?= $kpis['a_traiter'] > 1 ? 's' : '' ?> à traiter
    </a>
</div>

<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3">
        <div class="panel kpi">
            <div class="kpi-label">Chiffre d'affaires <i class="bi bi-currency-euro ic-rose"></i></div>
            <div class="kpi-value"><?= money($kpis['ca']) ?></div>
            <?= $trend($kpis['ca_evolution']) ?>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="panel kpi">
            <div class="kpi-label">Commandes <i class="bi bi-receipt ic-blue"></i></div>
            <div class="kpi-value"><?= $kpis['commandes'] ?></div>
            <?= $trend($kpis['commandes_evolution']) ?>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="panel kpi">
            <div class="kpi-label">Panier moyen <i class="bi bi-bag ic-violet"></i></div>
            <div class="kpi-value"><?= money($kpis['panier_moyen']) ?></div>
            <?= $trend($kpis['panier_evolution']) ?>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="panel kpi">
            <div class="kpi-label">Clients <i class="bi bi-people ic-green"></i></div>
            <div class="kpi-value"><?= $kpis['clients'] ?></div>
            <span class="kpi-trend text-muted"><?= $kpis['nouveaux_clients'] ?> nouveau<?= $kpis['nouveaux_clients'] > 1 ? 'x' : '' ?> sur 30 jours</span>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-xl-8">
        <div class="panel h-100">
            <div class="panel-head">
                <h2>Ventes sur 12 mois</h2>
                <span class="text-muted small">Total : <strong class="text-body"><?= money($yearRevenue) ?></strong></span>
            </div>
            <div class="panel-body"><div class="chart-box"><canvas id="chart-revenue" aria-label="Chiffre d'affaires mensuel" role="img"></canvas></div></div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="panel h-100">
            <div class="panel-head"><h2>Ventes par catégorie</h2></div>
            <div class="panel-body"><div class="chart-box"><canvas id="chart-categories" aria-label="Répartition du chiffre d'affaires par catégorie" role="img"></canvas></div></div>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-xl-8">
        <div class="panel h-100">
            <div class="panel-head">
                <h2>Dernières commandes</h2>
                <a href="<?= admin_url('orders.index') ?>" class="small fw-semibold">Toutes les commandes <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="table-responsive">
                <table class="table table-admin table-hover">
                    <thead><tr><th>Commande</th><th>Client</th><th>Date</th><th>Statut</th><th class="text-end">Total</th></tr></thead>
                    <tbody>
                        <?php foreach($latest as $order): ?>
                            <tr>
                                <td><a href="<?= admin_url('orders.show', ['id' => $order->id]) ?>" class="cell-title"><?= e($order->number) ?></a></td>
                                <td><?= e($order->client ?: 'Client supprimé') ?></td>
                                <td class="text-muted"><?= e(date_fr($order->date_commande)) ?></td>
                                <td><?= order_badge($order->statut) ?></td>
                                <td class="text-end fw-semibold"><?= money($order->total) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="panel h-100">
            <div class="panel-head"><h2>Commandes par statut</h2></div>
            <div class="panel-body">
                <ul class="status-list">
                    <?php foreach($statuses as $statut => $count): ?>
                        <li>
                            <a href="<?= admin_url('orders.index', ['statut' => $statut]) ?>"><?= order_badge($statut) ?></a>
                            <strong><?= $count ?></strong>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-xl-5">
        <div class="panel h-100">
            <div class="panel-head"><h2>Meilleures ventes</h2></div>
            <div class="table-responsive">
                <table class="table table-admin">
                    <thead><tr><th>Produit</th><th class="text-end">Vendus</th><th class="text-end">CA</th></tr></thead>
                    <tbody>
                        <?php foreach($topProducts as $p): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="<?= e(product_image($p->photo)) ?>" alt="" class="thumb">
                                        <a href="<?= admin_url('products.edit', ['id' => $p->id]) ?>" class="cell-title small"><?= e($p->designation) ?></a>
                                    </div>
                                </td>
                                <td class="text-end"><?= (int) $p->quantite ?></td>
                                <td class="text-end fw-semibold text-nowrap"><?= money($p->ca) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-4">
        <div class="panel h-100">
            <div class="panel-head"><h2>Top pays</h2></div>
            <div class="panel-body">
                <?php foreach($countries as $c): ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small">
                            <span class="fw-semibold"><?= e($c->pays) ?></span>
                            <span><?= money($c->ca) ?> · <?= (int) $c->commandes ?> cmd</span>
                        </div>
                        <div class="bar"><span style="width: <?= round((float) $c->ca / $maxCountry * 100) ?>%"></span></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="panel h-100">
            <div class="panel-head"><h2>Stock faible</h2></div>
            <div class="panel-body">
                <?php if(!$lowStock): ?>
                    <p class="text-muted mb-0">Aucun produit sous le seuil de 3 unités.</p>
                <?php endif; ?>
                <ul class="status-list">
                    <?php foreach($lowStock as $p): ?>
                        <li>
                            <a href="<?= admin_url('products.edit', ['id' => $p->id]) ?>" class="small text-body"><?= e($p->designation) ?></a>
                            <span class="stock-pill <?= $p->stock == 0 ? 'out' : 'low' ?>"><?= (int) $p->stock ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<script type="application/json" id="data-monthly"><?= json_encode($monthly, JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<script type="application/json" id="data-categories"><?= json_encode($categories, JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
