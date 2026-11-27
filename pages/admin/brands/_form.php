<?php
/** @var App\Table\Marque|null $brand */
$errors = [];
if(is_post()){
    $fields = ['nom' => trim((string) ($_POST['nom'] ?? '')), 'description' => trim((string) ($_POST['description'] ?? ''))];
    if($fields['nom'] === '') $errors['nom'] = 'Le nom est obligatoire.';
    if(!$errors){
        $brand ? App\Table\Marque::update($brand->id, $fields) : App\Table\Marque::create($fields);
        flash('success', $brand ? 'La marque a été mise à jour.' : 'La marque a été créée.');
        redirect(admin_url('brands.index'));
    }
}
$form = new BootstrapForm($_POST ?: $brand, $errors);
?>
<div class="page-header">
    <div>
        <nav aria-label="Fil d'Ariane"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= admin_url('brands.index') ?>">Marques</a></li><li class="breadcrumb-item active"><?= $brand ? 'Modifier' : 'Nouvelle' ?></li></ol></nav>
        <h1><?= $brand ? e($brand->nom) : 'Nouvelle marque' ?></h1>
    </div>
</div>
<div class="panel" style="max-width: 720px">
    <form method="post" class="panel-body" novalidate>
        <?= csrf_field() ?>
        <?= $form->input('nom', 'Nom', ['required' => true]) ?>
        <?= $form->input('description', 'Description', ['type' => 'textarea', 'rows' => 5]) ?>
        <div class="d-flex gap-2"><?= $form->submit() ?><a href="<?= admin_url('brands.index') ?>" class="btn btn-light">Annuler</a></div>
    </form>
</div>
