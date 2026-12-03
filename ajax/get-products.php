<?php
/*
 * ajax/get-products.php
 * Returns the product list HTML for the Shop page.
 * Called by assets/js/products.js when the filter, sort or page changes.
 */

require_once '../includes/functions.php';

$category = $_GET['category'] ?? '';
$sort     = $_GET['sort'] ?? 'newest';
$page     = $_GET['page'] ?? 1;

$productPage = get_product_page($conn, $category, $sort, $page);

include '../includes/product-grid.php';
