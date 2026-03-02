<?php $title = 'Order Success - PHP Store'; ?>
<?php include '../views/layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-success">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="fas fa-check-circle"></i> Order Successful!</h4>
            </div>
            <div class="card-body text-center">
                <div class="alert alert-success">
                    <?= htmlspecialchars($success) ?>
                </div>
                
                <div class="mb-4">
                    <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                </div>
                
                <h5>Thank you for your order!</h5>
                <p class="text-muted">Your order has been processed successfully. You will receive a confirmation email shortly.</p>
                
                <div class="mt-4">
                    <a href="/products" class="btn btn-primary me-2">Continue Shopping</a>
                    <a href="/" class="btn btn-outline-secondary">Go to Home</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../views/layouts/footer.php'; ?>