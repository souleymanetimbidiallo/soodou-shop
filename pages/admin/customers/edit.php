<?php
$client = App\Table\Client::find((int) ($_GET['id'] ?? 0));
if(!$client){ flash('danger', 'Client introuvable.'); redirect(admin_url('customers.index')); }
App\App::setTitle($client->fullname);
require __DIR__.'/_form.php';
