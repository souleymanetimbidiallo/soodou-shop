<?php
namespace App\Table;

class Fournisseur extends Table{

    protected static $table = "fournisseurs";

    const SELECT = "SELECT f.*, p.nom AS pays,
            (SELECT COUNT(*) FROM produits pr WHERE pr.id_fournisseur = f.id) AS nb_produits
        FROM fournisseurs f LEFT JOIN pays p ON f.id_pays = p.id";

    public static function getAll(){
        return self::query(self::SELECT." ORDER BY f.nom");
    }

    public static function find($id){
        return self::query(self::SELECT." WHERE f.id = ?", [$id], true);
    }
}
