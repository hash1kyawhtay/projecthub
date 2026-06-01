<?php
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - ProjectHUB</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>ProjectHUB</h2>
        </div>
        <ul class="sidebar-nav">
            <li><a href="index.php"
                    class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Dashboard</a>
            </li>
            <li><a href="projects.php"
                    class="<?php echo basename($_SERVER['PHP_SELF']) == 'projects.php' ? 'active' : ''; ?>">Manage
                    Projects</a></li>
            <li><a href="users.php"
                    class="<?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">Manage
                    Users</a></li>
            <li><a href="profile.php"
                    class="<?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">Profile</a>
            </li>
        </ul>
        <div class="sidebar-footer">
            <a href="logout.php">Sign Out</a>
        </div>
    </div>
    <div class="main-content">
        <div class="header">
            <h1><?php echo htmlspecialchars($pageTitle ?? 'Dashboard'); ?></h1>
            <div class="user-info">
                Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?>
            </div>
        </div>