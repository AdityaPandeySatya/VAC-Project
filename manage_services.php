<?php
session_start();
require_once 'db_connect.php';

header('Content-Type: application/json');

// 🛑 STRICT SECURITY CHECK: Sirf SuperAdmin entry
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_role'] !== 'SuperAdmin') {
    echo json_encode(['success' => false, 'message' => 'Prohibited: Only SuperAdmin can modify services.']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$action = $data['action'] ?? '';

if ($action === 'add') {
    $icon = trim($data['icon'] ?? '');
    $title = trim($data['title'] ?? '');
    $desc = trim($data['desc'] ?? '');

    if (empty($title) || empty($desc) || empty($icon)) {
        echo json_encode(['success' => false, 'message' => 'Icon, Title, and Description are required!']);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO services (icon_class, title, description) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $icon, $title, $desc);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Service successfully added to website!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error.']);
    }
    $stmt->close();

} elseif ($action === 'delete') {
    $id = $data['id'] ?? 0;
    
    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM services WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Service permanently deleted.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete service.']);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid Service ID.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action request.']);
}

$conn->close();
?>