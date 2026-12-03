<?php
/*
 * admin/login.php - Admin log in page
 * This page uses a normal form post (no AJAX) to keep it simple.
 */

require_once '../includes/functions.php';

// Already logged in as admin -> go to the dashboard
if (is_admin()) {
    redirect('index.php');
}

$errorMessage = '';
$username     = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!is_valid_csrf()) {
        $errorMessage = 'Your session expired. Please try again.';
    } else {
        $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE (username = ? OR email = ?) AND role = 'admin' LIMIT 1");
        mysqli_stmt_bind_param($stmt, 'ss', $username, $username);
        mysqli_stmt_execute($stmt);
        $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($user && password_verify($password, $user['password'])) {
            log_user_in($user);
            redirect('index.php');
        }

        $errorMessage = 'Wrong username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin log in | <?= e(SITE_NAME) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="login-page">

    <form method="POST" class="login-card">
        <img src="../assets/images/brand/logo.png" alt="<?= e(SITE_NAME) ?>" class="login-logo">
        <h1>Admin log in</h1>

        <?php if ($errorMessage !== ''): ?>
            <div class="alert alert-error"><?= e($errorMessage) ?></div>
        <?php endif; ?>

        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

        <div class="form-group">
            <label for="username">Username or email</label>
            <input type="text" id="username" name="username" value="<?= e($username) ?>" required autofocus>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Log in</button>
        <a href="../index.php" class="back-link">&larr; Back to store</a>
    </form>

</body>
</html>
