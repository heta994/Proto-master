<?php
/**
 * Database Connection File
 * TinkerProto - Core PHP + SQLite
 */

// Database configuration (SQLite)
define('DB_PATH', __DIR__ . '/../tinkerproto_db.sqlite');

// PDO options for security and error handling
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

// Create PDO instance for SQLite
try {
    $dsn = "sqlite:" . DB_PATH;
    $pdo = new PDO($dsn, null, null, $options);
} catch (PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}

// Helper function to sanitize output
function clean($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Helper function to redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

