<?php
/**
 * Database Connection - PDO Singleton
 */
class Database
{
    private static ?PDO $instance = null;

    private static array $config = [
        'host'    => '127.0.0.1',
        'dbname'  => 'chess_academy',
        'user'    => 'root',
        'pass'    => '',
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
                // Log error and show friendly message
                error_log('Database connection failed: ' . $e->getMessage());
                die(json_encode(['error' => 'Database connection failed. Please try again later.']));
            }
        }

        return self::$instance;
    }
}
