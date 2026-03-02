<?php
require_once '../app/models/Product.php';
require_once '../app/middleware/AuthMiddleware.php';

class ProductController {
    private $productModel;
    
    public function __construct() {
        $this->productModel = new Product();
    }
    
    public function index() {
        $search = $_GET['search'] ?? '';
        
        if ($search) {
            $products = $this->productModel->search($search);
        } else {
            $products = $this->productModel->getAll();
        }
        
        $user = AuthMiddleware::getCurrentUser();
        include '../views/products/index.php';
    }
    
    public function show() {
        $id = $_GET['id'] ?? '';
        
        if (!$id) {
            header('Location: /products');
            exit;
        }
        
        try {
            $product = $this->productModel->findById($id);
            
            if (!$product) {
                header('Location: /products');
                exit;
            }
            
            $user = AuthMiddleware::getCurrentUser();
            include '../views/products/show.php';
        } catch (Exception $e) {
            header('Location: /products');
            exit;
        }
    }
}
?>