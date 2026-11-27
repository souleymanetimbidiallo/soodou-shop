<?php
admin_delete(fn($id) => App\Table\Marque::delete($id), 'brands.index',
    'La marque a été supprimée.', 'Des produits sont associés à cette marque : elle ne peut pas être supprimée.');
