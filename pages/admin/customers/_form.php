<?php
/** @var App\Table\Client|null $client */
use App\App;
use App\Table\Client;
use App\Table\Pays;

$countries = Pays::list('id', 'nom');
$errors = [];
if(is_post()){
    $fields = [];
    foreach(['prenom', 'nom', 'email', 'tel', 'adresse', 'cp', 'ville', 'id_pays'] as $k){
        $fields[$k] = trim((string) ($_POST[$k] ?? ''));
    }
    $fields['email'] = mb_strtolower($fields['email']);
    $password = (string) ($_POST['mdp'] ?? '');
    $existing = Client::findByEmail($fields['email']);
    if($fields['nom'] === '') $errors['nom'] = 'Le nom est obligatoire.';
    if(!filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Adresse e-mail invalide.';
    elseif($existing && (!$client || (int) $existing->id !== (int) $client->id)) $errors['email'] = 'Un autre client utilise déjà cette adresse.';
    if(!isset($countries[$fields['id_pays']])) $errors['id_pays'] = 'Pays invalide.';
    if((!$client || $password !== '') && mb_strlen($password) < 8) $errors['mdp'] = 'Le mot de passe doit contenir au moins 8 caractères.';

    if(!$errors){
        if($password !== ''){
            $fields['mdp'] = password_hash($password, PASSWORD_DEFAULT);
        }
        foreach(['tel', 'adresse', 'cp', 'ville'] as $k){
            $fields[$k] = $fields[$k] === '' ? null : $fields[$k];
        }
        if($client){
            Client::update($client->id, $fields);
            $id = $client->id;
        }else{
            Client::create($fields);
            $id = App::getDatabase()->lastInsertId();
        }
        flash('success', $client ? 'La fiche client a été mise à jour.' : 'Le client a été créé.');
        redirect(admin_url('customers.show', ['id' => $id]));
    }
}
$values = $_POST ?: ($client ?: ['id_pays' => 'FR']);
$form = new BootstrapForm($values, $errors);
?>
<div class="page-header">
    <div>
        <nav aria-label="Fil d'Ariane"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= admin_url('customers.index') ?>">Clients</a></li><li class="breadcrumb-item active"><?= $client ? 'Modifier' : 'Nouveau' ?></li></ol></nav>
        <h1><?= $client ? e($client->fullname) : 'Nouveau client' ?></h1>
    </div>
</div>
<div class="panel" style="max-width: 900px">
    <form method="post" class="panel-body" novalidate>
        <?= csrf_field() ?>
        <div class="row">
            <div class="col-md-6"><?= $form->input('prenom', 'Prénom') ?></div>
            <div class="col-md-6"><?= $form->input('nom', 'Nom', ['required' => true]) ?></div>
            <div class="col-md-6"><?= $form->input('email', 'E-mail', ['type' => 'email', 'required' => true]) ?></div>
            <div class="col-md-6"><?= $form->input('tel', 'Téléphone', ['type' => 'tel']) ?></div>
            <div class="col-12"><?= $form->input('adresse', 'Adresse') ?></div>
            <div class="col-md-4"><?= $form->input('cp', 'Code postal') ?></div>
            <div class="col-md-4"><?= $form->input('ville', 'Ville') ?></div>
            <div class="col-md-4"><?= $form->select('id_pays', 'Pays', $countries) ?></div>
            <div class="col-md-6"><?= $form->input('mdp', $client ? 'Nouveau mot de passe' : 'Mot de passe', ['type' => 'password', 'required' => !$client, 'value' => '', 'attrs' => ['autocomplete' => 'new-password'], 'help' => $client ? 'Laisser vide pour ne pas le modifier.' : '8 caractères minimum.']) ?></div>
        </div>
        <div class="d-flex gap-2"><?= $form->submit() ?><a href="<?= admin_url('customers.index') ?>" class="btn btn-light">Annuler</a></div>
    </form>
</div>
