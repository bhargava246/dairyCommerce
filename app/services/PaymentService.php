<?php

class PaymentService {
    private $merchantId;
    private $saltKey;
    
    public function __construct() {
        $this->merchantId = $_ENV['PHONEPE_MERCHANT_ID'] ?? 'TEST_MERCHANT';
        $this->saltKey = $_ENV['PHONEPE_SALT_KEY'] ?? 'test-salt-key';
    }
    
    /**
     * Mock PhonePe payment processing
     * In production, this would integrate with actual PhonePe API
     */
    public function processPayment($orderId, $amount) {
        // Simulate payment processing delay
        usleep(500000); // 0.5 seconds
        
        // Mock payment success (90% success rate for demo)
        $success = rand(1, 10) <= 9;
        
        if ($success) {
            return [
                'success' => true,
                'transaction_id' => 'TXN_' . time() . '_' . rand(1000, 9999),
                'amount' => $amount,
                'status' => 'SUCCESS',
                'message' => 'Payment processed successfully'
            ];
        } else {
            return [
                'success' => false,
                'transaction_id' => null,
                'amount' => $amount,
                'status' => 'FAILED',
                'message' => 'Payment failed. Please try again.'
            ];
        }
    }
    
    /**
     * Verify payment status (mock)
     */
    public function verifyPayment($transactionId) {
        // In production, this would call PhonePe API to verify transaction
        return [
            'success' => true,
            'status' => 'SUCCESS',
            'transaction_id' => $transactionId
        ];
    }
    
    /**
     * Generate payment URL (mock)
     */
    public function generatePaymentUrl($orderId, $amount, $callbackUrl) {
        // In production, this would generate actual PhonePe payment URL
        return "https://mock-phonepe.com/pay?order_id={$orderId}&amount={$amount}";
    }
}
?>