<?php
require_once 'config.php';
include 'includes/header.php';

$id = $_GET['id'] ?? 0;
$current_user_id = $_SESSION['user_id'] ?? 0;

// Fetch Project + User Info
// Increment View Count
$updateViews = $pdo->prepare("UPDATE projects SET views = views + 1 WHERE id = ?");
$updateViews->execute([$id]);

$stmt = $pdo->prepare("SELECT p.*, u.name as student_name, u.major, u.year as student_year, u.id as owner_id, u.avatar
                       FROM projects p 
                       LEFT JOIN users u ON p.user_id = u.id 
                       WHERE p.id = ?");
$stmt->execute([$id]);
$project = $stmt->fetch();

if (!$project) {
    die("<div class='container'><p>Project not found.</p></div>");
}

// Fetch Likes Count
$likeStmt = $pdo->prepare("SELECT COUNT(*) FROM likes WHERE project_id = ?");
$likeStmt->execute([$id]);
$likeCount = $likeStmt->fetchColumn();

// Check if current user liked
$isLiked = false;
if ($current_user_id) {
    $checkLike = $pdo->prepare("SELECT id FROM likes WHERE user_id = ? AND project_id = ?");
    $checkLike->execute([$current_user_id, $id]);
    if ($checkLike->fetch())
        $isLiked = true;
}

// Fetch Comments
$commentStmt = $pdo->prepare("SELECT c.*, u.name, u.avatar FROM comments c JOIN users u ON c.user_id = u.id WHERE c.project_id = ? ORDER BY c.created_at DESC");
$commentStmt->execute([$id]);
$comments = $commentStmt->fetchAll();

// Fetch Contributors (From 'contributors' column - IDs stored as 1,2,3)
$contributors = [];
if (!empty($project['contributors'])) {
    $contrib_ids = explode(',', $project['contributors']);
    // Clean IDs (integers only)
    $contrib_ids = array_filter($contrib_ids, 'is_numeric');

    if (!empty($contrib_ids)) {
        $placeholders = str_repeat('?,', count($contrib_ids) - 1) . '?';
        $userStmt = $pdo->prepare("SELECT id, name, avatar FROM users WHERE id IN ($placeholders)");
        $userStmt->execute($contrib_ids);
        $contributors = $userStmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

// Check Follow Status
$isFollowing = false;
if ($current_user_id && $project['owner_id'] != $current_user_id) {
    $checkFollow = $pdo->prepare("SELECT id FROM follows WHERE follower_id = ? AND following_id = ?");
    $checkFollow->execute([$current_user_id, $project['owner_id']]);
    if ($checkFollow->fetch())
        $isFollowing = true;
}
?>

<div class="project-header">
    <div class="container">
        <div style="display:flex; justify-content:space-between; align-items:flex-start;">
            <div>
                <h1><?php echo htmlspecialchars($project['title']); ?></h1>
                <p class="subtitle"><?php echo htmlspecialchars($project['intro'] ?? $project['description']); ?></p>
                <div class="header-meta">
                    <?php echo date('M d, Y', strtotime($project['created_at'])); ?>
                    <span class="sep">•</span>
                    <a href="profile.php?id=<?php echo $project['owner_id']; ?>"
                        style="text-decoration:none; color:inherit;"><?php echo htmlspecialchars($project['student_name'] ?? 'Admin'); ?></a>
                    <span class="sep">•</span>
                    <?php echo htmlspecialchars($project['category']); ?>
                    <?php if ($project['difficulty']): ?> <span class="sep">•</span>
                        <?php echo htmlspecialchars($project['difficulty']); ?><?php endif; ?>
                </div>
            </div>

            <button id="likeBtn" class="download-btn"
                style="background: <?php echo $isLiked ? '#ffcdd2' : 'white'; ?>; color: <?php echo $isLiked ? '#c62828' : '#333'; ?>; border-color: <?php echo $isLiked ? '#e57373' : '#ddd'; ?>;">
                ❤️ <span id="likeCount"><?php echo $likeCount; ?></span> Likes
            </button>
        </div>
    </div>
</div>

<div class="container page-layout">

    <!-- Left Column: Main Content -->
    <div class="main-column">

        <?php if ($project['image']): ?>
            <img src="assets/images/<?php echo htmlspecialchars($project['image']); ?>" alt="Project Image"
                class="main-image">
        <?php endif; ?>

        <div id="intro" class="section">
            <h2>Intro</h2>
            <p><?php echo nl2br(htmlspecialchars($project['intro'] ?? '')); ?></p>
        </div>

        <div id="tech" class="section">
            <h2>Languages & Technology</h2>
            <div class="tags">
                <?php if ($project['language']): ?>
                    <span class="tag technology"><?php echo htmlspecialchars($project['language']); ?></span>
                <?php endif; ?>
                <?php
                if ($project['tech_stack']) {
                    $techs = explode(',', $project['tech_stack']);
                    foreach ($techs as $tech)
                        echo "<span class='tag technology'>" . htmlspecialchars(trim($tech)) . "</span>";
                }
                ?>
            </div>
        </div>

        <div id="tools" class="section">
            <h2>Apps & Tools</h2>
            <div class="tags">
                <?php
                if ($project['tools']) {
                    $tools = explode(',', $project['tools']);
                    foreach ($tools as $tool)
                        echo "<span class='tag tool'>" . htmlspecialchars(trim($tool)) . "</span>";
                } else {
                    echo "<p>No specific tools listed.</p>";
                }
                ?>
            </div>
        </div>

        <div id="description" class="section">
            <h2>Project Description</h2>
            <p><?php echo nl2br(htmlspecialchars($project['description'])); ?></p>
        </div>

        <div id="files" class="section">
            <h2>Project Files</h2>
            <?php if ($project['project_file']): ?>
                <a href="assets/files/<?php echo htmlspecialchars($project['project_file']); ?>" class="download-btn"
                    download>
                    📄 Download Documentation (<?php echo pathinfo($project['project_file'], PATHINFO_EXTENSION); ?>)
                </a>
            <?php else: ?>
                <p>No documentation uploaded.</p>
            <?php endif; ?>
        </div>

        <div id="code" class="section">
            <h2>Code</h2>
            <?php if ($project['code_file']): ?>
                <a href="assets/files/<?php echo htmlspecialchars($project['code_file']); ?>" class="download-btn code-btn"
                    download>
                    💻 Download Source Code (ZIP)
                </a>
            <?php else: ?>
                <p>Source code not available for download.</p>
            <?php endif; ?>
        </div>

        <div id="contributors" class="section">
            <h2>Contributors</h2>
            <?php if (count($contributors) > 0): ?>
                <div style="display: flex; flex-wrap: wrap; gap: 15px;">
                    <?php foreach ($contributors as $contributor): ?>
                        <a href="profile.php?id=<?php echo $contributor['id']; ?>" class="contributor-card"
                            style="display: flex; align-items: center; gap: 10px; text-decoration: none; color: #333; background: #f9f9f9; padding: 10px; border-radius: 30px; border: 1px solid #eee; transition: 0.2s;">
                            <?php
                            $cAvatar = get_avatar_url($contributor['avatar'] ?? '');
                            if ($cAvatar): ?>
                                <img src="<?php echo $cAvatar; ?>" class="avatar-small"
                                    style="width: 35px; height: 35px; border-radius: 50%; object-fit: cover;">
                            <?php else: ?>
                                <div class="avatar-small"
                                    style="width: 35px; height: 35px; background: var(--arduino-teal); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 0.9rem;">
                                    <?php echo strtoupper(substr($contributor['name'], 0, 1)); ?>
                                </div>
                            <?php endif; ?>
                            <span style="font-weight: 500; font-size: 0.95rem; padding-right: 5px;">
                                <?php echo htmlspecialchars($contributor['name']); ?>
                            </span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>No additional contributors listed.</p>
            <?php endif; ?>
        </div>

        <!-- COMMENTS SECTION -->
        <div id="comments" class="section">
            <h2>Comments</h2>

            <?php if ($current_user_id): ?>
                <div style="margin-bottom: 20px;">
                    <textarea id="commentInput" placeholder="Add a comment..."
                        style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px; margin-bottom:10px;"></textarea>
                    <button id="postCommentBtn" class="auth-btn" style="width:auto; padding:8px 15px;">Post Comment</button>
                </div>
            <?php else: ?>
                <p><a href="login.php">Login</a> to post comments.</p>
            <?php endif; ?>

            <div id="commentsList">
                <?php foreach ($comments as $c): ?>
                    <div class="comment-item" style="border-bottom:1px solid #eee; padding: 10px 0;">
                        <div
                            style="font-weight:bold; color:#333; margin-bottom:3px; display:flex; align-items:center; gap:8px;">
                            <?php
                            $comAvatar = get_avatar_url($c['avatar'] ?? '');
                            if ($comAvatar): ?>
                                <img src="<?php echo $comAvatar; ?>"
                                    style="width:24px; height:24px; border-radius:50%; object-fit:cover;">
                            <?php else: ?>
                                <div
                                    style="width:24px; height:24px; background:#ddd; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:0.7rem;">
                                    <?php echo strtoupper(substr($c['name'], 0, 1)); ?>
                                </div>
                            <?php endif; ?>
                            <?php echo htmlspecialchars($c['name']); ?> <span
                                style="font-weight:normal; font-size:0.8rem; color:#888;">•
                                <?php echo date('M d, Y h:i A', strtotime($c['created_at'])); ?></span>
                        </div>
                        <div style="color:#555;"><?php echo nl2br(htmlspecialchars($c['comment'])); ?></div>
                    </div>
                <?php endforeach; ?>
                <?php if (count($comments) == 0): ?>
                    <p style="color:#888;">No comments yet.</p>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <!-- Right Column: Sidebar -->
    <div class="sidebar-column">

        <!-- Profile Card -->
        <div class="sidebar-widget profile-widget">
            <div class="profile-header">
                <?php
                $ownerAvatar = get_avatar_url($project['avatar'] ?? '');
                if ($ownerAvatar): ?>
                    <img src="<?php echo $ownerAvatar; ?>" class="avatar-circle" style="object-fit:cover;">
                <?php else: ?>
                    <div class="avatar-circle"><?php echo strtoupper(substr($project['student_name'] ?? 'A', 0, 1)); ?>
                    </div>
                <?php endif; ?>
                <div class="profile-info">
                    <h4><a href="profile.php?id=<?php echo $project['owner_id']; ?>"
                            style="text-decoration:none; color:inherit;"><?php echo htmlspecialchars($project['student_name'] ?? 'Admin'); ?></a>
                    </h4>
                    <?php if (isset($project['student_year'])): ?>
                        <p><?php echo $project['student_year']; ?>th Year, <?php echo $project['major']; ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php if ($current_user_id != $project['owner_id']): ?>
                <button id="followBtn" class="follow-btn"
                    style="background: <?php echo $isFollowing ? 'var(--arduino-teal)' : 'white'; ?>; color: <?php echo $isFollowing ? 'white' : 'var(--arduino-teal)'; ?>;">
                    <?php echo $isFollowing ? 'Following' : 'Follow'; ?>
                </button>
            <?php endif; ?>
        </div>

        <!-- Table of Contents -->
        <div class="sidebar-widget toc-widget">
            <div class="toc-header">Table of contents</div>
            <ul class="toc-list">
                <li><a href="#intro">Intro</a></li>
                <li><a href="#tech">Languages and Technology</a></li>
                <li><a href="#tools">Apps and tools</a></li>
                <li><a href="#description">Project description</a></li>
                <li><a href="#files">Project files</a></li>
                <li><a href="#code">Code</a></li>
                <li><a href="#contributors">Contributors</a></li>
                <li><a href="#comments">Comments</a></li>
            </ul>
        </div>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const projectId = <?php echo $id; ?>;
        const userId = <?php echo $current_user_id; ?>;
        const ownerId = <?php echo $project['owner_id'] ?? 0; ?>;

        // Like Functionality
        const likeBtn = document.getElementById('likeBtn');
        if (likeBtn) {
            likeBtn.addEventListener('click', function () {
                if (!userId) { window.location.href = 'login.php'; return; }

                fetch('api/like_project.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ project_id: projectId })
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            document.getElementById('likeCount').innerText = data.count;
                            if (data.liked) {
                                likeBtn.style.background = '#ffcdd2';
                                likeBtn.style.color = '#c62828';
                                likeBtn.style.borderColor = '#e57373';
                            } else {
                                likeBtn.style.background = 'white';
                                likeBtn.style.color = '#333';
                                likeBtn.style.borderColor = '#ddd';
                            }
                        } else {
                            console.error('Like failed:', data.message);
                            alert('Like failed: ' + (data.message || 'Unknown error'));
                        }
                    })
                    .catch(error => {
                        console.error('Error liking project:', error);
                        alert('Error liking project. Check console for details.');
                    });
            });
        }

        // Follow Functionality
        const followBtn = document.getElementById('followBtn');
        if (followBtn) {
            followBtn.addEventListener('click', function () {
                if (!userId) { window.location.href = 'login.php'; return; }

                fetch('api/follow_user.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ following_id: ownerId })
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            if (data.following) {
                                followBtn.innerText = 'Following';
                                followBtn.style.background = 'var(--arduino-teal)';
                                followBtn.style.color = 'white';
                            } else {
                                followBtn.innerText = 'Follow';
                                followBtn.style.background = 'white';
                                followBtn.style.color = 'var(--arduino-teal)';
                            }
                        }
                    });
            });
        }

        // Comment Functionality
        const postCommentBtn = document.getElementById('postCommentBtn');
        if (postCommentBtn) {
            postCommentBtn.addEventListener('click', function () {
                const comment = document.getElementById('commentInput').value;
                if (!comment.trim()) return;

                fetch('api/comment_project.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ project_id: projectId, comment: comment })
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            location.reload(); // Reload to show new comment
                        }
                    });
            });
        }
    });
</script>

<?php
function time_elapsed_string($datetime, $full = false)
{
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $days = $diff->d;
    $weeks = floor($days / 7);
    $days -= $weeks * 7;

    $string = array(
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'minute',
        's' => 'second',
    );

    foreach ($string as $k => &$v) {
        if ($k == 'w' && $weeks > 0) {
            $v = $weeks . ' ' . $v . ($weeks > 1 ? 's' : '');
        } elseif ($k == 'd' && $days > 0) {
            $v = $days . ' ' . $v . ($days > 1 ? 's' : '');
        } elseif ($k != 'w' && $k != 'd' && isset($diff->$k) && $diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full)
        $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' ago' : 'just now';
}

include 'includes/footer.php';
?>