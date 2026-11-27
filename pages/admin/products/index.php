<?php
use App\App;
use App\Table\Categorie;
use App\Table\Produit;

App::setTitle('Produits');
$filters = ['q' => trim((string) ($_GET['q'] ?? '')), 'cat' => (int) ($_GET['cat'] ?? 0), 'sort' => 'nom'];
$products = Produit::search($filters, 1, 500)['items'];
$categories = Categorie::list('id', 'titre');
?>
<div class="page-header">
    <div>
        <h1>Produits</h1>
        <p><?= count($products) ?> produit<?= count($products) > 1 ? 's' : '' ?> au catalogue</p>
    </div>
    <a href="<?= admin_url('products.add') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Nouveau produit</a>
</div>

<div class="panel">
    <form class="filters-bar" method="get" data-autosubmit>
        <input type="hidden" name="p" value="products.index">
        <input type="search" name="q" class="form-control" placeholder="Rechercher…" value="<?= e($filters['q']) ?>">
        <select name="cat" class="form-select">
            <option value="">Toutes les catégories</option>
            <?php foreach($categories as $id => $titre): ?>
                <option value="<?= $id ?>" <?= $filters['cat'] === (int) $id ? 'selected' : '' ?>><?= e($titre) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-light">Filtrer</button>
    </form>
    <div class="table-responsive">
        <table class="table table-admin table-hover">
            <thead>
                <tr><th>Produit</th><th>Catégorie</th><th class="text-end">Prix</th><th class="text-center">Stock</th><th class="text-end">Vendus</th><th></th></tr>
            </thead>
            <tbody>
                <?php foreach($products as $p): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="<?= e($p->image) ?>" alt="" class="thumb">
                                <div>
                                    <a href="<?= admin_url('products.edit', ['id' => $p->id]) ?>" class="cell-title"><?= e($p->designation) ?></a>
                                    <div class="cell-sub"><?= e($p->marque) ?> · réf. <?= (int) $p->id ?></div>
                                </div>
                            </div>
                        </td>
                        <td><?= e($p->categorie) ?></td>
                        <td class="text-end text-nowrap">
                            <strong><?= money($p->price) ?></strong>
                            <?php if($p->prix_promo): ?><div class="cell-sub"><del><?= money($p->prix) ?></del> · -<?= $p->discount ?> %</div><?php endif; ?>
                        </td>
                        <td class="text-center"><span class="stock-pill <?= $p->stock == 0 ? 'out' : ($p->stock <= 3 ? 'low' : 'ok') ?>"><?= (int) $p->stock ?></span></td>
                        <td class="text-end"><?= (int) ($p->ventes ?? 0) ?></td>
                        <td>
                            <div class="actions">
                                <a href="<?= e($p->url) ?>" target="_blank" class="btn btn-sm btn-light" title="Voir sur la boutique"><i class="bi bi-eye"></i></a>
                                <a href="<?= admin_url('products.edit', ['id' => $p->id]) ?>" class="btn btn-sm btn-light" title="Modifier"><i class="bi bi-pencil"></i></a>
                                <?= delete_button('products.delete', $p->id, 'Supprimer « '.$p->designation.' » ?') ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if(!$products): ?><tr><td colspan="6" class="empty">Aucun produit trouvé.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
