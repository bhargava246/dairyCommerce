<?php
require_once '../app/models/Product.php';
require_once '../app/models/Order.php';
require_once '../app/services/PaymentService.php';
require_once '../app/services/GoogleSheetsService.php';
require_once '../app/middleware/AuthMiddleware.php';

class CartController {
    private $productModel;
    private $orderModel;
    
    public function __construct() {
        $this->productModel = new Product();
        $this->orderModel = new Order();
    }
    
    public function index() {
        $cart = $_SESSION['cart'] ?? [];
        $cartItems = [];
        $total = 0;
        
        foreach ($cart as $productId => $quantity) {
            $product = $this->productModel->findById($productId);
            if ($product) {
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $product['price'] * $quantity
                ];
                $total += $product['price'] * $quantity;
            }
        }
        
        $user = AuthMiddleware::getCurrentUser();
        include '../views/cart/index.php';
    }
    
    public function add() {
        $productId = $_POST['product_id'] ?? '';
        $quantity = (int) ($_POST['quantity'] ?? 1);
        
        if (!$productId || $quantity <= 0) {
            header('Location: /products');
            exit;
        }
        
        $product = $this->productModel->findById($productId);
        if (!$product || $product['stock'] < $quantity) {
            header('Location: /product?id=' . $productId);
            exit;
        }
        
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId] += $quantity;
        } else {
            $_SESSION['cart'][$productId] = $quantity;
        }
        
        header('Location: /cart');
        exit;
    }
    
    public function checkout() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->processCheckout();
        } else {
            $this->showCheckout();
        }
    }
    
    private function showCheckout() {
        AuthMiddleware::requireAuth();
        
        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            header('Location: /cart');
            exit;
        }
        
        $cartItems = [];
        $total = 0;
        
        foreach ($cart as $productId => $quantity) {
            $product = $this->productModel->findById($productId);
            if ($product) {
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $product['price'] * $quantity
                ];
                $total += $product['price'] * $quantity;
            }
        }
        
        $user = AuthMiddleware::getCurrentUser();
        include '../views/cart/checkout.php';
    }
    
    private function processCheckout() {
        $user = AuthMiddleware::requireAuth();
        
        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            header('Location: /cart');
            exit;
        }
        
        // Calculate total and prepare order items
        $orderItems = [];
        $total = 0;
        
        foreach ($cart as $productId => $quantity) {
            $product = $this->productModel->findById($productId);
            if ($product && $product['stock'] >= $quantity) {
                $orderItems[] = [
                    'product_id' => $productId,
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'quantity' => $quantity
                ];
                $total += $product['price'] * $quantity;
            }
        }
        
        if (empty($orderItems)) {
            header('Location: /cart');
            exit;
        }
        
        // Create order
        $orderId = $this->orderModel->create([
            'user_id' => $user['user_id'],
            'products' => $orderItems,
            'total_amount' => $total,
            'status' => 'pending'
        ]);
        
        // Process payment (mock)
        $paymentService = new PaymentService();
        $paymentResult = $paymentService->processPayment($orderId, $total);
        
        if ($paymentResult['success']) {
            // Update order status
            $this->orderModel->updateStatus($orderId, 'paid', $paymentResult['transaction_id']);
            
            // Update stock
            foreach ($orderItems as $item) {
                $this->productModel->updateStock($item['product_id'], $item['quantity']);
            }
            
            // Log to Google Sheets (mock)
            $sheetsService = new GoogleSheetsService();
            $sheetsService->appendOrderToSheet([
                'order_id' => $orderId,
                'user_id' => $user['user_id'],
                'total' => $total,
                'status' => 'paid'
            ]);
            
            // Clear cart
            unset($_SESSION['cart']);
            
            $success = "Order placed successfully! Order ID: " . $orderId;
            include '../views/cart/success.php';
        } else {
            $this->orderModel->updateStatus($orderId, 'failed');
            $error = "Payment failed. Please try again.";
            include '../views/cart/checkout.php';
        }
    }
}
?>