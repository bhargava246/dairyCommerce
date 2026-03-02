<?php
require_once '../vendor/autoload.php';

class Database {
    private static $instance = null;
    private $client;
    private $database;
    
    private function __construct() {
        try {
            $mongoUri = $_ENV['MONGODB_URI'] ?? 'mongodb://localhost:27017';
            $this->client = new MongoDB\Client($mongoUri);
            $this->database = $this->client->selectDatabase('ecommerce');
        } catch (Exception $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getDatabase() {
        return $this->database;
    }
    
    public function getCollection($name) {
        return $this->database->selectCollection($name);
    }
}
?>