<?php
/**
 * Security Helper - Static methods for sanitisation, hashing, CSRF, uploads
 */
class Security
{
    public static function sanitize(mixed $input): string
    {
        return htmlspecialchars(strip_tags((string) $input), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function sanitizeArray(array $array): array
    {
        foreach ($array as $key => $value) {
            $array[$key] = is_array($value) ? self::sanitizeArray($value) : self::sanitize($value);
        }
        return $array;
    }

    public static function generateCsrfToken(): string
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $token = bin2hex(random_bytes(32));
        $_SESSION['csrf_token'] = $token;
        return $token;
    }

    public static function verifyCsrfToken(string $token): bool
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $session = $_SESSION['csrf_token'] ?? '';
        return !empty($token) && !empty($session) && hash_equals($session, $token);
    }

    public static function generateToken(int $length = 32): string
    {
        return substr(bin2hex(random_bytes((int) ceil($length / 2))), 0, $length);
    }

    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT, ['cost' => 12]);
    }

    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    public static function validateEmail(string $email): bool
    {
        return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    public static function validatePhone(string $phone): bool
    {
        $phone = preg_replace('/[\s\-]/', '', $phone);
        return (bool) preg_match('/^(\+91|0)?[6-9]\d{9}$/', $phone);
    }

    public static function isValidUpload(array $file, array $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf']): bool
    {
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) return false;
        if (!is_uploaded_file($file['tmp_name'])) return false;
        if ($file['size'] > 5 * 1024 * 1024) return false;

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExtensions, true)) return false;

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($file['tmp_name']);
        $allowed = ['image/jpeg', 'image/png', 'application/pdf', 'image/webp'];
        return in_array($mime, $allowed, true);
    }

    public static function uploadFile(array $file, string $destination, array $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf']): string|false
    {
        if (!self::isValidUpload($file, $allowedExtensions)) return false;

        $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = self::generateToken(40) . '.' . $ext;

        if (!is_dir($destination)) mkdir($destination, 0755, true);

        return move_uploaded_file($file['tmp_name'], rtrim($destination, '/') . '/' . $filename) ? $filename : false;
    }
}
