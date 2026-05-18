<?php
$host = 'localhost';
$db   = 'drmlsingla';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // For production, log error instead of throwing
    // throw new \PDOException($e->getMessage(), (int)$e->getCode());
    // Create DB if not exists (for local testing convenience)
    try {
        $pdoTemp = new PDO("mysql:host=$host;charset=$charset", $user, $pass, $options);
        $pdoTemp->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo = new PDO($dsn, $user, $pass, $options);
        
        // Load schema
        $schema = file_get_contents(__DIR__ . '/../database/schema.sql');
        if($schema) {
            $pdo->exec($schema);
        }
    } catch (\PDOException $e2) {
        die("Database connection failed. Please create the database manually.");
    }
}
?>
