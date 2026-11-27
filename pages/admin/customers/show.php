<?php
use App\App;
use App\Table\Client;
use App\Table\Commande;

$client = Client::find((int) ($_GET['id'] ?? 0));
if(!$client){ flash('danger', 'Client introuvable.'); redirect(admin_url('customers.index')); }
App::setTitle($client->fullname);
$orders = Commande::forClient($client->id);
?>
<div class="page-header">
    <div>
        <nav aria-label="Fil d'Ariane"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= admin_url('customers.index') ?>">Clients</a></li><li class="breadcrumb-item active"><?= e($client->fullname) ?></li></ol></nav>
        <h1><?= e($client->fullname) ?></h1>
        <p>Client depuis le <?= e(date_fr($client->date_inscription)) ?></p>
    </div>
    <a href="<?= admin_url('customers.edit', ['id' => $client->id]) ?>" class="btn btn-light"><i class="bi bi-pencil me-1"></i> Modifier</a>
</div>
<div class="row g-3">
    <div class="col-xl-4">
        <div class="panel mb-3">
            <div class="panel-head"><h2>Coordonnées</h2></div>
            <div class="panel-body">
                <dl class="detail-list">
                    <dt>E-mail</dt><dd><a href="mailto:<?= e($client->email) ?>"><?= e($client->email) ?></a></dd>
                    <dt>Téléphone</dt><dd><?= e($client->tel ?: '—') ?></dd>
                    <dt>Adresse</dt><dd><?= e($client->adresse ?: '—') ?><br><?= e(trim($client->cp.' '.$client->ville)) ?></dd>
                    <dt>Pays</dt><dd><?= e($client->pays) ?></dd>
                </dl>
            </div>
        </div>
        <div class="row g-3">
            <div class="col-6"><div class="panel kpi"><div class="kpi-label">Commandes</div><div class="kpi-value"><?= (int) $client->nb_commandes ?></div></div></div>
            <div class="col-6"><div class="panel kpi"><div class="kpi-label">Total dépensé</div><div class="kpi-value fs-4"><?= money($client->total_depense) ?></div></div></div>
        </div>
    </div>
    <div class="col-xl-8">
        <div class="panel">
            <div class="panel-head"><h2>Historique des commandes</h2></div>
            <div class="table-responsive">
                <table class="table table-admin table-hover">
                    <thead><tr><th>Commande</th><th>Date</th><th>Statut</th><th class="text-end">Total</th></tr></thead>
                    <tbody>
                        <?php foreach($orders as $o): ?>
                            <tr>
                                <td><a href="<?= admin_url('orders.show', ['id' => $o->id]) ?>" class="cell-title"><?= e($o->number) ?></a></td>
                                <td class="text-muted"><?= e(date_fr($o->date_commande)) ?></td>
                                <td><?= order_badge($o->statut) ?></td>
                                <td class="text-end fw-semibold"><?= money($o->total) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if(!$orders): ?><tr><td colspan="4" class="empty">Aucune commande.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
