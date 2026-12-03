<?php
/*
 * admin/order-view.php - One order's details and status
 * Example link: order-view.php?id=3
 */

require_once 'includes/auth-check.php';

$orderId = (int) ($_GET['id'] ?? 0);

$stmt = mysqli_prepare($conn, 'SELECT * FROM orders WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $orderId);
mysqli_stmt_execute($stmt);
$order = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$order) {
    redirect('orders.php');
}

$stmt = mysqli_prepare($conn,
    'SELECT order_items.*, products.image
     FROM order_items
     LEFT JOIN products ON products.id = order_items.product_id
     WHERE order_items.order_id = ?'
);
mysqli_stmt_bind_param($stmt, 'i', $orderId);
mysqli_stmt_execute($stmt);
$items = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

$statusList = ['Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled'];

$pageTitle  = 'Order #' . $order['id'];
$activePage = 'orders';
include 'includes/admin-header.php';
?>

<a href="orders.php" class="back-link">&larr; Back to orders</a>

<div class="form-layout">
    <div class="card">
        <div class="card-header">
            <h2>Items</h2>
            <span class="text-muted">Placed <?= date('M j, Y g:i A', strtotime($order['created_at'])) ?></span>
        </div>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Size</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td>
                                <div class="product-cell">
                                    <?php if ($item['image']): ?>
                                        <img src="../<?= e($item['image']) ?>" alt="">
                                    <?php endif; ?>
                                    <strong><?= e($item['product_name']) ?></strong>
                                </div>
                            </td>
                            <td><?= $item['size'] !== '' ? e($item['size']) : '-' ?></td>
                            <td><?= format_price($item['price']) ?></td>
                            <td><?= (int) $item['quantity'] ?></td>
                            <td class="text-right"><?= format_price($item['price'] * $item['quantity']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="totals">
            <div><span>Subtotal</span><span><?= format_price($order['subtotal']) ?></span></div>
            <div><span>Shipping</span><span><?= format_price($order['shipping_fee']) ?></span></div>
            <div class="totals-grand"><span>Total</span><span><?= format_price($order['total']) ?></span></div>
        </div>
    </div>

    <div>
        <div class="card">
            <h2>Status</h2>
            <div class="form-group">
                <select id="orderStatus" data-order-id="<?= (int) $order['id'] ?>">
                    <?php foreach ($statusList as $statusName): ?>
                        <option value="<?= $statusName ?>" <?= $order['status'] === $statusName ? 'selected' : '' ?>><?= $statusName ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <small class="hint">Changes are saved automatically. Cancelling an order puts the items back in stock.</small>
        </div>

        <div class="card">
            <h2>Customer</h2>
            <dl class="details">
                <dt>Name</dt>     <dd><?= e($order['full_name']) ?></dd>
                <dt>Email</dt>    <dd><a href="mailto:<?= e($order['email']) ?>"><?= e($order['email']) ?></a></dd>
                <dt>Phone</dt>    <dd><?= e($order['phone']) ?></dd>
                <dt>Address</dt>  <dd><?= e($order['address']) ?>, <?= e($order['city']) ?>, <?= e($order['province']) ?> <?= e($order['zip_code']) ?></dd>
                <dt>Payment</dt>  <dd><?= e($order['payment_method']) ?></dd>
                <?php if ($order['notes'] !== ''): ?>
                    <dt>Notes</dt><dd><?= nl2br(e($order['notes'])) ?></dd>
                <?php endif; ?>
                <dt>Account</dt>  <dd><?= $order['user_id'] ? 'Registered customer' : 'Guest checkout' ?></dd>
            </dl>
        </div>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
