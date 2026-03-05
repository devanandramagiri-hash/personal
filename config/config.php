<?php
/**
 * Application Configuration
 */

// Application settings
define('APP_NAME', 'Chess Academy');
define('APP_VERSION', '1.0.0');
define('BASE_URL', 'http://localhost:8080');
if (!defined('APP_ROOT')) define('APP_ROOT', dirname(__DIR__));

// Upload settings
define('UPLOAD_PATH', APP_ROOT . '/public/uploads/payments/');
define('UPLOAD_URL', BASE_URL . '/public/uploads/payments/');
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'pdf', 'webp']);

// Session settings
define('SESSION_TIMEOUT', 1800); // 30 minutes in seconds

// UPI Merchant details
define('UPI_MERCHANT_ID', 'chessacademy@upi');
define('UPI_MERCHANT_NAME', 'Chess Academy');

// Pagination
define('RECORDS_PER_PAGE', 15);

// Email settings (optional - configure for email notifications)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'noreply@chessacademy.com');
define('SMTP_PASS', '');
define('SMTP_FROM_NAME', 'Chess Academy');

// Environment: 'development' | 'production'
define('APP_ENV', 'development');

// Error display
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Timezone
date_default_timezone_set('Asia/Kolkata');
