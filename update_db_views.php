<?php
require_once 'config.php';

try {
    $pdo->exec("ALTER TABLE projects ADD COLUMN views INT DEFAULT 0");
    echo "Successfully added 'views' column to 'projects' table.";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), "Duplicate column name") !== false) {
        echo "Column 'views' already exists.";
    } else {
        echo "Error: " . $e->getMessage();
    }
}
?>