<?php

namespace Model;

use Config\Model as DbConfig;
use PDO;

class Database
{
    private static ?PDO $pdo = null;   // la connexion unique (singleton)

    public static function get_pdo(): PDO
    {
        if (self::$pdo === null) {
            $user = DbConfig::getDatabaseConfig();
            self::$pdo = new PDO(
                DbConfig::getDsn() . 'charset=utf8mb4',
                $user['DATABASE_USERNAME'],
                $user['DATABASE_PASSWORD'],
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        }
        return self::$pdo;
    }
}