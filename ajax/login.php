<?php
/*
 * ajax/login.php
 * Checks the username/email and password, then logs the customer in.
 */

require_once '../includes/functions.php';
require_post_with_csrf();

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    json_response(false, 'Please enter your username and password.');
}

// Customers can log in with their username OR their email
$stmt = mysqli_prepare($conn, 'SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 'ss', $username, $username);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// password_verify() compares the typed password with the saved hash
if (!$user || !password_verify($password, $user['password'])) {
    json_response(false, 'Wrong username or password.');
}

log_user_in($user);

json_response(true, 'Welcome back, ' . $user['full_name'] . '!', [
    'redirect' => 'account.php',
]);
