<?php
// AVANSA DIGITAL - SECURE API ENDPOINT
require_once 'db_connect.php';

header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *"); 

// 🛡️ SECURITY LAYER 1: The Secret Handshake (Custom Header Check)
$secret_handshake = "AVANSA_GHOST_PROTOCOL_9988"; // Ye code kisi ko mat batana
$received_handshake = isset($_SERVER['HTTP_X_AVANSA_AUTH']) ? $_SERVER['HTTP_X_AVANSA_AUTH'] : '';

if ($received_handshake !== $secret_handshake) {
    // Hacker ko fake response do taaki wo confuse rahe
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Forbidden Access']);
    exit;
}

// 🛡️ SECURITY LAYER 2: API Key Validation
$api_key = $_GET['api_key'] ?? '';
if(empty($api_key)) { 
    echo json_encode(['status' => 'error']); 
    exit; 
}

$stmt = $conn->prepare("SELECT status FROM client_licenses WHERE api_key = ?");
$stmt->bind_param("s", $api_key);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows > 0) {
    $row = $res->fetch_assoc();
    echo json_encode(['status' => $row['status']]); 
} else {
    echo json_encode(['status' => 'suspended']); 
}
$stmt->close();
?>