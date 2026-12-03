<?php
/*
 * admin/orders.php - List of all orders, filtered by status
 */

require_once 'includes/auth-check.php';

$statusList = ['Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled'];
$status     = $_GET['status'] ?? '';

if (in_array($status, $statusList, true)) {
    $stmt = mysqli_prepare($conn, 'SELECT * FROM orders WHERE status = ? ORDER BY created_at DESC');
    mysqli_stmt_bind_param($stmt, 's', $status);
    mysqli_stmt_execute($stmt);
    $orders = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
} else {
    $status = '';
    $orders = mysqli_fetch_all(mysqli_query($conn, 'SELECT * FROM orders ORDER BY created_at DESC'), MYSQLI_ASSOC);
}

$pageTitle  = 'Orders';
$activePage = 'orders';
include 'includes/admin-header.php';
?>

<div class="tabs">
    <a href="orders.php" class="tab <?= $status === '' ? 'active' : '' ?>">All</a>
    <?php foreach ($statusList as $statusName): ?>
        <a href="orders.php?status=<?= $statusName ?>" class="tab <?= $status === $statusName ? 'active' : '' ?>"><?= $statusName ?></a>
    <?php endforeach; ?>
</div>

<div class="card">
    <?php if (empty($orders)): ?>
        <p class="empty-text">No orders here yet.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Date</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr class="clickable-row" data-href="order-view.php?id=<?= (int) $order['id'] ?>">
                            <td><a href="order-view.php?id=<?= (int) $order['id'] ?>">#<?= (int) $order['id'] ?></a></td>
                            <td><?= e($order['full_name']) ?></td>
                            <td><?= e($order['phone']) ?></td>
                            <td><?= format_date($order['created_at']) ?></td>
                            <td><?= e($order['payment_method']) ?></td>
                            <td><span class="status status-<?= strtolower(e($order['status'])) ?>"><?= e($order['status']) ?></span></td>
                            <td class="text-right"><?= format_price($order['total']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/admin-footer.php'; ?>
