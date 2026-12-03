<?php
/*
 * db.php
 * Opens one connection to the MySQL database.
 * Every page that needs the database includes this file and uses $conn.
 */

require_once __DIR__ . '/config.php';

// Make mysqli throw errors so problems are easy to spot while developing
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    mysqli_set_charset($conn, 'utf8mb4');
} catch (mysqli_sql_exception $error) {
    http_response_code(500);
    die('Could not connect to the database. Please check includes/config.php and make sure you imported database/selloum_db.sql.');
}
