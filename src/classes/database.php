<?php
$host = 'skillnest_v3';
$port = 3306;
$db   = 'skillnest';
$user = 'root';
$pass = 'root123';

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    echo "Connected!";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}