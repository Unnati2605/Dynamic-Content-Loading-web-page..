<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    die("Unauthorized");
}

$userId = $_SESSION['user_id'];
$type = $_POST['type'] ?? '';
$id = $_POST['id'] ?? '';

if ($id) {
    if ($type === 'note') {
        $stmt = $pdo->prepare('DELETE FROM notes WHERE id = :id AND user_id = :uid');
        $stmt->execute(['id' => $id, 'uid' => $userId]);
    } elseif ($type === 'subject') {
        $stmt = $pdo->prepare('DELETE FROM subjects WHERE id = :id AND user_id = :uid');
        $stmt->execute(['id' => $id, 'uid' => $userId]);
    }
}

echo json_encode(['status' => 'success']);
?>
