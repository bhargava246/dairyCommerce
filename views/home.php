<?php $title = 'NutriLife - Health & Wellness'; ?>
<?php include 'layouts/header.php'; ?>

<div class="hero-section text-white py-5 mb-5 rounded position-relative overflow-hidden" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); min-height: 400px;">
    <div class="container h-100 d-flex align-items-center">
        <div class="row w-100">
            <div class="col-md-6 text-start py-5">
                <span class="badge bg-light text-success mb-3 px-3 py-2 rounded-pill fw-bold">NEW ARRIVAL</span>
                <h1 class="display-3 fw-bold mb-4">Pure A2 Milk Delivered to Your Doorstep</h1>
                <p class="lead mb-5 opacity-90">Fresh, Natural, Farm-to-Home. Experience the taste of purity with our traditional farming methods.</p>
                <div class="d-flex gap-3">
                    <a href="/products" class="btn btn-light btn-lg rounded-pill px-5 fw-bold text-success">Shop Now</a>
                    <a href="#" class="btn btn-outline-light btn-lg rounded-pill px-5 fw-bold">Learn More</a>
                </div>
            </div>
            <div class="col-md-6 d-none d-md-block">
                <!-- Hero Image could go here -->
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-5 text-center">
    <div class="col-md-4">
        <div class="p-4 bg-white rounded-3 shadow-sm h-100">
            <div class="fs-1 text-success mb-3"><i class="fas fa-leaf"></i></div>
            <h5>100% Natural</h5>
            <p class="text-muted small">No preservatives, no additives, just pure milk from healthy cows.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-4 bg-white rounded-3 shadow-sm h-100">
            <div class="fs-1 text-success mb-3"><i class="fas fa-tractor"></i></div>
            <h5>Farm Fresh</h5>
            <p class="text-muted small">Sourced directly from our ethical farms within 12 hours of milking.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-4 bg-white rounded-3 shadow-sm h-100">
            <div class="fs-1 text-success mb-3"><i class="fas fa-shipping-fast"></i></div>
            <h5>Same Day Delivery</h5>
            <p class="text-muted small">Prompt early morning delivery to ensure your breakfast is fresh.</p>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-end mb-4">
    <div>
        <h2 class="fw-bold mb-1">Featured Products</h2>
        <p class="text-muted mb-0">Our most popular dairy essentials, freshly packed for you.</p>
    </div>
    <a href="/products" class="text-success fw-bold text-decoration-none">View All Products <i class="fas fa-arrow-right ms-1"></i></a>
</div>

<div class="row g-4">
    <?php if (!empty($products)): ?>
        <?php foreach (array_slice($products, 0, 4) as $index => $product): ?>
            <div class="col-md-3">
                <div class="card h-100 border-0 shadow-sm position-relative">
                    <?php if($index === 0): ?>
                        <span class="badge badge-best-seller rounded-pill px-3 py-2">Best Seller</span>
                    <?php endif; ?>
                    <img src="<?= htmlspecialchars($product['image_url'] ?? '/assets/5_1772446785847.png') ?>" 
                         class="card-img-top" 
                         alt="<?= htmlspecialchars($product['name']) ?>"
                         style="height: 250px; object-fit: cover;">
                    <div class="card-body p-4">
                        <h6 class="text-muted small mb-1">NutriLife</h6>
                        <h5 class="card-title fw-bold mb-2"><?= htmlspecialchars($product['name']) ?></h5>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="h5 fw-bold text-success mb-0">$<?= number_format($product['price'], 2) ?></span>
                            <a href="/product?id=<?= $product['_id'] ?>" class="btn btn-success btn-sm rounded-circle shadow-sm">
                                <i class="fas fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <!-- Sample Static Products if Database is Empty -->
        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <span class="badge badge-best-seller rounded-pill px-3 py-2">Best Seller</span>
                <img src="/assets/5_1772446785847.png" class="card-img-top" style="height: 250px; object-fit: cover;">
                <div class="card-body p-4">
                    <h6 class="text-muted small mb-1">NutriLife</h6>
                    <h5 class="card-title fw-bold mb-2">Fresh A2 Cow Milk</h5>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="h5 fw-bold text-success mb-0">$2.50</span>
                        <button class="btn btn-success btn-sm rounded-circle shadow-sm"><i class="fas fa-plus"></i></button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <img src="/assets/6_1772446785841.png" class="card-img-top" style="height: 250px; object-fit: cover;">
                <div class="card-body p-4">
                    <h6 class="text-muted small mb-1">NutriLife</h6>
                    <h5 class="card-title fw-bold mb-2">Omega-3 Fish Oil</h5>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="h5 fw-bold text-success mb-0">$24.50</span>
                        <button class="btn btn-success btn-sm rounded-circle shadow-sm"><i class="fas fa-plus"></i></button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <img src="/assets/7_1772446785846.png" class="card-img-top" style="height: 250px; object-fit: cover;">
                <div class="card-body p-4">
                    <h6 class="text-muted small mb-1">NutriLife</h6>
                    <h5 class="card-title fw-bold mb-2">Organic Supergreens</h5>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="h5 fw-bold text-success mb-0">$34.00</span>
                        <button class="btn btn-success btn-sm rounded-circle shadow-sm"><i class="fas fa-plus"></i></button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <img src="/assets/4_1772446785846.png" class="card-img-top" style="height: 250px; object-fit: cover;">
                <div class="card-body p-4">
                    <h6 class="text-muted small mb-1">NutriLife</h6>
                    <h5 class="card-title fw-bold mb-2">Vitality Organic Green Blend</h5>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="h5 fw-bold text-success mb-0">$45.00</span>
                        <button class="btn btn-success btn-sm rounded-circle shadow-sm"><i class="fas fa-plus"></i></button>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<div class="bg-light p-5 rounded-4 mt-5 text-center">
    <h2 class="fw-bold mb-4">What Our Customers Say</h2>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="p-4 bg-white rounded-3 shadow-sm">
                <div class="text-warning mb-2"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <p class="fst-italic small">"The best A2 milk I've ever had. It reminds me of the milk we used to get directly from farms in my childhood. Truly fresh!"</p>
                <div class="fw-bold small">- Sarah Jenkins</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 bg-white rounded-3 shadow-sm">
                <div class="text-warning mb-2"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <p class="fst-italic small">"Their ghee is pure magic. The aroma is so authentic. Delivery is always on time, right at 6 AM. Excellent service!"</p>
                <div class="fw-bold small">- Michael Chen</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 bg-white rounded-3 shadow-sm">
                <div class="text-warning mb-2"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <p class="fst-italic small">"My kids love the buffalo milk. It's rich, creamy, and I feel good knowing there are no nasty chemicals inside."</p>
                <div class="fw-bold small">- Emily Rodriguez</div>
            </div>
        </div>
    </div>
</div>

<?php include 'layouts/footer.php'; ?>