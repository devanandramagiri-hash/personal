<?php
/**
 * Global Helper Functions
 */

function base_url(string $path = ''): string
{
    $base = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';
    return $path === '' ? $base : $base . '/' . ltrim($path, '/');
}

function asset_url(string $path): string
{
    return base_url('public/assets/' . ltrim($path, '/'));
}

function upload_url(string $path): string
{
    return base_url('public/uploads/payments/' . ltrim($path, '/'));
}

function e(mixed $string): string
{
    return htmlspecialchars((string) $string, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $url): never
{
    if (!preg_match('#^https?://#i', $url)) $url = base_url($url);
    header('Location: ' . $url, true, 302);
    exit;
}

function isLoggedIn(): bool
{
    if (session_status() === PHP_SESSION_NONE) session_start();
    return !empty($_SESSION['user_id']);
}

function isAdmin(): bool
{
    if (session_status() === PHP_SESSION_NONE) session_start();
    return isset($_SESSION['role_id']) && (int) $_SESSION['role_id'] === 1;
}

function currentUserId(): ?int
{
    if (session_status() === PHP_SESSION_NONE) session_start();
    return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
}

function formatCurrency(float|int|string $amount): string
{
    return '₹' . number_format((float) $amount, 2);
}

function formatDate(string $date): string
{
    $ts = strtotime($date);
    return $ts ? date('d M Y', $ts) : $date;
}

function formatDateTime(string $datetime): string
{
    $ts = strtotime($datetime);
    return $ts ? date('d M Y, h:i A', $ts) : $datetime;
}

function generateUpiQrString(float|int|string $amount, string $tournamentName, ?string $upiId = null): string
{
    $pa = $upiId ?? (defined('UPI_MERCHANT_ID') ? UPI_MERCHANT_ID : 'chessacademy@upi');
    $pn = defined('UPI_MERCHANT_NAME') ? UPI_MERCHANT_NAME : 'ChessAcademy';
    $am = number_format((float) $amount, 2, '.', '');
    $tn = rawurlencode('Registration: ' . $tournamentName);
    return "upi://pay?pa={$pa}&pn={$pn}&am={$am}&cu=INR&tn={$tn}";
}

function timeAgo(string $datetime): string
{
    $diff = time() - strtotime($datetime);
    if ($diff < 60) return 'just now';
    if ($diff < 3600) return floor($diff / 60) . ' min ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hr ago';
    if ($diff < 2592000) return floor($diff / 86400) . ' days ago';
    return date('d M Y', strtotime($datetime));
}

function slugify(string $string): string
{
    $string = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $string);
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9]+/', '-', $string);
    return trim($string, '-');
}

function truncate(string $string, int $length = 100): string
{
    if (mb_strlen($string) <= $length) return $string;
    return rtrim(mb_substr($string, 0, $length)) . '…';
}

function paginateLinks(int $total, int $perPage, int $current, string $urlPattern): string
{
    if ($perPage <= 0 || $total <= 0) return '';
    $totalPages = (int) ceil($total / $perPage);
    if ($totalPages <= 1) return '';

    $url = fn($p) => e(str_replace('{page}', $p, $urlPattern));

    $html = '<nav><ul class="pagination-chess">';

    $html .= $current > 1
        ? '<li><a href="' . $url($current - 1) . '">&laquo;</a></li>'
        : '<li><span class="disabled">&laquo;</span></li>';

    $start = max(1, $current - 2);
    $end   = min($totalPages, $current + 2);

    if ($start > 1) {
        $html .= '<li><a href="' . $url(1) . '">1</a></li>';
        if ($start > 2) $html .= '<li><span>…</span></li>';
    }

    for ($i = $start; $i <= $end; $i++) {
        $active = $i === $current ? ' class="active"' : '';
        $html .= "<li{$active}><a href=\"" . $url($i) . "\">{$i}</a></li>";
    }

    if ($end < $totalPages) {
        if ($end < $totalPages - 1) $html .= '<li><span>…</span></li>';
        $html .= '<li><a href="' . $url($totalPages) . '">' . $totalPages . '</a></li>';
    }

    $html .= $current < $totalPages
        ? '<li><a href="' . $url($current + 1) . '">&raquo;</a></li>'
        : '<li><span class="disabled">&raquo;</span></li>';

    return $html . '</ul></nav>';
}
