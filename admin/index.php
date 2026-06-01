<?php
require_once '../config.php';

// Fetch verification data
$stmt = $pdo->query("SELECT COUNT(*) FROM projects");
$totalProjects = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM users");
$totalUsers = $stmt->fetchColumn();

$pageTitle = 'Dashboard';
include 'includes/header.php';
?>

<div class="card-grid">
    <div class="card">
        <h3>Total Projects</h3>
        <div class="number"><?php echo $totalProjects; ?></div>
    </div>
    <div class="card">
        <h3>Total Users</h3>
        <div class="number"><?php echo $totalUsers; ?></div>
    </div>
</div>

<div class="card">
    <h3>Data Management</h3>
    <p>Use the sidebar to manage projects and users.</p>
</div>

<?php include 'includes/footer.php'; ?>