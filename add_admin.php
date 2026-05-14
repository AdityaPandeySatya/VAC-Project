<?php
session_start();
require_once 'db_connect.php';

// JSON header set karna zaroori hai
header('Content-Type: application/json');

// 🔒 1. CSRF SECURITY CHECK (Sabse pehle ye check hoga)
$received_token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (empty($received_token) || $received_token !== ($_SESSION['csrf_token'] ?? '')) {
    echo json_encode(['status' => 'error', 'message' => 'Security Violation: Invalid CSRF Token! Hacker attempt blocked.']);
    exit;
}

// 2. Check permissions
if (!isset($_SESSION['admin_id']) || $_SESSION['admin_role'] !== 'SuperAdmin') {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access!']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Text data collect karo
    $user = trim($_POST['new_user_name'] ?? '');
    $pass = $_POST['new_user_pass'] ?? '';
    $role = trim($_POST['new_user_role'] ?? '');
    
    // Basic validation
    if(empty($user) || empty($pass) || empty($role)) {
        echo json_encode(['status' => 'error', 'message' => 'All text fields are required!']);
        exit;
    }

    // 🛡️ CYBER SECURE: Check if username exists using Prepared Statements
    $stmt_check = $conn->prepare("SELECT id FROM admins WHERE username = ?");
    $stmt_check->bind_param("s", $user);
    $stmt_check->execute();
    $check_res = $stmt_check->get_result();
    
    if($check_res->num_rows > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Username already exists!']);
        $stmt_check->close();
        exit;
    }
    $stmt_check->close();

    // Password hash karo
    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
    
    // --- PHOTO UPLOAD LOGIC ---
    $profile_pic = 'default_avatar.png'; // Default value

    if (isset($_FILES['new_user_photo']) && $_FILES['new_user_photo']['error'] == 0) {
        $file = $_FILES['new_user_photo'];
        $fileName = $file['name'];
        $fileTmpName = $file['tmp_name'];
        $fileSize = $file['size'];

        // 🛡️ CYBER SECURE: File ka asli DNA (MIME Type) check karo
        $mime_type = mime_content_type($fileTmpName);
        $allowed_mimes = ['image/jpeg', 'image/png', 'image/webp'];

        if (!in_array($mime_type, $allowed_mimes)) {
            // Yahan 'status' => 'error' use kiya hai taaki JS alert theek se aaye
            echo json_encode(['status' => 'error', 'message' => 'Fake Image Detected! Hacker blocked.']);
            exit;
        }

        // Extension check karo
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed = array('jpg', 'jpeg', 'png', 'webp');

        if (in_array($fileExt, $allowed)) {
            if ($fileSize < 2000000) { // 2MB Max
                $fileNameNew = "emp_" . uniqid('', true) . "." . $fileExt;
                $fileDestination = 'uploads/employees/' . $fileNameNew;
                
                // Folder check karo, nahi toh banao
                if (!is_dir('uploads/employees/')) {
                    mkdir('uploads/employees/', 0777, true);
                }

                if (move_uploaded_file($fileTmpName, $fileDestination)) {
                    $profile_pic = $fileNameNew;
                } else {
                    echo json_encode(['status' => 'error', 'message' => 'Failed to move uploaded file. Check folder permissions.']);
                    exit;
                }
            } else {
                echo json_encode(['status' => 'error', 'message' => 'File is too big! Max 2MB allowed.']);
                exit;
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid file extension! Only JPG, PNG, WEBP allowed.']);
            exit;
        }
    }
    // --- PHOTO UPLOAD LOGIC ENDS ---

    // 💥 FINAL FIX: Insert Query with CORRECT COLUMNS and Prepared Statements
    $stmt = $conn->prepare("INSERT INTO admins (username, password_hash, role, profile_pic) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $user, $hashed_pass, $role, $profile_pic);
    
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'success' => true, 'message' => "Account for '$user' created successfully!"]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $stmt->error]);
    }
    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
$conn->close();
?>