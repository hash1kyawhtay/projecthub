<?php
require_once 'config.php';
include 'includes/header.php';

// If no ID is provided, default to logged-in user. If not logged in, redirect.
$user_id = isset($_GET['id']) ? intval($_GET['id']) : ($_SESSION['user_id'] ?? 0);

if (!$user_id) {
    header("Location: login.php");
    exit;
}

$is_own_profile = isset($_SESSION['user_id']) && $_SESSION['user_id'] == $user_id;

$msg = '';

// Handle Password Update (Only if own profile)
if ($is_own_profile && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (!empty($password)) {
        if ($password !== $confirm_password) {
            $msg = "<span style='color:red'>Passwords do not match!</span>";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hashed_password, $user_id]);
            $msg = "<span style='color:green'>Password updated successfully!</span>";
        }
    }
}

// Handle Avatar Upload
if ($is_own_profile && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['avatar_file'])) {
    if ($_FILES['avatar_file']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['avatar_file']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            if (!is_dir('assets/images/avatars'))
                mkdir('assets/images/avatars', 0777, true);
            $new_name = "avatar_" . $user_id . "_" . time() . "." . $ext;
            if (move_uploaded_file($_FILES['avatar_file']['tmp_name'], "assets/images/avatars/" . $new_name)) {
                $stmt = $pdo->prepare("UPDATE users SET avatar = ? WHERE id = ?");
                $stmt->execute([$new_name, $user_id]);
                header("Location: profile.php"); // Refresh to show changes
                exit;
            } else {
                $msg = "<span style='color:red'>Failed to move uploaded file.</span>";
            }
        } else {
            $msg = "<span style='color:red'>Invalid file type. Only JPG, PNG, GIF allowed.</span>";
        }
    } else {
        $msg = "<span style='color:red'>Error uploading file.</span>";
    }
}

// Fetch user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    die("User not found.");
}

// Fetch followers count
$followers_stmt = $pdo->prepare("SELECT COUNT(*) FROM follows WHERE following_id = ?");
$followers_stmt->execute([$user_id]);
$followers_count = $followers_stmt->fetchColumn();

// Fetch total likes on user's projects
$likes_stmt = $pdo->prepare("SELECT COUNT(*) FROM likes l JOIN projects p ON l.project_id = p.id WHERE p.user_id = ?");
$likes_stmt->execute([$user_id]);
$total_likes = $likes_stmt->fetchColumn();

// Fetch user's projects
$project_stmt = $pdo->prepare("SELECT * FROM projects WHERE user_id = ? ORDER BY created_at DESC");
$project_stmt->execute([$user_id]);

// Initials for avatar
$initials = strtoupper(substr($user['name'], 0, 1));
if (strpos($user['name'], ' ') !== false) {
    $parts = explode(' ', $user['name']);
    if (isset($parts[1])) {
        $initials .= strtoupper(substr($parts[1], 0, 1));
    }
}
?>

