<?php
namespace App;

/**
 * class App
 * @package App
 * Paramètres principaux du site et accès aux services partagés.
 */
class App{

    /**
     * Valeurs par défaut de la configuration.
     * Elles peuvent être surchargées par des variables d'environnement
     * ou par un fichier .env à la racine du projet (voir .env.example).
     */
    const DEFAULTS = [
        'DB_HOST' => '127.0.0.1',
        'DB_PORT' => '3306',
        'DB_NAME' => 'soodou_shop',
        'DB_USER' => 'soodou',
        'DB_PASSWORD' => 'soodou',
        'APP_URL' => '',
        'STRIPE_SECRET_KEY' => '',
    ];

    private static $title = 'Soodou Shop';
    private static $database;
    private static $dotenv;

    /**
     * Initialise la session et les fonctions utilitaires.
     */
    public static function boot(){
        require_once __DIR__.'/helpers.php';
        if(session_status() === PHP_SESSION_NONE){
            session_set_cookie_params([
                'httponly' => true,
                'samesite' => 'Lax',
                'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            ]);
            session_start();
        }
    }

    /**
     * @return Database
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
    public static function env($key){
        $value = getenv($key);
        if($value !== false && $value !== ''){
            return $value;
        }
        if(self::$dotenv === null){
            self::$dotenv = [];
            $file = dirname(__DIR__).'/.env';
            if(is_readable($file)){
                self::$dotenv = parse_ini_file($file, false, INI_SCANNER_RAW) ?: [];
            }
        }
        return self::$dotenv[$key] ?? (self::DEFAULTS[$key] ?? '');
    }

    /**
     * URL de base du dossier public (ex. http://localhost:8080/public).
     */
    public static function baseUrl(){
        $url = self::env('APP_URL');
        if($url !== ''){
            return rtrim($url, '/');
        }
        $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
        return ($https ? 'https' : 'http').'://'.$host.$dir;
    }

    /**
     * Redirige vers la page 404.
     */
    public static function notFound(){
        header('Location: index.php?p=404'); exit;
    }

    /**
     * Interdit l'accès à certains fichiers du site.
     */
    public static function forbidden(){
        header('HTTP/1.0 403 Forbidden');
        die("Accès interdit");
    }

    /**
     * @return string Titre de la page web en cours
     */
    public static function getTitle(){
        return self::$title;
    }

    /**
     * Modifie le titre de la page web.
     * @param string $title
     */
    public static function setTitle($title){
        self::$title = $title.' · Soodou Shop';
    }
}
