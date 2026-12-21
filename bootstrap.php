<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

$dotenv->required('JWT_SECRET')->notEmpty();

$databasePath = str_replace('\\', '/', $_ENV['DB_DATABASE']);

$pdo = new PDO(
    $_ENV['DB_CONNECTION'] . ':' . __DIR__ . '/' . $databasePath
);
