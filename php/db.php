<?php
declare(strict_types=1);

$host = 'localhost';
$dbname = 'mama_njeri_kitchen';
$username = 'root';
$password = ''; // Default XAMPP MySQL password is blank. Update if yours differs.

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    http_response_code(500);
    exit('The reservation service is temporarily unavailable. Please try again later.');
}
