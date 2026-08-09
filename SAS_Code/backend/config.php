<?php
// backend/config.php

$host = 'localhost';
$db   = 'smart_attendance';
$user = 'root'; // Default XAMPP/WAMP username
$pass = ''; // Default XAMPP/WAMP password (usually blank)

// Application timezone — change if your college is in a different region
if (!defined('APP_TIMEZONE')) {
    define('APP_TIMEZONE', 'Asia/Kathmandu');
}

try {
    date_default_timezone_set(APP_TIMEZONE);

    // Establish Secure PDO Connection
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4;connect_timeout=5", $user, $pass);
    
    // Set robust error modes
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    
    // Align MySQL session timezone with PHP so NOW() and displayed times match
    $offset = (new DateTime('now', new DateTimeZone(APP_TIMEZONE)))->format('P');
    $pdo->exec("SET time_zone = '$offset'");
    require_once __DIR__ . '/helpers.php';
} catch (\PDOException $e) {
    // Graceful secure failure rather than exposing stack trace
    error_log("Database Connection Error: " . $e->getMessage());
    die(json_encode([
        "status" => "error", 
        "message" => "Database connection failed. Please contact the administrator."
    ]));
}
?>
