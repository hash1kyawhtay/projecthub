<?php
require_once 'config.php';

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $project_id = $_POST['project_id'];
    $user_id = $_SESSION['user_id'];

    // Verify ownership and delete
    $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ? AND user_id = ?");
    if ($stmt->execute([$project_id, $user_id])) {
        // Ideally we should delete the files too, but for now we just remove the implementation entry
        header("Location: profile.php?msg=deleted");
    } else {
        header("Location: profile.php?error=failed");
    }
} else {
    header("Location: profile.php");
}
?>
