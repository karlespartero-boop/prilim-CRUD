<?php
$host     = '127.0.0.1';
$port     = '3307';
$db       = 'shoe_marketing_db';
$user     = 'root';
$pass     = '';
$charset  = 'utf8mb4';

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // If port 3307 fails, try default port 3306
    try {
        $dsn3306 = "mysql:host=$host;port=3306;dbname=$db;charset=$charset";
        $pdo = new PDO($dsn3306, $user, $pass, $options);
    } catch (\PDOException $e2) {
        throw new \PDOException($e->getMessage(), (int)$e->getCode());
    }
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
