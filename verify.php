<?php
/**
 * AVANSA DIGITAL - CERTIFICATE VERIFICATION PORTAL
 * Features: SHA256 Hash Validation, Responsive UI, Brand Integration
 */

// 1. INITIAL SETUP
require_once __DIR__ . '/config.php'; // Secret Key aur Base URL ke liye
require_once __DIR__ . '/db_connect.php';

// Errors hide rakhein taaki UI clean rahe
error_reporting(0);

// 2. INPUT VALIDATION
if (!isset($_GET['id']) || !isset($_GET['h'])) {
    http_response_code(400);
    include_once 'error_ui.php'; // Optional: Ek sundar error page bana sakte hain
    die("<h2 style='text-align:center; margin-top:50px; font-family:Arial; color:#cc0000;'>❌ Invalid Verification Link</h2>");
}

$cert_id = strtoupper(trim($_GET['id'])); // ADMAY001 format
$received_hash = $_GET['h'];

// 3. SECURITY CHECK: Hash Validation[cite: 2]
// Yeh check karta hai ki link ke saath kisi ne ched-chad toh nahi ki
$expected_hash = hash('sha256', $cert_id . SECRET_KEY);

if (!hash_equals($expected_hash, $received_hash)) {
    http_response_code(403);
    die("<h2 style='text-align:center; margin-top:50px; font-family:Arial; color:#cc0000;'>⚠️ Security Alert: Verification Failed (Tampered Link)</h2>");
}

// 4. DATABASE FETCH: Seedha intern_applications se data nikalna
// Seedha intern_applications se fetch karo, certificates table ki zaroorat nahi hai
$stmt = $conn->prepare("
    SELECT 
        intern_id as cert_id, 
        full_name, applied_role, batch_date, batch_month, batch_year, duration, college_name,
        'Approved' as status
    FROM intern_applications 
    WHERE intern_id = ? AND status = 'approved'
    LIMIT 1
");
$stmt->bind_param("s", $cert_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo "<div style='text-align:center; margin-top:50px; font-family:Arial;'>
            <h2 style='color:#cc0000;'>❌ Record Not Found</h2>
            <p>This Certificate ID does not exist in our official records.</p>
          </div>";
    exit;
}

$d = $res->fetch_assoc();
// 🚀 2. DYNAMIC ISSUE DATE CALCULATION LOGIC (Smart Version)
$start_date_str = $d['batch_date'] . ' ' . $d['batch_month'] . ' ' . $d['batch_year'];
// Database se duration nikalo (Agar khali hai toh default '1' maan lo)
$raw_duration = !empty($d['duration']) ? trim($d['duration']) : '1';
// Smart Logic: Agar sirf number hai (jaise "3"), toh uske aage " Months" laga do
if (is_numeric($raw_duration)) {
    $duration_str = $raw_duration . ' Months';
} else {
    $duration_str = $raw_duration; // Agar pehle se "3 Months" likha hai, toh wahi use karo
}
// Ab calculation hamesha fail-proof hogi
$completion_timestamp = strtotime($start_date_str . ' + ' . $duration_str);
$issue_timestamp = strtotime('+2 days', $completion_timestamp);
$final_issue_date = date('d M Y', $issue_timestamp); // Example: 03 Jun 2026
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Certificate | Avansa Digital</title>
    <style>
        :root {
            --navy: #002b5c;
            --gold: #bf953f;
            --light-gold: #fcf6ba;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f9;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .verification-card {
            background: #ffffff;
            width: 90%;
            max-width: 500px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            border-top: 8px solid var(--navy);
        }
        .card-header {
            background: linear-gradient(135deg, var(--navy), #004080);
            padding: 30px;
            text-align: center;
            color: white;
        }
        .status-badge {
            background: #28a745;
            color: white;
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 15px;
            box-shadow: 0 4px 10px rgba(40, 167, 69, 0.3);
        }
        .card-body {
            padding: 30px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            border-bottom: 1px dashed #eee;
            padding-bottom: 10px;
        }
        .label {
            color: #777;
            font-size: 0.9rem;
            font-weight: 600;
        }
        .value {
            color: var(--navy);
            font-weight: bold;
            text-align: right;
        }
        .footer {
            background: #f9f9f9;
            padding: 20px;
            text-align: center;
        }
        .btn-download {
            background: var(--gold);
            color: white;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 5px;
            font-weight: bold;
            display: inline-block;
            transition: 0.3s;
        }
        .btn-download:hover {
            background: #a67c2e;
            transform: translateY(-2px);
        }
        .brand-logo {
            font-size: 1.5rem;
            font-weight: 800;
            color: white;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>

<div class="verification-card">
    <div class="card-header">
        <div class="status-badge">✓ VERIFIED BY AVANSA</div>
        <div class="brand-logo">AVANSA DIGITAL</div>
        <p style="margin: 10px 0 0; opacity: 0.8; font-size: 0.9rem;">Official Internship Verification Portal</p>
    </div>

    <div class="card-body">
        <div class="info-row">
            <span class="label">Intern Name:</span>
            <span class="value"><?= htmlspecialchars($d['full_name']) ?></span>
        </div>
        <div class="info-row">
            <span class="label">Domain:</span>
            <span class="value"><?= htmlspecialchars($d['applied_role']) ?></span>
        </div>
        <div class="info-row">
            <span class="label">Batch:</span>
            <span class="value"><?= htmlspecialchars($d['batch_date'] . ' ' .$d['batch_month'] . ' ' . $d['batch_year']) ?></span>
        </div>
        <div class="info-row">
            <span class="label">College:</span>
            <span class="value"><?= htmlspecialchars($d['college_name']) ?></span>
        </div>
        <div class="info-row">
            <span class="label">Certificate ID:</span>
            <span class="value" style="color: var(--gold);"><?= htmlspecialchars($d['cert_id']) ?></span>
        </div>
        <div class="info-row" style="border: none;">
    		<span class="label">Issued Date:</span>
    		<span class="value"><?= $final_issue_date ?></span>
		</div>
    </div>

    <div class="footer">
        <p style="font-size: 0.8rem; color: #888; margin-bottom: 15px;">
            This document is digitally signed and authentic. 
        </p>
        <!-- ID ko base64 se encode kar diya -->
			<a href="generate_certificate.php?token=<?= base64_encode($d['cert_id']) ?>" class="btn-download" target="_blank">
    		View Digital Certificate
			</a>
		
    </div>
</div>

</body>
</html>