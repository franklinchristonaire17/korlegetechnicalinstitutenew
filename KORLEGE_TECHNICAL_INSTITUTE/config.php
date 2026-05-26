<?php
/**
 * Configuration File
 * Update these settings for your environment
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'korlege_institute');
define('DB_USER', 'root');
define('DB_PASS', '');

// Email Configuration
define('ADMIN_EMAIL', 'admin@korlege.edu');
define('FROM_EMAIL', 'noreply@korlege.edu');
define('FROM_NAME', 'Korlege Technical Institute');

// Institute Information
define('INSTITUTE_NAME', 'Korlege Technical Institute');
define('INSTITUTE_PHONE', '+1 (555) 123-4567');
define('INSTITUTE_EMAIL', 'info@korlege.edu');
define('INSTITUTE_ADDRESS', 'Tech Park, Innovation District');

// Website Settings
define('SITE_URL', 'http://localhost/korlege');
define('SITE_TIMEZONE', 'UTC');

// Debug Mode (set to false in production)
define('DEBUG_MODE', false);

// Error Reporting
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 0);
}

// Set timezone
date_default_timezone_set(SITE_TIMEZONE);

// Log errors
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error.log');

// Custom error handler
function customErrorHandler($errno, $errstr, $errfile, $errline) {
    $error_message = date('Y-m-d H:i:s') . " - Error [$errno]: $errstr in $errfile on line $errline\n";
    error_log($error_message);
    
    if (DEBUG_MODE) {
        echo "<pre>$error_message</pre>";
    }
}

set_error_handler("customErrorHandler");

// Custom exception handler
function customExceptionHandler($exception) {
    $error_message = date('Y-m-d H:i:s') . " - Exception: " . $exception->getMessage() . " in " . $exception->getFile() . " on line " . $exception->getLine() . "\n";
    error_log($error_message);
    
    if (DEBUG_MODE) {
        echo "<pre>$error_message</pre>";
    }
}

set_exception_handler("customExceptionHandler");
?>
