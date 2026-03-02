<?php
require_once '../vendor/autoload.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JWTHelper {
    private static $secret;
    
    public static function init() {
        self::$secret = $_ENV['JWT_SECRET'] ?? 'your-secret-key-change-this';
    }
    
    public static function generateToken($userId, $email, $role) {
        self::init();
        
        $payload = [
            'iss' => 'ecommerce-app',
            'aud' => 'ecommerce-users',
            'iat' => time(),
            'exp' => time() + (24 * 60 * 60), // 24 hours
            'user_id' => $userId,
            'email' => $email,
            'role' => $role
        ];
        
        return JWT::encode($payload, self::$secret, 'HS256');
    }
    
    public static function validateToken($token) {
        try {
            self::init();
            $decoded = JWT::decode($token, new Key(self::$secret, 'HS256'));
            return (array) $decoded;
        } catch (Exception $e) {
            return false;
        }
    }
    
    public static function setTokenCookie($token) {
        setcookie('auth_token', $token, [
            'expires' => time() + (24 * 60 * 60),
            'path' => '/',
            'httponly' => true,
            'secure' => isset($_SERVER['HTTPS']),
            'samesite' => 'Strict'
        ]);
    }
    
    public static function clearTokenCookie() {
        setcookie('auth_token', '', [
            'expires' => time() - 3600,
            'path' => '/',
            'httponly' => true
        ]);
    }
}
?>