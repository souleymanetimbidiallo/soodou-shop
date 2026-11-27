<?php
use App\App;
use App\Table\Client;
use App\Table\Pays;

$next = ($_GET['next'] ?? '') === 'checkout' ? 'checkout' : 'account';
if(Client::current()){
    redirect(url($next));
}
$countries = Pays::list('id', 'nom');
$errors = [];

if(is_post()){
    csrf_verify();
    $data = array_map(fn($v) => is_string($v) ? trim($v) : '', $_POST);
    foreach(['prenom' => 'votre prénom', 'nom' => 'votre nom'] as $key => $label){
        if(($data[$key] ?? '') === ''){
            $errors[$key] = 'Merci de renseigner '.$label.'.';
        }
    }
    if(!filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL)){
        $errors['email'] = 'Adresse e-mail invalide.';
    }elseif(Client::findByEmail(mb_strtolower($data['email']))){
        $errors['email'] = 'Un compte existe déjà avec cette adresse.';
    }
    if(mb_strlen($_POST['mdp'] ?? '') < 8){
        $errors['mdp'] = 'Le mot de passe doit contenir au moins 8 caractères.';
    }elseif(($_POST['mdp'] ?? '') !== ($_POST['mdp_confirm'] ?? '')){
        $errors['mdp_confirm'] = 'Les mots de passe ne correspondent pas.';
    }
    if(!isset($countries[$data['id_pays'] ?? ''])){
        $errors['id_pays'] = 'Pays invalide.';
    }

    if(!$errors){
        $id = Client::register(['mdp' => $_POST['mdp']] + $data);
        session_regenerate_id(true);
        $_SESSION['client_id'] = $id;
        flash('success', 'Bienvenue '.$data['prenom'].' ! Votre compte a été créé.');
        redirect(url($next));
    }
}
App::setTitle('Créer un compte');
$invalid = fn($k) => isset($errors[$k]) ? ' is-invalid' : '';
?>
<div class="container">
    <div class="card-soft auth-card wide">
        <h1 class="h3 mb-1">Créer un compte</h1>
        <p class="text-muted mb-4">Quelques informations pour suivre vos commandes et accélérer vos prochains achats.</p>

        <form method="post" novalidate>
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="prenom" class="form-label">Prénom</label>
                    <input type="text" class="form-control<?= $invalid('prenom') ?>" id="prenom" name="prenom" value="<?= e(old('prenom')) ?>" required autocomplete="given-name">
                    <div class="invalid-feedback"><?= e($errors['prenom'] ?? '') ?></div>
                </div>
                <div class="col-md-6">
                    <label for="nom" class="form-label">Nom</label>
                    <input type="text" class="form-control<?= $invalid('nom') ?>" id="nom" name="nom" value="<?= e(old('nom')) ?>" required autocomplete="family-name">
                    <div class="invalid-feedback"><?= e($errors['nom'] ?? '') ?></div>
                </div>
                <div class="col-12">
                    <label for="email" class="form-label">Adresse e-mail</label>
                    <input type="email" class="form-control<?= $invalid('email') ?>" id="email" name="email" value="<?= e(old('email')) ?>" required autocomplete="email">
                    <div class="invalid-feedback"><?= e($errors['email'] ?? '') ?></div>
                </div>
                <div class="col-md-6">
                    <label for="mdp" class="form-label">Mot de passe</label>
                    <input type="password" class="form-control<?= $invalid('mdp') ?>" id="mdp" name="mdp" required minlength="8" autocomplete="new-password">
                    <div class="invalid-feedback"><?= e($errors['mdp'] ?? '') ?></div>
                    <div class="form-text">8 caractères minimum.</div>
                </div>
                <div class="col-md-6">
                    <label for="mdp_confirm" class="form-label">Confirmation</label>
                    <input type="password" class="form-control<?= $invalid('mdp_confirm') ?>" id="mdp_confirm" name="mdp_confirm" required autocomplete="new-password">
                    <div class="invalid-feedback"><?= e($errors['mdp_confirm'] ?? '') ?></div>
                </div>
                <div class="col-12"><hr class="my-2"></div>
                <div class="col-12">
                    <label for="adresse" class="form-label">Adresse <span class="text-muted fw-normal">(facultatif)</span></label>
                    <input type="text" class="form-control" id="adresse" name="adresse" value="<?= e(old('adresse')) ?>" autocomplete="street-address">
                </div>
                <div class="col-md-4">
                    <label for="cp" class="form-label">Code postal</label>
                    <input type="text" class="form-control" id="cp" name="cp" value="<?= e(old('cp')) ?>" autocomplete="postal-code">
                </div>
                <div class="col-md-4">
                    <label for="ville" class="form-label">Ville</label>
                    <input type="text" class="form-control" id="ville" name="ville" value="<?= e(old('ville')) ?>" autocomplete="address-level2">
                </div>
                <div class="col-md-4">
                    <label for="id_pays" class="form-label">Pays</label>
                    <select class="form-select<?= $invalid('id_pays') ?>" id="id_pays" name="id_pays">
                        <?php foreach($countries as $code => $name): ?>
                            <option value="<?= e($code) ?>" <?= old('id_pays', 'FR') === $code ? 'selected' : '' ?>><?= e($name) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="tel" class="form-label">Téléphone <span class="text-muted fw-normal">(facultatif)</span></label>
                    <input type="tel" class="form-control" id="tel" name="tel" value="<?= e(old('tel')) ?>" autocomplete="tel">
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100 mt-4">Créer mon compte</button>
        </form>
        <p class="text-center mt-4 mb-0">Déjà client ? <a href="<?= url('login', $next === 'checkout' ? ['next' => 'checkout'] : []) ?>" class="fw-semibold">Se connecter</a></p>
    </div>
</div>
