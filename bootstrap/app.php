<?php



use Dotenv\Dotenv;

define('BASE_PATH', dirname(__DIR__));

$dotenv = Dotenv::createImmutable(BASE_PATH);
$dotenv->load();

$dotenv->required(['DB_HOST', 'DB_DATABASE', 'DB_USERNAME']);
