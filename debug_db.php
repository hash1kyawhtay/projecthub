<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Database Debugger</h1>";

require_once 'config.php';

echo "<p><strong>Config Loaded.</strong> Host: $host | DB: $dbname</p>";

try {
    // Re-verify connection explicitly
    $test_pdo = new PDO("mysql:host=$host;port=8889;dbname=$dbname;charset=utf8mb4", $username, $password);
    echo "<p style='color:green'>✅ Connection to Database Successful</p>";

    // Check Users Count
    $stmt = $test_pdo->query("SELECT count(*) FROM users");
    $count = $stmt->fetchColumn();
    echo "<p>Total Users in Table: <strong>$count</strong></p>";

    // Search for Kyaw
    echo "<h3>Searching for 'Kyaw'...</h3>";
    $search = "%Kyaw%";
    $stmt2 = $test_pdo->prepare("SELECT * FROM users WHERE name LIKE ?");
    $stmt2->execute([$search]);
    $results = $stmt2->fetchAll(PDO::FETCH_ASSOC);

    if (count($results) > 0) {
        echo "<ul style='color:green'>";
        foreach ($results as $r) {
            echo "<li>Found: " . htmlspecialchars($r['name']) . " (ID: " . $r['id'] . ")</li>";
        }
        echo "</ul>";
    } else {
        echo "<p style='color:red'>❌ No user found with name 'Kyaw'</p>";

        // List ALL users if simple search fails
        echo "<h3>Listing ALL Users (First 10):</h3>";
        $stmt3 = $test_pdo->query("SELECT * FROM users LIMIT 10");
        $all = $stmt3->fetchAll(PDO::FETCH_ASSOC);
        if (count($all) > 0) {
            echo "<ul>";
            foreach ($all as $u) {
                echo "<li>" . htmlspecialchars($u['name']) . "</li>";
            }
            echo "</ul>";
        } else {
            echo "<p>Table is completely empty.</p>";
        }
    }

} catch (PDOException $e) {
    echo "<p style='color:red'>❌ Connection Failed: " . $e->getMessage() . "</p>";
}
?>