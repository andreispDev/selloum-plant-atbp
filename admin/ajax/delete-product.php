<?php
/*
 * admin/ajax/delete-product.php
 * Deletes a product (and its uploaded photo).
 * Old orders keep the product name, so order history is not lost.
 */

require_once '../includes/auth-check.php';
require_post_with_csrf();

$productId = (int) ($_POST['id'] ?? 0);
$product   = get_product_by_id($conn, $productId);

if (!$product) {
    json_response(false, 'Product not found.');
}

$stmt = mysqli_prepare($conn, 'DELETE FROM products WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $productId);
mysqli_stmt_execute($stmt);

// Only delete photos that were uploaded through the admin (not the sample photos)
$photoPath = '../../' . $product['image'];
if (strpos($product['image'], UPLOAD_FOLDER) === 0 && is_file($photoPath)) {
    unlink($photoPath);
}

json_response(true, $product['name'] . ' was deleted.');
