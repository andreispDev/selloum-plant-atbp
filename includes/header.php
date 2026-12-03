<?php
/*
 * header.php
 * The top part of every page: <head>, logo and navigation menu.
 *
 * Before including this file, a page can set:
 *   $pageTitle  - text shown in the browser tab
 *   $activePage - which menu link to highlight ('home', 'shop', 'about', 'contact', 'account', 'cart')
 */

$pageTitle  = $pageTitle ?? 'Home';
$activePage = $activePage ?? '';

// Small helper so the menu code below stays short
function nav_class($page, $activePage)
{
    return $page === $activePage ? 'nav-link active' : 'nav-link';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($pageTitle) ?> | <?= e(SITE_NAME) ?></title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Our styles -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <a href="index.php" class="logo">
            <img src="assets/images/brand/logo.png" alt="<?= e(SITE_NAME) ?>">
        </a>

        <button class="menu-toggle" id="menuToggle" aria-label="Open menu">
            <i class="fa-solid fa-bars"></i>
        </button>

        <nav class="main-nav" id="mainNav">
            <a href="index.php" class="<?= nav_class('home', $activePage) ?>">Home</a>
            <a href="products.php" class="<?= nav_class('shop', $activePage) ?>">Shop</a>
            <a href="about.php" class="<?= nav_class('about', $activePage) ?>">About</a>
            <a href="contact.php" class="<?= nav_class('contact', $activePage) ?>">Contact</a>

            <?php if (is_logged_in()): ?>
                <a href="account.php" class="<?= nav_class('account', $activePage) ?>">
                    <i class="fa-regular fa-user"></i> My Account
                </a>
                <?php if (is_admin()): ?>
                    <a href="admin/index.php" class="nav-link">Admin</a>
                <?php endif; ?>
            <?php else: ?>
                <a href="account.php" class="<?= nav_class('account', $activePage) ?>">Log In</a>
            <?php endif; ?>

            <a href="cart.php" class="<?= nav_class('cart', $activePage) ?> cart-link">
                <i class="fa-solid fa-bag-shopping"></i>
                Cart
                <span class="cart-count" id="cartCount"><?= get_cart_count() ?></span>
            </a>
        </nav>
    </div>
</header>

<main>
