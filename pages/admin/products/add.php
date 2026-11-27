<?php
use App\App;

App::setTitle('Nouveau produit');
$product = null;
require __DIR__.'/_save.php';
$form = new BootstrapForm($_POST ?: ['stock' => 0], $errors);
?>
<div class="page-header">
    <div>
        <nav aria-label="Fil d'Ariane"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= admin_url('products.index') ?>">Produits</a></li><li class="breadcrumb-item active">Nouveau</li></ol></nav>
        <h1>Nouveau produit</h1>
    </div>
</div>
<?php require __DIR__.'/_form.php'; ?>
