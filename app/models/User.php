<?php
require_once '../config/database.php';

class User {
    private $collection;
    
    public function __construct() {
        $db = Database::getInstance();
        $this->collection = $db->getCollection('users');
    }
    
    public function create($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        $data['role'] = $data['role'] ?? 'user';
        $data['created_at'] = new MongoDB\BSON\UTCDateTime();
        
        $result = $this->collection->insertOne($data);
        return $result->getInsertedId();
    }
    
    public function findByEmail($email) {
        return $this->collection->findOne(['email' => $email]);
    }
    
    public function findById($id) {
        return $this->collection->findOne(['_id' => new MongoDB\BSON\ObjectId($id)]);
    }
    
    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    public function getAll() {
        return $this->collection->find()->toArray();
    }
}
?>