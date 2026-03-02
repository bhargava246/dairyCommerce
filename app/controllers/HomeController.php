<?php
require_once '../app/models/Product.php';
require_once '../app/middleware/AuthMiddleware.php';

class HomeController {
    public function index() {
        $productModel = new Product();
        $products = $productModel->getAll(8); // Show 8 featured products
        $user = AuthMiddleware::getCurrentUser();
        
        include '../views/home.php';
    }
}
?>