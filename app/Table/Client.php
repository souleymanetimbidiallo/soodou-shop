<?php
namespace App\Table;

use App\App;

class Client extends Table{

    protected static $table = "clients";

    const SELECT = "SELECT cli.*, p.nom AS pays,
            (SELECT COUNT(*) FROM commandes c WHERE c.id_client = cli.id) AS nb_commandes,
            (SELECT COALESCE(SUM(c.montant_reg), 0) FROM commandes c
                WHERE c.id_client = cli.id AND c.statut IN ('payee', 'expediee', 'livree')) AS total_depense
        FROM clients cli
        LEFT JOIN pays p ON cli.id_pays = p.id";

    public static function getAll(){
        return self::query(self::SELECT." ORDER BY cli.nom, cli.prenom");
    }

    public static function find($id){
        return self::query(self::SELECT." WHERE cli.id = ?", [$id], true);
    }

    public static function findByEmail($email){
        return self::query("SELECT * FROM clients WHERE email = ?", [trim($email)], true);
    }

    /** Liste pour les listes déroulantes : « Prénom Nom ». */
    public static function options(){
        $options = [];
        foreach(self::getAll() as $c){
            $options[$c->id] = $c->prenom.' '.$c->nom.' ('.$c->email.')';
        }
        return $options;
    }

    /**
     * Inscription d'un client.
     * @return int identifiant du client
     */
    public static function register(array $data){
        self::create([
            'nom' => trim($data['nom']),
            'prenom' => trim($data['prenom']),
            'email' => mb_strtolower(trim($data['email'])),
            'mdp' => password_hash($data['mdp'], PASSWORD_DEFAULT),
            'tel' => trim($data['tel'] ?? '') ?: null,
            'adresse' => trim($data['adresse'] ?? '') ?: null,
            'cp' => trim($data['cp'] ?? '') ?: null,
            'ville' => trim($data['ville'] ?? '') ?: null,
            'id_pays' => $data['id_pays'],
        ]);
        return (int) App::getDatabase()->lastInsertId();
    }

    /**
     * Vérifie les identifiants d'un client.
     * @return Client|false
     */
    public static function authenticate($email, $password){
        $client = self::findByEmail(mb_strtolower(trim($email)));
        if(!$client || !password_verify($password, $client->mdp)){
            return false;
        }
        if(password_needs_rehash($client->mdp, PASSWORD_DEFAULT)){
            self::update($client->id, ['mdp' => password_hash($password, PASSWORD_DEFAULT)]);
        }
        return $client;
    }

    /** Client connecté sur la boutique, ou null. */
    public static function current(){
        static $client = false;
        if($client === false){
            $client = !empty($_SESSION['client_id']) ? (self::find($_SESSION['client_id']) ?: null) : null;
        }
        return $client;
    }

    /* ---------- Propriétés calculées ---------- */

    public function getFullname(){
        return trim($this->prenom.' '.$this->nom);
    }

    public function getInitials(){
        return mb_strtoupper(mb_substr((string) $this->prenom, 0, 1).mb_substr((string) $this->nom, 0, 1));
    }

    /** Adresse de livraison sur plusieurs lignes. */
    public function getAddress(){
        return trim($this->getFullname()."\n".$this->adresse."\n".trim($this->cp.' '.$this->ville));
    }
}
