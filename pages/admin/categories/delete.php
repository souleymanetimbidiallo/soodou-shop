<?php
admin_delete(fn($id) => App\Table\Categorie::delete($id), 'categories.index',
    'La catégorie a été supprimée.', 'Cette catégorie contient des produits : déplacez-les avant de la supprimer.');
