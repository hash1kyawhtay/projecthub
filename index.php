<?php
require_once 'config.php';
include 'includes/header.php';

// Fetch Featured Projects
// Fetch Top 6 Projects by Likes
$sql = "SELECT p.*, u.name as student_name, u.avatar as student_avatar, COUNT(l.id) as like_count
        FROM projects p
        LEFT JOIN users u ON p.user_id = u.id
        LEFT JOIN likes l ON p.id = l.project_id
        GROUP BY p.id
        ORDER BY like_count DESC, p.created_at DESC
        LIMIT 6";
$stmt = $pdo->query($sql);
?>

<!-- Banner Slider (Same as V3/V2) -->
<div class="banner-container">
    <div class="banner-slider">
        <div class="slide fade">
            <div class="banner-content" style="background: linear-gradient(45deg, #2c3e50, #3498db);">
                <h2>Showcase Your Innovation</h2>
                <p>Join thousands of students.</p>
            </div>
        </div>
        <div class="slide fade">
            <div class="banner-content" style="background: linear-gradient(45deg, #8e44ad, #c0392b);">
                <h2>Weekly Hackathon</h2>
                <p>Win prizes!</p>
            </div>
        </div>
        <div class="slide fade">
            <div class="banner-content" style="background: linear-gradient(45deg, #16a085, #f39c12);">
                <h2>IOT Workshop</h2>
                <p>Learn Arduino.</p>
            </div>
        </div>
        <a class="prev" onclick="plusSlides(-1)">&#10094;</a><a class="next" onclick="plusSlides(1)">&#10095;</a>
    </div>
    <br>
    <div style="text-align:center"><span class="dot" onclick="currentSlide(1)"></span><span class="dot"
            onclick="currentSlide(2)"></span><span class="dot" onclick="currentSlide(3)"></span></div>
</div>

<div class="container" style="margin-top: 40px;">
    <h2 style="border-left: 5px solid var(--accent-color); padding-left: 15px; margin-bottom: 30px;">Featured Projects
    </h2>

    <div class="featured-grid">
        <?php while ($row = $stmt->fetch()): ?>
            <a href="project_details.php?id=<?php echo $row['id']; ?>" class="hub-card"
                style="text-decoration: none; color: inherit;">
                <div class="hub-card-image"
                    style="<?php echo $row['image'] ? "background-image: url('assets/images/" . htmlspecialchars($row['image']) . "');" : "background-color: #ddd;"; ?>">
                </div>
                <div class="hub-card-content">
                    <h3 class="hub-title"><?php echo htmlspecialchars($row['title']); ?></h3>

                    <div class="hub-meta" style="display: flex; align-items: center; gap: 6px;">
                        <?php if (!empty($row['student_name'])): ?>
                            <?php
                            $sAvatar = get_avatar_url($row['student_avatar'] ?? '');
                            if ($sAvatar): ?>
                                <img src="<?php echo $sAvatar; ?>"
                                    style="width: 20px; height: 20px; border-radius: 50%; object-fit: cover;">
                            <?php endif; ?>
                            <span class="hub-author">by
                                <strong><?php echo htmlspecialchars($row['student_name']); ?></strong></span>
                        <?php else: ?>
                            <span class="hub-author">by <strong>Admin</strong></span>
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

<script>
    let slideIndex = 1; showSlides(slideIndex);
    setInterval(function () { plusSlides(1); }, 5000);
    function plusSlides(n) { showSlides(slideIndex += n); }
    function currentSlide(n) { showSlides(slideIndex = n); }
    function showSlides(n) {
        let i; let slides = document.getElementsByClassName("slide"); let dots = document.getElementsByClassName("dot");
        if (n > slides.length) { slideIndex = 1 } if (n < 1) { slideIndex = slides.length }
        for (i = 0; i < slides.length; i++) { slides[i].style.display = "none"; }
        for (i = 0; i < dots.length; i++) { dots[i].className = dots[i].className.replace(" active-dot", ""); }
        slides[slideIndex - 1].style.display = "block"; dots[slideIndex - 1].className += " active-dot";
    }
</script>

<?php include 'includes/footer.php'; ?>