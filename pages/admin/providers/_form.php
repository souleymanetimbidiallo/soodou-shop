<?php
/** @var App\Table\Fournisseur|null $provider */
use App\Table\Fournisseur;
use App\Table\Pays;

$countries = Pays::list('id', 'nom');
$errors = [];
if(is_post()){
    $fields = [];
    foreach(['nom', 'email', 'telfixe', 'telport', 'adresse', 'cp', 'ville', 'id_pays'] as $k){
        $fields[$k] = trim((string) ($_POST[$k] ?? ''));
    }
    if($fields['nom'] === '') $errors['nom'] = 'Le nom est obligatoire.';
    if(!filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Adresse e-mail invalide.';
    if(!isset($countries[$fields['id_pays']])) $errors['id_pays'] = 'Pays invalide.';
    if(!$errors){
        $provider ? Fournisseur::update($provider->id, $fields) : Fournisseur::create($fields);
        flash('success', $provider ? 'Le fournisseur a été mis à jour.' : 'Le fournisseur a été créé.');
        redirect(admin_url('providers.index'));
    }
}
$form = new BootstrapForm($_POST ?: $provider, $errors);
?>
<div class="page-header">
    <div>
        <nav aria-label="Fil d'Ariane"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= admin_url('providers.index') ?>">Fournisseurs</a></li><li class="breadcrumb-item active"><?= $provider ? 'Modifier' : 'Nouveau' ?></li></ol></nav>
        <h1><?= $provider ? e($provider->nom) : 'Nouveau fournisseur' ?></h1>
    </div>
</div>
<div class="panel" style="max-width: 900px">
    <form method="post" class="panel-body" novalidate>
        <?= csrf_field() ?>
        <div class="row">
            <div class="col-md-6"><?= $form->input('nom', 'Nom', ['required' => true]) ?></div>
            <div class="col-md-6"><?= $form->input('email', 'E-mail', ['type' => 'email', 'required' => true]) ?></div>
            <div class="col-md-6"><?= $form->input('telfixe', 'Téléphone fixe', ['type' => 'tel']) ?></div>
            <div class="col-md-6"><?= $form->input('telport', 'Téléphone portable', ['type' => 'tel']) ?></div>
            <div class="col-12"><?= $form->input('adresse', 'Adresse') ?></div>
            <div class="col-md-4"><?= $form->input('cp', 'Code postal') ?></div>
            <div class="col-md-4"><?= $form->input('ville', 'Ville') ?></div>
            <div class="col-md-4"><?= $form->select('id_pays', 'Pays', $countries) ?></div>
        </div>
        <div class="d-flex gap-2"><?= $form->submit() ?><a href="<?= admin_url('providers.index') ?>" class="btn btn-light">Annuler</a></div>
    </form>
</div>
