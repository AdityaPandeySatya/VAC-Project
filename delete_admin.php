<?php
session_start();
require_once 'db_connect.php';

header('Content-Type: application/json');
$received_token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (empty($received_token) || $received_token !== ($_SESSION['csrf_token'] ?? '')) {
    echo json_encode(['success' => false, 'message' => 'Hacker attempt blocked! Invalid CSRF Token.']);
    exit;
}
// 🔒 STRICT SECURITY: Sirf SuperAdmin delete kar sakta hai
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_role'] !== 'SuperAdmin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized Access! Sirf SuperAdmin account delete kar sakta hai.']);
    exit;
}

// Frontend se aaya data read karo
$data = json_decode(file_get_contents('php://input'), true);
$target_username = trim($data['username'] ?? '');

if (empty($target_username)) {
    echo json_encode(['success' => false, 'message' => 'Username is missing!']);
    exit;
}

// 🛑 SELF-DESTRUCT PROTECTION: Khud ko delete karne se roko
if ($target_username === $_SESSION['admin_name']) {
    echo json_encode(['success' => false, 'message' => 'Bhai, tum apna khud ka SuperAdmin account delete nahi kar sakte!']);
    exit;
}

// 💥 THE DELETE QUERY (Hard Delete)
$stmt = $conn->prepare("DELETE FROM admins WHERE username = ?");
$stmt->bind_param("s", $target_username);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => "Done! Employee '{$target_username}' database se hamesha ke liye ud gaya."]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database Error: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>