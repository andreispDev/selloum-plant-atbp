<?php
/*
 * product.php - One product's details page
 * Example link: product.php?id=3
 */

require_once 'includes/functions.php';

$productId = (int) ($_GET['id'] ?? 0);
$product   = get_product_by_id($conn, $productId);

// Product not found -> show a friendly message
if (!$product) {
    http_response_code(404);
    $pageTitle = 'Product not found';
    include 'includes/header.php';
    echo '<section class="section"><div class="container empty-state">';
    echo '<i class="fa-solid fa-seedling"></i><p>Sorry, we could not find that product.</p>';
    echo '<a href="products.php" class="btn btn-primary">Back to shop</a>';
    echo '</div></section>';
    include 'includes/footer.php';
    exit;
}

$sizes = get_size_list($product['size_options']);

// Related products: same category, not this product
$stmt = mysqli_prepare($conn, 'SELECT * FROM products WHERE category = ? AND id != ? ORDER BY RAND() LIMIT 4');
mysqli_stmt_bind_param($stmt, 'si', $product['category'], $product['id']);
mysqli_stmt_execute($stmt);
$relatedProducts = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

$pageTitle   = $product['name'];
$activePage  = 'shop';
$pageScripts = ['assets/js/product.js'];
include 'includes/header.php';
?>

<section class="section">
    <div class="container">
        <nav class="breadcrumb">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="products.php?category=<?= urlencode($product['category']) ?>"><?= e($product['category']) ?></a>
            <span>/</span>
            <span><?= e($product['name']) ?></span>
        </nav>

        <div class="product-detail">
            <div class="product-detail-image">
                <img src="<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>">
            </div>

            <div class="product-detail-info">
                <span class="product-category"><?= e($product['category']) ?></span>
                <h1><?= e($product['name']) ?></h1>
                <p class="product-detail-price"><?= format_price($product['price']) ?></p>

                <form id="addToCartForm" class="add-to-cart-form">
                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">

                    <?php if (!empty($sizes)): ?>
                        <div class="form-group">
                            <label for="size">Size</label>
                            <select name="size" id="size" required>
                                <option value="">Choose a size</option>
                                <?php foreach ($sizes as $size): ?>
                                    <option value="<?= e($size) ?>"><?= e($size) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="quantity">Quantity</label>
                        <div class="quantity-row">
                            <input type="number" name="quantity" id="quantity" value="1" min="1" max="<?= (int) $product['stock'] ?>">
                            <span class="stock-note">
                                <?= (int) $product['stock'] > 0 ? (int) $product['stock'] . ' in stock' : 'Out of stock' ?>
                            </span>
                        </div>
                    </div>

                    <?php if ((int) $product['stock'] > 0): ?>
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fa-solid fa-bag-shopping"></i> Add to cart
                        </button>
                    <?php else: ?>
                        <button type="button" class="btn btn-block" disabled>Sold out</button>
                    <?php endif; ?>
                </form>

                <div class="product-description">
                    <h3>Product details</h3>
                    <p><?= nl2br(e($product['description'])) ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($relatedProducts)): ?>
<section class="section">
    <div class="container">
        <div class="section-heading">
            <h2>You may also like</h2>
            <a href="products.php" class="link-arrow">View more <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="product-grid">
            <?php foreach ($relatedProducts as $product): ?>
                <?php include 'includes/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
