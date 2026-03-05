<?php
/**
 * PHP Built-in Server Router
 * Simulates .htaccess URL rewriting for development.
 * Usage: php -S localhost:8080 server.php
 */

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Serve static files from public/ directly
if (str_starts_with($uri, '/public/')) {
    $file = __DIR__ . $uri;
    if (is_file($file)) {
        return false; // Let PHP serve it
    }
}

// Route everything else through index.php
$_SERVER['SCRIPT_NAME'] = '/index.php';
require_once __DIR__ . '/index.php';
