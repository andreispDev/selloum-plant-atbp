<?php
/*
 * account.php - Log in / Register, or "My account" when already logged in
 * Login and register forms are sent with AJAX (see assets/js/account.js).
 */

require_once 'includes/functions.php';

$orders = [];
if (is_logged_in()) {
    $stmt = mysqli_prepare($conn, 'SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
    mysqli_stmt_bind_param($stmt, 'i', $_SESSION['user_id']);
    mysqli_stmt_execute($stmt);
    $orders = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

$pageTitle   = is_logged_in() ? 'My account' : 'Log in';
$activePage  = 'account';
$pageScripts = ['assets/js/account.js'];
include 'includes/header.php';
?>

<?php if (is_logged_in()): ?>

    <!-- ===== Logged in: show order history ===== -->
    <section class="page-header">
        <div class="container header-with-action">
            <div>
                <h1>Hi, <?= e($_SESSION['user_name']) ?></h1>
                <p>Here are your orders.</p>
            </div>
            <a href="logout.php" class="btn btn-ghost">Log out</a>
        </div>
    </section>

    <section class="section section-tight">
        <div class="container">
            <?php if (empty($orders)): ?>
                <div class="empty-state">
                    <i class="fa-solid fa-receipt"></i>
                    <p>You have no orders yet.</p>
                    <a href="products.php" class="btn btn-primary">Start shopping</a>
                </div>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Order</th>
                                <th>Date</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th class="text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td>#<?= (int) $order['id'] ?></td>
                                    <td><?= format_date($order['created_at']) ?></td>
                                    <td><?= e($order['payment_method']) ?></td>
                                    <td><span class="status status-<?= strtolower(e($order['status'])) ?>"><?= e($order['status']) ?></span></td>
                                    <td class="text-right"><?= format_price($order['total']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </section>

<?php else: ?>

    <!-- ===== Not logged in: show login / register forms ===== -->
    <section class="section auth-section">
        <div class="container">
            <div class="auth-card">
                <div class="auth-tabs">
                    <button class="auth-tab active" data-target="#loginForm">Log in</button>
                    <button class="auth-tab" data-target="#registerForm">Create account</button>
                </div>

                <form id="loginForm" class="auth-form" novalidate>
                    <div class="form-group">
                        <label for="login_username">Username or email</label>
                        <input type="text" id="login_username" name="username" autocomplete="username" required>
                    </div>
                    <div class="form-group">
                        <label for="login_password">Password</label>
                        <input type="password" id="login_password" name="password" autocomplete="current-password" required>
                    </div>
                    <div class="form-message"></div>
                    <button type="submit" class="btn btn-primary btn-block">Log in</button>
                </form>

                <form id="registerForm" class="auth-form hidden" novalidate>
                    <div class="form-group">
                        <label for="reg_full_name">Full name</label>
                        <input type="text" id="reg_full_name" name="full_name" required>
                    </div>
                    <div class="form-group">
                        <label for="reg_username">Username</label>
                        <input type="text" id="reg_username" name="username" autocomplete="username" required>
                    </div>
                    <div class="form-group">
                        <label for="reg_email">Email</label>
                        <input type="email" id="reg_email" name="email" autocomplete="email" required>
                    </div>
                    <div class="form-group">
                        <label for="reg_password">Password</label>
                        <input type="password" id="reg_password" name="password" autocomplete="new-password" minlength="6" required>
                        <small class="hint">At least 6 characters.</small>
                    </div>
                    <div class="form-message"></div>
                    <button type="submit" class="btn btn-primary btn-block">Create account</button>
                </form>
            </div>
        </div>
    </section>

<?php endif; ?>

<?php include 'includes/footer.php'; ?>
