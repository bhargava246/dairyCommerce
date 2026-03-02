<?php
require_once '../config/database.php';

class Order {
    private $collection;
    
    public function __construct() {
        $db = Database::getInstance();
        $this->collection = $db->getCollection('orders');
    }
    
    public function create($data) {
        $data['created_at'] = new MongoDB\BSON\UTCDateTime();
        $data['status'] = $data['status'] ?? 'pending';
        $data['total_amount'] = (float) $data['total_amount'];
        
        $result = $this->collection->insertOne($data);
        return $result->getInsertedId();
    }
    
    public function findById($id) {
        return $this->collection->findOne(['_id' => new MongoDB\BSON\ObjectId($id)]);
    }
    
    public function findByUserId($userId) {
        return $this->collection->find(['user_id' => $userId])->toArray();
    }
    
    public function getAll($limit = 50) {
        return $this->collection->find([], [
            'limit' => $limit,
            'sort' => ['created_at' => -1]
        ])->toArray();
    }
    
    public function updateStatus($id, $status, $transactionId = null) {
        $updateData = ['status' => $status];
        if ($transactionId) {
            $updateData['transaction_id'] = $transactionId;
        }
        
        return $this->collection->updateOne(
            ['_id' => new MongoDB\BSON\ObjectId($id)],
            ['$set' => $updateData]
        );
    }
    
    public function getTotalRevenue() {
        $pipeline = [
            ['$match' => ['status' => 'paid']],
            ['$group' => ['_id' => null, 'total' => ['$sum' => '$total_amount']]]
        ];
        
        $result = $this->collection->aggregate($pipeline)->toArray();
        return $result[0]['total'] ?? 0;
    }
    
    public function getOrderCount() {
        return $this->collection->countDocuments();
    }
}
?>