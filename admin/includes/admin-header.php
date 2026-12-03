<?php
/*
 * admin/includes/admin-header.php
 * Top part of every admin page: <head> and the side menu.
 *
 * Set these before including:
 *   $pageTitle  - page name
 *   $activePage - 'dashboard', 'products', 'orders', 'customers' or 'messages'
 */

$pageTitle  = $pageTitle ?? 'Dashboard';
$activePage = $activePage ?? '';

// Numbers shown next to the menu links
$pendingOrders  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders WHERE status = 'Pending'"))['total'];
$unreadMessages = mysqli_fetch_assoc(mysqli_query($conn, 'SELECT COUNT(*) AS total FROM messages WHERE is_read = 0'))['total'];

$menuItems = [
    'dashboard' => ['label' => 'Dashboard', 'icon' => 'fa-chart-simple',    'link' => 'index.php',     'count' => 0],
    'products'  => ['label' => 'Products',  'icon' => 'fa-seedling',        'link' => 'products.php',  'count' => 0],
    'orders'    => ['label' => 'Orders',    'icon' => 'fa-receipt',         'link' => 'orders.php',    'count' => $pendingOrders],
    'customers' => ['label' => 'Customers', 'icon' => 'fa-user-group',      'link' => 'customers.php', 'count' => 0],
    'messages'  => ['label' => 'Messages',  'icon' => 'fa-envelope',        'link' => 'messages.php',  'count' => $unreadMessages],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($pageTitle) ?> | Admin | <?= e(SITE_NAME) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="admin-layout">

    <aside class="sidebar" id="sidebar">
        <a href="index.php" class="sidebar-logo">
            <img src="../assets/images/brand/logo.png" alt="<?= e(SITE_NAME) ?>">
            <span>Admin</span>
        </a>

        <nav class="sidebar-nav">
            <?php foreach ($menuItems as $key => $item): ?>
                <a href="<?= $item['link'] ?>" class="sidebar-link <?= $key === $activePage ? 'active' : '' ?>">
                    <i class="fa-solid <?= $item['icon'] ?>"></i>
                    <span><?= $item['label'] ?></span>
                    <?php if ($item['count'] > 0): ?>
                        <span class="sidebar-count"><?= (int) $item['count'] ?></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="sidebar-bottom">
            <a href="../index.php" class="sidebar-link" target="_blank">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> <span>View store</span>
            </a>
            <a href="logout.php" class="sidebar-link">
                <i class="fa-solid fa-right-from-bracket"></i> <span>Log out</span>
            </a>
        </div>
    </aside>

    <div class="admin-main">
        <header class="topbar">
            <button class="menu-button" id="sidebarToggle" aria-label="Open menu">
                <i class="fa-solid fa-bars"></i>
            </button>
            <h1><?= e($pageTitle) ?></h1>
            <span class="topbar-user">
                <i class="fa-regular fa-circle-user"></i> <?= e($_SESSION['user_name']) ?>
            </span>
        </header>

        <div class="admin-content">
