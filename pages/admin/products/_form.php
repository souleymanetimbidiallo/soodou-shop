<?php
/**
 * Formulaire commun à l'ajout et à la modification d'un produit.
 * @var BootstrapForm $form
 * @var App\Table\Produit|null $product
 */
use App\Table\Categorie;
use App\Table\Fournisseur;
use App\Table\Marque;
?>
<form method="post" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-xl-8">
            <div class="panel">
                <div class="panel-head"><h2>Informations</h2></div>
                <div class="panel-body">
                    <?= $form->input('designation', 'Désignation', ['required' => true]) ?>
                    <?= $form->input('description', 'Caractéristiques', ['type' => 'textarea', 'rows' => 6, 'help' => 'Une caractéristique par élément, séparées par des points-virgules ( ; ).']) ?>
                    <div class="row">
                        <div class="col-md-4"><?= $form->select('id_categorie', 'Catégorie', Categorie::list('id', 'titre')) ?></div>
                        <div class="col-md-4"><?= $form->select('id_marque', 'Marque', Marque::list('id', 'nom')) ?></div>
                        <div class="col-md-4"><?= $form->select('id_fournisseur', 'Fournisseur', Fournisseur::list('id', 'nom')) ?></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="panel mb-3">
                <div class="panel-head"><h2>Prix et stock</h2></div>
                <div class="panel-body">
                    <?= $form->input('prix', 'Prix (€)', ['type' => 'number', 'required' => true, 'attrs' => ['step' => '0.01', 'min' => '0.01']]) ?>
                    <?= $form->input('prix_promo', 'Prix promotionnel (€)', ['type' => 'number', 'attrs' => ['step' => '0.01', 'min' => '0.01'], 'help' => 'Laisser vide si le produit n\'est pas en promotion.']) ?>
                    <?= $form->input('stock', 'Stock', ['type' => 'number', 'required' => true, 'attrs' => ['step' => '1', 'min' => '0']]) ?>
                </div>
            </div>
            <div class="panel">
                <div class="panel-head"><h2>Photo</h2></div>
                <div class="panel-body">
                    <img id="photo-preview" src="<?= e($product ? $product->image : 'images/product-placeholder.svg') ?>" alt="" class="photo-preview mb-3">
                    <?= $form->input('photo', 'Remplacer la photo', ['type' => 'file', 'attrs' => ['accept' => 'image/jpeg,image/png,image/webp,image/gif'], 'help' => 'JPG, PNG, WebP ou GIF, 2 Mo maximum.']) ?>
                </div>
            </div>
        </div>
    </div>
    <div class="d-flex gap-2 mt-3">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Enregistrer</button>
        <a href="<?= admin_url('products.index') ?>" class="btn btn-light">Annuler</a>
    </div>
</form>
