<?php
// ─────────────────────────────────────────
//  Application Configuration Constants
// ─────────────────────────────────────────

define('APP_NAME',    'DriveEasy Car Rental');
define('APP_VERSION', '1.0.0');

// Base URL — automatically configures based on web server
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
if (php_sapi_name() === 'cli-server') {
    define('BASE_URL', $protocol . '://' . $host);
} else {
    define('BASE_URL', $protocol . '://' . $host . '/car_rental');
}

// Database credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'car_rental');
define('DB_USER', 'root');
define('DB_PASS', '');         // default XAMPP password is empty
define('DB_CHARSET', 'utf8mb4');

// Session name (security: avoid default PHPSESSID)
define('SESSION_NAME', 'cr_sess');

// Password minimum length
define('MIN_PASS_LEN', 8);
