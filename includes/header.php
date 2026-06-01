<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UCST Project Hub</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

    <nav class="navbar">
        <div class="container">
            <div class="brand-container">
                <a href="index.php" class="logo">
                    <img src="assets/images/ucst_logo.png" alt="UCST Logo">
                    UCST Project Hub
                </a>
                <div class="menu-toggle">
                    &#9776;
                </div>
            </div>
            <div class="nav-links">
                <a href="index.php"
                    class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Featured
                    Project</a>
                <a href="browse.php"
                    class="<?php echo basename($_SERVER['PHP_SELF']) == 'browse.php' ? 'active' : ''; ?>">Browse
                    Projects</a>
                <a href="new_project.php"
                    class="<?php echo basename($_SERVER['PHP_SELF']) == 'new_project.php' ? 'active' : ''; ?>"
                    style="color: var(--accent-color); font-weight: bold;">+ New Project</a>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="profile.php"
                        class="<?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">My
                        Profile</a>
                    <a href="logout.php" class="btn-nav">Sign Out</a>
                <?php else: ?>
                    <a href="login.php" class="btn-nav">Sign In</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <script>
        document.querySelector('.menu-toggle').addEventListener('click', function () {
            document.querySelector('.nav-links').classList.toggle('show');
        });
    </script>

    <div class="main-body">