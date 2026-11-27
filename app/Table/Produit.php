<?php
namespace App\Table;

use App\App;

class Produit extends Table{

    protected static $table = "produits";

    /** Requête de base : produit + catégorie + marque + fournisseur. */
    const SELECT = "SELECT pr.*, COALESCE(pr.prix_promo, pr.prix) AS prix_final,
            cat.titre AS categorie, mark.nom AS marque, frs.nom AS fournisseur
        FROM produits pr
        LEFT JOIN categories cat ON pr.id_categorie = cat.id
        LEFT JOIN marques mark ON pr.id_marque = mark.id
        LEFT JOIN fournisseurs frs ON pr.id_fournisseur = frs.id";

    const SORTS = [
        'nouveautes' => 'pr.date_ajout DESC',
        'prix_asc'   => 'prix_final ASC',
        'prix_desc'  => 'prix_final DESC',
        'nom'        => 'pr.designation ASC',
        'ventes'     => 'ventes DESC, pr.date_ajout DESC',
    ];

    public static function getAll(){
        return self::query(self::SELECT." ORDER BY pr.designation");
    }

    public static function find($id){
        return self::query(self::SELECT." WHERE pr.id = ?", [$id], true);
    }

    /**
     * @param int[] $ids
     * @return Produit[] indexés par id
     */
    public static function findMany(array $ids){
        $ids = array_values(array_filter(array_map('intval', $ids)));
        if(!$ids){
            return [];
        }
        $marks = implode(',', array_fill(0, count($ids), '?'));
        $products = [];
        foreach(self::query(self::SELECT." WHERE pr.id IN ($marks)", $ids) as $p){
            $products[$p->id] = $p;
        }
        return $products;
    }

    /**
     * Recherche multicritère du catalogue.
     * @param array $f q, cat, brands[], min, max, promo, stock, sort
     * @return array ['items' => Produit[], 'total' => int]
     */
    public static function search(array $f, $page = 1, $perPage = 12){
        $where = [];
        $params = [];

        if(!empty($f['q'])){
            $where[] = "(pr.designation LIKE ? OR pr.description LIKE ? OR mark.nom LIKE ? OR cat.titre LIKE ?)";
            $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $f['q']).'%';
            array_push($params, $like, $like, $like, $like);
        }
        if(!empty($f['cat'])){
            $where[] = "pr.id_categorie = ?";
            $params[] = (int) $f['cat'];
        }
        if(!empty($f['brands'])){
            $brands = array_map('intval', (array) $f['brands']);
            $where[] = "pr.id_marque IN (".implode(',', array_fill(0, count($brands), '?')).")";
            array_push($params, ...$brands);
        }
        if(isset($f['min']) && $f['min'] !== ''){
            $where[] = "COALESCE(pr.prix_promo, pr.prix) >= ?";
            $params[] = (float) $f['min'];
        }
        if(isset($f['max']) && $f['max'] !== ''){
            $where[] = "COALESCE(pr.prix_promo, pr.prix) <= ?";
            $params[] = (float) $f['max'];
        }
        if(!empty($f['promo'])){
            $where[] = "pr.prix_promo IS NOT NULL";
        }
        if(!empty($f['stock'])){
            $where[] = "pr.stock > 0";
        }
        $sql_where = $where ? ' WHERE '.implode(' AND ', $where) : '';

        $db = App::getDatabase();
        $total = $db->prepare("SELECT COUNT(*) AS n FROM produits pr
            LEFT JOIN categories cat ON pr.id_categorie = cat.id
            LEFT JOIN marques mark ON pr.id_marque = mark.id".$sql_where, $params, null, true)->n;

        $order = self::SORTS[$f['sort'] ?? ''] ?? self::SORTS['nouveautes'];
        $offset = max(0, ((int) $page - 1) * $perPage);
        $sql = "SELECT * FROM (".self::SELECT.$sql_where.") AS pr
            LEFT JOIN (".self::SALES_SQL.") AS s ON s.id_produit = pr.id
            ORDER BY $order LIMIT ".(int) $perPage." OFFSET ".(int) $offset;

        $items = $params ? self::query($sql, $params) : self::query($sql);
        return ['items' => $items, 'total' => (int) $total];
    }

