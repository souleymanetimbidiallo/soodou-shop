<?php
use App\App;
use App\Table\Categorie;

App::setTitle('Catégories');
$categories = Categorie::withCounts();
?>
<div class="page-header">
    <div><h1>Catégories</h1><p>Rayons affichés dans la navigation de la boutique.</p></div>
    <a href="<?= admin_url('categories.add') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Nouvelle catégorie</a>
</div>
<div class="panel">
    <div class="table-responsive">
        <table class="table table-admin table-hover">
            <thead><tr><th>Catégorie</th><th>Description</th><th class="text-center">Produits</th><th></th></tr></thead>
            <tbody>
                <?php foreach($categories as $c): ?>
                    <tr>
                        <td><div class="d-flex align-items-center gap-2"><i class="bi <?= e($c->icon) ?> fs-5 text-muted"></i><a href="<?= admin_url('categories.edit', ['id' => $c->id]) ?>" class="cell-title"><?= e($c->titre) ?></a></div></td>
                        <td class="text-muted"><?= e($c->description) ?></td>
                        <td class="text-center"><a href="<?= admin_url('products.index', ['cat' => $c->id]) ?>"><?= (int) $c->nb_produits ?></a></td>
                        <td><div class="actions">
                            <a href="<?= admin_url('categories.edit', ['id' => $c->id]) ?>" class="btn btn-sm btn-light" title="Modifier"><i class="bi bi-pencil"></i></a>
                            <?= delete_button('categories.delete', $c->id, 'Supprimer la catégorie « '.$c->titre.' » ?') ?>
                        </div></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
