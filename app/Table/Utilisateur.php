<?php
namespace App\Table;

class Utilisateur extends Table{

    protected static $table = 'users';

    public static function getAll(){
        return self::query("SELECT * FROM ".self::$table." ORDER BY username");
    }

    public static function findByUsername($username){
        return self::query("SELECT * FROM users WHERE username = ?", [trim($username)], true);
    }

    /**
     * Vérifie les identifiants d'un administrateur.
     * Les anciens mots de passe SHA1 sont acceptés une dernière fois puis convertis.
     * @return Utilisateur|false
     */
    public static function authenticate($username, $password){
        $user = self::findByUsername($username);
        if(!$user){
            return false;
        }
        $legacy = strlen($user->password) === 40 && ctype_xdigit($user->password);
        $valid = $legacy ? hash_equals($user->password, sha1($password)) : password_verify($password, $user->password);
        if(!$valid){
            return false;
        }
        if($legacy || password_needs_rehash($user->password, PASSWORD_DEFAULT)){
            self::update($user->id, ['password' => password_hash($password, PASSWORD_DEFAULT)]);
        }
        return $user;
    }
}
