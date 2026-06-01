<?php
require_once '../config.php';


header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$follower_id = $_SESSION['user_id'];
$data = json_decode(file_get_contents("php://input"), true);
$following_id = $data['following_id'] ?? 0;

if (!$following_id || $follower_id == $following_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid User']);
    exit;
}

// Check if already following
$stmt = $pdo->prepare("SELECT id FROM follows WHERE follower_id = ? AND following_id = ?");
$stmt->execute([$follower_id, $following_id]);
$existing = $stmt->fetch();

if ($existing) {
    // Unfollow
    $stmt = $pdo->prepare("DELETE FROM follows WHERE follower_id = ? AND following_id = ?");
    $stmt->execute([$follower_id, $following_id]);
    $following = false;
} else {
    // Follow
    $stmt = $pdo->prepare("INSERT INTO follows (follower_id, following_id) VALUES (?, ?)");
    $stmt->execute([$follower_id, $following_id]);
    $following = true;
}

// Get new follower count for the target user
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM follows WHERE following_id = ?");
$countStmt->execute([$following_id]);
$count = $countStmt->fetchColumn();

echo json_encode(['success' => true, 'following' => $following, 'count' => $count]);
?>