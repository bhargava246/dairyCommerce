<?php $title = 'Checkout - PHP Store'; ?>
<?php include '../views/layouts/header.php'; ?>

<h1>Checkout</h1>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Order Summary</h5>
            </div>
            <div class="card-body">
                <?php foreach ($cartItems as $item): ?>
                    <div class="row mb-3 pb-3 border-bottom">
                        <div class="col-md-2">
                            <img src="<?= htmlspecialchars($item['product']['image_url']) ?>" 
                                 class="img-fluid rounded" 
                                 alt="<?= htmlspecialchars($item['product']['name']) ?>">
                        </div>
                        <div class="col-md-6">
                            <h6><?= htmlspecialchars($item['product']['name']) ?></h6>
                            <p class="text-muted small"><?= htmlspecialchars(substr($item['product']['description'], 0, 100)) ?>...</p>
                        </div>
                        <div class="col-md-2 text-center">
                            <strong>Qty: <?= $item['quantity'] ?></strong>
                        </div>
                        <div class="col-md-2 text-end">
                            <strong>$<?= number_format($item['subtotal'], 2) ?></strong>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <div class="row">
                    <div class="col-md-8"></div>
                    <div class="col-md-4">
                        <div class="border-top pt-3">
                            <div class="d-flex justify-content-between">
                                <strong>Total: $<?= number_format($total, 2) ?></strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Payment Information</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="/checkout">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Demo Mode:</strong> This is a mock payment system. Your order will be processed automatically.
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Payment Method</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" id="phonepe" value="phonepe" checked>
                            <label class="form-check-label" for="phonepe">
                                PhonePe (Mock)
                            </label>
                        </div>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-credit-card"></i> Place Order - $<?= number_format($total, 2) ?>
                        </button>
                    </div>
                </form>
                
                <div class="mt-3">
                    <a href="/cart" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-arrow-left"></i> Back to Cart
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../views/layouts/footer.php'; ?>