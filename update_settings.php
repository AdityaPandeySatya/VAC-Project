<?php
session_start();
require_once 'db_connect.php';

header('Content-Type: application/json');

// 🛑 STRICT SECURITY CHECK
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_role'] !== 'SuperAdmin') {
    echo json_encode(['success' => false, 'message' => 'Prohibited: Only SuperAdmin can modify site settings.']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!empty($data)) {
    // 🚀 BULLETPROOF QUERY: Agar key pehle se hai toh Update karo, warna nayi bana do (Insert)
    $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
    
    foreach ($data as $key => $value) {
        $clean_value = trim($value);
        // Bind 3 parameters: Key, Value (for Insert), Value (for Update)
        $stmt->bind_param("sss", $key, $clean_value, $clean_value);
        
        if (!$stmt->execute()) {
            // Agar database me koi error aaye toh console ke liye error bhej do
            echo json_encode(['success' => false, 'message' => 'DB Error on ' . $key . ': ' . $stmt->error]);
            exit;
        }
    }
    
    $stmt->close();
    echo json_encode(['success' => true, 'message' => 'Global Settings Successfully Updated & Saved!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Form is completely empty!']);
}

$conn->close();
?>