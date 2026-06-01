<?php
require_once 'config.php';
try {
    $pdo->exec("ALTER TABLE users ADD COLUMN avatar VARCHAR(255) DEFAULT NULL");
    echo "Added avatar column to users table.";
} catch (PDOException $e) {
    echo "Error (or column exists): " . $e->getMessage();
}
?>