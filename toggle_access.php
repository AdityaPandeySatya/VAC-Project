<?php
session_start();
require_once 'db_connect.php';

header('Content-Type: application/json');

// 1. 🟢 LOGIN CHECK: Ab SuperAdmin aur Manager dono API access kar sakte hain
if (!isset($_SESSION['admin_logged_in']) || ($_SESSION['admin_role'] !== 'SuperAdmin' && $_SESSION['admin_role'] !== 'Manager')) {
    echo json_encode(['success' => false, 'message' => 'Prohibited: Only Admins and Managers can manage access.']);
    exit;
}

$current_user = $_SESSION['admin_name'];
$current_role = $_SESSION['admin_role'];

$data = json_decode(file_get_contents('php://input'), true);
$target_user = trim($data['username'] ?? '');
$new_status = isset($data['status']) ? (int)$data['status'] : 1;

if (empty($target_user)) {
    echo json_encode(['success' => false, 'message' => 'Username daalna zaroori hai!']);
    exit;
}

// 🛑 Khud ko block karne se rokna
if ($target_user === $current_user) {
    echo json_encode(['success' => false, 'message' => 'Bhai, khud ka account thodi suspend karega!']);
    exit;
}

// ==========================================
// 2. 🛡️ STRICT PERMISSION MATRIX (RBAC)
// ==========================================
// Pehle check karo jisko block karna hai, uska role kya hai?
$stmt_check = $conn->prepare("SELECT role FROM admins WHERE username = ?");
$stmt_check->bind_param("s", $target_user);
$stmt_check->execute();
$result = $stmt_check->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => "Error: User '{$target_user}' database mein nahi mila!"]);
    exit;
}

$target_row = $result->fetch_assoc();
$target_role = $target_row['role'];
$stmt_check->close();

$is_authorized = false;

// 🧠 Asli Dimaag Yahan Hai:
if ($current_role === 'SuperAdmin') {
    $is_authorized = true; // SuperAdmin kisi ko bhi block kar sakta hai
} elseif ($current_role === 'Manager' && $target_role === 'Editor') {
    $is_authorized = true; // Manager SIRF Editor ko block kar sakta hai
}

if (!$is_authorized) {
    // Agar Manager ne kisi Manager ya SuperAdmin ka naam daala, toh laat marke bahar nikalo
    echo json_encode(['success' => false, 'message' => "Permission Denied! Tum ({$current_role}) kisi '{$target_role}' ko suspend nahi kar sakte."]);
    exit;
}

// ==========================================
// 3. DATABASE UPDATE
// ==========================================
$stmt = $conn->prepare("UPDATE admins SET is_active = ? WHERE username = ?");
$stmt->bind_param("is", $new_status, $target_user);

if ($stmt->execute()) {
    $action = $new_status == 1 ? "Activated 🟢" : "Suspended 🔴";
    echo json_encode(['success' => true, 'message' => "Success! Account '{$target_user}' has been {$action}."]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>