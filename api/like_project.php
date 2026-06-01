<?php
require_once '../config.php';


header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];
$data = json_decode(file_get_contents("php://input"), true);
$project_id = $data['project_id'] ?? 0;

if (!$project_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid Project ID']);
    exit;
}

// Check if already liked
try {
    $stmt = $pdo->prepare("SELECT id FROM likes WHERE user_id = ? AND project_id = ?");
    $stmt->execute([$user_id, $project_id]);
    $existing = $stmt->fetch();

    if ($existing) {
        // Unlike
        $stmt = $pdo->prepare("DELETE FROM likes WHERE user_id = ? AND project_id = ?");
        $stmt->execute([$user_id, $project_id]);
        $liked = false;
    } else {
        // Like
        $stmt = $pdo->prepare("INSERT INTO likes (user_id, project_id) VALUES (?, ?)");
        $stmt->execute([$user_id, $project_id]);
        $liked = true;
    }

    // Get new count
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM likes WHERE project_id = ?");
    $countStmt->execute([$project_id]);
    $count = $countStmt->fetchColumn();

    echo json_encode(['success' => true, 'liked' => $liked, 'count' => $count]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database Error: ' . $e->getMessage()]);
}
?>