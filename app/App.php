<?php
namespace App;
use App\Database;

/**
 * class App
 * @package App
 * Permet  de définir les paramètres principaux du site web.
 */
class App{

    /**
     * Valeurs par défaut de la connexion à la base de données.
     * Elles peuvent être surchargées par des variables d'environnement
     * ou par un fichier .env à la racine du projet (voir .env.example).
     */
    const DB_DEFAULTS = [
        'DB_HOST' => '127.0.0.1',
        'DB_PORT' => '3306',
        'DB_NAME' => 'soodou_shop',
        'DB_USER' => 'soodou',
        'DB_PASSWORD' => 'soodou',
    ];

    /**
     * @var string $title    Le titre d'une page web.
     * @var object $database L'objet database pour se connecter à la base de données 
     */
    private static $title = 'Soodou-Shop';
    private static $database;

    /**
     * @return object
     *      Base de données du site web
     */
    public static function getDatabase(){
        if(self::$database === null){
            self::$database = new Database(
                self::env('DB_NAME'),
                self::env('DB_USER'),
                self::env('DB_PASSWORD'),
                self::env('DB_HOST'),
                self::env('DB_PORT')
            );
        }
        return self::$database;
    }

    /**
     * Lit une variable de configuration : environnement, puis fichier .env, puis valeur par défaut.
     * @param string $key
     * @return string
     */
    private static function env($key){
        static $dotenv = null;
        $value = getenv($key);
        if($value !== false && $value !== ''){
            return $value;
        }
        if($dotenv === null){
            $dotenv = [];
            $file = dirname(__DIR__).'/.env';
            if(is_readable($file)){
                $dotenv = parse_ini_file($file, false, INI_SCANNER_RAW) ?: [];
            }
        }
        return $dotenv[$key] ?? self::DB_DEFAULTS[$key];
    }

    /**
     * Redirige vers la page 404 (Fchier non trouvé)
     */
    public static function notFound(){
        header('HTTP/1.0 404 Not Found');
        header('Location: index.php?p=404'); exit;
    }

    /**
     * Interdit l'accès a certains fichiers du site
     */
    public static function forbidden(){
        header('HTTP/1.0 403 Forbidden');
        die("Accès interdit");
    }

    /**
     * @return string 
     *      Nom de page web en cours
     */
    public static function getTitle(){
        return self::$title;
    }

    /**
     * Modifie le titre d'une page web
     * @param int $title 
     *      Le titre de la page à modifier
     */
    public static function setTitle($title){
        self::$title = self::$title.' | '.$title;
    }
}