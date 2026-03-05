<?php
/**
 * Chess Academy – Database Configuration
 * ───────────────────────────────────────
 * Get these values from your cPanel → MySQL Databases.
 */
class Database
{
    private static ?PDO $instance = null;

    private static array $config = [
        'host'    => 'localhost',          // usually 'localhost' on shared hosting
        'dbname'  => 'cpuser_chessdb',     // ← CHANGE THIS  (cPanel DB name)
        'user'    => 'cpuser_chessuser',   // ← CHANGE THIS  (cPanel DB username)
        'pass'    => 'YourDbPassword',     // ← CHANGE THIS  (cPanel DB password)
        'charset' => 'utf8mb4',
    ];

    private function __construct() {}
    private function __clone() {}

    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                self::$config['host'],
                self::$config['dbname'],
                self::$config['charset']
            );

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instance = new PDO($dsn, self::$config['user'], self::$config['pass'], $options);
            } catch (PDOException $e) {
                error_log('Database connection failed: ' . $e->getMessage());
                die(json_encode(['error' => 'Database connection failed. Please try again later.']));
            }
        }

        return self::$instance;
    }
}
