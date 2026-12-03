<?php
/*
 * product-card.php
 * Shows ONE product box. Include it inside a loop where $product is set.
 */
?>
<article class="product-card">
    <a href="product.php?id=<?= (int) $product['id'] ?>" class="product-image">
        <img src="<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>" loading="lazy">
        <?php if ((int) $product['stock'] === 0): ?>
            <span class="badge badge-muted">Sold out</span>
        <?php endif; ?>
    </a>
    <div class="product-info">
        <span class="product-category"><?= e($product['category']) ?></span>
        <h3 class="product-name">
            <a href="product.php?id=<?= (int) $product['id'] ?>"><?= e($product['name']) ?></a>
        </h3>
        <p class="product-price"><?= format_price($product['price']) ?></p>
    </div>
</article>
