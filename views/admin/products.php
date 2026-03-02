<?php $title = 'Admin - Products - PHP Store'; ?>
<?php include '../views/layouts/header.php'; ?>

<div class="row mb-4">
    <div class="col-md-8">
        <h1>Products Management</h1>
    </div>
    <div class="col-md-4 text-end">
        <a href="/admin/products/add" class="btn btn-success me-2">
            <i class="fas fa-plus"></i> Add Product
        </a>
        <a href="/admin" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5>All Products</h5>
    </div>
    <div class="card-body">
        <?php if (!empty($products)): ?>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td>
                                    <img src="<?= htmlspecialchars($product['image_url']) ?>" 
                                         alt="<?= htmlspecialchars($product['name']) ?>"
                                         style="width: 50px; height: 50px; object-fit: cover;"
                                         class="rounded">
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($product['name']) ?></strong>
                                    <br>
                                    <small class="text-muted"><?= htmlspecialchars(substr($product['description'], 0, 50)) ?>...</small>
                                </td>
                                <td><strong>$<?= number_format($product['price'], 2) ?></strong></td>
                                <td>
                                    <?php if ($product['stock'] > 0): ?>
                                        <span class="badge bg-success"><?= $product['stock'] ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Out of Stock</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $product['created_at']->toDateTime()->format('Y-m-d') ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="/product?id=<?= $product['_id'] ?>" 
                                           class="btn btn-outline-primary" 
                                           target="_blank">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button class="btn btn-outline-warning" 
                                                onclick="editProduct('<?= $product['_id'] ?>')">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-outline-danger" 
                                                onclick="deleteProduct('<?= $product['_id'] ?>', '<?= htmlspecialchars($product['name']) ?>')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info text-center">
                <h5>No products found</h5>
                <p>Start by adding your first product!</p>
                <a href="/admin/products/add" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add First Product
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function editProduct(productId) {
    alert('Edit product functionality would be implemented here for product: ' + productId);
    // In a real application, this would navigate to an edit form
}

function deleteProduct(productId, productName) {
    if (confirm('Are you sure you want to delete "' + productName + '"? This action cannot be undone.')) {
        alert('Delete functionality would be implemented here for product: ' + productId);
        // In a real application, this would make an AJAX call to delete the product
    }
}
</script>

<?php include '../views/layouts/footer.php'; ?>