    /** Quantités vendues par produit (commandes payées uniquement). */
    const SALES_SQL = "SELECT ct.id_produit, SUM(ct.quantite) AS ventes
        FROM contenir ct JOIN commandes c ON c.id = ct.id_commande
        WHERE c.statut IN ('payee', 'expediee', 'livree')
        GROUP BY ct.id_produit";

    public static function promos($limit = 4){
        return self::query(self::SELECT." WHERE pr.prix_promo IS NOT NULL
            ORDER BY (pr.prix - pr.prix_promo) / pr.prix DESC LIMIT ".(int) $limit);
    }

    public static function latest($limit = 4){
        return self::query(self::SELECT." ORDER BY pr.date_ajout DESC LIMIT ".(int) $limit);
    }

    public static function bestSellers($limit = 4){
        return self::query("SELECT pr.* FROM (".self::SELECT.") AS pr
            JOIN (".self::SALES_SQL.") AS s ON s.id_produit = pr.id
            ORDER BY s.ventes DESC LIMIT ".(int) $limit);
    }

    public static function related(Produit $product, $limit = 4){
        return self::query(self::SELECT." WHERE pr.id_categorie = ? AND pr.id <> ?
            ORDER BY pr.date_ajout DESC LIMIT ".(int) $limit, [$product->id_categorie, $product->id]);
    }

    /** @return array ['min' => float, 'max' => float] */
    public static function priceRange(){
        $r = App::getDatabase()->query("SELECT MIN(COALESCE(prix_promo, prix)) AS min, MAX(COALESCE(prix_promo, prix)) AS max FROM produits", null, true);
        return ['min' => floor((float) $r->min), 'max' => ceil((float) $r->max)];
    }

    /**
     * Enregistre la photo envoyée par formulaire.
     * @return string|null nom du fichier, ou null si aucun fichier n'a été envoyé
     * @throws \RuntimeException si le fichier est invalide
     */
    public static function uploadPhoto($id, $file){
        if(empty($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE){
            return null;
        }
        if($file['error'] !== UPLOAD_ERR_OK){
            throw new \RuntimeException("Erreur lors de l'envoi de la photo.");
        }
        if($file['size'] > 2 * 1024 * 1024){
            throw new \RuntimeException('La photo ne doit pas dépasser 2 Mo.');
        }
        $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if(!isset($types[$mime]) || @getimagesize($file['tmp_name']) === false){
            throw new \RuntimeException('La photo doit être une image JPG, PNG, WebP ou GIF.');
        }
        $name = 'produit-'.(int) $id.'-'.bin2hex(random_bytes(4)).'.'.$types[$mime];
        $dir = dirname(__DIR__, 2).'/public/images/products/';
        if(!move_uploaded_file($file['tmp_name'], $dir.$name)){
            throw new \RuntimeException("Impossible d'enregistrer la photo.");
        }
        return $name;
    }

    /**
     * Supprime le produit et la photo envoyée depuis le back-office.
     */
    public static function delete($id){
        $product = parent::find($id);
        $result = parent::delete($id);
        if($product){
            self::deletePhoto($product->photo);
        }
        return $result;
    }

    /** Supprime une photo envoyée depuis le back-office (les photos d'origine sont conservées). */
    public static function deletePhoto($photo){
        if($photo && preg_match('/^produit-\d+-[a-f0-9]+\.(jpg|png|webp|gif)$/', $photo)){
            @unlink(dirname(__DIR__, 2).'/public/images/products/'.$photo);
        }
    }

    /* ---------- Propriétés calculées ---------- */

    public function getUrl(){
        return url('product', ['id' => $this->id]);
    }

    public function getImage(){
        return $this->photo ? 'images/products/'.$this->photo : 'images/product-placeholder.svg';
    }

    /** Prix payé par le client (prix promotionnel s'il existe). */
    public function getPrice(){
        return (float) ($this->prix_promo ?: $this->prix);
    }

    /** Pourcentage de réduction, ou 0. */
    public function getDiscount(){
        if(!$this->prix_promo){
            return 0;
        }
        return (int) round((1 - $this->prix_promo / $this->prix) * 100);
    }

    /** La description est une liste de caractéristiques séparées par des points-virgules. */
    public function getSpecs(){
        return array_values(array_filter(array_map('trim', explode(';', (string) $this->description))));
    }

    public function getExtract(){
        $specs = $this->getSpecs();
        return implode(' · ', array_slice($specs, 0, 3));
    }

    public function getInStock(){
        return (int) $this->stock > 0;
    }
}
