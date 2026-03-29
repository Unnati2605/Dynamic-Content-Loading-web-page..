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

if ($type === 'note') {
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    if($title && $content) {
        $stmt = $pdo->prepare('INSERT INTO notes (user_id, title, content) VALUES (:uid, :title, :content)');
        $stmt->execute(['uid' => $userId, 'title' => $title, 'content' => $content]);
    }
} elseif ($type === 'subject') {
    $name = $_POST['name'] ?? '';
    if($name) {
        $stmt = $pdo->prepare('INSERT INTO subjects (user_id, name) VALUES (:uid, :name)');
        $stmt->execute(['uid' => $userId, 'name' => $name]);
    }
}

// Simple success response to trigger JS reload
echo json_encode(['status' => 'success']);
?>
