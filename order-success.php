<?php
/*
 * order-success.php - "Thank you" page shown after placing an order
 */

require_once 'includes/functions.php';

$orderId = (int) ($_GET['id'] ?? 0);

// Only show the order that was just placed in this browser session
if ($orderId === 0 || ($_SESSION['last_order_id'] ?? 0) !== $orderId) {
    redirect('index.php');
}

$stmt = mysqli_prepare($conn, 'SELECT * FROM orders WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $orderId);
mysqli_stmt_execute($stmt);
$order = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$pageTitle = 'Thank you';
include 'includes/header.php';
?>

<section class="section">
    <div class="container narrow text-center">
        <div class="success-icon"><i class="fa-solid fa-circle-check"></i></div>
        <h1>Thank you for your order!</h1>
        <p class="lead">
            Your order number is <strong>#<?= (int) $order['id'] ?></strong>.
            We will contact you at <strong><?= e($order['phone']) ?></strong> to confirm delivery.
        </p>

        <div class="summary-card text-left">
            <div class="summary-row"><span>Payment</span><span><?= e($order['payment_method']) ?></span></div>
            <div class="summary-row"><span>Deliver to</span><span><?= e($order['city']) ?>, <?= e($order['province']) ?></span></div>
            <div class="summary-row summary-total"><span>Total</span><span><?= format_price($order['total']) ?></span></div>
        </div>

        <div class="button-row">
            <a href="products.php" class="btn btn-primary">Continue shopping</a>
            <?php if (is_logged_in()): ?>
                <a href="account.php" class="btn btn-ghost">View my orders</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