<div class="container" style="margin-top:40px;">

    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
        <p style="background:#ffebee; color:#c62828; padding:10px; border-radius:4px; text-align:center;">Project deleted
            successfully.</p>
    <?php endif; ?>
    <?php if ($msg): ?>
        <p style="text-align: center; background:#e8f5e9; padding:10px; border-radius:4px;"><?php echo $msg; ?></p>
    <?php endif; ?>

    <div class="page-layout">

        <!-- LEFT COLUMN: Profile Info -->
        <div class="sidebar-column">
            <div class="sidebar-widget profile-widget">
                <div style="display:flex; flex-direction:column; align-items:center; margin-bottom:15px;">
                    <div class="avatar-container" style="position: relative; display: inline-block;">
                        <?php
                        $avatarUrl = get_avatar_url($user['avatar'] ?? '');
                        if ($avatarUrl): ?>
                            <img src="<?php echo $avatarUrl; ?>" alt="Avatar" class="avatar-circle"
                                style="object-fit:cover; border:none; width:100px; height:100px;">
                        <?php else: ?>
                            <div class="avatar-circle"
                                style="width:100px; height:100px; font-size:2.5rem; margin-bottom:15px; background: var(--primary-color);">
                                <?php echo $initials; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($is_own_profile): ?>
                            <form method="POST" enctype="multipart/form-data" id="avatarForm"
                                style="position: absolute; bottom: 0; right: 0;">
                                <label for="avatarUpload"
                                    style="background: white; border: 1px solid #ccc; border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 2px 5px rgba(0,0,0,0.2);">
                                    📷
                                </label>
                                <input type="file" name="avatar_file" id="avatarUpload" style="display: none;"
                                    onchange="this.form.submit()" accept="image/*">
                            </form>
                        <?php endif; ?>
                    </div>
                    <h3 style="margin:0;"><?php echo htmlspecialchars($user['name']); ?></h3>
                    <span style="color:#666; font-size:0.9rem;"><?php echo htmlspecialchars($user['major']); ?> - Year
                        <?php echo htmlspecialchars($user['year']); ?></span>

                    <div style="display:flex; justify-content:center; gap:30px; margin-top:20px; width:100%;">
                        <div style="text-align:center;">
                            <div style="font-size:1.2rem; font-weight:bold; color:#333;"><?php echo $followers_count; ?>
                            </div>
                            <div style="font-size:0.8rem; color:#888; text-transform:uppercase; letter-spacing:0.5px;">
                                Followers</div>
                        </div>
                        <div style="text-align:center;">
                            <div style="font-size:1.2rem; font-weight:bold; color:#333;"><?php echo $total_likes; ?>
                            </div>
                            <div style="font-size:0.8rem; color:#888; text-transform:uppercase; letter-spacing:0.5px;">
                                Likes</div>
                        </div>
                    </div>
                </div>

                <div style="text-align:left; border-top:1px solid #eee; padding-top:15px; margin-top:5px;">
                    <p style="margin:5px 0;"><strong>Roll No:</strong> <?php echo htmlspecialchars($user['roll_no']); ?>
                    </p>
                    <p style="margin:5px 0;"><strong>Joined:</strong>
                        <?php echo date('M d, Y', strtotime($user['created_at'])); ?></p>
                </div>

                <?php if ($is_own_profile): ?>
                    <div style="margin-top:20px; border-top:1px solid #eee; padding-top:15px;">
                        <h5 style="margin:0 0 10px 0; color:#333;">Change Password</h5>
                        <form method="POST">
                            <input type="password" name="password" placeholder="New Password"
                                style="width:100%; padding:8px; border:1px solid #ddd; border-radius:4px; margin-bottom:10px;">
                            <input type="password" name="confirm_password" placeholder="Confirm Password"
                                style="width:100%; padding:8px; border:1px solid #ddd; border-radius:4px; margin-bottom:10px;">
                            <button type="submit" class="auth-btn" style="font-size:0.8rem; padding:8px;">Update</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- RIGHT COLUMN: Projects -->
        <div class="main-column">
            <div
                style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; border-bottom:1px solid #eee; padding-bottom:10px;">
                <h2 style="margin:0;"><?php echo $is_own_profile ? 'My Projects' : 'Projects'; ?></h2>
            </div>

            <?php if ($project_stmt->rowCount() > 0): ?>
                <div class="featured-grid" style="grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));">
                    <?php while ($row = $project_stmt->fetch()): ?>
                        <div class="hub-card">
                            <a href="project_details.php?id=<?php echo $row['id']; ?>"
                                style="text-decoration: none; color: inherit;">
                                <div class="hub-card-image"
                                    style="<?php echo $row['image'] ? "background-image: url('assets/images/" . htmlspecialchars($row['image']) . "');" : "background-color: #ddd;"; ?>">
                                </div>
                            </a>
                            <div class="hub-card-content">
                                <a href="project_details.php?id=<?php echo $row['id']; ?>"
                                    style="text-decoration: none; color: inherit;">
                                    <h3 class="hub-title" style="font-size:1rem;"><?php echo htmlspecialchars($row['title']); ?>
                                    </h3>
                                </a>
                                <div class="hub-meta" style="margin-bottom:10px;">
                                    <span class="hub-category"><?php echo htmlspecialchars($row['category']); ?></span>
                                </div>
                                <div class="hub-footer" style="margin-top:auto; padding-top:10px;">
                                    <span
                                        style="font-size:0.8rem; color:#888;"><?php echo date('M d, Y', strtotime($row['created_at'])); ?></span>
                                </div>

                                <?php if ($is_own_profile): ?>
                                    <div style="margin-top:15px; display:flex; gap:10px;">
                                        <a href="edit_project.php?id=<?php echo $row['id']; ?>"
                                            style="flex:1; text-align:center; padding:6px; background:#f0f0f0; border-radius:4px; color:#333; font-size:0.85rem; font-weight:600;">Edit</a>

                                        <form method="POST" action="delete_project.php" style="flex:1;"
                                            onsubmit="return confirm('Are you sure you want to delete this project?');">
                                            <input type="hidden" name="project_id" value="<?php echo $row['id']; ?>">
                                            <button type="submit"
                                                style="width:100%; padding:6px; background:#ffebee; border:1px solid #ffcdd2; border-radius:4px; color:#c62828; font-size:0.85rem; font-weight:600; cursor:pointer;">Delete</button>
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div style="background:white; padding:40px; text-align:center; border-radius:8px; color:#666;">
                    <p><?php echo $is_own_profile ? "You haven't" : "This user hasn't"; ?> uploaded any projects yet.</p>
                    <?php if ($is_own_profile): ?>
                        <a href="new_project.php" style="color:var(--primary-color); font-weight:bold;">Get Started &rarr;</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>