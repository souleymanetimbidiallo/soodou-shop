<?php
admin_delete(fn($id) => App\Table\Client::delete($id), 'customers.index',
    'Le client a été supprimé. Ses commandes sont conservées.', 'Ce client ne peut pas être supprimé.');
