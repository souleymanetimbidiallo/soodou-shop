<?php
/**
 * Fonctions utilitaires disponibles dans toutes les vues.
 */

use App\App;

/** Échappe une valeur pour l'afficher dans du HTML. */
function e($value){
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** Formate un montant en euros : 1 299,00 € */
function money($amount){
    return number_format((float) $amount, 2, ",", "\u{00A0}")."\u{00A0}€";
}

/** Formate une date : 27 nov. 2026 */
function date_fr($date, $withTime = false){
    if(!$date){
        return '';
    }
    $months = ['janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];
    $ts = is_numeric($date) ? (int) $date : strtotime($date);
    $out = date('j', $ts).' '.$months[(int) date('n', $ts) - 1].' '.date('Y', $ts);
    return $withTime ? $out.' à '.date('H:i', $ts) : $out;
}

/** URL d'une page de la boutique. */
function url($page = 'home', array $params = []){
    if($page === 'home' && !$params){
        return 'index.php';
    }
    return 'index.php?'.http_build_query(['p' => $page] + $params);
}

/** URL d'une page du back-office. */
function admin_url($page = 'home', array $params = []){
    if($page === 'home' && !$params){
        return 'admin.php';
    }
    return 'admin.php?'.http_build_query(['p' => $page] + $params);
}

/** Chemin d'un fichier statique, avec un paramètre de version pour le cache. */
function asset($path){
    $file = __DIR__.'/../public/'.$path;
    return is_file($file) ? $path.'?v='.filemtime($file) : $path;
}

function redirect($url){
    header('Location: '.$url);
    exit;
}

function is_post(){
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/* ---------- Protection CSRF ---------- */

function csrf_token(){
    if(empty($_SESSION['csrf'])){
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(){
    return '<input type="hidden" name="_csrf" value="'.e(csrf_token()).'">';
}

/** Arrête la requête si le jeton CSRF d'un formulaire POST est absent ou invalide. */
function csrf_verify(){
    $token = $_POST['_csrf'] ?? '';
    if(!is_string($token) || !hash_equals(csrf_token(), $token)){
        http_response_code(403);
        die('Session expirée, merci de recharger la page.');
    }
}

/* ---------- Messages flash ---------- */

function flash($type, $message){
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function flashes(){
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

/** Valeur précédemment saisie dans un formulaire. */
function old($key, $default = ''){
    return $_POST[$key] ?? $default;
}

/* ---------- Commandes ---------- */

/** Libellé et couleur d'un statut de commande. */
function order_status($statut){
    $map = [
        'en_attente' => ['En attente de paiement', 'warning'],
        'payee'      => ['Payée', 'info'],
        'expediee'   => ['Expédiée', 'primary'],
        'livree'     => ['Livrée', 'success'],
        'annulee'    => ['Annulée', 'secondary'],
    ];
    return $map[$statut] ?? [$statut, 'secondary'];
}

function order_badge($statut){
    [$label, $color] = order_status($statut);
    return '<span class="badge rounded-pill text-bg-'.$color.' status-badge">'.e($label).'</span>';
}

function order_number($id){
    return 'SD-'.str_pad((string) $id, 5, '0', STR_PAD_LEFT);
}

/* ---------- Vues ---------- */

/** Inclut une vue partielle de pages/partials avec ses variables. */
function partial($name, array $vars = []){
    extract($vars);
    require __DIR__.'/../pages/partials/'.$name.'.php';
}

/** Chemin de la photo d'un produit, ou image de remplacement. */
function product_image($photo){
    return $photo ? 'images/products/'.$photo : 'images/product-placeholder.svg';
}

/* ---------- Back-office ---------- */

/**
 * Traite une suppression envoyée en POST, puis redirige vers la liste.
 * Une contrainte de clé étrangère (élément encore utilisé) affiche $blocked au lieu d'une erreur.
 */
function admin_delete(callable $delete, $route, $done, $blocked){
    if(is_post()){
        try{
            $delete((int) ($_POST['id'] ?? 0));
            flash('success', $done);
        }catch(PDOException $e){
            if($e->getCode() !== '23000'){
                throw $e;
            }
            flash('danger', $blocked);
        }
    }
    redirect(admin_url($route));
}

/** Bouton « Supprimer » avec confirmation. */
function delete_button($route, $id, $confirm, $label = ''){
    return '<form action="'.e(admin_url($route)).'" method="post" class="d-inline" data-confirm="'.e($confirm).'">'
        .csrf_field().'<input type="hidden" name="id" value="'.(int) $id.'">'
        .'<button class="btn btn-sm btn-light text-danger" title="Supprimer" aria-label="Supprimer"><i class="bi bi-trash3"></i>'.($label ? ' '.e($label) : '').'</button></form>';
}
