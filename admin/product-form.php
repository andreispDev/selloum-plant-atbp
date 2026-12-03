<?php
/*
 * admin/product-form.php - Add a new product, or edit one
 *   Add:  product-form.php
 *   Edit: product-form.php?id=5
 *
 * This page uses a normal form post (no AJAX) because it uploads a photo.
 */

require_once 'includes/auth-check.php';

$productId = (int) ($_GET['id'] ?? 0);
$isEditing = $productId > 0;
$errors    = [];

// Default (empty) values for a new product
$product = [
    'name'         => '',
    'category'     => '',
    'price'        => '',
    'stock'        => '',
    'size_options' => '',
    'description'  => '',
    'image'        => '',
    'is_featured'  => 0,
];

// Editing: load the product from the database
if ($isEditing) {
    $product = get_product_by_id($conn, $productId);
    if (!$product) {
        redirect('products.php');
    }
}

// =========================================================
//  Form was submitted
// =========================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Read the form (and keep the values so the form stays filled if there is an error)
    $product['name']         = trim($_POST['name'] ?? '');
    $product['category']     = trim($_POST['category'] ?? '');
    $product['price']        = $_POST['price'] ?? '';
    $product['stock']        = $_POST['stock'] ?? '';
    $product['size_options'] = trim($_POST['size_options'] ?? '');
    $product['description']  = trim($_POST['description'] ?? '');
    $product['is_featured']  = isset($_POST['is_featured']) ? 1 : 0;

    // ----- Check the input -----
    if (!is_valid_csrf()) {
        $errors[] = 'Your session expired. Please try again.';
    }
    if ($product['name'] === '') {
        $errors[] = 'Product name is required.';
    }
    if ($product['category'] === '') {
        $errors[] = 'Category is required.';
    }
    if (!is_numeric($product['price']) || $product['price'] < 0) {
        $errors[] = 'Price must be a number (0 or more).';
    }
    if (!ctype_digit((string) $product['stock'])) {
        $errors[] = 'Stock must be a whole number (0 or more).';
    }

    // ----- Photo upload -----
    $hasNewPhoto = isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE;

    if (!$hasNewPhoto && !$isEditing) {
        $errors[] = 'Please choose a product photo.';
    }

    if ($hasNewPhoto && empty($errors)) {
        $allowedTypes = ['jpg', 'jpeg', 'png', 'webp'];
        $extension    = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The photo could not be uploaded. Please try again.';
        } elseif (!in_array($extension, $allowedTypes, true) || !getimagesize($_FILES['image']['tmp_name'])) {
            $errors[] = 'Photo must be a JPG, PNG or WEBP image.';
        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $errors[] = 'Photo must be smaller than 5 MB.';
        } else {
            // Give the file a unique name, e.g. "product-65a1f3c2b9e4d.jpg"
            $newFileName = 'product-' . uniqid() . '.' . $extension;
            $newFilePath = UPLOAD_FOLDER . $newFileName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], '../' . $newFilePath)) {
                // Delete the old uploaded photo (we never delete the sample photos in assets/)
                if ($isEditing && strpos($product['image'], UPLOAD_FOLDER) === 0 && is_file('../' . $product['image'])) {
                    unlink('../' . $product['image']);
                }
                $product['image'] = $newFilePath;
            } else {
                $errors[] = 'The photo could not be saved. Check that the uploads/products folder is writable.';
            }
        }
    }

    // ----- Save to the database -----
    if (empty($errors)) {
        if ($isEditing) {
            $stmt = mysqli_prepare($conn,
                'UPDATE products SET name = ?, category = ?, price = ?, stock = ?, size_options = ?, description = ?, image = ?, is_featured = ?
                 WHERE id = ?'
            );
            mysqli_stmt_bind_param($stmt, 'ssdisssii',
                $product['name'], $product['category'], $product['price'], $product['stock'],
                $product['size_options'], $product['description'], $product['image'], $product['is_featured'],
                $productId
            );
            $_SESSION['flash_message'] = $product['name'] . ' was updated.';
        } else {
            $stmt = mysqli_prepare($conn,
                'INSERT INTO products (name, category, price, stock, size_options, description, image, is_featured)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            mysqli_stmt_bind_param($stmt, 'ssdisssi',
                $product['name'], $product['category'], $product['price'], $product['stock'],
                $product['size_options'], $product['description'], $product['image'], $product['is_featured']
            );
            $_SESSION['flash_message'] = $product['name'] . ' was added.';
        }

        mysqli_stmt_execute($stmt);
        redirect('products.php');
    }
}

// Category suggestions for the input box
$categories = get_categories($conn);

$pageTitle  = $isEditing ? 'Edit product' : 'Add product';
$activePage = 'products';
include 'includes/admin-header.php';
?>

<a href="products.php" class="back-link">&larr; Back to products</a>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <?php foreach ($errors as $error): ?>
            <div><?= e($error) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="form-layout">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

    <div class="card">
        <div class="form-group">
            <label for="name">Product name</label>
            <input type="text" id="name" name="name" value="<?= e($product['name']) ?>" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="category">Category</label>
                <input type="text" id="category" name="category" value="<?= e($product['category']) ?>" list="categoryList" required>
                <datalist id="categoryList">
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= e($category) ?>">
                    <?php endforeach; ?>
                </datalist>
            </div>
            <div class="form-group">
                <label for="price">Price (₱)</label>
                <input type="number" id="price" name="price" value="<?= e($product['price']) ?>" min="0" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="stock">Stock</label>
                <input type="number" id="stock" name="stock" value="<?= e($product['stock']) ?>" min="0" step="1" required>
            </div>
        </div>

        <div class="form-group">
            <label for="size_options">Sizes <span class="optional">(one per line, leave empty if none)</span></label>
            <textarea id="size_options" name="size_options" rows="4" placeholder="1.1 ft plant, 7&quot; x 6.5&quot; pot"><?= e($product['size_options']) ?></textarea>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="5"><?= e($product['description']) ?></textarea>
        </div>

        <label class="checkbox">
            <input type="checkbox" name="is_featured" value="1" <?= $product['is_featured'] ? 'checked' : '' ?>>
            Show in "Featured products" on the home page
        </label>
    </div>

    <div class="card">
        <label>Photo</label>
        <div class="image-preview">
            <img id="imagePreview" src="<?= $product['image'] !== '' ? '../' . e($product['image']) : '' ?>"
                 alt="" class="<?= $product['image'] === '' ? 'hidden' : '' ?>">
            <span id="imagePlaceholder" class="<?= $product['image'] !== '' ? 'hidden' : '' ?>">
                <i class="fa-regular fa-image"></i> No photo yet
            </span>
        </div>
        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp">
        <small class="hint">JPG, PNG or WEBP, up to 5 MB. <?= $isEditing ? 'Leave empty to keep the current photo.' : '' ?></small>

        <button type="submit" class="btn btn-primary btn-block">
            <?= $isEditing ? 'Save changes' : 'Add product' ?>
        </button>
    </div>
</form>

<?php include 'includes/admin-footer.php'; ?>
