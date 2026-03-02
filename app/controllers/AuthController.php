<?php
require_once '../app/models/User.php';
require_once '../config/jwt.php';

class AuthController {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    public function showLogin() {
        if (AuthMiddleware::isLoggedIn()) {
            header('Location: /');
            exit;
        }
        include '../views/auth/login.php';
    }
    
    public function showRegister() {
        if (AuthMiddleware::isLoggedIn()) {
            header('Location: /');
            exit;
        }
        include '../views/auth/register.php';
    }
    
    public function login() {
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';
        
        if (!$email || !$password) {
            $error = "Email and password are required";
            include '../views/auth/login.php';
            return;
        }
        
        $user = $this->userModel->findByEmail($email);
        
        if (!$user || !$this->userModel->verifyPassword($password, $user['password'])) {
            $error = "Invalid email or password";
            include '../views/auth/login.php';
            return;
        }
        
        $token = JWTHelper::generateToken(
            (string) $user['_id'],
            $user['email'],
            $user['role']
        );
        
        JWTHelper::setTokenCookie($token);
        
        if ($user['role'] === 'admin') {
            header('Location: /admin');
        } else {
            header('Location: /');
        }
        exit;
    }
    
    public function register() {
        $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        // Validation
        if (!$name || !$email || !$password) {
            $error = "All fields are required";
            include '../views/auth/register.php';
            return;
        }
        
        if ($password !== $confirmPassword) {
            $error = "Passwords do not match";
            include '../views/auth/register.php';
            return;
        }
        
        if (strlen($password) < 6) {
            $error = "Password must be at least 6 characters";
            include '../views/auth/register.php';
            return;
        }
        
        // Check if user exists
        if ($this->userModel->findByEmail($email)) {
            $error = "Email already registered";
            include '../views/auth/register.php';
            return;
        }
        
        // Create user
        $userId = $this->userModel->create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => 'user'
        ]);
        
        $token = JWTHelper::generateToken((string) $userId, $email, 'user');
        JWTHelper::setTokenCookie($token);
        
        header('Location: /');
        exit;
    }
    
    public function logout() {
        JWTHelper::clearTokenCookie();
        session_destroy();
        header('Location: /');
        exit;
    }
}
?>