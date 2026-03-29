<?php
require_once 'config.php';
if (!isset($_SESSION['user_id'])) { http_response_code(401); die("Unauthorized"); }
$uid = $_SESSION['user_id'];

try {
    $stmt = $pdo->prepare('SELECT * FROM subjects WHERE user_id = :uid');
    $stmt->execute(['uid' => $uid]);
    $subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo '<h2>My Subjects</h2>';
    echo '<p>List of all subjects you are currently enrolled in.</p>';
    
    if (count($subjects) > 0) {
        echo '<ul class="data-list">';
        foreach ($subjects as $row) {
            echo '<li><div class="icon">📘</div><div class="text">' . htmlspecialchars($row['name']) . '</div></li>';
        }
        echo '</ul>';
    } else {
        echo '<div class="card" style="margin-bottom: 2rem;"><p>No subjects found. Add a course below!</p></div>';
    }

    // Interactive add form
    echo '<hr style="border-top:1px solid rgba(255,255,255,0.1); margin: 3rem 0 2rem 0;">';
    echo '<h3>Add a New Course</h3>';
    echo '<form class="dynamic-form" data-type="subject" style="max-width: 500px; margin-top: 1rem;">
            <div class="form-group">
                <input type="text" name="name" required placeholder="Ex: Advanced Mathematics">
            </div>
            <button type="submit" class="btn">Add Course</button>
          </form>';

} catch (PDOException $e) {
    echo '<div class="card"><p style="color: #ef4444;">Error loading subjects: ' . $e->getMessage() . '</p></div>';
}
?>
