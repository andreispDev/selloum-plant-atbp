<?php
/*
 * ajax/remove-from-cart.php
 * Removes one line from the cart and sends back the new totals.
 */

require_once '../includes/functions.php';
require_post_with_csrf();

$cartKey = $_POST['key'] ?? '';

unset($_SESSION['cart'][$cartKey]);

$cart = get_cart_details($conn);

json_response(true, 'Item removed.', [
    'subtotal'   => format_price($cart['subtotal']),
    'shipping'   => $cart['shipping'] > 0 ? format_price($cart['shipping']) : 'Free',
    'total'      => format_price($cart['total']),
    'cart_count' => get_cart_count(),
    'is_empty'   => empty($cart['items']),
]);
