<?php
/*
 * admin/includes/auth-check.php
 * Include this at the top of every admin page.
 * It sends visitors who are not admins to the admin login page.
 */

require_once __DIR__ . '/../../includes/functions.php';

if (!is_admin()) {
    // AJAX requests get a JSON answer instead of a redirect
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
        json_response(false, 'Please log in again.');
    }
    redirect('login.php');
}
