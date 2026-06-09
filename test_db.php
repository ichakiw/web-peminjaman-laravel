<?php

$host = '127.0.0.1';
$port = 3306;
$database = 'apprent';
$username = 'root';
$password = '';

echo "Testing MySQL connection via PHP...\n";

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$database;charset=utf8", $username, $password);
    echo "SUCCESS: Connection established!\n";
    
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables found: " . implode(", ", $tables) . "\n";
} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "SQLSTATE: " . $e->getCode() . "\n";
}
