<?php
require_once 'db.php';

$section = isset($_GET['section']) ? $_GET['section'] : 'home';

switch ($section) {
    case 'home':
        echo '<h2>Welcome to the Smart Student Dashboard</h2>';
        echo '<p>This is your central hub for all academic activities. Select an option from the sidebar to view subjects, recent notes, or your examination results. All content is loaded dynamically using the Fetch API without refreshing the page.</p>';
        echo '<div class="dashboard-cards">';
        echo '<div class="card"><h3>Dashboard Overview</h3><p>Get a quick glance at your academic progress.</p></div>';
        echo '<div class="card"><h3>Recent Updates</h3><p>No new announcements today.</p></div>';
        echo '</div>';
        break;

    case 'subjects':
        $stmt = $pdo->query('SELECT * FROM subjects');
        $subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo '<h2>My Subjects</h2>';
        if (count($subjects) > 0) {
            echo '<ul class="data-list">';
            foreach ($subjects as $row) {
                echo '<li><div class="icon">📚</div><div class="text">' . htmlspecialchars($row['name']) . '</div></li>';
            }
            echo '</ul>';
        } else {
            echo '<p>No subjects found.</p>';
        }
        break;

    case 'notes':
        $stmt = $pdo->query('SELECT * FROM notes');
        $notes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo '<h2>Study Notes</h2>';
        if (count($notes) > 0) {
            echo '<div class="notes-grid">';
            foreach ($notes as $row) {
                echo '<div class="note-card">';
                echo '<h3>' . htmlspecialchars($row['title']) . '</h3>';
                echo '<p>' . nl2br(htmlspecialchars($row['content'])) . '</p>';
                echo '</div>';
            }
            echo '</div>';
        } else {
            echo '<p>No notes found.</p>';
        }
        break;

    case 'results':
        $stmt = $pdo->query('SELECT * FROM results');
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo '<h2>Examination Results</h2>';
        if (count($results) > 0) {
            echo '<table class="data-table">';
            echo '<thead><tr><th>Subject</th><th>Marks</th></tr></thead>';
            echo '<tbody>';
            foreach ($results as $row) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars($row['subject']) . '</td>';
                echo '<td><strong>' . htmlspecialchars($row['marks']) . '</strong></td>';
                echo '</tr>';
            }
            echo '</tbody>';
            echo '</table>';
        } else {
            echo '<p>No results found.</p>';
        }
        break;

    case 'contact':
        echo '<h2>Contact Administration</h2>';
        echo '<p>Need help? Use the form below to contact the school administration.</p>';
        echo '<form id="contact-form" onsubmit="event.preventDefault(); alert(\'Message sent successfully!\');">';
        echo '<div class="form-group"><label>Name</label><input type="text" required placeholder="Your Name"></div>';
        echo '<div class="form-group"><label>Email</label><input type="email" required placeholder="Your Email"></div>';
        echo '<div class="form-group"><label>Message</label><textarea required placeholder="How can we help you?" rows="4"></textarea></div>';
        echo '<button type="submit" class="btn">Send Message</button>';
        echo '</form>';
        break;

    default:
        echo '<h2>Error 404</h2><p>Content not found.</p>';
        break;
}
?>
