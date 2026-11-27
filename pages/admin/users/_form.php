<?php
/** @var App\Table\Utilisateur|null $user */
use App\Table\Utilisateur;

$errors = [];
if(is_post()){
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $existing = Utilisateur::findByUsername($username);
    if($username === '') $errors['username'] = "L'identifiant est obligatoire.";
    elseif($existing && (!$user || (int) $existing->id !== (int) $user->id)) $errors['username'] = 'Cet identifiant est déjà utilisé.';
    if((!$user || $password !== '') && mb_strlen($password) < 8) $errors['password'] = 'Le mot de passe doit contenir au moins 8 caractères.';
    if(!$errors){
        $fields = ['username' => $username];
        if($password !== ''){
            $fields['password'] = password_hash($password, PASSWORD_DEFAULT);
        }
        $user ? Utilisateur::update($user->id, $fields) : Utilisateur::create($fields);
        flash('success', $user ? 'Le compte a été mis à jour.' : 'Le compte administrateur a été créé.');
        redirect(admin_url('users.index'));
    }
}
$form = new BootstrapForm($_POST ? ['username' => $_POST['username'] ?? ''] : $user, $errors);
?>
<div class="page-header">
    <div>
        <nav aria-label="Fil d'Ariane"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= admin_url('users.index') ?>">Administrateurs</a></li><li class="breadcrumb-item active"><?= $user ? 'Modifier' : 'Nouveau' ?></li></ol></nav>
        <h1><?= $user ? e($user->username) : 'Nouvel administrateur' ?></h1>
    </div>
</div>
<div class="panel" style="max-width: 560px">
    <form method="post" class="panel-body" novalidate>
        <?= csrf_field() ?>
        <?= $form->input('username', 'Identifiant', ['required' => true, 'attrs' => ['autocomplete' => 'off']]) ?>
        <?= $form->input('password', $user ? 'Nouveau mot de passe' : 'Mot de passe', ['type' => 'password', 'required' => !$user, 'value' => '', 'attrs' => ['autocomplete' => 'new-password'], 'help' => $user ? 'Laisser vide pour conserver le mot de passe actuel.' : '8 caractères minimum.']) ?>
        <div class="d-flex gap-2"><?= $form->submit() ?><a href="<?= admin_url('users.index') ?>" class="btn btn-light">Annuler</a></div>
    </form>
</div>
