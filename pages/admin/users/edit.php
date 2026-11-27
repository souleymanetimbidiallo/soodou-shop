<?php
$user = App\Table\Utilisateur::find((int) ($_GET['id'] ?? 0));
if(!$user){ flash('danger', 'Compte introuvable.'); redirect(admin_url('users.index')); }
App\App::setTitle($user->username);
require __DIR__.'/_form.php';
