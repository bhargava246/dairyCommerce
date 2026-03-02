<?php $title = 'Products - PHP Store'; ?>
<?php include '../views/layouts/header.php'; ?>

<div class="row mb-4">
    <div class="col-md-8">
        <h1>Products</h1>
    </div>
    <div class="col-md-4">
        <form method="GET" action="/products">
            <div class="input-group">
                <input type="text" 
                       class="form-control" 
                       name="search" 
                       placeholder="Search products..." 
                       value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                <button class="btn btn-outline-primary" type="submit">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<?php if (isset($_GET['search']) && !empty($_GET['search'])): ?>
    <div class="alert alert-info">
        Showing results for: <strong><?= htmlspecialchars($_GET['search']) ?></strong>
        <a href="/products" class="btn btn-sm btn-outline-primary ms-2">Clear Search</a>
    </div>
<?php endif; ?>

<div class="row">
    <?php if (!empty($products)): ?>
        <?php foreach ($products as $product): ?>
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="card h-100">
                    <img src="<?= htmlspecialchars($product['image_url']) ?>" 
                         class="card-img-top" 
                         alt="<?= htmlspecialchars($product['name']) ?>"
                         style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                        <p class="card-text flex-grow-1"><?= htmlspecialchars(substr($product['description'], 0, 100)) ?>...</p>
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="h5 text-primary">$<?= number_format($product['price'], 2) ?></span>
                                <small class="text-muted">Stock: <?= $product['stock'] ?></small>
                            </div>
                            <a href="/product?id=<?= $product['_id'] ?>" class="btn btn-primary w-100">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-info text-center">
                <h4>No products found</h4>
                <?php if (isset($_GET['search'])): ?>
                    <p>Try adjusting your search terms or <a href="/products">browse all products</a>.</p>
                <?php else: ?>
                    <p>Check back later for new products!</p>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include '../views/layouts/footer.php'; ?>