<?php
/**
 * Paiement d'une commande en attente.
 * - Avec une clé Stripe de test : redirection vers Stripe Checkout.
 * - Sans clé : paiement simulé, pour que la démonstration fonctionne sans compte Stripe.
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
if($order->statut !== 'en_attente'){
    redirect(url('order', ['id' => $order->id]));
}
$lines = Commande::lines($order->id);

if(Stripe::enabled() && !isset($_GET['simulate'])){
    $base = App::baseUrl().'/index.php?';
    try{
        $session = Stripe::createCheckoutSession(
            $order,
            $lines,
            $base.http_build_query(['p' => 'payment.success', 'order' => $order->id]).'&session_id={CHECKOUT_SESSION_ID}',
            $base.http_build_query(['p' => 'payment.cancel', 'order' => $order->id])
        );
        Commande::setPaymentReference($order->id, $session->id);
        redirect($session->url);
    }catch(RuntimeException $e){
        flash('danger', 'Le paiement est momentanément indisponible ('.$e->getMessage().').');
        redirect(url('order', ['id' => $order->id]));
    }
}

// Paiement simulé
if(is_post()){
    csrf_verify();
    Commande::markPaid($order->id, 'Carte bancaire (simulation)', 'SIMU-'.strtoupper(bin2hex(random_bytes(6))));
    redirect(url('payment.success', ['order' => $order->id]));
}

App::setTitle('Paiement');
?>
<div class="container">
    <div class="page-head">
        <div class="steps">
            <span class="done"><b><i class="bi bi-check"></i></b> Panier</span><span class="sep"></span>
            <span class="done"><b><i class="bi bi-check"></i></b> Livraison</span><span class="sep"></span>
            <span class="current"><b>3</b> Paiement</span>
        </div>
        <h1>Paiement de la commande <?= e($order->number) ?></h1>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card-soft p-4">
                <div class="test-card mb-4">
                    <i class="bi bi-info-circle fs-5"></i>
                    <div>
                        <strong>Mode démonstration.</strong> Aucune clé Stripe n'est configurée : le paiement est simulé et aucune
                        somme n'est débitée. Avec une clé de test (<code>STRIPE_SECRET_KEY</code>), ce bouton redirige vers Stripe Checkout.
                    </div>
                </div>
                <div class="fake-card mb-4" aria-hidden="true">
                    <div class="d-flex justify-content-between align-items-start">
                        <span class="chip-icon"></span>
                        <span class="fw-bold">VISA</span>
                    </div>
                    <div class="number">4242 4242 4242 4242</div>
                    <div class="d-flex justify-content-between small text-white-50">
                        <span><?= e(mb_strtoupper($client->fullname)) ?></span><span>12/34</span>
                    </div>
                </div>
                <form method="post" data-once>
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        <i class="bi bi-lock-fill me-1"></i> Payer <?= money($order->total) ?>
                    </button>
                </form>
                <p class="small text-muted mt-3 mb-0">Vous pouvez aussi payer plus tard depuis l'espace « Mes commandes ».</p>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card-soft summary">
                <h2 class="h5 mb-3">Récapitulatif</h2>
                <?php foreach($lines as $line): ?>
                    <div class="summary-row small"><span><?= (int) $line->quantite ?> × <?= e($line->designation) ?></span><span class="text-nowrap ms-3"><?= money($line->sous_total) ?></span></div>
                <?php endforeach; ?>
                <div class="summary-total"><span>Total TTC</span><strong><?= money($order->total) ?></strong></div>
                <h3 class="h6 mt-4">Livraison à</h3>
                <p class="small text-muted mb-0"><?= nl2br(e($order->adresse_livraison)) ?></p>
            </div>
        </div>
    </div>
</div>
