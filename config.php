<?php
session_start();

$host = '127.0.0.1';
$dbname = 'projecthub';
$username = 'root';
$password = 'root'; // Default MAMP password

try {
    $pdo = new PDO("mysql:host=$host;port=8889;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Ideally log this instead of showing to user, but for dev:
    die("Database connection failed: " . $e->getMessage() . "<br>Please ensure you have created the 'projecthub' database in MAMP phpMyAdmin.");
}

function get_avatar_url($filename)
{
    if ($filename && file_exists(__DIR__ . '/assets/images/avatars/' . $filename)) {
        return 'assets/images/avatars/' . $filename;
    }
    return null;
}