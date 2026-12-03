<?php
/*
 * admin/logout.php - Logs the admin out
 */

require_once '../includes/functions.php';

unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_role']);
session_regenerate_id(true);

redirect('login.php');
