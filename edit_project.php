<?php
require_once 'config.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    echo "No project ID specified.";
    exit;
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Fetch existing project data
$stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $user_id]);
$project = $stmt->fetch();

if (!$project) {
    echo "Project not found or you don't have permission to edit it.";
    exit;
}

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $intro = $_POST['intro'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $language = $_POST['language'];
    $difficulty = $_POST['difficulty'];
    $project_year = $_POST['project_year'];

    $tech_stack = $_POST['tech_stack'];
    $tools = $_POST['tools'];

    // File Upload Handler (Keep existing if no new file)
    function uploadFile($fileInputName, $subDir, $existingFile)
    {
        if (isset($_FILES[$fileInputName]) && $_FILES[$fileInputName]['error'] == 0) {
            $target_dir = "assets/" . $subDir . "/";
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            $filename = time() . "_" . basename($_FILES[$fileInputName]["name"]);
            $target_file = $target_dir . $filename;
            if (move_uploaded_file($_FILES[$fileInputName]["tmp_name"], $target_file)) {
                return $filename;
            }
        }
        return $existingFile;
    }

    $image = uploadFile('image', 'images', $project['image']);
    $project_file = uploadFile('project_file', 'files', $project['project_file']);
    $code_file = uploadFile('code_file', 'files', $project['code_file']);

    $update_stmt = $pdo->prepare("UPDATE projects SET title=?, intro=?, description=?, category=?, language=?, difficulty=?, project_year=?, tech_stack=?, tools=?, image=?, project_file=?, code_file=? WHERE id=? AND user_id=?");

    if ($update_stmt->execute([$title, $intro, $description, $category, $language, $difficulty, $project_year, $tech_stack, $tools, $image, $project_file, $code_file, $id, $user_id])) {

        // Update Contributors
        if (isset($_POST['contributor_ids'])) {
            $contrib_ids = json_decode($_POST['contributor_ids'], true);
            $pdo->prepare("DELETE FROM project_contributors WHERE project_id = ?")->execute([$id]);

            if (is_array($contrib_ids)) {
                $cStmt = $pdo->prepare("INSERT INTO project_contributors (project_id, user_id) VALUES (?, ?)");
                foreach ($contrib_ids as $cid) {
                    $cStmt->execute([$id, $cid]);
                }
            }
        }

        $msg = "<span style='color: green;'>Project updated successfully!</span>";
        // Refresh data
        $stmt->execute([$id, $user_id]);
        $project = $stmt->fetch();
    } else {
        $msg = "<span style='color: red;'>Error updating project.</span>";
    }
}

