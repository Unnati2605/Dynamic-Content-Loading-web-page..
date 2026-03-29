<?php
require_once 'config.php';
if (!isset($_SESSION['user_id'])) { http_response_code(401); die(json_encode(['error' => 'Unauthorized'])); }
$uid = $_SESSION['user_id'];
$name = $_SESSION['full_name'] ?? 'Student';

try {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM subjects WHERE user_id = :uid");
    $stmt->execute(['uid' => $uid]);
    $subjectsCount = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM notes WHERE user_id = :uid");
    $stmt->execute(['uid' => $uid]);
    $notesCount = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM results WHERE user_id = :uid");
    $stmt->execute(['uid' => $uid]);
    $resultsCount = $stmt->fetchColumn();

    echo '<h2>Dashboard Overview</h2>';
    echo '<p>Welcome back, <strong style="color: #a855f7;">' . htmlspecialchars($name) . '</strong>! Here is a quick summary of your personal academic progress.</p>';

    echo '<div class="dashboard-cards">';
    echo '  <div class="card"><h3>📚 Enrolled Subjects</h3><h1 style="font-size: 2.5rem; margin-top: 10px; color: #818cf8;">' . $subjectsCount . '</h1></div>';
    echo '  <div class="card"><h3>📝 Study Notes</h3><h1 style="font-size: 2.5rem; margin-top: 10px; color: #a855f7;">' . $notesCount . '</h1></div>';
    echo '  <div class="card"><h3>📊 Exam Results</h3><h1 style="font-size: 2.5rem; margin-top: 10px; color: #34d399;">' . $resultsCount . '</h1></div>';
    echo '</div>';
} catch (PDOException $e) {
    echo '<div class="card"><p style="color: #ef4444;">Error loading stats: ' . $e->getMessage() . '</p></div>';
}
?>
