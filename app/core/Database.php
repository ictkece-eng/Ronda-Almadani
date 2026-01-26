<?php

namespace App\Core;

use PDO;
use PDOException;

final class Database
{
    /** @var PDO|null */
    private static $pdo = null;

    /**
     * @param array<string,mixed> $config
     */
    public static function pdo(array $config)
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $host = isset($config['host']) ? (string)$config['host'] : '';
        $port = isset($config['port']) ? (int)$config['port'] : 4000;
        $name = isset($config['name']) ? (string)$config['name'] : '';
        $user = isset($config['user']) ? (string)$config['user'] : '';
        $pass = isset($config['pass']) ? (string)$config['pass'] : '';
        $sslCa = isset($config['ssl_ca_path']) ? (string)$config['ssl_ca_path'] : '';

        if ($host === '' || $name === '' || $user === '') {
            throw new PDOException('Database config incomplete. Please set DATABASE_URL or DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS (and optionally DB_SSL_CA_PATH for TLS).');
        }

        $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        // Optional TLS CA
        if ($sslCa !== '') {
            $options[PDO::MYSQL_ATTR_SSL_CA] = $sslCa;
            // For some setups you may also need:
            // $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
        }

        self::$pdo = new PDO($dsn, $user, $pass, $options);
        return self::$pdo;
    }
}
