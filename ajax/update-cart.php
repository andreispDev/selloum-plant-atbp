<?php
/*
 * ajax/update-cart.php
 * Changes the quantity of one cart line and sends back the new totals.
 */

require_once '../includes/functions.php';
require_post_with_csrf();

$cartKey  = $_POST['key'] ?? '';
$quantity = (int) ($_POST['quantity'] ?? 1);

if (!isset($_SESSION['cart'][$cartKey])) {
    json_response(false, 'This item is no longer in your cart.');
}

$product = get_product_by_id($conn, $_SESSION['cart'][$cartKey]['product_id']);

if ($quantity < 1) {
    $quantity = 1;
}
if ($product && $quantity > $product['stock']) {
    $quantity = (int) $product['stock'];
}

$_SESSION['cart'][$cartKey]['quantity'] = $quantity;

$cart = get_cart_details($conn);

json_response(true, 'Cart updated.', [
    'quantity'   => $quantity,
    'line_total' => format_price($product['price'] * $quantity),
    'subtotal'   => format_price($cart['subtotal']),
    'shipping'   => $cart['shipping'] > 0 ? format_price($cart['shipping']) : 'Free',
    'total'      => format_price($cart['total']),
    'cart_count' => get_cart_count(),
]);
