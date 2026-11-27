<?php
use App\App;
use App\Table\Commande;

$order = Commande::find((int) ($_GET['id'] ?? 0));
if(!$order){
    flash('danger', 'Commande introuvable.');
    redirect(admin_url('orders.index'));
}

if(is_post()){
    $statut = (string) ($_POST['statut'] ?? '');
    if($statut === 'payee' && $order->statut === 'en_attente'){
        // Encaissement manuel (virement, chèque…)
        Commande::markPaid($order->id, trim((string) ($_POST['mode_paiement'] ?? '')) ?: 'Paiement manuel');
        flash('success', 'Le paiement a été enregistré.');
    }elseif(in_array($statut, Commande::STATUTS, true)){
        Commande::setStatus($order->id, $statut);
        flash('success', 'Statut mis à jour : '.order_status($statut)[0].'.');
    }
    redirect(admin_url('orders.show', ['id' => $order->id]));
}

App::setTitle('Commande '.$order->number);
$lines = Commande::lines($order->id);
// Étapes possibles selon le statut actuel
$next = [
    'en_attente' => ['payee' => 'Enregistrer le paiement', 'annulee' => 'Annuler'],
    'payee'      => ['expediee' => 'Marquer comme expédiée', 'annulee' => 'Annuler'],
    'expediee'   => ['livree' => 'Marquer comme livrée'],
    'livree'     => [],
    'annulee'    => [],
][$order->statut] ?? [];
?>
<div class="page-header">
    <div>
        <nav aria-label="Fil d'Ariane"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= admin_url('orders.index') ?>">Commandes</a></li><li class="breadcrumb-item active"><?= e($order->number) ?></li></ol></nav>
        <div class="d-flex align-items-center gap-3">
            <h1>Commande <?= e($order->number) ?></h1>
            <?= order_badge($order->statut) ?>
        </div>
        <p>Passée le <?= e(date_fr($order->date_commande, true)) ?></p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?php foreach($next as $statut => $label): ?>
            <form method="post" <?= $statut === 'annulee' ? 'data-confirm="Annuler cette commande ? Les articles seront remis en stock."' : '' ?>>
                <?= csrf_field() ?>
                <input type="hidden" name="statut" value="<?= e($statut) ?>">
                <button class="btn <?= $statut === 'annulee' ? 'btn-light text-danger' : 'btn-primary' ?>"><?= e($label) ?></button>
            </form>
        <?php endforeach; ?>
    </div>
</div>

<div class="row g-3">
    <div class="col-xl-8">
        <div class="panel">
            <div class="panel-head"><h2>Articles</h2><span class="text-muted small"><?= (int) $order->articles ?> article(s)</span></div>
            <div class="table-responsive">
                <table class="table table-admin">
                    <thead><tr><th>Produit</th><th class="text-end">Prix unitaire</th><th class="text-center">Qté</th><th class="text-end">Sous-total</th></tr></thead>
                    <tbody>
                        <?php foreach($lines as $line): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="<?= e(product_image($line->photo)) ?>" alt="" class="thumb">
                                        <a href="<?= admin_url('products.edit', ['id' => $line->id_produit]) ?>" class="cell-title"><?= e($line->designation) ?></a>
                                    </div>
                                </td>
                                <td class="text-end"><?= money($line->prix_unitaire) ?></td>
                                <td class="text-center"><?= (int) $line->quantite ?></td>
                                <td class="text-end fw-semibold"><?= money($line->sous_total) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr><td colspan="3" class="text-end">Livraison</td><td class="text-end">Offerte</td></tr>
                        <tr><td colspan="3" class="text-end fw-bold">Total TTC</td><td class="text-end fw-bold fs-5"><?= money($order->total) ?></td></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="panel mb-3">
            <div class="panel-head"><h2>Client</h2></div>
            <div class="panel-body">
                <?php if($order->id_client): ?>
                    <a href="<?= admin_url('customers.show', ['id' => $order->id_client]) ?>" class="cell-title"><?= e($order->client) ?></a>
                    <div class="text-muted small mb-3"><?= e($order->email) ?></div>
                <?php else: ?>
                    <p class="text-muted">Client supprimé</p>
                <?php endif; ?>
                <h3 class="h6">Adresse de livraison</h3>
                <p class="small mb-0"><?= nl2br(e($order->adresse_livraison ?: 'Non renseignée')) ?></p>
            </div>
        </div>
        <div class="panel">
            <div class="panel-head"><h2>Paiement</h2></div>
            <div class="panel-body">
                <?php if($order->isPaid): ?>
                    <dl class="detail-list small">
                        <dt>Montant</dt><dd class="fw-semibold"><?= money($order->montant_reg) ?></dd>
                        <dt>Date</dt><dd><?= e(date_fr($order->date_reg, true)) ?></dd>
                        <dt>Mode</dt><dd><?= e($order->mode_paiement) ?></dd>
                        <?php if($order->reference_paiement): ?><dt>Référence</dt><dd class="text-break"><code><?= e($order->reference_paiement) ?></code></dd><?php endif; ?>
                    </dl>
                <?php elseif($order->statut === 'annulee'): ?>
                    <p class="text-muted mb-0">Commande annulée.</p>
                <?php else: ?>
                    <p class="text-muted small">En attente du paiement du client.</p>
                    <form method="post" class="d-flex gap-2">
                        <?= csrf_field() ?>
                        <input type="hidden" name="statut" value="payee">
                        <input type="text" name="mode_paiement" class="form-control form-control-sm" placeholder="Mode (ex. virement)">
                        <button class="btn btn-sm btn-primary text-nowrap">Encaisser</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
        <div class="mt-3 text-end">
            <?= delete_button('orders.delete', $order->id, 'Supprimer définitivement la commande '.$order->number.' ?', 'Supprimer la commande') ?>
        </div>
    </div>
</div>
