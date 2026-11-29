<?php
// Database settings and the single PDO connection ($pdo) used by every page.
$host = 'localhost';
$dbName = 'hotel_booking_db';
$username = 'root';   // Local XAMPP default. Replace with the credentials your instructor supplies.
$password = '';       // Local XAMPP default is an empty password. Replace if your setup differs.

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbName;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    exit('Database connection failed. Check config.php.');
}
