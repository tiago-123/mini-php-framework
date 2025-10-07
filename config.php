<?php

declare(strict_types=1);

//-----------------------
// DEFINE ROOT DIRECTORY
//-----------------------
const ROOT_DIR = __DIR__;


//------------------------
// DEFINE THE ENVIRONMENT
//------------------------
if (isset($_SERVER['SERVER_NAME']) && $_SERVER['SERVER_NAME'] === 'localhost') {
    $environment = 'development';
} else {
    $environment = 'production'; // Assume production in all other cases to be safe.
}
define('ENVIRONMENT', $environment);


//-----------------------
// SET DEFAULT TIMEZONE
//-----------------------
ini_set('date.timezone', 'America/Sao_Paulo');


//-----------------------
// ERROR REPORTING
//-----------------------
ini_set('error_reporting', E_ALL);
if (ENVIRONMENT === 'development') {
    ini_set('display_errors', true);
    ini_set('display_startup_errors', true);
    ini_set('log_errors', false);
} else {
    ini_set('display_errors', false);
    ini_set('display_startup_errors', false);
    ini_set('log_errors', true);
    ini_set('error_log', ROOT_DIR . '/logs/php_errors.log');
}


//-----------------------
// DATABASE SETTINGS
//-----------------------
const DB_HOST = 'localhost';
const DB_NAME = 'mydb';
const DB_USERNAME = 'postgres';
const DB_PASSWORD = 'root';
