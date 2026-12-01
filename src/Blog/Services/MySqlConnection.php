<?php
declare(strict_types=1);

namespace Blog\Services;

use PDO;

final class MySqlConnection
{
    public static function connect(): PDO
    {
        $settings = require __DIR__ . '/../../settings.php';
        $db = $settings['db'];
        $dsn = "mysql:host={$db['host']};dbname={$db['dbname']};charset=utf8mb4";

        return new PDO($dsn, $db['user'], $db['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
