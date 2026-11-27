<?php
namespace Core\Auth;

use App\Table\Utilisateur;

/**
 * Authentification des administrateurs (session).
 */
class DatabaseAuth {

    public function getUserId(){
        return $this->logged() ? $_SESSION['auth'] : false;
    }

    /**
     * @return boolean
     */
    public function login($username, $password){
        $user = Utilisateur::authenticate($username, $password);
        if(!$user){
            return false;
        }
        session_regenerate_id(true);
        $_SESSION['auth'] = (int) $user->id;
        $_SESSION['username'] = $user->username;
        return true;
    }

    public function logged(){
        return isset($_SESSION['auth']);
    }

    public function logout(){
        unset($_SESSION['auth'], $_SESSION['username']);
        session_regenerate_id(true);
    }
}
