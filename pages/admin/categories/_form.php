<?php
/** @var BootstrapForm $form */
$icons = ['laptop' => 'Ordinateur', 'phone' => 'Smartphone', 'tablet' => 'Tablette', 'display' => 'Écran', 'smartwatch' => 'Montre', 'headphones' => 'Casque', 'camera' => 'Appareil photo', 'controller' => 'Jeu vidéo', 'printer' => 'Imprimante', 'grid' => 'Autre'];
$errors = [];
if(is_post()){
    $fields = ['titre' => trim((string) ($_POST['titre'] ?? '')), 'description' => trim((string) ($_POST['description'] ?? '')), 'icone' => array_key_exists($_POST['icone'] ?? '', $icons) ? $_POST['icone'] : 'grid'];
    if($fields['titre'] === '') $errors['titre'] = 'Le titre est obligatoire.';
    if(!$errors){
        $category ? App\Table\Categorie::update($category->id, $fields) : App\Table\Categorie::create($fields);
        flash('success', $category ? 'La catégorie a été mise à jour.' : 'La catégorie a été créée.');
        redirect(admin_url('categories.index'));
    }
}
$form = new BootstrapForm($_POST ?: $category, $errors);
?>
<div class="page-header">
    <div>
        <nav aria-label="Fil d'Ariane"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= admin_url('categories.index') ?>">Catégories</a></li><li class="breadcrumb-item active"><?= $category ? 'Modifier' : 'Nouvelle' ?></li></ol></nav>
        <h1><?= $category ? e($category->titre) : 'Nouvelle catégorie' ?></h1>
    </div>
</div>
<div class="panel" style="max-width: 720px">
    <form method="post" class="panel-body" novalidate>
        <?= csrf_field() ?>
        <?= $form->input('titre', 'Titre', ['required' => true]) ?>
        <?= $form->input('description', 'Description', ['type' => 'textarea', 'rows' => 3]) ?>
        <?= $form->select('icone', 'Icône', $icons) ?>
        <div class="d-flex gap-2"><?= $form->submit() ?><a href="<?= admin_url('categories.index') ?>" class="btn btn-light">Annuler</a></div>
    </form>
</div>
