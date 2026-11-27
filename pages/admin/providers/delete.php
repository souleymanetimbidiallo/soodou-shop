<?php
admin_delete(fn($id) => App\Table\Fournisseur::delete($id), 'providers.index',
    'Le fournisseur a été supprimé.', 'Des produits proviennent de ce fournisseur : il ne peut pas être supprimé.');
