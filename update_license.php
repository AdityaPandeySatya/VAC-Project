<?php
session_start();
require_once 'db_connect.php';

// JSON response set karna
header('Content-Type: application/json');
$received_token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (empty($received_token) || $received_token !== ($_SESSION['csrf_token'] ?? '')) {
    echo json_encode(['success' => false, 'message' => 'Hacker attempt blocked! Invalid CSRF Token.']);
    exit;
}
// 🛡️ SECURITY LEVEL 1: Sirf SuperAdmin hi client ki site band kar sakta hai!
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_role'] !== 'SuperAdmin') {
    echo json_encode(['success' => false, 'message' => 'Access Denied! Only SuperAdmin can do this.']);
    exit;
}

// Frontend se aaya hua data (JSON format mein) padho
$data = json_decode(file_get_contents("php://input"), true);
$id = isset($data['id']) ? intval($data['id']) : 0;
$status = isset($data['status']) ? $data['status'] : '';

// 🛡️ SECURITY LEVEL 2: Data validate karo
if ($id > 0 && in_array($status, ['active', 'suspended'])) {
    
    // Database mein client ka status update karo (Prepared Statement to stop hackers)
    $stmt = $conn->prepare("UPDATE client_licenses SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database update failed.']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid data received.']);
}
?>