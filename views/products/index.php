<?php $title = 'Shop All Products - NutriLife'; ?>
<?php include '../views/layouts/header.php'; ?>

<div class="row mb-5 align-items-center">
    <div class="col-md-6">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="/" class="text-decoration-none text-success">Home</a></li>
                <li class="breadcrumb-item active">Shop All</li>
            </ol>
        </nav>
        <h1 class="fw-bold">Shop All Products</h1>
        <p class="text-muted">Premium supplements scientifically formulated for your daily health and peak performance.</p>
    </div>
    <div class="col-md-6 text-md-end">
        <div class="d-inline-block text-start">
            <label class="small text-muted mb-1">Sort by:</label>
            <select class="form-select border-0 bg-light rounded-pill px-4">
                <option>Most Popular</option>
                <option>Price: Low to High</option>
                <option>Price: High to Low</option>
                <option>Newest Arrivals</option>
            </select>
        </div>
    </div>
</div>

<div class="row">
    <!-- Sidebar Filters -->
    <div class="col-md-3 d-none d-md-block">
        <div class="card border-0 shadow-sm p-4 mb-4">
            <h6 class="fw-bold mb-3"><i class="fas fa-th-large me-2 text-success"></i> Categories</h6>
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" checked id="cat1">
                <label class="form-check-label small" for="cat1">All Products <span class="text-muted float-end">42</span></label>
            </div>
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" id="cat2">
                <label class="form-check-label small" for="cat2">Vitamins & Minerals <span class="text-muted float-end">18</span></label>
            </div>
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" id="cat3">
                <label class="form-check-label small" for="cat3">Protein Powders <span class="text-muted float-end">12</span></label>
            </div>
        </div>
        
        <div class="card border-0 shadow-sm p-4">
            <h6 class="fw-bold mb-3"><i class="fas fa-dollar-sign me-2 text-success"></i> Price Range</h6>
            <input type="range" class="form-range" min="0" max="150" step="10">
            <div class="d-flex justify-content-between mt-2 small text-muted">
                <span>$0</span>
                <span>$75</span>
                <span>$150+</span>
            </div>
        </div>
    </div>

    <!-- Product Grid -->
    <div class="col-md-9">
        <div class="row g-4">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <img src="<?= htmlspecialchars($product['image_url'] ?? '/assets/7_1772446785846.png') ?>" 
                                 class="card-img-top" 
                                 alt="<?= htmlspecialchars($product['name']) ?>"
                                 style="height: 200px; object-fit: cover;">
                            <div class="card-body p-4">
                                <h5 class="card-title fw-bold mb-2"><?= htmlspecialchars($product['name']) ?></h5>
                                <p class="text-muted small mb-3"><?= htmlspecialchars(substr($product['description'], 0, 60)) ?>...</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="h5 fw-bold text-success mb-0">$<?= number_format($product['price'], 2) ?></span>
                                    <button class="btn btn-success btn-sm px-3 rounded-pill">Add</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Static fallback items if no DB results -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <img src="/assets/7_1772446785846.png" class="card-img-top" style="height: 200px; object-fit: cover;">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold mb-2">Organic Supergreens</h5>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 fw-bold text-success mb-0">$34.00</span>
                                <button class="btn btn-success btn-sm px-3 rounded-pill">Add</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <img src="/assets/6_1772446785841.png" class="card-img-top" style="height: 200px; object-fit: cover;">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold mb-2">Omega-3 Fish Oil</h5>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 fw-bold text-success mb-0">$28.50</span>
                                <button class="btn btn-success btn-sm px-3 rounded-pill">Add</button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../views/layouts/footer.php'; ?>