<?php
namespace App;

use App\Table\Produit;

/**
 * Panier stocké en session : [id_produit => quantité].
 */
class Cart{

    const MAX_QTY = 10;

    private static function &data(){
        if(!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])){
            $_SESSION['cart'] = [];
        }
        return $_SESSION['cart'];
    }

    /**
     * Ajoute un produit en respectant le stock disponible.
     * @return int quantité effectivement présente dans le panier
     */
    public static function add(Produit $product, $qty = 1){
        $cart = &self::data();
        $current = $cart[$product->id] ?? 0;
        return self::set($product, $current + max(1, (int) $qty));
    }

    public static function set(Produit $product, $qty){
        $cart = &self::data();
        $qty = min((int) $qty, (int) $product->stock, self::MAX_QTY);
        if($qty <= 0){
            unset($cart[$product->id]);
            return 0;
        }
        $cart[(int) $product->id] = $qty;
        return $qty;
    }

    public static function remove($productId){
        $cart = &self::data();
        unset($cart[(int) $productId]);
    }

    public static function clear(){
        $_SESSION['cart'] = [];
    }

    /** Nombre d'articles. */
    public static function count(){
        return array_sum(self::data());
    }

    /**
     * Contenu du panier avec les produits à jour. Les produits supprimés ou épuisés sont retirés.
     * @return array [['product' => Produit, 'qty' => int, 'total' => float], ...]
     */
    public static function items(){
        $cart = &self::data();
        $products = Produit::findMany(array_keys($cart));
        $items = [];
        foreach($cart as $id => $qty){
            if(!isset($products[$id]) || (int) $products[$id]->stock <= 0){
                unset($cart[$id]);
                continue;
            }
            $product = $products[$id];
            $qty = min($qty, (int) $product->stock);
            $cart[$id] = $qty;
            $items[] = ['product' => $product, 'qty' => $qty, 'total' => $product->getPrice() * $qty];
        }
        return $items;
    }

    public static function total(array $items = null){
        $items = $items ?? self::items();
        return array_sum(array_column($items, 'total'));
    }
}
