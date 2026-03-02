<?php
require_once '../config/jwt.php';
require_once '../app/models/User.php';

class AuthMiddleware {
    public static function requireAuth() {
        $token = $_COOKIE['auth_token'] ?? null;
        
        if (!$token) {
            header('Location: /login');
            exit;
        }
        
        $payload = JWTHelper::validateToken($token);
        if (!$payload) {
            JWTHelper::clearTokenCookie();
            header('Location: /login');
            exit;
        }
        
        return $payload;
    }
    
    public static function requireAdmin() {
        $payload = self::requireAuth();
        
        if ($payload['role'] !== 'admin') {
            http_response_code(403);
            echo "Access denied. Admin privileges required.";
            exit;
        }
        
        return $payload;
    }
    
    public static function getCurrentUser() {
        $token = $_COOKIE['auth_token'] ?? null;
        
        if (!$token) {
            return null;
        }
        
        $payload = JWTHelper::validateToken($token);
        if (!$payload) {
            return null;
        }
        
        return $payload;
    }
    
    public static function isLoggedIn() {
        return self::getCurrentUser() !== null;
    }
    
    public static function isAdmin() {
        $user = self::getCurrentUser();
        return $user && $user['role'] === 'admin';
    }
}
?>