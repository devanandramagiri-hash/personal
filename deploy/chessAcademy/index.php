<?php
/**
 * Chess Academy – Front Controller
 * All requests are routed through this file via .htaccess
 */

// ──────────────────────────────────────────────────────────
// Bootstrap
// ──────────────────────────────────────────────────────────
define('APP_ROOT', __DIR__);

require_once APP_ROOT . '/config/config.php';
require_once APP_ROOT . '/config/database.php';
require_once APP_ROOT . '/app/helpers/functions.php';
require_once APP_ROOT . '/app/core/Router.php';
require_once APP_ROOT . '/app/core/Controller.php';
require_once APP_ROOT . '/app/core/Model.php';

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => SESSION_TIMEOUT,
        'path'     => '/',
        'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// ──────────────────────────────────────────────────────────
// Parse URL
// ──────────────────────────────────────────────────────────
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$basePath   = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));

// Remove base path from URI
if ($basePath !== '/' && str_starts_with($requestUri, $basePath)) {
    $requestUri = substr($requestUri, strlen($basePath));
}

// Strip query string
$url = trim(strtok($requestUri, '?'), '/');

// ──────────────────────────────────────────────────────────
// Dispatch
// ──────────────────────────────────────────────────────────
$router = new Router();
$router->dispatch($url);
