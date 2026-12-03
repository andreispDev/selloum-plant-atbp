<?php
/*
 * logout.php - Logs the customer out and goes back to the home page
 */

require_once 'includes/functions.php';

// Keep the cart, forget who is logged in
unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_role']);
session_regenerate_id(true);

redirect('index.php');
