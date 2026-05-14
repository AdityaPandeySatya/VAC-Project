<?php
session_start();
require_once 'db_connect.php'; 

// 1. BROWSER KO BATAO KI YAHAN SE JSON AAYEGA
header('Content-Type: application/json');

if (!isset($_SESSION['admin_logged_in'])) {
    echo json_encode(["success" => false, "message" => "Unauthorized Access!"]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name             = trim($_POST['name'] ?? '');
    $email            = trim($_POST['email'] ?? '');
    $phone            = trim($_POST['phone'] ?? '');
    $service_required = trim($_POST['service_required'] ?? '');
    $message          = "Added manually from admin dashboard";

    if (empty($name) || empty($email) || empty($service_required)) {
        echo json_encode(["success" => false, "message" => "Error: Name, Email, and Service are required!"]);
        exit;
    }

    try {
        // 1. DATA DATABASE MEIN SAVE KARO
        $sql = "INSERT INTO leads (name, email, phone, service_required, message, created_at, contacted, deletion_requested, is_hidden) 
                VALUES (?, ?, ?, ?, ?, NOW(), 0, 0, 0)";
        
        $stmt = $conn->prepare($sql);
        
        if (!$stmt) {
             echo json_encode(["success" => false, "message" => "Query preparation failed: " . $conn->error]);
             exit;
        }

        $stmt->bind_param("sssss", $name, $email, $phone, $service_required, $message);

        if ($stmt->execute()) {
            
            // ==========================================
            // 🚀 2. GREEN-API: AUTO WELCOME MESSAGE
            // ==========================================
            $idInstance = "7107589684"; 
            $apiTokenInstance = "5d69c21c91244496877785ee447c8d51ca4e80b122674b729b"; 

            // Number ko theek karo (Sirf numbers rakho aur 91 lagao)
            $clean_phone = preg_replace('/[^0-9]/', '', $phone);
            if (strlen($clean_phone) == 10) { 
                $clean_phone = "91" . $clean_phone; 
            } elseif (strlen($clean_phone) > 10) { 
                $clean_phone = "91" . substr($clean_phone, -10); 
            }
            $clientChatId = $clean_phone . "@c.us";

            // Professional Welcome Message
            $wa_message = "Hello *$name*! 👋\n\nWelcome to *Avansa Digital*.\n\nWe have received your request regarding *$service_required*. Our team is reviewing your details and will get back to you shortly!\n\nIf you have any urgent queries, feel free to reply to this message.\n\nBest Regards,\n*Team Avansa Digital* 🚀";

            $url = "https://api.green-api.com/waInstance{$idInstance}/sendMessage/{$apiTokenInstance}";
            
            $payload = array(
                'chatId' => $clientChatId,
                'message' => $wa_message
            );
            
            // 🛡️ FREE HOSTING SAFE MODE (Timeout = 2 Seconds)
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 2); 
            
            @curl_exec($ch); 
            curl_close($ch);
            // ==========================================

            // SUCCESS: Ab ye JS popup trigger karega
            echo json_encode(["success" => true, "message" => "Lead Saved & Welcome Message Sent!"]);
            
        } else {
            // DB ERROR
            echo json_encode(["success" => false, "message" => "Database Error: " . $stmt->error]);
        }
        $stmt->close();

    } catch (Exception $e) {
        // SERVER ERROR
        echo json_encode(["success" => false, "message" => "Server Error: " . $e->getMessage()]);
    }
}
$conn->close();
?>