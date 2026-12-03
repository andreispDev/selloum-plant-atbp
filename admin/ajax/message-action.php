<?php
/*
 * admin/ajax/message-action.php
 * Marks a contact message as read, or deletes it.
 *   action = "read" or "delete"
 */

require_once '../includes/auth-check.php';
require_post_with_csrf();

$messageId = (int) ($_POST['id'] ?? 0);
$action    = $_POST['action'] ?? '';

if ($action === 'read') {
    $stmt = mysqli_prepare($conn, 'UPDATE messages SET is_read = 1 WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $messageId);
    mysqli_stmt_execute($stmt);
    json_response(true, 'Marked as read.');
}

if ($action === 'delete') {
    $stmt = mysqli_prepare($conn, 'DELETE FROM messages WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $messageId);
    mysqli_stmt_execute($stmt);
    json_response(true, 'Message deleted.');
}

json_response(false, 'Unknown action.');
