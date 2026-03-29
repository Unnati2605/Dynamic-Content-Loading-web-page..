<?php
require_once 'config.php';
// Important: Ensure session has started (in case it wasn't started in config.php)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Request Method']);
    exit;
}

$action = $_POST['action'] ?? '';

if ($action === 'login') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        echo json_encode(['status' => 'success', 'message' => 'Login successful']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid email or password']);
    }
} elseif ($action === 'signup') {
    $fullName = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($fullName) || empty($email) || empty($password)) {
        echo json_encode(['status' => 'error', 'message' => 'All fields are required']);
        exit;
    }

    $hash = password_hash($password, PASSWORD_BCRYPT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash) VALUES (:name, :email, :hash)");
        $stmt->execute([
            'name' => $fullName,
            'email' => $email,
            'hash' => $hash
        ]);

        // Auto login after signup
        $_SESSION['user_id'] = $pdo->lastInsertId();
        $_SESSION['full_name'] = $fullName;
        
        // Add a default welcome note to show them how it works
        $noteStmt = $pdo->prepare("INSERT INTO notes (user_id, title, content) VALUES (:uid, 'Welcome Note!', 'Thank you for joining the Smart Student Dashboard. You can add more notes or courses using the forms below!')");
        $noteStmt->execute(['uid' => $_SESSION['user_id']]);

        echo json_encode(['status' => 'success', 'message' => 'Account created seamlessly']);
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { // Integrity constraint violation (email exists)
            echo json_encode(['status' => 'error', 'message' => 'Email address already registered.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Unknown action']);
}
?>
