<?php
session_start();
require_once 'db_connect.php';
header('Content-Type: application/json');

// 1. Security Checks
$received_token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (empty($received_token) || $received_token !== ($_SESSION['csrf_token'] ?? '')) {
    echo json_encode(["success" => false, "message" => "Security Violation"]);
    exit;
}

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// 2. Data Parse
$data = json_decode(file_get_contents('php://input'), true);
$id = intval($data['id'] ?? 0);
$type = $data['type'] ?? ''; // 'portfolio' ya 'services'

if ($id <= 0 || !in_array($type, ['portfolio', 'services'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid Request']);
    exit;
}

// 3. Toggle Logic (1 ko 0 karo, 0 ko 1)
$sql = "UPDATE $type SET is_active = NOT is_active WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Status updated!"]);
} else {
    echo json_encode(["success" => false, "message" => "Database error"]);
}

$stmt->close();
$conn->close();
?>