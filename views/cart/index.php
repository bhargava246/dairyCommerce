<?php $title = 'Shopping Cart - PHP Store'; ?>
<?php include '../views/layouts/header.php'; ?>

<h1>Shopping Cart</h1>

<?php if (empty($cartItems)): ?>
    <div class="alert alert-info text-center">
        <h4>Your cart is empty</h4>
        <p>Add some products to your cart to get started!</p>
        <a href="/products" class="btn btn-primary">Browse Products</a>
    </div>
<?php else: ?>
    <div class="row">
        <div class="col-md-8">
            <?php foreach ($cartItems as $item): ?>
                <div class="card mb-3">
                    <div class="row g-0">
                        <div class="col-md-3">
                            <img src="<?= htmlspecialchars($item['product']['image_url']) ?>" 
                                 class="img-fluid rounded-start h-100" 
                                 alt="<?= htmlspecialchars($item['product']['name']) ?>"
                                 style="object-fit: cover;">
                        </div>
                        <div class="col-md-9">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <h5 class="card-title"><?= htmlspecialchars($item['product']['name']) ?></h5>
                                        <p class="card-text"><?= htmlspecialchars($item['product']['description']) ?></p>
                                        <p class="card-text">
                                            <small class="text-muted">Price: $<?= number_format($item['product']['price'], 2) ?></small>
                                        </p>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <div class="mb-2">
                                            <strong>Quantity: <?= $item['quantity'] ?></strong>
                                        </div>
                                        <div class="mb-2">
                                            <strong class="text-primary">$<?= number_format($item['subtotal'], 2) ?></strong>
                                        </div>
                                        <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart('<?= $item['product']['_id'] ?>')">
                                            <i class="fas fa-trash"></i> Remove
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Order Summary</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <span>Subtotal:</span>
                        <strong>$<?= number_format($total, 2) ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Shipping:</span>
                        <strong>Free</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total:</strong>
                        <strong class="text-primary">$<?= number_format($total, 2) ?></strong>
                    </div>
                    
                    <?php if ($user): ?>
                        <a href="/checkout" class="btn btn-success w-100 btn-lg">
                            <i class="fas fa-credit-card"></i> Proceed to Checkout
                        </a>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            <small>Please <a href="/login">login</a> to proceed with checkout.</small>
                        </div>
                        <a href="/login" class="btn btn-primary w-100">Login to Checkout</a>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="mt-3">
                <a href="/products" class="btn btn-outline-secondary w-100">
                    <i class="fas fa-arrow-left"></i> Continue Shopping
                </a>
            </div>
        </div>
    </div>
<?php endif; ?>

<script>
function removeFromCart(productId) {
    if (confirm('Are you sure you want to remove this item from your cart?')) {
        // In a real application, you would make an AJAX call here
        // For now, we'll just reload the page
        window.location.reload();
    }
}
</script>

<?php include '../views/layouts/footer.php'; ?>