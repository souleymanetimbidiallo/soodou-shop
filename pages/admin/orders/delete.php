<?php
use App\Table\Commande;

admin_delete(function($id){
    $order = Commande::find($id);
    // Une commande non livrée remet ses articles en stock avant d'être supprimée
    if($order && in_array($order->statut, ['en_attente', 'payee'], true)){
        Commande::setStatus($id, 'annulee');
    }
    Commande::delete($id);
}, 'orders.index', 'La commande a été supprimée.', 'Cette commande ne peut pas être supprimée.');
