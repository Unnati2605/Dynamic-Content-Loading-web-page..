<?php
require_once 'config.php';
// Ensure session is active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

if (isset($_SESSION['user_id'])) {
    // Session valid
    echo json_encode([
        'status' => 'logged_in',
        'full_name' => $_SESSION['full_name']
    ]);
} else {
    // Session invalid
    http_response_code(401);
    echo json_encode([
        'status' => 'unauthorized'
    ]);
}
?>
