<?php
/*
 * ajax/send-message.php
 * Saves a message from the Contact page. The admin reads it in Admin > Messages.
 */

require_once '../includes/functions.php';
require_post_with_csrf();

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $subject === '' || $message === '') {
    json_response(false, 'Please fill in all fields.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(false, 'Please enter a valid email address.');
}

$stmt = mysqli_prepare($conn, 'INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'ssss', $name, $email, $subject, $message);
mysqli_stmt_execute($stmt);

json_response(true, 'Thanks, ' . $name . '! We will get back to you soon.');
