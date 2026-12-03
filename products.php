<?php
/*
 * products.php - Shop page (all products)
 * The category filter, sorting and page numbers reload the list
 * with AJAX (see assets/js/products.js and ajax/get-products.php).
 */

require_once 'includes/functions.php';

$category = $_GET['category'] ?? '';
$sort     = $_GET['sort'] ?? 'newest';
$page     = $_GET['page'] ?? 1;

$categories  = get_categories($conn);
$productPage = get_product_page($conn, $category, $sort, $page);

$pageTitle   = 'Shop';
$activePage  = 'shop';
$pageScripts = ['assets/js/products.js'];
include 'includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Shop</h1>
        <p>From sunlight-loving to shade-loving plants, sets and pots.</p>
    </div>
</section>

<section class="section section-tight">
    <div class="container">
        <div class="shop-toolbar">
            <div class="filter-pills" id="categoryFilter">
                <button class="pill <?= $category === '' ? 'active' : '' ?>" data-category="">All</button>
                <?php foreach ($categories as $categoryName): ?>
                    <button class="pill <?= $category === $categoryName ? 'active' : '' ?>" data-category="<?= e($categoryName) ?>">
                        <?= e($categoryName) ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <label class="sort-select">
                <span>Sort by</span>
                <select id="sortSelect">
                    <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest</option>
                    <option value="price_low" <?= $sort === 'price_low' ? 'selected' : '' ?>>Price: low to high</option>
                    <option value="price_high" <?= $sort === 'price_high' ? 'selected' : '' ?>>Price: high to low</option>
                    <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Name: A to Z</option>
                </select>
            </label>
        </div>

        <div id="productList">
            <?php include 'includes/product-grid.php'; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
