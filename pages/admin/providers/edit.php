<?php
$provider = App\Table\Fournisseur::find((int) ($_GET['id'] ?? 0));
if(!$provider){ flash('danger', 'Fournisseur introuvable.'); redirect(admin_url('providers.index')); }
App\App::setTitle($provider->nom);
require __DIR__.'/_form.php';
