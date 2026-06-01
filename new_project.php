<?php
require_once 'config.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $intro = $_POST['intro']; // NEW
    $description = $_POST['description']; // This is "Project Description"
    $category = $_POST['category'];
    $language = $_POST['language'];
    $difficulty = $_POST['difficulty'];
    $project_year = $_POST['project_year'];

    $tech_stack = $_POST['tech_stack'];
    $tools = $_POST['tools'];
    // $contributors = $_POST['contributors']; // OLD

    $user_id = $_SESSION['user_id'];
    $is_featured = 0;

    // File Upload Handler
    function uploadFile($fileInputName, $subDir)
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
        return '';
    }

    $image = uploadFile('image', 'images');
    $project_file = uploadFile('project_file', 'files');
    $code_file = uploadFile('code_file', 'files');

    // Contributors handling
    $contributors = '';
    if (isset($_POST['contributor_ids'])) {
        $contrib_ids = json_decode($_POST['contributor_ids'], true);
        if (is_array($contrib_ids)) {
            $contributors = implode(',', $contrib_ids);
        }
    }

    $stmt = $pdo->prepare("INSERT INTO projects (title, intro, description, category, language, difficulty, project_year, tech_stack, tools, user_id, image, project_file, code_file, is_featured, contributors) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    if ($stmt->execute([$title, $intro, $description, $category, $language, $difficulty, $project_year, $tech_stack, $tools, $user_id, $image, $project_file, $code_file, $is_featured, $contributors])) {
        $project_id = $pdo->lastInsertId();

        $msg = "<span style='color: green;'>Project submitted successfully!</span>";
    } else {
        $msg = "<span style='color: red;'>Error submitting project.</span>";
    }
}
?>

<div class="container">
    <div class="auth-container" style="max-width: 800px; text-align: left;">
        <h2 style="text-align: center;">Submit New Project</h2>

        <?php if ($msg): ?>
            <p style="text-align: center; margin-bottom: 20px;"><?php echo $msg; ?></p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" id="projectForm">
            <div class="form-group">
                <label>Project Title *</label>
                <input type="text" name="title" required>
            </div>

            <div class="form-group">
                <label>Short Introduction (Subtitle) *</label>
                <input type="text" name="intro" required placeholder="One sentence summary">
            </div>

            <div class="responsive-row">
                <div class="form-group" style="flex: 1;">
                    <label>Category *</label>
                    <select name="category" required>
                        <option value="">Select</option>
                        <option value="POS">POS</option>
                        <option value="Ecommerce">Ecommerce</option>
                        <option value="Social Media">Social Media</option>
                        <option value="Portal Websites">Portal</option>
                        <option value="Educational Websites">Educational</option>
                        <option value="Non-profit Websites">Non-profit</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Main Language *</label>
                    <select name="language" required>
                        <option value="">Select</option>
                        <option value="PHP">PHP</option>
                        <option value="Java">Java</option>
                        <option value="Python">Python</option>
                    </select>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Year *</label>
                    <select name="project_year" required>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                    </select>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Difficulty *</label>
                    <select name="difficulty" required>
                        <option value="Easy">Easy</option>
                        <option value="Intermediate">Intermediate</option>
                        <option value="Advanced">Advanced</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Tech Stack (Comma Separated) *</label>
                <input type="text" name="tech_stack" placeholder="e.g. HTML, CSS, JavaScript, MySQL">
            </div>

            <div class="form-group">
                <label>Apps & Tools Used (Comma Separated)</label>
                <input type="text" name="tools" placeholder="e.g. VS Code, XAMPP, Git">
            </div>

            <div class="form-group">
                <label>Detailed Project Description *</label>
                <textarea name="description" rows="6" required></textarea>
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

                    let selectedUsers = [];

                    searchInput.addEventListener('input', function () {
                        const query = this.value;
                        if (query.length < 2) { resultsDiv.style.display = 'none'; return; }

                        fetch('api/search_users.php?q=' + query)
                            .then(res => {
                                if (!res.ok) throw new Error("HTTP error " + res.status);
                                return res.text(); // Get text first to debug
                            })
                            .then(text => {
                                // console.log("API Response:", text); // Debugging
                                try {
                                    return JSON.parse(text);
                                } catch (e) {
                                    console.error("Invalid JSON:", text);
                                    throw new Error("Invalid Server Response");
                                }
                            })
                            .then(users => {
                                resultsDiv.innerHTML = '';
                                if (users.length > 0) {
                                    users.forEach(user => {
                                        const div = document.createElement('div');
                                        div.style.padding = '10px';
                                        div.style.cursor = 'pointer';
                                        div.style.borderBottom = '1px solid #eee';
                                        div.style.display = 'flex';
                                        div.style.alignItems = 'center';
                                        div.style.gap = '10px';

                                        let avatarHtml = '';
                                        if (user.avatar) {
                                            avatarHtml = `<img src="assets/images/avatars/${user.avatar}" style="width:30px; height:30px; border-radius:50%; object-fit:cover;">`;
                                        } else {
                                            avatarHtml = `<div style="width:30px; height:30px; border-radius:50%; background:#eee; display:flex; align-items:center; justify-content:center; font-size:12px; font-weight:bold;">${user.name.charAt(0).toUpperCase()}</div>`;
                                        }

                                        div.innerHTML = `${avatarHtml} <div><strong>${user.name}</strong> <span style="font-size:0.85rem; color:#888;">(${user.roll_no})</span></div>`;
                                        div.onmouseover = () => div.style.background = '#f5f5f5';
                                        div.onmouseout = () => div.style.background = 'white';
                                        div.onclick = () => addUser(user);
                                        resultsDiv.appendChild(div);
                                    });
                                    resultsDiv.style.display = 'block';
                                } else {
                                    resultsDiv.innerHTML = '<div style="padding:10px; color:#999; font-style:italic;">No user found</div>';
                                    resultsDiv.style.display = 'block';
                                }
                            })
                            .catch(err => {
                                console.error("Search Error:", err);
                                resultsDiv.innerHTML = '<div style="padding:10px; color:red;">Search Error</div>';
                                resultsDiv.style.display = 'block';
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
                <h4 style="margin-top:0;">Files</h4>
                <div class="form-group">
                    <label>Project Cover Image (JPG/PNG) *</label>
                    <input type="file" name="image" accept="image/*" required>
                </div>
                <div class="form-group">
                    <label>Project Documentation (PDF/DOCX)</label>
                    <input type="file" name="project_file" accept=".pdf,.doc,.docx,.ppt,.pptx">
                </div>
                <div class="form-group">
                    <label>Source Code (ZIP) *</label>
                    <input type="file" name="code_file" accept=".zip,.rar" required>
                </div>
            </div>

            <button type="submit" class="auth-btn">Submit Project</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>