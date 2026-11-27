<?php
use App\App;
use App\Cart;
use App\Table\Client;
use App\Table\Commande;
use App\Table\Pays;

$client = Client::current();
if(!$client){
    flash('info', 'Connectez-vous ou créez un compte pour finaliser votre commande.');
    redirect(url('login', ['next' => 'checkout']));
}

$items = Cart::items();
if(!$items){
    redirect(url('cart'));
}
$total = Cart::total($items);
$countries = Pays::list('id', 'nom');

$data = [
    'nom' => $client->nom, 'prenom' => $client->prenom, 'adresse' => $client->adresse,
    'cp' => $client->cp, 'ville' => $client->ville, 'id_pays' => $client->id_pays, 'tel' => $client->tel,
];
$errors = [];

if(is_post()){
    csrf_verify();
    foreach(array_keys($data) as $key){
        $data[$key] = trim((string) ($_POST[$key] ?? ''));
    }
    foreach(['prenom' => 'le prénom', 'nom' => 'le nom', 'adresse' => "l'adresse", 'cp' => 'le code postal', 'ville' => 'la ville'] as $key => $label){
        if($data[$key] === ''){
            $errors[$key] = 'Merci de renseigner '.$label.'.';
        }
    }
    if(!isset($countries[$data['id_pays']])){
        $errors['id_pays'] = 'Pays invalide.';
    }
    if(empty($_POST['cgv'])){
        $errors['cgv'] = 'Vous devez accepter les conditions de vente.';
    }

    if(!$errors){
        $address = $data['prenom'].' '.$data['nom']."\n".$data['adresse']."\n".$data['cp'].' '.$data['ville']."\n".$countries[$data['id_pays']];
        try{
            $orderId = Commande::createFromCart($client->id, $items, $address);
            // L'adresse saisie devient l'adresse par défaut du client
            Client::update($client->id, [
                'adresse' => $data['adresse'], 'cp' => $data['cp'], 'ville' => $data['ville'],
                'id_pays' => $data['id_pays'], 'tel' => $data['tel'] ?: null,
            ]);
            Cart::clear();
            redirect(url('pay', ['order' => $orderId]));
        }catch(RuntimeException $e){
            flash('danger', $e->getMessage().' Votre panier a été mis à jour.');
            redirect(url('cart'));
        }
    }
}

App::setTitle('Commande');
$field = function($name) use ($errors){
    return isset($errors[$name]) ? ' is-invalid' : '';
};
?>
<div class="container">
    <div class="page-head">
        <div class="steps">
            <span class="done"><b><i class="bi bi-check"></i></b> Panier</span><span class="sep"></span>
            <span class="current"><b>2</b> Livraison</span><span class="sep"></span>
            <span><b>3</b> Paiement</span>
        </div>
        <h1>Adresse de livraison</h1>
    </div>

    <form method="post" class="row g-4" data-once novalidate>
        <?= csrf_field() ?>
        <div class="col-lg-8">
            <div class="card-soft p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="prenom" class="form-label">Prénom</label>
                        <input type="text" class="form-control<?= $field('prenom') ?>" id="prenom" name="prenom" value="<?= e($data['prenom']) ?>" required autocomplete="given-name">
                        <div class="invalid-feedback"><?= e($errors['prenom'] ?? '') ?></div>
                    </div>
                    <div class="col-md-6">
                        <label for="nom" class="form-label">Nom</label>
                        <input type="text" class="form-control<?= $field('nom') ?>" id="nom" name="nom" value="<?= e($data['nom']) ?>" required autocomplete="family-name">
                        <div class="invalid-feedback"><?= e($errors['nom'] ?? '') ?></div>
                    </div>
                    <div class="col-12">
                        <label for="adresse" class="form-label">Adresse</label>
                        <input type="text" class="form-control<?= $field('adresse') ?>" id="adresse" name="adresse" value="<?= e($data['adresse']) ?>" required autocomplete="street-address">
                        <div class="invalid-feedback"><?= e($errors['adresse'] ?? '') ?></div>
                    </div>
                    <div class="col-md-4">
                        <label for="cp" class="form-label">Code postal</label>
                        <input type="text" class="form-control<?= $field('cp') ?>" id="cp" name="cp" value="<?= e($data['cp']) ?>" required autocomplete="postal-code">
                        <div class="invalid-feedback"><?= e($errors['cp'] ?? '') ?></div>
                    </div>
                    <div class="col-md-4">
                        <label for="ville" class="form-label">Ville</label>
                        <input type="text" class="form-control<?= $field('ville') ?>" id="ville" name="ville" value="<?= e($data['ville']) ?>" required autocomplete="address-level2">
                        <div class="invalid-feedback"><?= e($errors['ville'] ?? '') ?></div>
                    </div>
                    <div class="col-md-4">
                        <label for="id_pays" class="form-label">Pays</label>
                        <select class="form-select<?= $field('id_pays') ?>" id="id_pays" name="id_pays">
                            <?php foreach($countries as $code => $name): ?>
                                <option value="<?= e($code) ?>" <?= $code === $data['id_pays'] ? 'selected' : '' ?>><?= e($name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="tel" class="form-label">Téléphone <span class="text-muted fw-normal">(facultatif)</span></label>
                        <input type="tel" class="form-control" id="tel" name="tel" value="<?= e($data['tel']) ?>" autocomplete="tel">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">E-mail de confirmation</label>
                        <input type="email" class="form-control" value="<?= e($client->email) ?>" disabled>
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input<?= $field('cgv') ?>" type="checkbox" value="1" id="cgv" name="cgv" <?= !empty($_POST['cgv']) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="cgv">J'accepte les conditions générales de vente.</label>
                            <div class="invalid-feedback"><?= e($errors['cgv'] ?? '') ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-soft summary">
                <h2 class="h5 mb-3">Votre commande</h2>
                <?php foreach($items as $item): ?>
                    <div class="d-flex gap-3 align-items-center mb-3">
                        <img src="<?= e($item['product']->image) ?>" alt="" width="56" height="42" class="rounded-3 object-fit-cover">
                        <div class="flex-grow-1 small">
                            <div class="fw-semibold lh-sm"><?= e($item['product']->designation) ?></div>
                            <div class="text-muted">Quantité : <?= $item['qty'] ?></div>
                        </div>
                        <span class="small fw-semibold text-nowrap"><?= money($item['total']) ?></span>
                    </div>
                <?php endforeach; ?>
                <div class="summary-row mt-3"><span>Livraison</span><span class="text-success fw-semibold">Offerte</span></div>
                <div class="summary-total"><span>Total TTC</span><strong><?= money($total) ?></strong></div>
                <button type="submit" class="btn btn-primary btn-lg w-100 mt-4">Continuer vers le paiement</button>
                <a href="<?= url('cart') ?>" class="btn btn-link w-100 mt-1 text-muted">Modifier le panier</a>
            </div>
        </div>
    </form>
</div>
