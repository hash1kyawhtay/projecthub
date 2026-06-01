<?php
require_once 'config.php';
include 'includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roll_no = $_POST['roll_no'];
    $name = $_POST['name'];
    $year = $_POST['year'];
    $major = $_POST['major'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        // Check if roll no exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE roll_no = ?");
        $stmt->execute([$roll_no]);
        if ($stmt->fetch()) {
            $error = "Roll Number already registered!";
        } else {
            // Register
            // Using password_hash for security best practice
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (roll_no, name, year, major, password) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$roll_no, $name, $year, $major, $hashed_password])) {
                $success = "Registration successful! You can now <a href='login.php'>Sign In</a>";
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<div class="auth-container">
    <h2>Student Sign Up</h2>

    <?php if ($error): ?>
        <p style="color: red;"><?php echo $error; ?></p>
    <?php endif; ?>
    <?php if ($success): ?>
        <p style="color: green;"><?php echo $success; ?></p>
    <?php else: ?>

        <form method="POST">
            <div class="form-group">
                <label>Roll Number</label>
                <input type="text" name="roll_no" required placeholder="e.g. 5CS-123">
            </div>
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" required placeholder="Full Name">
            </div>
            <div class="form-group">
                <label>Year</label>
                <select name="year" required>
                    <option value="">Select Year</option>
                    <option value="1">First Year</option>
                    <option value="2">Second Year</option>
                    <option value="3">Third Year</option>
                    <option value="4">Fourth Year</option>
                    <option value="5">Fifth Year</option>
                </select>
            </div>
            <div class="form-group">
                <label>Major</label>
                <select name="major" required>
                    <option value="">Select Major</option>
                    <option value="CS">Computer Science (CS)</option>
                    <option value="CT">Computer Technology (CT)</option>
                </select>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" required>
            </div>
            <button type="submit" class="auth-btn">Sign Up</button>
        </form>
        <p style="margin-top: 15px;">Already have an account? <a href="login.php">Sign In</a></p>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>