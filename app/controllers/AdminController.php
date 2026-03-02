<?php
require_once '../app/models/Product.php';
require_once '../app/models/Order.php';
require_once '../app/models/User.php';
require_once '../app/middleware/AuthMiddleware.php';

class AdminController {
    private $productModel;
    private $orderModel;
    private $userModel;
    
    public function __construct() {
        $this->productModel = new Product();
        $this->orderModel = new Order();
        $this->userModel = new User();
    }
    
    public function dashboard() {
        $totalOrders = $this->orderModel->getOrderCount();
        $totalRevenue = $this->orderModel->getTotalRevenue();
        $recentOrders = $this->orderModel->getAll(10);
        
        $user = AuthMiddleware::getCurrentUser();
        include '../views/admin/dashboard.php';
    }
    
    public function products() {
        $products = $this->productModel->getAll(50);
        $user = AuthMiddleware::getCurrentUser();
        include '../views/admin/products.php';
    }
    
    public function showAddProduct() {
        $user = AuthMiddleware::getCurrentUser();
        include '../views/admin/add_product.php';
    }
    
    public function addProduct() {
        $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
        $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_STRING);
        $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
        $stock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);
        $imageUrl = filter_input(INPUT_POST, 'image_url', FILTER_SANITIZE_URL);
        
        if (!$name || !$description || $price === false || $stock === false) {
            $error = "All fields are required and must be valid";
            include '../views/admin/add_product.php';
            return;
        }
        
        $this->productModel->create([
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'stock' => $stock,
            'image_url' => $imageUrl ?: 'https://via.placeholder.com/300x200'
        ]);
        
        header('Location: /admin/products');
        exit;
    }
    
    public function orders() {
        $orders = $this->orderModel->getAll(50);
        $user = AuthMiddleware::getCurrentUser();
        include '../views/admin/orders.php';
    }
}
?>