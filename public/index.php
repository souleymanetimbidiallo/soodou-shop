<?php
/**
 * Point d'entrée de la boutique : index.php?p=<page>
 */
require '../app/Autoloader.php';
App\Autoloader::register();
App\App::boot();

$routes = [
    'home'            => 'home.php',
    'catalogue'       => 'catalogue.php',
    'product'         => 'products/show.php',
    'cart'            => 'cart.php',
    'checkout'        => 'checkout.php',
    'pay'             => 'payment/pay.php',
    'payment.success' => 'payment/success.php',
    'account'         => 'account/index.php',
    'order'           => 'account/order.php',
    'login'           => 'account/login.php',
    'register'        => 'account/register.php',
    '404'             => '404.php',
];

$route = $_GET['p'] ?? 'home';

// Anciennes URL et actions sans page
if($route === 'categorie'){
    redirect(url('catalogue', ['cat' => (int) ($_GET['id'] ?? 0)]));
}
if($route === 'admin'){
    redirect('admin.php');
}
if($route === 'payment.cancel'){
    flash('info', "Paiement annulé : votre commande reste en attente, vous pouvez la régler plus tard.");
    redirect(url('order', ['id' => (int) ($_GET['order'] ?? 0)]));
}
if($route === 'logout'){
    if(is_post()){
        csrf_verify();
        unset($_SESSION['client_id']);
        session_regenerate_id(true);
        flash('info', 'Vous êtes déconnecté. À bientôt !');
    }
    redirect('index.php');
}

if(!isset($routes[$route])){
    $route = '404';
}

ob_start();
require '../pages/'.$routes[$route];
$content = ob_get_clean();

require '../pages/templates/main.php';
