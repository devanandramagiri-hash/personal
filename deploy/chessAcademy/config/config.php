<?php
/**
 * Chess Academy – Application Configuration
 * ──────────────────────────────────────────
 * Edit the values marked  ← CHANGE THIS  before going live.
 */

// ── App ──────────────────────────────────────────────────────────────────────
define('APP_NAME',    'Chess Academy');
define('APP_VERSION', '1.0.0');

/**
 * BASE_URL – your live domain (no trailing slash)
 * Examples:
 *   Root install  : 'https://yourdomain.com'
 *   Sub-directory : 'https://yourdomain.com/chess'
 */
define('BASE_URL', 'https://yourdomain.com');          // ← CHANGE THIS

if (!defined('APP_ROOT')) define('APP_ROOT', dirname(__DIR__));

// ── File Uploads ─────────────────────────────────────────────────────────────
define('UPLOAD_PATH', APP_ROOT . '/public/uploads/payments/');
define('UPLOAD_URL',  BASE_URL . '/public/uploads/payments/');
define('MAX_UPLOAD_SIZE',    5 * 1024 * 1024);
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'pdf', 'webp']);

// ── Session ──────────────────────────────────────────────────────────────────
define('SESSION_TIMEOUT', 1800);

// ── UPI Merchant ─────────────────────────────────────────────────────────────
define('UPI_MERCHANT_ID',   'yourupi@bank');            // ← CHANGE THIS
define('UPI_MERCHANT_NAME', 'Chess Academy');

// ── Pagination ───────────────────────────────────────────────────────────────
define('RECORDS_PER_PAGE', 15);

// ── Email (leave SMTP_PASS blank to disable) ─────────────────────────────────
define('SMTP_HOST',      'smtp.gmail.com');
define('SMTP_PORT',      587);
define('SMTP_USER',      'noreply@yourdomain.com');     // ← CHANGE THIS
define('SMTP_PASS',      '');
define('SMTP_FROM_NAME', 'Chess Academy');

// ── Environment ──────────────────────────────────────────────────────────────
define('APP_ENV', 'production');

if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// ── Timezone ─────────────────────────────────────────────────────────────────
date_default_timezone_set('Asia/Kolkata');
