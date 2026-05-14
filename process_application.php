<?php
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Basic details sanitize karo
    $full_name      = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email          = mysqli_real_escape_string($conn, $_POST['email']);
    $phone          = mysqli_real_escape_string($conn, $_POST['phone']);
    $referral_id    = mysqli_real_escape_string($conn, $_POST['referral_id']);
    $college_name   = mysqli_real_escape_string($conn, $_POST['college_name']);
    $applied_role   = mysqli_real_escape_string($conn, $_POST['applied_role']);
    $plan_price     = mysqli_real_escape_string($conn, $_POST['plan_price']);
    $transaction_id = mysqli_real_escape_string($conn, $_POST['transaction_id']);

    // ---------------------------------------------------------
    // 2. YE RAHA TERA BATCH LOGIC (Yahan add karna hai)
    // ---------------------------------------------------------
    // 1. Aaj ki tarikh check karo
	$current_day = (int)date('j'); // 'j' matlab 1 se 31 tak ki date without leading zeros

	if ($current_day <= 15) {
    // Agar 1 se 15 ke beech apply kiya: 15th Batch (Same Month)
    	$batch_date  = '15th';
    	$batch_month = date('F'); // Current Month (e.g., April)
    	$batch_year  = date('Y'); // Current Year
	} else {
    // Agar 15 ke baad apply kiya: 1st Batch (Next Month)
    	$batch_date  = '1st';
    	$batch_month = date('F', strtotime('next month')); // Next Month (e.g., May)
    
    // Year check (December ke baad saal badal jayega)
    	$batch_year  = date('Y', strtotime('next month'));
	}

    // 3. File Upload (Screenshot)
    if (isset($_FILES['screenshot']) && $_FILES['screenshot']['error'] == 0) {
        $target_dir = "uploads/payments/";
        $file_ext = pathinfo($_FILES["screenshot"]["name"], PATHINFO_EXTENSION);
        $new_file_name = "PAY_" . time() . "_" . rand(1000,9999) . "." . $file_ext;
        $target_file = $target_dir . $new_file_name;

        if (move_uploaded_file($_FILES["screenshot"]["tmp_name"], $target_file)) {
            
            // 4. FINAL SQL QUERY (Ab saare columns include honge)
            $sql = "INSERT INTO intern_applications 
                    (full_name, email, phone, referral_id, college_name, applied_role, plan_price, transaction_id, screenshot_url, batch_date, batch_month, batch_year, status) 
                    VALUES 
                    ('$full_name', '$email', '$phone', '$referral_id', '$college_name', '$applied_role', '$plan_price', '$transaction_id', '$new_file_name', '$batch_date', '$batch_month', '$batch_year', 'pending')";

            if (mysqli_query($conn, $sql)) {
                header("Location: success.php?utr=" . urlencode($transaction_id));
                exit();
            } else {
                echo "Database Error: " . mysqli_error($conn);
            }
        }
    }
}
?>