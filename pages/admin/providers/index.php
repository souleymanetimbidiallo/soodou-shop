<?php
use App\App;
use App\Table\Fournisseur;

App::setTitle('Fournisseurs');
$providers = Fournisseur::getAll();
?>
<div class="page-header">
    <div><h1>Fournisseurs</h1><p><?= count($providers) ?> fournisseurs.</p></div>
    <a href="<?= admin_url('providers.add') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Nouveau fournisseur</a>
</div>
<div class="panel">
    <div class="table-responsive">
        <table class="table table-admin table-hover">
            <thead><tr><th>Fournisseur</th><th>Contact</th><th>Ville</th><th class="text-center">Produits</th><th></th></tr></thead>
            <tbody>
                <?php foreach($providers as $f): ?>
                    <tr>
                        <td><a href="<?= admin_url('providers.edit', ['id' => $f->id]) ?>" class="cell-title"><?= e($f->nom) ?></a></td>
                        <td><div><?= e($f->email) ?></div><div class="cell-sub"><?= e($f->telfixe) ?></div></td>
                        <td><?= e(trim($f->cp.' '.$f->ville)) ?><div class="cell-sub"><?= e($f->pays) ?></div></td>
                        <td class="text-center"><?= (int) $f->nb_produits ?></td>
                        <td><div class="actions">
                            <a href="<?= admin_url('providers.edit', ['id' => $f->id]) ?>" class="btn btn-sm btn-light" title="Modifier"><i class="bi bi-pencil"></i></a>
                            <?= delete_button('providers.delete', $f->id, 'Supprimer le fournisseur « '.$f->nom.' » ?') ?>
                        </div></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
