<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['admin_logged_in'])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 🚀 GreenAPI Details
    $idInstance = "7107589684"; 
    $apiTokenInstance = "5d69c21c91244496877785ee447c8d51ca4e80b122674b729b"; 

    // Form Data Collect Karo
    $client_name = htmlspecialchars($_POST['inv_name']);
    $client_phone = htmlspecialchars($_POST['inv_phone']);
    $service_name = htmlspecialchars($_POST['inv_service']);
    $base_amount = floatval($_POST['inv_amount']);
    $inv_type = htmlspecialchars($_POST['inv_type']); 
    $apply_gst = $_POST['inv_gst']; // 'yes' or 'no'
    
    // ==========================================
    // 🧮 GST CALCULATION LOGIC
    // ==========================================
    if ($apply_gst === 'yes') {
        $gst_amount = $base_amount * 0.18; // 18% GST nikalo
        $total_amount = $base_amount + $gst_amount;
        $gst_text = " (Includes 18% GST: ₹" . number_format($gst_amount) . ")";
    } else {
        $gst_amount = 0;
        $total_amount = $base_amount;
        $gst_text = " (No GST Applied)";
    }

    $clean_phone = preg_replace('/[^0-9]/', '', $client_phone);
    if (strlen($clean_phone) > 10) { $clean_phone = substr($clean_phone, -10); } else { $clean_phone = ltrim($clean_phone, '0'); }
    $clientChatId = "91" . $clean_phone . "@c.us";

    $invoice_no = "AVN-" . rand(1000, 9999);
    
    // ==========================================
    // 📄 YAHAN TERA PDF GENERATION HOGA
    // ==========================================
    // Bhai, PDF banane ke liye humein 'Dompdf' ya 'FPDF' jaisi PHP library use karni padti hai.
    // Tu us library se ek PDF banakar apne server par save karega, jaise:
    // /uploads/invoices/AVN-1234.pdf
    
    // Maan le tera PDF generate hokar is link par save ho gaya:
    $pdf_url = "https://avansa-digital.gt.tc/uploads/invoices/dummy_invoice.pdf"; // Asli URL replace kar dena
    $pdf_filename = "Avansa_" . $inv_type . "_" . $invoice_no . ".pdf";

    // ==========================================
    // 🚀 GREEN-API FILE SENDING LOGIC (`sendFileByUrl`)
    // ==========================================
    // Message Caption jo PDF ke niche likha aayega
    $caption = "Hello *$client_name*! 👋\n\n";
    $caption .= "Here is your professional *$inv_type* for _$service_name_.\n";
    $caption .= "Total Amount: *₹" . number_format($total_amount) . "* $gst_text\n\n";
    $caption .= "Please find the attached PDF document for complete details.\n\n";
    $caption .= "Best Regards,\n*Team Avansa Digital* 🚀";

    // API URL Change ho gayi hai: Ab 'sendMessage' ki jagah 'sendFileByUrl' hai
    $url = "https://api.green-api.com/waInstance{$idInstance}/sendFileByUrl/{$apiTokenInstance}";
    
    // Payload mein URL aur FileName dena zaroori hai
    $payload = json_encode([
        'chatId' => $clientChatId,
        'urlFile' => $pdf_url,     // 👈 PDF ka link yahan jayega
        'fileName' => $pdf_filename, // 👈 WhatsApp par PDF ka naam ye dikhega
        'caption' => $caption      // 👈 PDF ke sath message
    ]);
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code == 200) {
        echo json_encode(["status" => "success", "message" => "$inv_type PDF sent to $client_name with GST calculations!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "WhatsApp API Error: $http_code"]);
    }
    exit();
}
?>