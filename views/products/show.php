<?php $title = htmlspecialchars($product['name']) . ' - PHP Store'; ?>
<?php include '../views/layouts/header.php'; ?>

<div class="row">
    <div class="col-md-6">
        <img src="<?= htmlspecialchars($product['image_url']) ?>" 
             class="img-fluid rounded" 
             alt="<?= htmlspecialchars($product['name']) ?>">
    </div>
    
    <div class="col-md-6">
        <h1><?= htmlspecialchars($product['name']) ?></h1>
        <p class="lead"><?= htmlspecialchars($product['description']) ?></p>
        
        <div class="mb-3">
            <span class="h3 text-primary">$<?= number_format($product['price'], 2) ?></span>
        </div>
        
        <div class="mb-3">
            <strong>Stock: </strong>
            <?php if ($product['stock'] > 0): ?>
                <span class="text-success"><?= $product['stock'] ?> available</span>
            <?php else: ?>
                <span class="text-danger">Out of stock</span>
            <?php endif; ?>
        </div>
        
        <?php if ($product['stock'] > 0): ?>
            <form method="POST" action="/cart/add" class="mb-3">
                <input type="hidden" name="product_id" value="<?= $product['_id'] ?>">
                
                <div class="row">
                    <div class="col-md-4">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" 
                               class="form-control" 
                               id="quantity" 
                               name="quantity" 
                               value="1" 
                               min="1" 
                               max="<?= $product['stock'] ?>" 
                               required>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary btn-lg mt-3">
                    <i class="fas fa-cart-plus"></i> Add to Cart
                </button>
            </form>
        <?php else: ?>
            <button class="btn btn-secondary btn-lg" disabled>
                <i class="fas fa-times"></i> Out of Stock
            </button>
        <?php endif; ?>
        
        <div class="mt-4">
            <a href="/products" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Products
            </a>
        </div>
    </div>
</div>

<?php include '../views/layouts/footer.php'; ?>