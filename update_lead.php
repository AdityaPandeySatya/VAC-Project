<?php
session_start();
require_once 'db_connect.php';

header('Content-Type: application/json');

// 1. CSRF Security Check (Universal Header)
$received_token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (empty($received_token) || $received_token !== ($_SESSION['csrf_token'] ?? '')) {
    echo json_encode(["success" => false, "message" => "Security Violation: CSRF Token Mismatch!"]);
    exit;
}

// 2. Authorization Check
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized Access']);
    exit;
}

// 3. Data Receive & Validation
$data = json_decode(file_get_contents('php://input'), true);
$lead_id = intval($data['id'] ?? 0);
$action  = $data['action'] ?? '';
$role    = $_SESSION['admin_role'] ?? 'Editor'; // Database roles: SuperAdmin, Manager, Editor

if ($lead_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid Lead ID']);
    exit;
}

$success = false;
$msg = "";

// 4. Action Logic (Based on your SQL structure)
if ($action === 'toggle_contact') {
    $stmt = $conn->prepare("UPDATE leads SET contacted = NOT contacted WHERE id = ?");
    $stmt->bind_param("i", $lead_id);
    $success = $stmt->execute();
    $msg = "Status updated!";
} 
elseif ($action === 'request_delete' && $role === 'Manager') {
    $stmt = $conn->prepare("UPDATE leads SET deletion_requested = 1 WHERE id = ?");
    $stmt->bind_param("i", $lead_id);
    $success = $stmt->execute();
    $msg = "Hide request sent to SuperAdmin.";
} 
elseif ($action === 'hide_lead' && $role === 'SuperAdmin') {
    // Confirm Delete Logic
    $stmt = $conn->prepare("UPDATE leads SET is_hidden = 1, deletion_requested = 0 WHERE id = ?");
    $stmt->bind_param("i", $lead_id);
    $success = $stmt->execute();
    $msg = "Lead archived successfully.";
}
elseif ($action === 'reject_delete' && $role === 'SuperAdmin') {
    // REJECT LOGIC (Yeh missing tha): deletion_requested ko wapas 0 kar do
    $stmt = $conn->prepare("UPDATE leads SET deletion_requested = 0 WHERE id = ?");
    $stmt->bind_param("i", $lead_id);
    $success = $stmt->execute();
    $msg = "Hide request rejected successfully.";
}

// 5. Final Response
if ($success) {
    echo json_encode(["success" => true, "message" => $msg]);
} else {
    // Agar yahan aata hai toh matlab Action ya Role match nahi hua
    echo json_encode(["success" => false, "message" => "Action failed or unauthorized role ($role)."]);
}

$stmt->close();
$conn->close();
?>