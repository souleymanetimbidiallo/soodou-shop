<?php
namespace App\Table;

class Marque extends Table{

    protected static $table = 'marques';

    public static function getAll(){
        return self::query("SELECT * FROM ".self::$table." ORDER BY nom");
    }

    /** Marques avec leur nombre de produits. */
    public static function withCounts(){
        return self::query("SELECT m.*, COUNT(pr.id) AS nb_produits
            FROM marques m LEFT JOIN produits pr ON pr.id_marque = m.id
            GROUP BY m.id ORDER BY m.nom");
    }

    public function getUrl(){
        return url('catalogue', ['brands' => [$this->id]]);
    }
}
