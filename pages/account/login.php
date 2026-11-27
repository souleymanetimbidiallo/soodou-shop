<?php
use App\App;
use App\Table\Client;

// Pages vers lesquelles on peut être renvoyé après connexion
$next = in_array($_GET['next'] ?? '', ['checkout', 'account'], true) ? $_GET['next'] : 'account';
if(Client::current()){
    redirect(url($next));
}

$error = null;
if(is_post()){
    csrf_verify();
    $client = Client::authenticate((string) ($_POST['email'] ?? ''), (string) ($_POST['password'] ?? ''));
    if($client){
        session_regenerate_id(true);
        $_SESSION['client_id'] = (int) $client->id;
        flash('success', 'Bonjour '.$client->prenom.', vous êtes connecté.');
        redirect(url($next));
    }
    $error = 'E-mail ou mot de passe incorrect.';
}
App::setTitle('Connexion');
?>
<div class="container">
    <div class="card-soft auth-card">
        <h1 class="h3 mb-1">Connexion</h1>
        <p class="text-muted mb-4">Accédez à vos commandes et finalisez vos achats.</p>

        <?php if($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>

        <form method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="email" class="form-label">Adresse e-mail</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= e(old('email')) ?>" required autocomplete="email" autofocus>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label">Mot de passe</label>
                <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100">Se connecter</button>
        </form>

        <div class="demo-hint mt-4">
            <i class="bi bi-person-badge me-1"></i> Compte de démonstration :
            <strong>client@example.com</strong> / <strong>demo1234</strong>
        </div>
        <p class="text-center mt-4 mb-0">
            Pas encore de compte ? <a href="<?= url('register', $next === 'checkout' ? ['next' => 'checkout'] : []) ?>" class="fw-semibold">Créer un compte</a>
        </p>
    </div>
</div>
