<?php $title = 'Home - PHP Store'; ?>
<?php include 'layouts/header.php'; ?>

<div class="hero-section bg-primary text-white py-5 mb-5 rounded">
    <div class="container text-center">
        <h1 class="display-4">Welcome to PHP Store</h1>
        <p class="lead">Discover amazing products at great prices</p>
        <a href="/products" class="btn btn-light btn-lg">Shop Now</a>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">Featured Products</h2>
    </div>
</div>

<div class="row">
    <?php if (!empty($products)): ?>
        <?php foreach ($products as $product): ?>
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    <img src="<?= htmlspecialchars($product['image_url']) ?>" 
                         class="card-img-top" 
                         alt="<?= htmlspecialchars($product['name']) ?>"
                         style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                        <p class="card-text flex-grow-1"><?= htmlspecialchars(substr($product['description'], 0, 100)) ?>...</p>
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 text-primary">$<?= number_format($product['price'], 2) ?></span>
                                <small class="text-muted">Stock: <?= $product['stock'] ?></small>
                            </div>
                            <a href="/product?id=<?= $product['_id'] ?>" class="btn btn-primary w-100 mt-2">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-info text-center">
                <h4>No products available</h4>
                <p>Check back later for new products!</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<div class="row mt-5">
    <div class="col-12 text-center">
        <a href="/products" class="btn btn-outline-primary btn-lg">View All Products</a>
    </div>
</div>

<?php include 'layouts/footer.php'; ?>