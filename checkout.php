<?php
/*
 * checkout.php - Checkout page
 * The form is sent with AJAX to ajax/place-order.php (see assets/js/checkout.js).
 *
 * Note: we do NOT collect credit card numbers. Storing card details
 * is unsafe and not allowed without a payment provider.
 */

require_once 'includes/functions.php';

$cart = get_cart_details($conn);

// Nothing to check out -> go back to the cart
if (empty($cart['items'])) {
    redirect('cart.php');
}

// If the customer is logged in, fill in their name and email for them
$customer = ['full_name' => '', 'email' => ''];
if (is_logged_in()) {
    $stmt = mysqli_prepare($conn, 'SELECT full_name, email FROM users WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $_SESSION['user_id']);
    mysqli_stmt_execute($stmt);
    $customer = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

$pageTitle   = 'Checkout';
$activePage  = 'cart';
$pageScripts = ['assets/js/checkout.js'];
include 'includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Checkout</h1>
    </div>
</section>

<section class="section section-tight">
    <div class="container">
        <div class="cart-layout">

            <form id="checkoutForm" class="form-card" novalidate>
                <h3>Contact details</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label for="full_name">Full name</label>
                        <input type="text" id="full_name" name="full_name" value="<?= e($customer['full_name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Mobile number</label>
                        <input type="tel" id="phone" name="phone" placeholder="09XX XXX XXXX" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= e($customer['email']) ?>" required>
                </div>

                <h3>Delivery address</h3>
                <div class="form-group">
                    <label for="address">Street address</label>
                    <input type="text" id="address" name="address" placeholder="House no., street, barangay" required>
                </div>
                <div class="form-row form-row-3">
                    <div class="form-group">
                        <label for="city">City / Town</label>
                        <input type="text" id="city" name="city" required>
                    </div>
                    <div class="form-group">
                        <label for="province">Province</label>
                        <input type="text" id="province" name="province" required>
                    </div>
                    <div class="form-group">
                        <label for="zip_code">ZIP code</label>
                        <input type="text" id="zip_code" name="zip_code" maxlength="4" required>
                    </div>
                </div>

                <h3>Payment</h3>
                <div class="radio-list">
                    <label class="radio-card">
                        <input type="radio" name="payment_method" value="Cash on Delivery" checked>
                        <span><strong>Cash on delivery</strong><small>Pay when your plants arrive.</small></span>
                    </label>
                    <label class="radio-card">
                        <input type="radio" name="payment_method" value="GCash">
                        <span><strong>GCash</strong><small>We will text you our GCash details after you order.</small></span>
                    </label>
                </div>

                <div class="form-group">
                    <label for="notes">Order notes <span class="optional">(optional)</span></label>
                    <textarea id="notes" name="notes" rows="3" placeholder="Landmarks, delivery time, etc."></textarea>
                </div>

                <div class="form-message" id="checkoutMessage"></div>

                <button type="submit" class="btn btn-primary btn-block">
                    Place order &middot; <?= format_price($cart['total']) ?>
                </button>
            </form>

            <aside class="summary-card">
                <h3>Your order</h3>
                <?php foreach ($cart['items'] as $item): ?>
                    <div class="summary-item">
                        <img src="<?= e($item['product']['image']) ?>" alt="">
                        <div>
                            <strong><?= e($item['product']['name']) ?></strong>
                            <small><?= e($item['size']) ?> &times; <?= (int) $item['quantity'] ?></small>
                        </div>
                        <span><?= format_price($item['line_total']) ?></span>
                    </div>
                <?php endforeach; ?>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <span><?= format_price($cart['subtotal']) ?></span>
                </div>
                <div class="summary-row">
                    <span>Shipping</span>
                    <span><?= $cart['shipping'] > 0 ? format_price($cart['shipping']) : 'Free' ?></span>
                </div>
                <div class="summary-row summary-total">
                    <span>Total</span>
                    <span><?= format_price($cart['total']) ?></span>
                </div>
            </aside>

        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