// Fetch existing contributors for JS
$cStmt = $pdo->prepare("SELECT u.id, u.name, u.roll_no FROM project_contributors pc JOIN users u ON pc.user_id = u.id WHERE pc.project_id = ?");
$cStmt->execute([$id]);
$existing_contributors = $cStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <div class="auth-container" style="max-width: 800px; text-align: left;">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h2 style="text-align: center;">Edit Project</h2>
            <a href="profile.php" style="font-size:0.9rem;">&larr; Back to Profile</a>
        </div>

        <?php if ($msg): ?>
            <p style="text-align: center; margin-bottom: 20px;"><?php echo $msg; ?></p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Project Title *</label>
                <input type="text" name="title" value="<?php echo htmlspecialchars($project['title']); ?>" required>
            </div>

            <div class="form-group">
                <label>Short Introduction (Subtitle) *</label>
                <input type="text" name="intro" value="<?php echo htmlspecialchars($project['intro'] ?? ''); ?>"
                    required>
            </div>

            <div class="responsive-row">
                <div class="form-group" style="flex: 1;">
                    <label>Category *</label>
                    <select name="category" required>
                        <option value="">Select</option>
                        <?php
                        $cats = ["POS", "Ecommerce", "Social Media", "Portal Websites", "Educational Websites", "Non-profit Websites", "Other"];
                        foreach ($cats as $c) {
                            $sel = ($project['category'] == $c) ? 'selected' : '';
                            echo "<option value='$c' $sel>$c</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Main Language *</label>
                    <select name="language" required>
                        <option value="">Select</option>
                        <?php
                        $langs = ["PHP", "Java", "Python"];
                        foreach ($langs as $l) {
                            $sel = ($project['language'] == $l) ? 'selected' : '';
                            echo "<option value='$l' $sel>$l</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Year *</label>
                    <select name="project_year" required>
                        <?php
                        for ($i = 1; $i <= 5; $i++) {
                            $sel = ($project['project_year'] == $i) ? 'selected' : '';
                            echo "<option value='$i' $sel>$i</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Difficulty *</label>
                    <select name="difficulty" required>
                        <?php
                        $diffs = ["Easy", "Intermediate", "Advanced"];
                        foreach ($diffs as $d) {
                            $sel = ($project['difficulty'] == $d) ? 'selected' : '';
                            echo "<option value='$d' $sel>$d</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Tech Stack (Comma Separated) *</label>
                <input type="text" name="tech_stack"
                    value="<?php echo htmlspecialchars($project['tech_stack'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label>Apps & Tools Used</label>
                <input type="text" name="tools" value="<?php echo htmlspecialchars($project['tools'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label>Detailed Project Description *</label>
                <textarea name="description" rows="6"
                    required><?php echo htmlspecialchars($project['description']); ?></textarea>
            </div>

            <!-- SEARCHABLE CONTRIBUTORS -->
            <div class="form-group">
                <label>Contributors (Optional)</label>
                <div style="position: relative;">
                    <input type="text" id="userSearch" placeholder="Search for user by name or roll no..."
                        autocomplete="off">
                    <div id="searchResults"
                        style="position: absolute; width: 100%; max-height: 200px; overflow-y: auto; background: white; border: 1px solid #ddd; z-index: 100; display: none;">
                    </div>
                </div>
                <div id="selectedContributors" style="margin-top: 10px; display: flex; flex-wrap: wrap; gap: 10px;">
                </div>
                <input type="hidden" name="contributor_ids" id="contributorIds">
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const searchInput = document.getElementById('userSearch');
                    const resultsDiv = document.getElementById('searchResults');
                    const selectedDiv = document.getElementById('selectedContributors');
                    const hiddenInput = document.getElementById('contributorIds');

                    // Pre-fill existing contributors
                    let selectedUsers = <?php echo json_encode($existing_contributors); ?>;
                    updateDisplay();

                    searchInput.addEventListener('input', function () {
                        const query = this.value;
                        if (query.length < 2) { resultsDiv.style.display = 'none'; return; }

                        fetch('api/search_users.php?q=' + query)
                            .then(res => res.json())
                            .then(users => {
                                resultsDiv.innerHTML = '';
                                if (users.length > 0) {
                                    users.forEach(user => {
                                        const div = document.createElement('div');
                                        div.style.padding = '10px';
                                        div.style.cursor = 'pointer';
                                        div.style.borderBottom = '1px solid #eee';
                                        div.innerHTML = `<strong>${user.name}</strong> (${user.roll_no})`;
                                        div.onmouseover = () => div.style.background = '#f5f5f5';
                                        div.onmouseout = () => div.style.background = 'white';
                                        div.onclick = () => addUser(user);
                                        resultsDiv.appendChild(div);
                                    });
                                    resultsDiv.style.display = 'block';
                                } else {
                                    resultsDiv.style.display = 'none';
                                }
                            });
                    });

                    function addUser(user) {
                        if (selectedUsers.some(u => u.id === user.id)) return;
                        selectedUsers.push(user);
                        updateDisplay();
                        searchInput.value = '';
                        resultsDiv.style.display = 'none';
                    }

                    window.removeUser = function (id) {
                        selectedUsers = selectedUsers.filter(u => u.id !== id);
                        updateDisplay();
                    }

                    function updateDisplay() {
                        selectedDiv.innerHTML = '';
                        const ids = [];
                        selectedUsers.forEach(user => {
                            ids.push(user.id);
                            selectedDiv.innerHTML += `
                <div style="background: #e0f2f1; padding: 5px 10px; border-radius: 20px; font-size: 0.9rem; border: 1px solid #b2dfdb; color: #00695c;">
                    ${user.name} <span onclick="removeUser(${user.id})" style="cursor: pointer; margin-left: 5px; font-weight: bold;">&times;</span>
                </div>
            `;
                        });
                        hiddenInput.value = JSON.stringify(ids);
                    }
                });
            </script>

            <div style="background: #f9f9f9; padding: 15px; border-radius: 4px; margin-bottom: 15px;">
                <h4 style="margin-top:0;">Files (Leave empty to keep current)</h4>
                <div class="form-group">
                    <label>Project Cover Image</label>
                    <?php if ($project['image']): ?>
                        <div style="margin-bottom:5px;"><img
                                src="assets/images/<?php echo htmlspecialchars($project['image']); ?>" width="100"
                                style="border-radius:4px;"></div>
                    <?php endif; ?>
                    <input type="file" name="image" accept="image/*">
                </div>
                <div class="form-group">
                    <label>Project Documentation</label>
                    <?php if ($project['project_file']): ?>
                        <div style="font-size:0.8rem; margin-bottom:5px; color:green;">Current:
                            <?php echo htmlspecialchars($project['project_file']); ?>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="project_file" accept=".pdf,.doc,.docx,.ppt,.pptx">
                </div>
                <div class="form-group">
                    <label>Source Code</label>
                    <?php if ($project['code_file']): ?>
                        <div style="font-size:0.8rem; margin-bottom:5px; color:green;">Current:
                            <?php echo htmlspecialchars($project['code_file']); ?>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="code_file" accept=".zip,.rar">
                </div>
            </div>

            <button type="submit" class="auth-btn">Update Project</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>