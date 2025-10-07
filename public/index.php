<?php

declare(strict_types=1);

// Load config settings
require_once __DIR__ . '/../config.php';
// Composer autoload
require_once __DIR__ . '/../vendor/autoload.php';

use core\Session;
use core\Router;

$session = new Session();
$router = new Router();
