<?php
$brand = App\Table\Marque::find((int) ($_GET['id'] ?? 0));
if(!$brand){ flash('danger', 'Marque introuvable.'); redirect(admin_url('brands.index')); }
App\App::setTitle($brand->nom);
require __DIR__.'/_form.php';
