<?php
/*
 * ajax/register.php
 * Creates a new customer account and logs them in.
 */

require_once '../includes/functions.php';
require_post_with_csrf();

$fullName = trim($_POST['full_name'] ?? '');
$username = trim($_POST['username'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// ----- Check the input -----
if ($fullName === '' || $username === '' || $email === '' || $password === '') {
    json_response(false, 'Please fill in all fields.');
}
if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)) {
    json_response(false, 'Username must be 3-30 letters, numbers or underscores.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(false, 'Please enter a valid email address.');
}
if (strlen($password) < 6) {
    json_response(false, 'Password must be at least 6 characters.');
}

// ----- Make sure the username and email are not taken -----
$stmt = mysqli_prepare($conn, 'SELECT id FROM users WHERE username = ? OR email = ?');
mysqli_stmt_bind_param($stmt, 'ss', $username, $email);
mysqli_stmt_execute($stmt);
if (mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
    json_response(false, 'That username or email is already registered.');
}

// ----- Save the new user (never save the plain password!) -----
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$stmt = mysqli_prepare($conn, 'INSERT INTO users (full_name, username, email, password) VALUES (?, ?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'ssss', $fullName, $username, $email, $passwordHash);
mysqli_stmt_execute($stmt);

log_user_in([
    'id'        => mysqli_insert_id($conn),
    'full_name' => $fullName,
    'role'      => 'customer',
]);

json_response(true, 'Your account was created!', [
    'redirect' => 'account.php',
]);
