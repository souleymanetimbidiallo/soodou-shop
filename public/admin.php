<?php
/**
 * Point d'entrée du back-office : admin.php?p=<section>.<action>
 */
use App\App;
use Core\Auth\DatabaseAuth;

require '../app/Autoloader.php';
require '../core/Auth/DatabaseAuth.php';
require '../core/HTML/BootstrapForm.php';
\App\Autoloader::register();
App::boot();

$auth = new DatabaseAuth();
$route = $_GET['p'] ?? 'home';

// Toute action POST du back-office doit porter un jeton CSRF valide
if(is_post()){
    csrf_verify();
}

if($route === 'login'){
    if($auth->logged()){
        redirect('admin.php');
    }
    $error = null;
    if(is_post()){
        if($auth->login((string) ($_POST['username'] ?? ''), (string) ($_POST['password'] ?? ''))){
            redirect('admin.php');
        }
        $error = 'Identifiants incorrects.';
    }
    require '../pages/templates/admin-login.php';
    exit;
}

if($route === 'logout'){
    if(is_post()){
        $auth->logout();
    }
    redirect('admin.php?p=login');
}

if(!$auth->logged()){
    redirect('admin.php?p=login');
}

$sections = ['products', 'orders', 'categories', 'brands', 'customers', 'providers', 'users'];
$actions = ['index', 'add', 'edit', 'delete', 'show'];
if($route === 'home'){
    $file = '../pages/admin/index.php';
    $section = 'home';
}else{
    [$section, $action] = array_pad(explode('.', $route, 2), 2, 'index');
    $file = "../pages/admin/$section/$action.php";
    if(!in_array($section, $sections, true) || !in_array($action, $actions, true) || !is_file($file)){
        http_response_code(404);
        $file = '../pages/admin/404.php';
    }
}

App::setTitle('Administration');
ob_start();
require $file;
$content = ob_get_clean();
require '../pages/templates/admin.php';
