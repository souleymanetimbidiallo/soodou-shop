<?php
namespace App\Table;

use App\App;

/**
 * Classe de base des modèles : une classe par table.
 * Les propriétés calculées (ex. $produit->url) appellent la méthode getUrl().
 */
#[\AllowDynamicProperties]
class Table {

    protected static $table;

    public static function find($id){
        return static::query("SELECT * FROM ".static::$table." WHERE id = ?", [$id], true);
    }

    public static function update($id, $fields){
        $sql_parts = [];
        $attributes = [];
        foreach($fields as $key => $value){
            $sql_parts[] = "$key = ?";
            $attributes[] = $value;
        }
        $attributes[] = $id;
        return static::query("UPDATE ".static::$table." SET ".implode(', ', $sql_parts)." WHERE id = ?", $attributes, true);
    }

    public static function delete($id){
        return static::query("DELETE FROM ".static::$table." WHERE id = ?", [$id], true);
    }

    public static function create($fields){
        $sql_parts = [];
        $attributes = [];
        foreach($fields as $key => $value){
            $sql_parts[] = "$key = ?";
            $attributes[] = $value;
        }
        return static::query("INSERT INTO ".static::$table." SET ".implode(', ', $sql_parts), $attributes, true);
    }

    /**
     * @return array [$key => $value] pour alimenter une liste déroulante
     */
    public static function list($key, $value){
        $return = [];
        foreach(static::getAll() as $v){
            $return[$v->$key] = $v->$value;
        }
        return $return;
    }

    public static function count(){
        return (int) App::getDatabase()->query("SELECT COUNT(*) AS n FROM ".static::$table, null, true)->n;
    }

    public static function query($statement, $attributes=null, $one=false){
        if($attributes){
            return App::getDatabase()->prepare($statement, $attributes, get_called_class(), $one);
        }
        return App::getDatabase()->query($statement, get_called_class(), $one);
    }

    public static function getAll(){
        return static::query("SELECT * FROM ".static::$table);
    }

    public function __get($key){
        $method = 'get'.ucfirst($key);
        if(!method_exists($this, $method)){
            return null;
        }
        $this->$key = $this->$method();
        return $this->$key;
    }
}
