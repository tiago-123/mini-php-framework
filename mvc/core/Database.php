<?php

declare(strict_types=1);


namespace core;

use PDO;
use PDOException;


abstract class Database
{
    public static function connect()
    {
        $dsn = 'pgsql:host=' . DB_HOST . ';dbname=' . DB_NAME;

        try {
            $connection = new PDO($dsn, DB_USERNAME, DB_PASSWORD);
            return $connection;
        } catch (PDOException $e) {
            error_log("Unable to connect to the database: {$e->getMessage()}");
        }
    }
}
