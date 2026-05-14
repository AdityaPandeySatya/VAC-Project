<?php
ignore_user_abort(true);
set_time_limit(120); 
date_default_timezone_set('Asia/Kolkata');

require_once 'db_connect.php';

// 🛠️ HELPER FUNCTION: Log likhne ke liye
function writeLog($msg) {
    // Ye line current date aur time ke sath tumhara message worker_log.txt me save karegi
    $time = date('Y-m-d H:i:s');
    file_put_contents('worker_log.txt', "[$time] - $msg" . PHP_EOL, FILE_APPEND);
}

$lead_id = $_GET['lead_id'] ?? 0;
writeLog("Worker Started for Lead ID: $lead_id. Waiting 40s...");

if ($lead_id > 0) {
    
    sleep(40); // 40 Seconds Wait

    $sql = "SELECT * FROM leads WHERE id = ? AND is_processed = 0";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $lead_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $name = $row['name'];
        $phone = $row['phone'];
        $service = $row['service_required'];

        $idInstance = "7107589684"; 
        $apiTokenInstance = "5d69c21c91244496877785ee447c8d51ca4e80b122674b729b";
        $clientChatId = $phone . "@c.us"; 

        $client_msg = "Hello *$name*, 👋\n\nThank you for contacting *Avansa Digital*! We have successfully received your request for *$service*.\n\nOur team is currently reviewing your requirements and one of our experts will call you shortly.\n\nBest Regards,\n*Team Avansa Digital* 🚀";

        $url = "https://api.green-api.com/waInstance{$idInstance}/sendMessage/{$apiTokenInstance}";
        $payload = json_encode(['chatId' => $clientChatId, 'message' => $client_msg]);
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // ✅ LOGGING: Check karo message gaya ya nahi
        if ($http_code == 200) {
            writeLog("SUCCESS: Message sent to $name ($phone).");
            
            // Database Update karo
            $update_sql = "UPDATE leads SET is_processed = 1 WHERE id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("i", $lead_id);
            $update_stmt->execute();
            writeLog("Database Updated for Lead ID: $lead_id.");
        } else {
            writeLog("ERROR: GreenAPI failed. HTTP Code: $http_code. Response: $response");
        }
    } else {
        writeLog("SKIPPED: Lead ID $lead_id not found or already processed.");
    }
} else {
    writeLog("ERROR: No valid Lead ID received.");
}
?>