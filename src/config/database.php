<?php

declare(strict_types=1);

class Database
{
    private static ?mysqli $instance = null;

    public static function connect(): mysqli
    {
        if (self::$instance !== null) {
            return self::$instance;
        }

        $host    = $_ENV['DB_HOST']    ?? 'localhost';
        $port    = (int)($_ENV['DB_PORT'] ?? 3306);
        $db      = $_ENV['DB_NAME']    ?? 'gym_manager';
        $user    = $_ENV['DB_USER']    ?? 'root';
        $pass    = $_ENV['DB_PASS']    ?? '';
        $charset = $_ENV['DB_CHARSET'] ?? 'utf8mb4';

        $conn = new mysqli($host, $user, $pass, $db, $port);

        if ($conn->connect_error) {
            error_log('DB connection error: ' . $conn->connect_error);
            http_response_code(500);
            die(json_encode(['error' => 'Database connection failed']));
        }

        $conn->set_charset($charset);
        self::$instance = $conn;
        return $conn;
    }
}
