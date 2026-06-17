<?php
// db.php
// Database connection configuration for the Security Incident Reporting System.

$host = 'localhost';
$dbname = 'security_incident_reporting';
$username = 'root';
$password = ''; // Update this if your MySQL root user uses a password.

try {
    $pdo = new PDO("mysql:host={$host};dbname={$dbname};charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Database connection failed: ' . htmlspecialchars($e->getMessage()));
}
