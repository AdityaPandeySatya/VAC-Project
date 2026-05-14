<?php
session_start();
require_once 'db_connect.php';

header('Content-Type: application/json');
$received_token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (empty($received_token) || $received_token !== ($_SESSION['csrf_token'] ?? '')) {
    echo json_encode(['success' => false, 'message' => 'Hacker attempt blocked! Invalid CSRF Token.']);
    exit;
}
// 1. LOGIN CHECK
if (!isset($_SESSION['admin_logged_in'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized Access']);
    exit;
}

$current_user = $_SESSION['admin_name']; // Jo login hai
$current_role = $_SESSION['admin_role']; // Uska role

$data = json_decode(file_get_contents('php://input'), true);
$new_password = trim($data['new_password'] ?? '');

// Agar frontend se username khali aaya hai, toh matlab wo khud ka password badal raha hai
$target_username = trim($data['target_username'] ?? '');
if ($target_username === '') {
    $target_username = $current_user; 
}

if (strlen($new_password) < 6) {
    echo json_encode(['success' => false, 'message' => 'Password thoda strong rakh bhai, kam se kam 6 characters!']);
    exit;
}

// ==========================================
// 2. STRICT PERMISSION MATRIX (RBAC)
// ==========================================
$is_authorized = false;

if ($target_username === $current_user) {
    // RULE 1: Koi bhi apna khud ka password badal sakta hai
    $is_authorized = true;
} else {
    // RULE 2: Agar kisi aur ka badalna hai, toh pehle uska 'role' check karo
    $stmt_check = $conn->prepare("SELECT role FROM admins WHERE username = ?");
    $stmt_check->bind_param("s", $target_username);
    $stmt_check->execute();
    $result = $stmt_check->get_result();

    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => "Error: User '{$target_username}' database mein nahi mila!"]);
        exit;
    }

    $target_row = $result->fetch_assoc();
    $target_role = $target_row['role'];
    $stmt_check->close();

    // Permissions check
    if ($current_role === 'SuperAdmin') {
        $is_authorized = true; // SuperAdmin can change anyone
    } elseif ($current_role === 'Manager' && $target_role === 'Editor') {
        $is_authorized = true; // Manager can only change Editor
    } else {
        $is_authorized = false; // Baki sab Blocked
    }
}

if (!$is_authorized) {
    echo json_encode(['success' => false, 'message' => "Permission Denied! Tum ({$current_role}) is user ({$target_username}) ka password nahi badal sakte."]);
    exit;
}

// ==========================================
// 3. DATABASE UPDATE
// ==========================================
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE admins SET password_hash = ? WHERE username = ?");

if ($stmt === false) {
    echo json_encode(['success' => false, 'message' => 'SQL Error: ' . $conn->error]);
    exit;
}

$stmt->bind_param("ss", $hashed_password, $target_username);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => "Success! Password for '{$target_username}' ekdum safely update ho gaya."]);
} else {
    echo json_encode(['success' => false, 'message' => 'Update Error: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>