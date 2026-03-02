<?php
session_start();
require_once '../vendor/autoload.php';
require_once '../config/database.php';
require_once '../app/middleware/AuthMiddleware.php';
require_once '../app/controllers/HomeController.php';
require_once '../app/controllers/AuthController.php';
require_once '../app/controllers/ProductController.php';
require_once '../app/controllers/CartController.php';
require_once '../app/controllers/AdminController.php';

// Simple router
$request = $_SERVER['REQUEST_URI'];
$path = parse_url($request, PHP_URL_PATH);

// Remove query parameters and trailing slashes
$path = rtrim($path, '/');
if (empty($path)) {
    $path = '/';
}

switch ($path) {
    case '/':
        $controller = new HomeController();
        $controller->index();
        break;
    
    case '/login':
        $controller = new AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->login();
        } else {
            $controller->showLogin();
        }
        break;
    
    case '/register':
        $controller = new AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->register();
        } else {
            $controller->showRegister();
        }
        break;
    
    case '/logout':
        $controller = new AuthController();
        $controller->logout();
        break;
    
    case '/products':
        $controller = new ProductController();
        $controller->index();
        break;
    
    case '/product':
        $controller = new ProductController();
        $controller->show();
        break;
    
    case '/cart':
        $controller = new CartController();
        $controller->index();
        break;
    
    case '/cart/add':
        $controller = new CartController();
        $controller->add();
        break;
    
    case '/checkout':
        $controller = new CartController();
        $controller->checkout();
        break;
    
    case '/admin':
        AuthMiddleware::requireAdmin();
        $controller = new AdminController();
        $controller->dashboard();
        break;
    
    case '/admin/products':
        AuthMiddleware::requireAdmin();
        $controller = new AdminController();
        $controller->products();
        break;
    
    case '/admin/products/add':
        AuthMiddleware::requireAdmin();
        $controller = new AdminController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->addProduct();
        } else {
            $controller->showAddProduct();
        }
        break;
    
    case '/admin/orders':
        AuthMiddleware::requireAdmin();
        $controller = new AdminController();
        $controller->orders();
        break;
    
    default:
        http_response_code(404);
        echo "Page not found";
        break;
}
?>