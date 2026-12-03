<?php
/*
 * functions.php
 * Small helper functions used across the whole website.
 * Every page includes this file first.
 */

require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


/* =========================================================
   General helpers
   ========================================================= */

// Escape text before printing it in HTML (prevents XSS attacks)
function e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// Show a price like "₱1,250.00"
function format_price($amount)
{
    return '₱' . number_format((float) $amount, 2);
}

// Show a date like "Dec 3, 2026"
function format_date($date)
{
    return date('M j, Y', strtotime($date));
}

// Send the browser to another page and stop the script
function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

// Send a JSON answer back to an AJAX request and stop the script
function json_response($success, $message, $extraData = [])
{
    header('Content-Type: application/json');
    echo json_encode(array_merge([
        'success' => $success,
        'message' => $message,
    ], $extraData));
    exit;
}

// Turn the "size_options" text (one size per line) into an array
function get_size_list($sizeText)
{
    $sizes = preg_split('/\r\n|\n/', (string) $sizeText);
    $sizes = array_map('trim', $sizes);
    return array_values(array_filter($sizes));
}


/* =========================================================
   Security: CSRF token
   A secret code stored in the session. Forms and AJAX calls
   send it back so we know the request came from our site.
   ========================================================= */

function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function is_valid_csrf()
{
    $sentToken = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    return hash_equals(csrf_token(), $sentToken);
}

// Use at the top of every AJAX file that changes data
function require_post_with_csrf()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        json_response(false, 'Invalid request.');
    }
    if (!is_valid_csrf()) {
        json_response(false, 'Your session expired. Please refresh the page and try again.');
    }
}


/* =========================================================
   Logged in user
   ========================================================= */

function is_logged_in()
{
    return isset($_SESSION['user_id']);
}

function is_admin()
{
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function log_user_in($user)
{
    session_regenerate_id(true);
    $_SESSION['user_id']   = $user['id'];
    $_SESSION['user_name'] = $user['full_name'];
    $_SESSION['user_role'] = $user['role'];
}


/* =========================================================
   Products
   ========================================================= */

function get_product_by_id($conn, $productId)
{
    $stmt = mysqli_prepare($conn, 'SELECT * FROM products WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $productId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

function get_categories($conn)
{
    $result = mysqli_query($conn, 'SELECT DISTINCT category FROM products ORDER BY category');
    $categories = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $categories[] = $row['category'];
    }
    return $categories;
}

/*
 * Get one page of products for the shop page.
 * Returns: ['products' => [...], 'total_pages' => 3]
 */
function get_product_page($conn, $category, $sort, $page)
{
    // Only allow known sort options (never put user text straight into SQL)
    $sortOptions = [
        'newest'     => 'created_at DESC, id DESC',
        'price_low'  => 'price ASC',
        'price_high' => 'price DESC',
        'name'       => 'name ASC',
    ];
    $orderBy = $sortOptions[$sort] ?? $sortOptions['newest'];

    $perPage = PRODUCTS_PER_PAGE;
    $page    = max(1, (int) $page);
    $offset  = ($page - 1) * $perPage;

    if ($category !== '') {
        // Count products in this category
        $stmt = mysqli_prepare($conn, 'SELECT COUNT(*) AS total FROM products WHERE category = ?');
        mysqli_stmt_bind_param($stmt, 's', $category);
        mysqli_stmt_execute($stmt);
        $total = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];

        // Get products in this category
        $stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE category = ? ORDER BY $orderBy LIMIT ? OFFSET ?");
        mysqli_stmt_bind_param($stmt, 'sii', $category, $perPage, $offset);
    } else {
        $total = mysqli_fetch_assoc(mysqli_query($conn, 'SELECT COUNT(*) AS total FROM products'))['total'];

        $stmt = mysqli_prepare($conn, "SELECT * FROM products ORDER BY $orderBy LIMIT ? OFFSET ?");
        mysqli_stmt_bind_param($stmt, 'ii', $perPage, $offset);
    }

    mysqli_stmt_execute($stmt);
    $products = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

    return [
        'products'    => $products,
        'total_pages' => max(1, (int) ceil($total / $perPage)),
        'page'        => $page,
    ];
}


/* =========================================================
   Shopping cart (saved in the session)
   Each cart line looks like:
   $_SESSION['cart']['5|1.1 ft plant'] = ['product_id' => 5, 'size' => '1.1 ft plant', 'quantity' => 2]
   ========================================================= */

function get_cart()
{
    return $_SESSION['cart'] ?? [];
}

function get_cart_count()
{
    $count = 0;
    foreach (get_cart() as $line) {
        $count += $line['quantity'];
    }
    return $count;
}

/*
 * Get the cart with full product details and totals.
 * Products that were deleted by the admin are removed from the cart.
 */
function get_cart_details($conn)
{
    $items    = [];
    $subtotal = 0;

    foreach (get_cart() as $key => $line) {
        $product = get_product_by_id($conn, $line['product_id']);

        if (!$product) {
            unset($_SESSION['cart'][$key]);
            continue;
        }

        $lineTotal = $product['price'] * $line['quantity'];
        $subtotal += $lineTotal;

        $items[] = [
            'key'        => $key,
            'product'    => $product,
            'size'       => $line['size'],
            'quantity'   => $line['quantity'],
            'line_total' => $lineTotal,
        ];
    }

    $shipping = 0;
    if ($subtotal > 0 && $subtotal < FREE_SHIPPING_MIN) {
        $shipping = SHIPPING_FEE;
    }

    return [
        'items'    => $items,
        'subtotal' => $subtotal,
        'shipping' => $shipping,
        'total'    => $subtotal + $shipping,
    ];
}
