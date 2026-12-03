<?php
/*
 * admin/products.php - List of all products with search, edit and delete
 */

require_once 'includes/auth-check.php';

$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $searchText = '%' . $search . '%';
    $stmt = mysqli_prepare($conn, 'SELECT * FROM products WHERE name LIKE ? OR category LIKE ? ORDER BY created_at DESC, id DESC');
    mysqli_stmt_bind_param($stmt, 'ss', $searchText, $searchText);
    mysqli_stmt_execute($stmt);
    $products = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
} else {
    $products = mysqli_fetch_all(
        mysqli_query($conn, 'SELECT * FROM products ORDER BY created_at DESC, id DESC'),
        MYSQLI_ASSOC
    );
}

// Message after saving a product (set in product-form.php)
$flashMessage = $_SESSION['flash_message'] ?? '';
unset($_SESSION['flash_message']);

$pageTitle  = 'Products';
$activePage = 'products';
include 'includes/admin-header.php';
?>

<?php if ($flashMessage !== ''): ?>
    <div class="alert alert-success"><?= e($flashMessage) ?></div>
<?php endif; ?>

<div class="toolbar">
    <form method="GET" class="search-form">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" name="search" value="<?= e($search) ?>" placeholder="Search products...">
    </form>
    <a href="product-form.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add product</a>
</div>

<div class="card">
    <?php if (empty($products)): ?>
        <p class="empty-text">No products found.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Featured</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr id="product-<?= (int) $product['id'] ?>">
                            <td>
                                <div class="product-cell">
                                    <img src="../<?= e($product['image']) ?>" alt="">
                                    <strong><?= e($product['name']) ?></strong>
                                </div>
                            </td>
                            <td><?= e($product['category']) ?></td>
                            <td><?= format_price($product['price']) ?></td>
                            <td>
                                <span class="stock-pill <?= (int) $product['stock'] === 0 ? 'is-empty' : ((int) $product['stock'] <= 5 ? 'is-low' : '') ?>">
                                    <?= (int) $product['stock'] ?>
                                </span>
                            </td>
                            <td><?= $product['is_featured'] ? '<i class="fa-solid fa-star text-amber"></i>' : '<span class="text-muted">-</span>' ?></td>
                            <td class="text-right">
                                <div class="action-buttons">
                                    <a href="product-form.php?id=<?= (int) $product['id'] ?>" class="btn btn-small">Edit</a>
                                    <button class="btn btn-small btn-danger delete-product"
                                            data-id="<?= (int) $product['id'] ?>"
                                            data-name="<?= e($product['name']) ?>">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/admin-footer.php'; ?>
