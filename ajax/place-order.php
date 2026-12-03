<?php
/*
 * ajax/place-order.php
 * Saves the order and its items, lowers the stock, then empties the cart.
 */

require_once '../includes/functions.php';
require_post_with_csrf();

$cart = get_cart_details($conn);

if (empty($cart['items'])) {
    json_response(false, 'Your cart is empty.');
}

// ----- Read the form -----
$fullName      = trim($_POST['full_name'] ?? '');
$email         = trim($_POST['email'] ?? '');
$phone         = trim($_POST['phone'] ?? '');
$address       = trim($_POST['address'] ?? '');
$city          = trim($_POST['city'] ?? '');
$province      = trim($_POST['province'] ?? '');
$zipCode       = trim($_POST['zip_code'] ?? '');
$paymentMethod = $_POST['payment_method'] ?? '';
$notes         = trim($_POST['notes'] ?? '');

// ----- Check the input -----
if ($fullName === '' || $email === '' || $phone === '' || $address === '' || $city === '' || $province === '' || $zipCode === '') {
    json_response(false, 'Please fill in all required fields.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(false, 'Please enter a valid email address.');
}
if (!preg_match('/^[0-9+\s-]{7,20}$/', $phone)) {
    json_response(false, 'Please enter a valid mobile number.');
}
if (!preg_match('/^[0-9]{4}$/', $zipCode)) {
    json_response(false, 'ZIP code must be 4 digits.');
}
if (!in_array($paymentMethod, ['Cash on Delivery', 'GCash'], true)) {
    json_response(false, 'Please choose a payment method.');
}

// Make sure there is still enough stock for every item
foreach ($cart['items'] as $item) {
    if ($item['quantity'] > $item['product']['stock']) {
        json_response(false, 'Sorry, only ' . $item['product']['stock'] . ' of ' . $item['product']['name'] . ' left in stock. Please update your cart.');
    }
}

$userId = is_logged_in() ? $_SESSION['user_id'] : null;

// ----- Save everything in one transaction -----
// (if anything fails, nothing is saved)
mysqli_begin_transaction($conn);

try {
    // 1. The order
    $stmt = mysqli_prepare($conn,
        'INSERT INTO orders (user_id, full_name, email, phone, address, city, province, zip_code, payment_method, notes, subtotal, shipping_fee, total)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    mysqli_stmt_bind_param($stmt, 'isssssssssddd',
        $userId, $fullName, $email, $phone, $address, $city, $province, $zipCode,
        $paymentMethod, $notes, $cart['subtotal'], $cart['shipping'], $cart['total']
    );
    mysqli_stmt_execute($stmt);
    $orderId = mysqli_insert_id($conn);

    // 2. The items, and lower the stock of each product
    $itemStmt  = mysqli_prepare($conn,
        'INSERT INTO order_items (order_id, product_id, product_name, size, price, quantity) VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stockStmt = mysqli_prepare($conn, 'UPDATE products SET stock = stock - ? WHERE id = ?');

    foreach ($cart['items'] as $item) {
        $product = $item['product'];

        mysqli_stmt_bind_param($itemStmt, 'iissdi',
            $orderId, $product['id'], $product['name'], $item['size'], $product['price'], $item['quantity']
        );
        mysqli_stmt_execute($itemStmt);

        mysqli_stmt_bind_param($stockStmt, 'ii', $item['quantity'], $product['id']);
        mysqli_stmt_execute($stockStmt);
    }

    mysqli_commit($conn);
} catch (mysqli_sql_exception $error) {
    mysqli_rollback($conn);
    json_response(false, 'Something went wrong while saving your order. Please try again.');
}

// ----- Done: empty the cart -----
$_SESSION['cart'] = [];
$_SESSION['last_order_id'] = $orderId;

json_response(true, 'Order placed!', [
    'redirect' => 'order-success.php?id=' . $orderId,
]);
