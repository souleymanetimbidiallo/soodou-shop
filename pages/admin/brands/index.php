<?php
use App\App;
use App\Table\Marque;

App::setTitle('Marques');
$brands = Marque::withCounts();
?>
<div class="page-header">
    <div><h1>Marques</h1><p><?= count($brands) ?> marques référencées.</p></div>
    <a href="<?= admin_url('brands.add') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Nouvelle marque</a>
</div>
<div class="panel">
    <div class="table-responsive">
        <table class="table table-admin table-hover">
            <thead><tr><th>Marque</th><th>Description</th><th class="text-center">Produits</th><th></th></tr></thead>
            <tbody>
                <?php foreach($brands as $b): ?>
                    <tr>
                        <td><a href="<?= admin_url('brands.edit', ['id' => $b->id]) ?>" class="cell-title"><?= e($b->nom) ?></a></td>
                        <td class="text-muted small" style="max-width: 560px"><?= e(mb_strimwidth((string) $b->description, 0, 140, '…')) ?></td>
                        <td class="text-center"><?= (int) $b->nb_produits ?></td>
                        <td><div class="actions">
                            <a href="<?= admin_url('brands.edit', ['id' => $b->id]) ?>" class="btn btn-sm btn-light" title="Modifier"><i class="bi bi-pencil"></i></a>
                            <?= delete_button('brands.delete', $b->id, 'Supprimer la marque « '.$b->nom.' » ?') ?>
                        </div></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
