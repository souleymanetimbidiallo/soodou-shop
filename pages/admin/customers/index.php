<?php
use App\App;
use App\Table\Client;

App::setTitle('Clients');
$q = mb_strtolower(trim((string) ($_GET['q'] ?? '')));
$clients = array_filter(Client::getAll(), fn($c) => $q === '' || str_contains(mb_strtolower($c->prenom.' '.$c->nom.' '.$c->email.' '.$c->ville), $q));
?>
<div class="page-header">
    <div><h1>Clients</h1><p><?= count($clients) ?> client<?= count($clients) > 1 ? 's' : '' ?></p></div>
    <a href="<?= admin_url('customers.add') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Nouveau client</a>
</div>
<div class="panel">
    <form class="filters-bar" method="get">
        <input type="hidden" name="p" value="customers.index">
        <input type="search" name="q" class="form-control" placeholder="Nom, e-mail ou ville" value="<?= e($_GET['q'] ?? '') ?>">
        <button class="btn btn-light">Rechercher</button>
    </form>
    <div class="table-responsive">
        <table class="table table-admin table-hover">
            <thead><tr><th>Client</th><th>Localisation</th><th>Inscription</th><th class="text-center">Commandes</th><th class="text-end">Total dépensé</th><th></th></tr></thead>
            <tbody>
                <?php foreach($clients as $c): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar"><?= e($c->initials) ?></span>
                                <div>
                                    <a href="<?= admin_url('customers.show', ['id' => $c->id]) ?>" class="cell-title"><?= e($c->fullname) ?></a>
                                    <div class="cell-sub"><?= e($c->email) ?></div>
                                </div>
                            </div>
                        </td>
                        <td><?= e($c->ville) ?><div class="cell-sub"><?= e($c->pays) ?></div></td>
                        <td class="text-muted"><?= e(date_fr($c->date_inscription)) ?></td>
                        <td class="text-center"><?= (int) $c->nb_commandes ?></td>
                        <td class="text-end fw-semibold"><?= money($c->total_depense) ?></td>
                        <td><div class="actions">
                            <a href="<?= admin_url('customers.show', ['id' => $c->id]) ?>" class="btn btn-sm btn-light" title="Fiche client"><i class="bi bi-person-lines-fill"></i></a>
                            <a href="<?= admin_url('customers.edit', ['id' => $c->id]) ?>" class="btn btn-sm btn-light" title="Modifier"><i class="bi bi-pencil"></i></a>
                            <?= delete_button('customers.delete', $c->id, 'Supprimer le client '.$c->fullname.' ? Ses commandes seront conservées sans client associé.') ?>
                        </div></td>
                    </tr>
                <?php endforeach; ?>
                <?php if(!$clients): ?><tr><td colspan="6" class="empty">Aucun client trouvé.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
