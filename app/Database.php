<?php
namespace App;

use \PDO;

/**
 * Couche d'accès aux données (PDO).
 */
class Database{

    private $db_host;
    private $db_name;
    private $db_user;
    private $db_password;
    private $db_port;
    private $pdo;

    public function __construct($db_name, $db_user, $db_password, $db_host='127.0.0.1', $db_port='3306'){
        $this->db_host = $db_host;
        $this->db_port = $db_port;
        $this->db_name = $db_name;
        $this->db_user = $db_user;
        $this->db_password = $db_password;
    }

    public function getPDO(){
        if($this->pdo === null){
            $this->pdo = new PDO(
                "mysql:host={$this->db_host};port={$this->db_port};dbname={$this->db_name};charset=utf8mb4",
                $this->db_user,
                $this->db_password,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
        }
        return $this->pdo;
    }

    /**
     * Requête sans paramètre.
     */
    public function query($statement, $class_name=null, $one=false){
        $requete = $this->getPDO()->query($statement);
        return $this->fetch($statement, $requete, $requete !== false, $class_name, $one);
    }

    /**
     * Requête préparée.
     */
    public function prepare($statement, $attributes, $class_name=null, $one=false){
        $requete = $this->getPDO()->prepare($statement);
        $res = $requete->execute($attributes);
        return $this->fetch($statement, $requete, $res, $class_name, $one);
    }

    public function lastInsertId(){
        return $this->getPDO()->lastInsertId();
    }

    /**
     * Exécute $callback dans une transaction, annulée en cas d'exception.
     */
    public function transaction(callable $callback){
        $pdo = $this->getPDO();
        $pdo->beginTransaction();
        try{
            $result = $callback($this);
            $pdo->commit();
            return $result;
        }catch(\Throwable $e){
            $pdo->rollBack();
            throw $e;
        }
    }

    private function fetch($statement, $requete, $res, $class_name, $one){
        if(preg_match('/^\s*(UPDATE|INSERT|DELETE)\b/i', $statement)){
            return $res;
        }
        if($class_name === null){
            $requete->setFetchMode(PDO::FETCH_OBJ);
        }else{
            $requete->setFetchMode(PDO::FETCH_CLASS, $class_name);
        }
        return $one ? $requete->fetch() : $requete->fetchAll();
    }
}
