<?php
require_once '../config.php';
// session_start(); // Already started in config.php

header('Content-Type: application/json');

$query = $_GET['q'] ?? '';

if (strlen($query) < 2) {
    echo json_encode([]);
    exit;
}

$stmt = $pdo->prepare("SELECT id, name, roll_no FROM users WHERE name LIKE ? OR roll_no LIKE ? LIMIT 5");
$stmt->execute(["%$query%", "%$query%"]);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($users);