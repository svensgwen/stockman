<?php

/**
 * ------------------------------------------------------------
 * Application Configuration
 * ------------------------------------------------------------
 * This file defines:
 * - Default developer data
 * - Base URLs and paths
 * - Database connection constants
 * ------------------------------------------------------------
 */

// ------------------------------------------------------------
// Default Developer Data
// ------------------------------------------------------------
$dev_data = [
    'id'         => '-1',
    'firstname'  => 'Developer',
    'lastname'   => '',
    'username'   => 'root',
    'password'   => '5da283a2d990e8d8512cf967df5bc0d0', // hashed password
    'last_login' => '',
    'date_updated' => '',
    'date_added'   => ''
];

// ------------------------------------------------------------
// Base URL and Application Path
// ------------------------------------------------------------
if (!defined('base_url')) {
    define('base_url', 'http://localhost/stockman/'); // Base URL of the application
}

if (!defined('base_app')) {
    define('base_app', str_replace('\\', '/', __DIR__) . '/'); // Absolute path to the app folder
}

// ------------------------------------------------------------
// Developer Data Constant
// ------------------------------------------------------------
if (!defined('dev_data')) {
    define('dev_data', $dev_data); // Developer default user info
}

// ------------------------------------------------------------
// Database Configuration
// ------------------------------------------------------------
if (!defined('DB_SERVER')) {
    define('DB_SERVER', "localhost"); // Database host
}

if (!defined('DB_USERNAME')) {
    define('DB_USERNAME', "root"); // Database username
}

if (!defined('DB_PASSWORD')) {
    define('DB_PASSWORD', "Gwen16"); // Database password
}

if (!defined('DB_NAME')) {
    define('DB_NAME', "stockman"); // Database name
}
?>