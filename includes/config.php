<?php
// DB credentials — use environment variables in production. Do not commit secrets.
// Example: DB_HOST, DB_NAME, DB_USER, DB_PASS, DB_PORT

$host = getenv('DB_HOST') ?: '';
$dbname = getenv('DB_NAME') ?: 'ems';
$username = getenv('DB_USER') ?: '';
$password = getenv('DB_PASS') ?: '';
$port = (int)(getenv('DB_PORT') ?: '25060');

if ($host === '' || $username === '' || $password === '') {
    throw new RuntimeException('Set DB_HOST, DB_USER, and DB_PASS environment variables.');
}

try {
    $pdo = new PDO(
        "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4",
        $username,
        $password
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}
