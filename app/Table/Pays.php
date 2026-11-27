<?php
namespace App\Table;

class Pays extends Table{

    protected static $table = 'pays';

    public static function getAll(){
        return self::query("SELECT * FROM ".self::$table." ORDER BY nom");
    }
}
