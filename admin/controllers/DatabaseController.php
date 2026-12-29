<?php

require_once __DIR__ . '/../../config.php';

final class DatabaseController
{
    private static ?mysqli $connection = null;

    // Return the shared database connection.
    public static function connection(): mysqli
    {
        if (self::$connection instanceof mysqli) {
            return self::$connection;
        }

        $host = $_ENV['DB_HOST'] ?? getenv('DB_HOST') ?: 'localhost';
        $username = $_ENV['DB_USERNAME'] ?? getenv('DB_USERNAME') ?: 'root';
        $password = $_ENV['DB_PASSWORD'] ?? getenv('DB_PASSWORD') ?: '';
        $database = $_ENV['DB_DATABASE'] ?? getenv('DB_DATABASE') ?: 'admin_system';

        self::$connection = new mysqli($host, $username, $password);

        if (self::$connection->connect_error) {
            die('MySQL connection failed.');
        }

        self::createDatabaseAndTables($database);
        self::$connection->set_charset('utf8mb4');

        return self::$connection;
    }

    // Create the database, table, and default administrator.
    private static function createDatabaseAndTables(string $database): void
    {
        self::$connection->query(
            "CREATE DATABASE IF NOT EXISTS `$database`
            CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
        );
        self::$connection->select_db($database);

        self::$connection->query(
            "CREATE TABLE IF NOT EXISTS admins (
                id INT AUTO_INCREMENT PRIMARY KEY,
                email VARCHAR(255) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )"
        );

        $email = $_ENV['ADMIN_EMAIL'] ?? 'admin@example.com';
        $password = $_ENV['ADMIN_PASSWORD'] ?? 'admin123';

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = self::$connection->prepare(
            'SELECT id FROM admins ORDER BY id ASC LIMIT 1'
        );
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($admin) {
            $update = self::$connection->prepare(
                'UPDATE admins SET email = ?, password = ? WHERE id = ?'
            );
            $update->bind_param('ssi', $email, $hashedPassword, $admin['id']);
            $update->execute();
            $update->close();
        } else {
            $insert = self::$connection->prepare(
                'INSERT INTO admins (email, password) VALUES (?, ?)'
            );
            $insert->bind_param('ss', $email, $hashedPassword);
            $insert->execute();
            $insert->close();
        }
    }
}
