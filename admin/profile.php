<?php
require_once '../config.php';
$pageTitle = 'My Profile';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $password = $_POST['password'];
    $id = $_SESSION['admin_id'];

    if (!empty($password)) {
        // Update with password
        $stmt = $pdo->prepare("UPDATE admins SET name = ?, password = ? WHERE id = ?");
        $stmt->execute([$name, $password, $id]);
    } else {
        // Update name only
        $stmt = $pdo->prepare("UPDATE admins SET name = ? WHERE id = ?");
        $stmt->execute([$name, $id]);
    }

    $_SESSION['admin_name'] = $name;
    $msg = "Profile updated successfully!";
}

// Fetch current details
$stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
$stmt->execute([$_SESSION['admin_id']]);
$admin = $stmt->fetch();

include 'includes/header.php';
?>

<?php if ($msg): ?>
    <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 20px;">
        <?php echo $msg; ?>
    </div>
<?php endif; ?>

<div class="form-container">
    <h3>Edit Profile</h3>
    <form method="POST">
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($admin['name']); ?>" required>
        </div>
        <div class="form-group">
            <label>Email (Read Only)</label>
            <input type="email" value="<?php echo htmlspecialchars($admin['email']); ?>" readonly disabled
                style="background-color: #f0f0f0;">
        </div>
        <div class="form-group">
            <label>New Password (leave blank to keep current)</label>
            <input type="password" name="password">
        </div>
        <button type="submit" class="btn">Update Profile</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>