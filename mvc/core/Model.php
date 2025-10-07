<?php

declare(strict_types=1);

namespace core;

use PDO;

abstract class Model
{
    protected PDO $database;
    protected array $errors = [];

    public function __construct()
    {
        $this->database = Database::connect();
    }
}
