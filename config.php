<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

/**
 * ------------------------------------------------------------
 * Application Bootstrap File
 * ------------------------------------------------------------
 * - Starts output buffering and session
 * - Sets application timezone
 * - Loads core configuration and database classes
 * - Defines helper utility functions
 * ------------------------------------------------------------
 */

ob_start(); // Start output buffering

// ------------------------------------------------------------
// Timezone Configuration
// ------------------------------------------------------------
ini_set('date.timezone', 'Asia/Kolkata');
date_default_timezone_set('Asia/Kolkata');

// ------------------------------------------------------------
// Session Initialization
// ------------------------------------------------------------
session_start();

// ------------------------------------------------------------
// Core Includes
// ------------------------------------------------------------
require_once('initialize.php');
require_once('classes/DBConnection.php');
require_once('classes/SystemSettings.php');

// ------------------------------------------------------------
// Database Connection
// ------------------------------------------------------------
$db   = new DBConnection();
$conn = $db->conn;

/**
 * ------------------------------------------------------------
 * Redirect Helper
 * ------------------------------------------------------------
 * Redirects to a given URL using JavaScript
 *
 * @param string $url Relative URL
 */
function redirect(string $url = ''): void
{
    if (!empty($url)) {
        echo '<script>location.href="' . base_url . $url . '"</script>';
        exit;
    }
}

/**
 * ------------------------------------------------------------
 * Image Validator
 * ------------------------------------------------------------
 * Checks if an image exists on the server.
 * Returns the image URL if found, otherwise a fallback image.
 *
 * @param string|null $file Image path
 * @return string Image URL
 */
function validate_image(?string $file): string
{
    // Default fallback image
    $fallback = base_url . 'dist/img/no-image-available.png';

    if (empty($file)) {
        return $fallback;
    }

    // Separate query parameters if any
    $ex    = explode('?', $file);
    $path  = $ex[0];
    $param = isset($ex[1]) ? '?' . $ex[1] : '';

    // Check if file exists in application directory
    if (is_file(base_app . $path)) {
        return base_url . $path . $param;
    }

    return $fallback;
}

/**
 * ------------------------------------------------------------
 * Mobile Device Detection
 * ------------------------------------------------------------
 * Detects if the current request is coming from a mobile device
 *
 * @return bool
 */
function isMobileDevice(): bool
{
    if (!isset($_SERVER['HTTP_USER_AGENT'])) {
        return false;
    }

    $mobileAgents = [
        '/iphone/i',
        '/ipod/i',
        '/ipad/i',
        '/android/i',
        '/blackberry/i',
        '/webos/i'
    ];

    foreach ($mobileAgents as $agent) {
        if (preg_match($agent, $_SERVER['HTTP_USER_AGENT'])) {
            return true;
        }
    }

    return false;
}

// ------------------------------------------------------------
// Flush Output Buffer
// ------------------------------------------------------------
ob_end_flush();
