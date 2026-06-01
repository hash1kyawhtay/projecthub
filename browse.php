<?php
require_once 'config.php';
include 'includes/header.php';

// Params
$category = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';
$year = $_GET['year'] ?? '';
$language = $_GET['language'] ?? '';
$difficulty = $_GET['difficulty'] ?? '';

// Build Query
$sql = "SELECT p.*, u.name as student_name 
        FROM projects p 
        LEFT JOIN users u ON p.user_id = u.id 
        WHERE 1=1";
$params = [];

if (!empty($category)) {
    $sql .= " AND category = ?";
    $params[] = $category;
}

if (!empty($search)) {
    $sql .= " AND (title LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($year)) {
    $sql .= " AND project_year = ?";
    $params[] = $year;
}

if (!empty($language)) {
    $sql .= " AND language = ?";
    $params[] = $language;
}

if (!empty($difficulty)) {
    $sql .= " AND difficulty = ?";
    $params[] = $difficulty;
}

$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
?>

<div class="category-bar-wrapper">
    <div class="container" style="padding: 0;">
        <div class="category-bar">
            <!-- Same category links -->
            <a href="browse.php" class="cat-item <?php echo $category == '' ? 'active' : ''; ?>"><span
                    class="cat-icon">⊞</span>All Categories</a>
            <a href="browse.php?category=POS" class="cat-item <?php echo $category == 'POS' ? 'active' : ''; ?>"><span
                    class="cat-icon">🖥️</span>POS</a>
            <a href="browse.php?category=Ecommerce"
                class="cat-item <?php echo $category == 'Ecommerce' ? 'active' : ''; ?>"><span
                    class="cat-icon">🛒</span>Ecommerce</a>
            <a href="browse.php?category=Social Media"
                class="cat-item <?php echo $category == 'Social Media' ? 'active' : ''; ?>"><span
                    class="cat-icon">📱</span>Social</a>
            <a href="browse.php?category=Portal Websites"
                class="cat-item <?php echo $category == 'Portal Websites' ? 'active' : ''; ?>"><span
                    class="cat-icon">🌐</span>Portal</a>
            <a href="browse.php?category=Educational Websites"
                class="cat-item <?php echo $category == 'Educational Websites' ? 'active' : ''; ?>"><span
                    class="cat-icon">🎓</span>Educational</a>
            <a href="browse.php?category=Non-profit Websites"
                class="cat-item <?php echo $category == 'Non-profit Websites' ? 'active' : ''; ?>"><span
                    class="cat-icon">🤝</span>Non-profit</a>
        </div>
    </div>
</div>

<div class="container">
    <!-- Filter Bar (same as V3) -->
    <form method="GET" action="browse.php" class="filter-bar">
        <?php if ($category): ?><input type="hidden" name="category"
                value="<?php echo htmlspecialchars($category); ?>"><?php endif; ?>
        <div class="search-container"><input type="text" name="search" class="search-input"
                placeholder="What do you want to make?" value="<?php echo htmlspecialchars($search); ?>"></div>
        <div class="filter-group"><select name="year" class="filter-select" onchange="this.form.submit()">
                <option value="">Any Year</option>
                <option value="1">1st Year</option>
                <option value="2">2nd Year</option>
                <option value="3">3rd Year</option>
                <option value="4">4th Year</option>
                <option value="5">5th Year</option>
            </select></div>
        <div class="filter-group"><select name="language" class="filter-select" onchange="this.form.submit()">
                <option value="">Any Language</option>
                <option value="PHP">PHP</option>
                <option value="Java">Java</option>
                <option value="Python">Python</option>
            </select></div>
        <div class="filter-group"><select name="difficulty" class="filter-select" onchange="this.form.submit()">
                <option value="">Any Difficulty</option>
                <option value="Easy">Easy</option>
                <option value="Intermediate">Intermediate</option>
                <option value="Advanced">Advanced</option>
            </select></div>
    </form>

    <!-- Results Grid -->
    <div class="browse-grid">
        <?php while ($row = $stmt->fetch()): ?>
            <!-- WRAPPER ANCHOR TAG -->
            <a href="project_details.php?id=<?php echo $row['id']; ?>" class="hub-card"
                style="text-decoration: none; color: inherit;">
                <div class="hub-card-image"
                    style="<?php echo $row['image'] ? "background-image: url('assets/images/" . htmlspecialchars($row['image']) . "');" : "background-color: #ddd;"; ?>">
                </div>
                <div class="hub-card-content">
                    <h3 class="hub-title"><?php echo htmlspecialchars($row['title']); ?></h3>

                    <div class="hub-meta">
                        <?php if (!empty($row['student_name'])): ?>
                            <span class="hub-author">by
                                <strong><?php echo htmlspecialchars($row['student_name']); ?></strong></span>
                        <?php else: ?>
                            <span class="hub-author">by <strong>Admin</strong></span>
                        <?php endif; ?>
                    </div>

                    <div style="font-size: 0.8rem; color: #666; margin-bottom: 10px;">
                        <?php if ($row['language']): ?> <span
                                style="background: #e1f5fe; padding: 2px 6px; border-radius: 4px; color: #0277bd;"><?php echo htmlspecialchars($row['language']); ?></span>
                        <?php endif; ?>
                        <?php if ($row['difficulty']): ?> ∙ <?php echo htmlspecialchars($row['difficulty']); ?>
                        <?php endif; ?>
                    </div>

                    <div class="hub-footer">
                        <span class="hub-category"><?php echo htmlspecialchars($row['category']); ?></span>
                        <span class="hub-stats"><span>👁️ <?php echo $row['views']; ?></span></span>
                    </div>
                </div>
            </a>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>