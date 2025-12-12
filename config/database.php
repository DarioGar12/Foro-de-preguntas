<?php

$config = [
    'host' => 'localhost',
    'dbname' => 'foro_qa',
    'user' => 'root',
    'pass' => ''
];

$dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $config['user'], $config['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("Error conexión PDO: " . $e->getMessage());
}

return $pdo;
