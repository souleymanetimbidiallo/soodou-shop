<?php
$category = App\Table\Categorie::find((int) ($_GET['id'] ?? 0));
if(!$category){ flash('danger', 'Catégorie introuvable.'); redirect(admin_url('categories.index')); }
App\App::setTitle($category->titre);
require __DIR__.'/_form.php';
