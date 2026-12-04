<?php

declare(strict_types=1);

/**
 * Single shared PostgreSQL (PDO) connection.
 * Models get their connection from here (composition), they do not extend it.
 */
final class Database
{
    private static ?PDO $connection = null;

    private function __construct()
    {
    }

    public static function getConnection(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        $dsn = sprintf(
    'pgsql:host=%s;port=%s;dbname=%s;sslmode=%s',
    DB_HOST, DB_PORT, DB_NAME, DB_SSLMODE
);

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            $pdo->exec("SET TIME ZONE 'Asia/Manila'");
        } catch (PDOException $exception) {
            error_log('[FuelPro] Database connection failed: ' . $exception->getMessage());
            throw new RuntimeException('Unable to connect to the PostgreSQL database.', 0, $exception);
        }

        self::$connection = $pdo;

        return self::$connection;
    }
}
