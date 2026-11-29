<?php
$host = 'localhost';
$dbName = 'parking_permit_db';
$username = 'root'; // Change to the credentials supplied by your instructor.
$password = '';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbName;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Database connection failed. Check config.php and make sure MySQL is running.');
}
?>
