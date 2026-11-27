<?php
namespace App\Table;

class Categorie extends Table{

    protected static $table = 'categories';

    public static function getAll(){
        return self::query("SELECT * FROM ".self::$table." ORDER BY id");
    }

    /** Catégories avec leur nombre de produits. */
    public static function withCounts(){
        return self::query("SELECT cat.*, COUNT(pr.id) AS nb_produits
            FROM categories cat LEFT JOIN produits pr ON pr.id_categorie = cat.id
            GROUP BY cat.id ORDER BY cat.id");
    }

    public function getUrl(){
        return url('catalogue', ['cat' => $this->id]);
    }

    /** Icône Bootstrap Icons de la catégorie. */
    public function getIcon(){
        return 'bi-'.($this->icone ?: 'grid');
    }
}
