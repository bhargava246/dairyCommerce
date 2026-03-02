<?php
/**
 * Sample Data Seeder
 * Run this script to populate your database with sample products and admin user
 */

require_once '../vendor/autoload.php';
require_once '../config/database.php';
require_once '../app/models/User.php';
require_once '../app/models/Product.php';

echo "Starting database seeding...\n";

try {
    // Initialize models
    $userModel = new User();
    $productModel = new Product();
    
    // Create admin user
    echo "Creating admin user...\n";
    $adminExists = $userModel->findByEmail('admin@phpstore.com');
    
    if (!$adminExists) {
        $adminId = $userModel->create([
            'name' => 'Admin User',
            'email' => 'admin@phpstore.com',
            'password' => 'admin123', // Will be hashed automatically
            'role' => 'admin'
        ]);
        echo "Admin user created with email: admin@phpstore.com, password: admin123\n";
    } else {
        echo "Admin user already exists\n";
    }
    
    // Sample products
    $sampleProducts = [
        [
            'name' => 'Wireless Bluetooth Headphones',
            'description' => 'High-quality wireless headphones with noise cancellation and 30-hour battery life. Perfect for music lovers and professionals.',
            'price' => 99.99,
            'stock' => 25,
            'image_url' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=300&h=200&fit=crop'
        ],
        [
            'name' => 'Smart Fitness Watch',
            'description' => 'Track your fitness goals with this advanced smartwatch featuring heart rate monitoring, GPS, and water resistance.',
            'price' => 199.99,
            'stock' => 15,
            'image_url' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=300&h=200&fit=crop'
        ],
        [
            'name' => 'Portable Phone Charger',
            'description' => 'Never run out of battery with this compact 10,000mAh power bank. Fast charging for all your devices.',
            'price' => 29.99,
            'stock' => 50,
            'image_url' => 'https://images.unsplash.com/photo-1609592806787-3d9c4d5b4e4e?w=300&h=200&fit=crop'
        ],
        [
            'name' => 'Wireless Mouse',
            'description' => 'Ergonomic wireless mouse with precision tracking and long battery life. Perfect for work and gaming.',
            'price' => 39.99,
            'stock' => 30,
            'image_url' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=300&h=200&fit=crop'
        ],
        [
            'name' => 'USB-C Hub',
            'description' => 'Expand your laptop connectivity with this 7-in-1 USB-C hub featuring HDMI, USB 3.0, and SD card slots.',
            'price' => 49.99,
            'stock' => 20,
            'image_url' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300&h=200&fit=crop'
        ],
        [
            'name' => 'Bluetooth Speaker',
            'description' => 'Portable Bluetooth speaker with 360-degree sound and waterproof design. Perfect for outdoor adventures.',
            'price' => 79.99,
            'stock' => 18,
            'image_url' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=300&h=200&fit=crop'
        ],
        [
            'name' => 'Laptop Stand',
            'description' => 'Adjustable aluminum laptop stand for better ergonomics and improved airflow. Compatible with all laptop sizes.',
            'price' => 34.99,
            'stock' => 35,
            'image_url' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=300&h=200&fit=crop'
        ],
        [
            'name' => 'Webcam HD 1080p',
            'description' => 'Professional HD webcam with auto-focus and built-in microphone. Perfect for video calls and streaming.',
            'price' => 59.99,
            'stock' => 22,
            'image_url' => 'https://images.unsplash.com/photo-1587825140708-dfaf72ae4b04?w=300&h=200&fit=crop'
        ]
    ];
    
    echo "Creating sample products...\n";
    foreach ($sampleProducts as $product) {
        $existingProduct = $productModel->search($product['name']);
        if (empty($existingProduct)) {
            $productModel->create($product);
            echo "Created product: " . $product['name'] . "\n";
        } else {
            echo "Product already exists: " . $product['name'] . "\n";
        }
    }
    
    echo "\nSeeding completed successfully!\n";
    echo "You can now:\n";
    echo "1. Login as admin with email: admin@phpstore.com, password: admin123\n";
    echo "2. Browse the sample products on the store\n";
    echo "3. Test the shopping cart and checkout process\n";
    
} catch (Exception $e) {
    echo "Error during seeding: " . $e->getMessage() . "\n";
    exit(1);
}
?>