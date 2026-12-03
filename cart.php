<?php
/*
 * cart.php - Shopping cart page
 * Changing a quantity or removing an item is done with AJAX
 * (see assets/js/cart.js, ajax/update-cart.php and ajax/remove-from-cart.php).
 */

require_once 'includes/functions.php';

$cart = get_cart_details($conn);

$pageTitle   = 'Your cart';
$activePage  = 'cart';
$pageScripts = ['assets/js/cart.js'];
include 'includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Your cart</h1>
    </div>
</section>

<section class="section section-tight">
    <div class="container">

        <?php if (empty($cart['items'])): ?>
            <div class="empty-state">
                <i class="fa-solid fa-bag-shopping"></i>
                <p>Your cart is empty.</p>
                <a href="products.php" class="btn btn-primary">Start shopping</a>
            </div>
        <?php else: ?>
            <div class="cart-layout">
                <div class="cart-items">
                    <?php foreach ($cart['items'] as $item): ?>
                        <div class="cart-item" data-key="<?= e($item['key']) ?>">
                            <img src="<?= e($item['product']['image']) ?>" alt="<?= e($item['product']['name']) ?>">

                            <div class="cart-item-info">
                                <a href="product.php?id=<?= (int) $item['product']['id'] ?>" class="cart-item-name">
                                    <?= e($item['product']['name']) ?>
                                </a>
                                <?php if ($item['size'] !== ''): ?>
                                    <span class="cart-item-size"><?= e($item['size']) ?></span>
                                <?php endif; ?>
                                <span class="cart-item-price"><?= format_price($item['product']['price']) ?> each</span>
                            </div>

                            <input type="number" class="cart-quantity" value="<?= (int) $item['quantity'] ?>" min="1"
                                   max="<?= (int) $item['product']['stock'] ?>" aria-label="Quantity">

                            <strong class="cart-line-total"><?= format_price($item['line_total']) ?></strong>

                            <button class="icon-button remove-item" aria-label="Remove item">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>

                <aside class="summary-card">
                    <h3>Order summary</h3>
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span id="cartSubtotal"><?= format_price($cart['subtotal']) ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span id="cartShipping"><?= $cart['shipping'] > 0 ? format_price($cart['shipping']) : 'Free' ?></span>
                    </div>
                    <div class="summary-row summary-total">
                        <span>Total</span>
                        <span id="cartTotal"><?= format_price($cart['total']) ?></span>
                    </div>
                    <p class="summary-note">Free shipping on orders of <?= format_price(FREE_SHIPPING_MIN) ?> or more.</p>
                    <a href="checkout.php" class="btn btn-primary btn-block">Proceed to checkout</a>
                    <a href="products.php" class="btn btn-ghost btn-block">Continue shopping</a>
                </aside>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php include 'includes/footer.php'; ?>
