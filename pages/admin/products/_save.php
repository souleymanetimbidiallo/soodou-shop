<?php
/**
 * Validation et enregistrement d'un produit (ajout ou modification).
 * Définit $errors ; redirige en cas de succès.
 * @var App\Table\Produit|null $product
 */
use App\App;
use App\Table\Produit;

$errors = [];
if(is_post()){
    $fields = [
        'designation' => trim((string) ($_POST['designation'] ?? '')),
        'description' => trim((string) ($_POST['description'] ?? '')),
        'prix' => (float) str_replace(',', '.', (string) ($_POST['prix'] ?? '0')),
        'prix_promo' => trim((string) ($_POST['prix_promo'] ?? '')) === '' ? null : (float) str_replace(',', '.', $_POST['prix_promo']),
        'stock' => (int) ($_POST['stock'] ?? 0),
        'id_categorie' => (int) ($_POST['id_categorie'] ?? 0),
        'id_marque' => (int) ($_POST['id_marque'] ?? 0),
        'id_fournisseur' => (int) ($_POST['id_fournisseur'] ?? 0),
    ];
    if($fields['designation'] === '') $errors['designation'] = 'La désignation est obligatoire.';
    if($fields['prix'] <= 0) $errors['prix'] = 'Le prix doit être supérieur à 0.';
    if($fields['prix_promo'] !== null && ($fields['prix_promo'] <= 0 || $fields['prix_promo'] >= $fields['prix'])){
        $errors['prix_promo'] = 'Le prix promotionnel doit être inférieur au prix normal.';
    }
    if($fields['stock'] < 0) $errors['stock'] = 'Le stock ne peut pas être négatif.';

    if(!$errors){
        $db = App::getDatabase();
        if($product){
            $id = (int) $product->id;
            Produit::update($id, $fields);
        }else{
            Produit::create($fields);
            $id = (int) $db->lastInsertId();
        }
        try{
            if($photo = Produit::uploadPhoto($id, $_FILES['photo'] ?? null)){
                Produit::update($id, ['photo' => $photo]);
                if($product){
                    Produit::deletePhoto($product->photo);
                }
            }
            flash('success', $product ? 'Le produit a été mis à jour.' : 'Le produit a été ajouté au catalogue.');
        }catch(RuntimeException $e){
            flash('warning', 'Produit enregistré, mais la photo n\'a pas été prise en compte : '.$e->getMessage());
        }
        redirect(admin_url('products.edit', ['id' => $id]));
    }
}
