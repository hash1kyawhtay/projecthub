<?php
require_once 'config.php';
include 'includes/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roll_no = $_POST['roll_no'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE roll_no = ?");
    $stmt->execute([$roll_no]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header("Location: browse.php");
        exit;
    } else {
        $error = "Invalid Roll Number or Password";
    }
}
?>

<div class="auth-container">
    <h2>Student Sign In</h2>

    <?php if ($error): ?>
        <p style="color: red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Roll Number</label>
            <input type="text" name="roll_no" required placeholder="e.g. 5CS-123"
                value="<?php echo htmlspecialchars($_POST['roll_no'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="auth-btn">Sign In</button>
    </form>
    <p style="margin-top: 15px;">Don't have an account? <a href="signup.php">Sign Up</a></p>
</div>

<?php include 'includes/footer.php'; ?>