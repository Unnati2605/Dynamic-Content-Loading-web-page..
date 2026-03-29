<?php
require_once 'config.php';
if (!isset($_SESSION['user_id'])) { http_response_code(401); die("Unauthorized"); }
$uid = $_SESSION['user_id'];

try {
    $stmt = $pdo->prepare('SELECT * FROM notes WHERE user_id = :uid ORDER BY id DESC');
    $stmt->execute(['uid' => $uid]);
    $notes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo '<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 1rem;">';
    echo '<h2>Study Notes</h2>';
    echo '</div>';
    echo '<p>Your personal class notes and study materials.</p>';
    
    // Interactive add form (on top)
    echo '<form class="dynamic-form" data-type="note" style="margin-bottom: 2.5rem; background: rgba(255,255,255,0.03); padding: 1.5rem; border-radius: 12px; border: 1px dashed rgba(168, 85, 247, 0.5);">
            <div class="form-group" style="margin-bottom: 1rem;">
                <input type="text" name="title" required placeholder="New Note Title...">
            </div>
            <div class="form-group" style="margin-bottom: 1rem;">
                <textarea name="content" required placeholder="Start typing your note here..." rows="3"></textarea>
            </div>
            <button type="submit" class="btn" style="width: auto;">Save Note</button>
          </form>';

    if (count($notes) > 0) {
        echo '<div class="notes-grid">';
        foreach ($notes as $row) {
            echo '<div class="note-card" style="position:relative;">';
            echo '  <button class="delete-btn" data-id="' . $row['id'] . '" data-type="note" style="position: absolute; top: 1rem; right: 1rem; background: none; border: none; color: #ef4444; cursor: pointer; font-size: 1.5rem; line-height: 1; transition: transform 0.2s;" onmouseover="this.style.transform=\'scale(1.2)\'" onmouseout="this.style.transform=\'scale(1)\'" title="Delete Note">&times;</button>';
            echo '  <h3 style="padding-right: 25px;">' . htmlspecialchars($row['title']) . '</h3>';
            echo '  <p>' . nl2br(htmlspecialchars($row['content'])) . '</p>';
            echo '</div>';
        }
        echo '</div>';
    } else {
        echo '<div class="card"><p>No notes found yet.</p></div>';
    }

} catch (PDOException $e) {
    echo '<div class="card"><p style="color: #ef4444;">Error loading notes: ' . $e->getMessage() . '</p></div>';
}
?>
