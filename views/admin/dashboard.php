<?php $title = 'Admin Dashboard - PHP Store'; ?>
<?php include '../views/layouts/header.php'; ?>

<div class="row mb-4">
    <div class="col-md-8">
        <h1>Admin Dashboard</h1>
        <p class="text-muted">Welcome to the admin panel. Manage your store from here.</p>
    </div>
    <div class="col-md-4 text-end">
        <a href="/" class="btn btn-outline-secondary">
            <i class="fas fa-home"></i> Back to Store
        </a>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?= $totalOrders ?></h4>
                        <p class="mb-0">Total Orders</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-shopping-cart fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>$<?= number_format($totalRevenue, 2) ?></h4>
                        <p class="mb-0">Total Revenue</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-dollar-sign fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?= count($recentOrders) ?></h4>
                        <p class="mb-0">Recent Orders</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>Active</h4>
                        <p class="mb-0">Store Status</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-store fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="/admin/products/add" class="btn btn-outline-primary w-100 h-100 d-flex flex-column justify-content-center">
                            <i class="fas fa-plus fa-2x mb-2"></i>
                            <span>Add Product</span>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="/admin/products" class="btn btn-outline-info w-100 h-100 d-flex flex-column justify-content-center">
                            <i class="fas fa-box fa-2x mb-2"></i>
                            <span>Manage Products</span>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="/admin/orders" class="btn btn-outline-success w-100 h-100 d-flex flex-column justify-content-center">
                            <i class="fas fa-list fa-2x mb-2"></i>
                            <span>View Orders</span>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="/products" class="btn btn-outline-secondary w-100 h-100 d-flex flex-column justify-content-center">
                            <i class="fas fa-eye fa-2x mb-2"></i>
                            <span>View Store</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Recent Orders</h5>
                <a href="/admin/orders" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                <?php if (!empty($recentOrders)): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Items</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($recentOrders, 0, 5) as $order): ?>
                                    <tr>
                                        <td><code><?= substr((string)$order['_id'], -8) ?></code></td>
                                        <td><strong>$<?= number_format($order['total_amount'], 2) ?></strong></td>
                                        <td>
                                            <?php
                                            $statusClass = match($order['status']) {
                                                'paid' => 'success',
                                                'pending' => 'warning',
                                                'failed' => 'danger',
                                                default => 'secondary'
                                            };
                                            ?>
                                            <span class="badge bg-<?= $statusClass ?>"><?= ucfirst($order['status']) ?></span>
                                        </td>
                                        <td><?= $order['created_at']->toDateTime()->format('M j, Y') ?></td>
                                        <td><?= count($order['products']) ?> items</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info text-center">
                        <p class="mb-0">No orders yet. Orders will appear here once customers start purchasing.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../views/layouts/footer.php'; ?>