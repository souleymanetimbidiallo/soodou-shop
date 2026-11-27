<?php
use App\Table\Produit;

admin_delete(fn($id) => Produit::delete($id), 'products.index',
    'Le produit a été supprimé.',
    'Ce produit figure dans des commandes : il ne peut pas être supprimé. Passez son stock à 0 pour le retirer de la vente.');
