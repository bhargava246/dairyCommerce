<?php
require_once '../config/database.php';

class Product {
    private $collection;
    
    public function __construct() {
        $db = Database::getInstance();
        $this->collection = $db->getCollection('products');
    }
    
    public function create($data) {
        $data['created_at'] = new MongoDB\BSON\UTCDateTime();
        $data['stock'] = (int) $data['stock'];
        $data['price'] = (float) $data['price'];
        
        $result = $this->collection->insertOne($data);
        return $result->getInsertedId();
    }
    
    public function getAll($limit = 20) {
        return $this->collection->find([], ['limit' => $limit])->toArray();
    }
    
    public function findById($id) {
        return $this->collection->findOne(['_id' => new MongoDB\BSON\ObjectId($id)]);
    }
    
    public function update($id, $data) {
        if (isset($data['stock'])) {
            $data['stock'] = (int) $data['stock'];
        }
        if (isset($data['price'])) {
            $data['price'] = (float) $data['price'];
        }
        
        return $this->collection->updateOne(
            ['_id' => new MongoDB\BSON\ObjectId($id)],
            ['$set' => $data]
        );
    }
    
    public function delete($id) {
        return $this->collection->deleteOne(['_id' => new MongoDB\BSON\ObjectId($id)]);
    }
    
    public function updateStock($id, $quantity) {
        return $this->collection->updateOne(
            ['_id' => new MongoDB\BSON\ObjectId($id)],
            ['$inc' => ['stock' => -$quantity]]
        );
    }
    
    public function search($query) {
        return $this->collection->find([
            '$or' => [
                ['name' => new MongoDB\BSON\Regex($query, 'i')],
                ['description' => new MongoDB\BSON\Regex($query, 'i')]
            ]
        ])->toArray();
    }
}
?>