<?php
/*
 * admin/ajax/update-order-status.php
 * Changes the status of an order.
 * When an order is cancelled, its items go back into stock.
 * When a cancelled order is re-opened, the items are taken out of stock again.
 */

require_once '../includes/auth-check.php';
require_post_with_csrf();

$orderId   = (int) ($_POST['id'] ?? 0);
$newStatus = $_POST['status'] ?? '';

$statusList = ['Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled'];
if (!in_array($newStatus, $statusList, true)) {
    json_response(false, 'Invalid status.');
}

// Get the current status
$stmt = mysqli_prepare($conn, 'SELECT status FROM orders WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $orderId);
mysqli_stmt_execute($stmt);
$order = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$order) {
    json_response(false, 'Order not found.');
}

$oldStatus = $order['status'];

// Work out whether stock needs to go up or down
$stockChange = '';
if ($newStatus === 'Cancelled' && $oldStatus !== 'Cancelled') {
    $stockChange = '+';   // put items back
} elseif ($oldStatus === 'Cancelled' && $newStatus !== 'Cancelled') {
    $stockChange = '-';   // take items out again
}

mysqli_begin_transaction($conn);

$stmt = mysqli_prepare($conn, 'UPDATE orders SET status = ? WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'si', $newStatus, $orderId);
mysqli_stmt_execute($stmt);

if ($stockChange !== '') {
    $stmt = mysqli_prepare($conn,
        "UPDATE products
         JOIN order_items ON order_items.product_id = products.id
         SET products.stock = GREATEST(0, products.stock $stockChange order_items.quantity)
         WHERE order_items.order_id = ?"
    );
    mysqli_stmt_bind_param($stmt, 'i', $orderId);
    mysqli_stmt_execute($stmt);
}

mysqli_commit($conn);

json_response(true, 'Order #' . $orderId . ' is now ' . $newStatus . '.', [
    'status' => $newStatus,
]);
