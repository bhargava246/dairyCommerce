<?php $title = 'Admin - Orders - PHP Store'; ?>
<?php include '../views/layouts/header.php'; ?>

<div class="row mb-4">
    <div class="col-md-8">
        <h1>Orders Management</h1>
    </div>
    <div class="col-md-4 text-end">
        <a href="/admin" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5>Recent Orders</h5>
    </div>
    <div class="card-body">
        <?php if (!empty($orders)): ?>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>User ID</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                            <th>Transaction ID</th>
                            <th>Date</th>
                            <th>Products</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><code><?= substr((string)$order['_id'], -8) ?></code></td>
                                <td><code><?= substr($order['user_id'], -8) ?></code></td>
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
                                <td>
                                    <?= isset($order['transaction_id']) ? htmlspecialchars($order['transaction_id']) : '-' ?>
                                </td>
                                <td><?= $order['created_at']->toDateTime()->format('Y-m-d H:i') ?></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-info" 
                                            onclick="showOrderDetails('<?= $order['_id'] ?>')">
                                        View (<?= count($order['products']) ?> items)
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info text-center">
                <h5>No orders found</h5>
                <p>Orders will appear here once customers start placing them.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function showOrderDetails(orderId) {
    alert('Order details functionality would be implemented here for order: ' + orderId);
    // In a real application, this would open a modal or navigate to a detailed view
}
</script>

<?php include '../views/layouts/footer.php'; ?>