<?php
/*
 * ajax/add-to-cart.php
 * Adds a product to the cart (saved in the session).
 */

require_once '../includes/functions.php';
require_post_with_csrf();

$productId = (int) ($_POST['product_id'] ?? 0);
$size      = trim($_POST['size'] ?? '');
$quantity  = (int) ($_POST['quantity'] ?? 1);

$product = get_product_by_id($conn, $productId);

// ----- Check the input -----
if (!$product) {
    json_response(false, 'Product not found.');
}

$sizes = get_size_list($product['size_options']);
if (!empty($sizes) && !in_array($size, $sizes, true)) {
    json_response(false, 'Please choose a size.');
}
if (empty($sizes)) {
    $size = '';
}

if ($quantity < 1) {
    json_response(false, 'Quantity must be at least 1.');
}

// ----- Add to cart -----
$cartKey = $productId . '|' . $size;

if (isset($_SESSION['cart'][$cartKey])) {
    $newQuantity = $_SESSION['cart'][$cartKey]['quantity'] + $quantity;
} else {
    $newQuantity = $quantity;
}

if ($newQuantity > $product['stock']) {
    json_response(false, 'Sorry, only ' . $product['stock'] . ' left in stock.');
}

$_SESSION['cart'][$cartKey] = [
    'product_id' => $productId,
    'size'       => $size,
    'quantity'   => $newQuantity,
];

json_response(true, $product['name'] . ' was added to your cart.', [
    'cart_count' => get_cart_count(),
]);
