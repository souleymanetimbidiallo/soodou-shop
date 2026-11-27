<?php
use App\App;
use App\Table\Produit;

$product = Produit::find((int) ($_GET['id'] ?? 0));
if(!$product){
    flash('danger', 'Produit introuvable.');
    redirect(admin_url('products.index'));
}
App::setTitle($product->designation);
require __DIR__.'/_save.php';
$form = new BootstrapForm($_POST ?: $product, $errors);
?>
<div class="page-header">
    <div>
        <nav aria-label="Fil d'Ariane"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= admin_url('products.index') ?>">Produits</a></li><li class="breadcrumb-item active">Réf. <?= (int) $product->id ?></li></ol></nav>
        <h1><?= e($product->designation) ?></h1>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= e($product->url) ?>" target="_blank" class="btn btn-light"><i class="bi bi-eye me-1"></i> Voir sur la boutique</a>
        <?= delete_button('products.delete', $product->id, 'Supprimer « '.$product->designation.' » ?', 'Supprimer') ?>
    </div>
</div>
<?php require __DIR__.'/_form.php'; ?>
