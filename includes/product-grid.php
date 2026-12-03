<?php
/*
 * product-grid.php
 * Shows the list of products and the page numbers on the Shop page.
 * Used by products.php (first load) and ajax/get-products.php (when filtering).
 *
 * Needs: $productPage (the result of get_product_page())
 */

$products   = $productPage['products'];
$totalPages = $productPage['total_pages'];
$page       = $productPage['page'];
?>

<?php if (empty($products)): ?>
    <div class="empty-state">
        <i class="fa-solid fa-seedling"></i>
        <p>No products found in this category yet.</p>
    </div>
<?php else: ?>
    <div class="product-grid">
        <?php foreach ($products as $product): ?>
            <?php include __DIR__ . '/product-card.php'; ?>
        <?php endforeach; ?>
    </div>

    <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php for ($number = 1; $number <= $totalPages; $number++): ?>
                <a href="#" class="page-number <?= $number === $page ? 'active' : '' ?>" data-page="<?= $number ?>">
                    <?= $number ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>
