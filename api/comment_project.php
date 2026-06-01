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
$comment = trim($data['comment'] ?? '');

if (!$project_id || empty($comment)) {
    echo json_encode(['success' => false, 'message' => 'Invalid Input']);
    exit;
}

$stmt = $pdo->prepare("INSERT INTO comments (user_id, project_id, comment) VALUES (?, ?, ?)");
if ($stmt->execute([$user_id, $project_id, $comment])) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database Error']);
}
?>