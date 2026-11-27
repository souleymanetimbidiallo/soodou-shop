<?php
/**
 * Retour de paiement. Pour Stripe, le paiement est vérifié côté serveur
 * auprès de l'API avant de valider la commande.
 */
use App\App;
use App\Payment\Stripe;
use App\Table\Client;
use App\Table\Commande;

$client = Client::current();
$order = Commande::find((int) ($_GET['order'] ?? 0));
if(!$client || !$order || (int) $order->id_client !== (int) $client->id){
    App::notFound();
}

if($order->statut === 'en_attente' && Stripe::enabled() && !empty($_GET['session_id'])){
    try{
        $session = Stripe::retrieveSession((string) $_GET['session_id']);
        if($session->payment_status === 'paid' && (string) $session->client_reference_id === (string) $order->id){
            Commande::markPaid($order->id, 'Carte bancaire (Stripe)', $session->payment_intent ?? $session->id);
        }
    }catch(RuntimeException $e){
        flash('danger', 'Impossible de vérifier le paiement : '.$e->getMessage());
    }
    $order = Commande::find($order->id);
}

if($order->statut === 'en_attente'){
    flash('warning', "Le paiement de votre commande n'a pas été confirmé.");
    redirect(url('order', ['id' => $order->id]));
}

App::setTitle('Commande confirmée');
?>
<div class="container">
    <div class="card-soft auth-card wide text-center">
        <div class="success-icon"><i class="bi bi-check-lg"></i></div>
        <h1 class="h2">Merci pour votre commande !</h1>
        <p class="text-muted">
            Votre commande <strong class="text-body"><?= e($order->number) ?></strong> d'un montant de
            <strong class="text-body"><?= money($order->total) ?></strong> est confirmée.<br>
            Vous pouvez suivre son avancement depuis votre espace client.
        </p>
        <div class="d-flex flex-wrap gap-2 justify-content-center mt-4">
            <a href="<?= url('order', ['id' => $order->id]) ?>" class="btn btn-dark">Suivre ma commande</a>
            <a href="<?= url('catalogue') ?>" class="btn btn-outline-dark">Continuer mes achats</a>
        </div>
    </div>
</div>
