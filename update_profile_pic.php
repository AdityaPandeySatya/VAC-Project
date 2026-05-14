<?php
session_start();
require_once 'db_connect.php'; // DB connection included

// JSON Response header
header('Content-Type: application/json');

// 🔒 SECURITY CHECK: Logged in hona zaroori hai
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access!']);
    exit;
}

$logged_in_id = $_SESSION['admin_id'];
$current_role = $_SESSION['admin_role'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Target ID receive karo
    $target_id = isset($_POST['target_admin_id']) ? intval($_POST['target_admin_id']) : 0;

    if ($target_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid Employee ID!']);
        exit;
    }

    // 🔒 PERMISSION CHECK:
    // Sirf SuperAdmin kisi ka bhi badal sakta hai. Manager/Editor sirf apna khud ka.
    if ($current_role !== 'SuperAdmin' && $logged_in_id !== $target_id) {
        echo json_encode(['success' => false, 'message' => 'Permission Denied! Apni khud ki photo hi badal sakte hain.']);
        exit;
    }

    // 2. FILE CHECK
    if (!isset($_FILES['new_profile_pic']) || $_FILES['new_profile_pic']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'Photo missing or upload error!']);
        exit;
    }

    $file = $_FILES['new_profile_pic'];
    $fileTmpPath = $file['tmp_name'];
    $fileName = $file['name'];
    $fileSize = $file['size'];
    
    // File Validation (JPG/PNG/WEBP, Max 2MB)
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowedExts = ['jpg', 'jpeg', 'png', 'webp'];
    
    if (!in_array($fileExt, $allowedExts)) {
        echo json_encode(['success' => false, 'message' => 'Invalid photo type! Only JPG, PNG, WEBP allowed.']);
        exit;
    }
    
    if ($fileSize > 2000000) { // 2MB
        echo json_encode(['success' => false, 'message' => 'Photo is too big! Max 2MB.']);
        exit;
    }

    // --- PHOTO HANDLING LOGIC ---

    // 3. Purane photo ka naam fetch karo database se deleting ke liye
    // EXACT COLUMNS used: id, profile_pic
    $stmt_old = $conn->prepare("SELECT profile_pic FROM admins WHERE id = ?");
    $stmt_old->bind_param("i", $target_id);
    $stmt_old->execute();
    $res_old = $stmt_old->get_result();
    
    if ($res_old->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Employee not found!']);
        $stmt_old->close();
        exit;
    }
    
    $row_old = $res_old->fetch_assoc();
    $old_photo_name = $row_old['profile_pic'];
    $stmt_old->close();

    // 4. Naya Unique Name banao aur Upload karo
    $newFileName = "emp_" . $target_id . "_" . uniqid() . "." . $fileExt;
    $uploadFileDir = 'uploads/employees/'; // Target folder path
    $dest_path = $uploadFileDir . $newFileName;

    // Folder create logic if missing
    if (!is_dir($uploadFileDir)) {
        mkdir($uploadFileDir, 0777, true);
    }

    if (move_uploaded_file($fileTmpPath, $dest_path)) {
        
        // 5. UPDATE DATABASE with naya filename
        // COLUMN: profile_pic updated for specific id
        $stmt_update = $conn->prepare("UPDATE admins SET profile_pic = ? WHERE id = ?");
        $stmt_update->bind_param("si", $newFileName, $target_id);

        if ($stmt_update->execute()) {
            
            // --- 💥 THE "NUCLEAR" STEP: Delete old file ---
            // Database update success hone ke BAAD purani file udayein
            if (!empty($old_photo_name) && $old_photo_name !== 'default_avatar.png') {
                $old_file_path = $uploadFileDir . $old_photo_name;
                if (file_exists($old_file_path)) unlink($old_file_path); 
            }

            echo json_encode(['success' => true, 'message' => 'Photo updated successfully! Refreshing...']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database Error: ' . $stmt_update->error]);
            // Optional: Agar DB failed, toh nayi uploaded image delete karo (rollback style)
            unlink($dest_path);
        }
        $stmt_update->close();

    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to move uploaded file. Check folder permissions.']);
    }

} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
$conn->close();
?>