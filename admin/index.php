<?php
/*
 * admin/index.php - Dashboard with store numbers and the latest orders
 */

require_once 'includes/auth-check.php';

// Small helper: run a "SELECT ... AS total" query and return the number
function get_total($conn, $sql)
{
    $row = mysqli_fetch_assoc(mysqli_query($conn, $sql));
    return $row['total'] ?? 0;
}

$totalSales     = get_total($conn, "SELECT SUM(total) AS total FROM orders WHERE status != 'Cancelled'");
$totalOrders    = get_total($conn, 'SELECT COUNT(*) AS total FROM orders');
$totalProducts  = get_total($conn, 'SELECT COUNT(*) AS total FROM products');
$totalCustomers = get_total($conn, "SELECT COUNT(*) AS total FROM users WHERE role = 'customer'");

$recentOrders = mysqli_fetch_all(
    mysqli_query($conn, 'SELECT * FROM orders ORDER BY created_at DESC LIMIT 6'),
    MYSQLI_ASSOC
);

$lowStockProducts = mysqli_fetch_all(
    mysqli_query($conn, 'SELECT * FROM products WHERE stock <= 5 ORDER BY stock ASC LIMIT 6'),
    MYSQLI_ASSOC
);

$pageTitle  = 'Dashboard';
$activePage = 'dashboard';
include 'includes/admin-header.php';
?>

<div class="stat-grid">
    <div class="stat-card">
        <span class="stat-label">Total sales</span>
        <strong class="stat-value"><?= format_price($totalSales) ?></strong>
        <span class="stat-note">Not counting cancelled orders</span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Orders</span>
        <strong class="stat-value"><?= (int) $totalOrders ?></strong>
        <span class="stat-note"><?= (int) $pendingOrders ?> waiting for you</span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Products</span>
        <strong class="stat-value"><?= (int) $totalProducts ?></strong>
        <span class="stat-note"><?= count($lowStockProducts) ?> low on stock</span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Customers</span>
        <strong class="stat-value"><?= (int) $totalCustomers ?></strong>
        <span class="stat-note"><?= (int) $unreadMessages ?> unread messages</span>
    </div>
</div>

<div class="dashboard-grid">
    <section class="card">
        <div class="card-header">
            <h2>Latest orders</h2>
            <a href="orders.php">View all</a>
        </div>

        <?php if (empty($recentOrders)): ?>
            <p class="empty-text">No orders yet.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th class="text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td><a href="order-view.php?id=<?= (int) $order['id'] ?>">#<?= (int) $order['id'] ?></a></td>
                                <td><?= e($order['full_name']) ?></td>
                                <td><?= format_date($order['created_at']) ?></td>
                                <td><span class="status status-<?= strtolower(e($order['status'])) ?>"><?= e($order['status']) ?></span></td>
                                <td class="text-right"><?= format_price($order['total']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="card">
        <div class="card-header">
            <h2>Low stock</h2>
            <a href="products.php">Manage</a>
        </div>

        <?php if (empty($lowStockProducts)): ?>
            <p class="empty-text">All products have enough stock.</p>
        <?php else: ?>
            <ul class="mini-list">
                <?php foreach ($lowStockProducts as $product): ?>
                    <li>
                        <img src="../<?= e($product['image']) ?>" alt="">
                        <a href="product-form.php?id=<?= (int) $product['id'] ?>"><?= e($product['name']) ?></a>
                        <span class="stock-pill <?= (int) $product['stock'] === 0 ? 'is-empty' : '' ?>"><?= (int) $product['stock'] ?> left</span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</div>

<?php include 'includes/admin-footer.php'; ?>
