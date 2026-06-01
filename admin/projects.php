<?php
require_once '../config.php';
$pageTitle = 'Manage Projects';

$msg = '';

// Handle Add Project
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_project'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;

    // Simple Image Upload Concept
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../assets/images/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image = basename($_FILES["image"]["name"]);
        }
    }

    $stmt = $pdo->prepare("INSERT INTO projects (title, description, category, image, is_featured) VALUES (?, ?, ?, ?, ?)");
    if ($stmt->execute([$title, $description, $category, $image, $is_featured])) {
        $msg = "Project added successfully!";
    } else {
        $msg = "Error adding project.";
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: projects.php");
    exit;
}

// Handle Toggle Featured
if (isset($_GET['toggle_featured'])) {
    $id = $_GET['toggle_featured'];
    $current = $_GET['status'];
    $new_status = $current ? 0 : 1;
    $stmt = $pdo->prepare("UPDATE projects SET is_featured = ? WHERE id = ?");
    $stmt->execute([$new_status, $id]);
    header("Location: projects.php");
    exit;
}

include 'includes/header.php';
?>

<?php if ($msg): ?>
    <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 20px;">
        <?php echo $msg; ?>
    </div>
<?php endif; ?>

<div class="card">
    <h3>Add New Project</h3>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Project Title</label>
            <input type="text" name="title" required>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4" required></textarea>
        </div>
        <div class="form-group">
            <label>Category</label>
            <select name="category">
                <option value="Web Development">Web Development</option>
                <option value="Mobile App">Mobile App</option>
                <option value="AI/ML">AI/ML</option>
                <option value="IoT">IoT</option>
                <option value="Other">Other</option>
            </select>
        </div>
        <div class="form-group">
            <label>Project Image</label>
            <input type="file" name="image">
        </div>
        <div class="form-group">
            <label>
                <input type="checkbox" name="is_featured"> Set as Featured Project
            </label>
        </div>
        <button type="submit" name="add_project" class="btn">Add Project</button>
    </form>
</div>

<br>

<div class="table-container">
    <h3>Existing Projects</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Category</th>
                <th>Featured</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC");
            while ($row = $stmt->fetch()):
                ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['category']); ?></td>
                    <td>
                        <a
                            href="projects.php?toggle_featured=<?php echo $row['id']; ?>&status=<?php echo $row['is_featured']; ?>">
                            <?php echo $row['is_featured'] ? '<span style="color: green;">Yes</span>' : '<span style="color: grey;">No</span>'; ?>
                        </a>
                    </td>
                    <td>
                        <a href="projects.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger"
                            onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>