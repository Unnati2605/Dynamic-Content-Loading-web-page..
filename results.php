<?php
require_once 'config.php';
if (!isset($_SESSION['user_id'])) { http_response_code(401); die("Unauthorized"); }
$uid = $_SESSION['user_id'];

try {
    $stmt = $pdo->prepare('SELECT * FROM results WHERE user_id = :uid');
    $stmt->execute(['uid' => $uid]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo '<h2>Examination Results</h2>';
    echo '<p>Review your personal academic performance across all tracked subjects.</p>';
    
    if (count($results) > 0) {
        echo '<table class="data-table">';
        echo '  <thead><tr><th>Subject</th><th>Marks Achieved</th></tr></thead><tbody>';
        foreach ($results as $row) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars($row['subject']) . '</td>';
            echo '<td><strong>' . htmlspecialchars($row['marks']) . ' / 100</strong></td>';
            echo '</tr>';
        }
        echo '</tbody></table>';
    } else {
        echo '<div class="card"><p>No results found yet. Ask an admin to publish them!</p></div>';
    }
} catch (PDOException $e) {
    echo '<div class="card"><p style="color: #ef4444;">Error loading results: ' . $e->getMessage() . '</p></div>';
}
?>
