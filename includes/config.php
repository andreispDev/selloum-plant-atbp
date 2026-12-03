<?php
/*
 * config.php
 * All the settings of the website are kept in one place.
 * Change the database details below to match your computer / hosting.
 */

// Database settings (XAMPP defaults)
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'selloum_db');

// Store settings
define('SITE_NAME', 'Selloum Atbp.');
define('SHIPPING_FEE', 80);          // flat shipping fee in pesos
define('FREE_SHIPPING_MIN', 1500);   // orders this amount or more ship for free
define('PRODUCTS_PER_PAGE', 8);

// Store contact details (shown on the Contact page and footer)
define('STORE_PHONE', '0916 651 0386');
define('STORE_LOCATION', 'Los Baños, Laguna');
define('STORE_FACEBOOK', 'https://www.facebook.com/SelloumAtbp');

// Where uploaded product photos are saved (relative to the project root)
define('UPLOAD_FOLDER', 'uploads/products/');
