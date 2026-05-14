<?php
session_start();
require_once 'db_connect.php';

header('Content-Type: application/json');

// 🟢 SECURITY: SuperAdmin aur Manager dono ko permission hai
if (!isset($_SESSION['admin_logged_in']) || ($_SESSION['admin_role'] !== 'SuperAdmin' && $_SESSION['admin_role'] !== 'Manager')) {
    echo json_encode(['success' => false, 'message' => 'Prohibited: Only Admins and Managers can modify testimonials.']);
    exit;
}

$action = $_POST['action'] ?? '';
$json_data = json_decode(file_get_contents('php://input'), true);

if (empty($action) && !empty($json_data)) {
    $action = $json_data['action'] ?? '';
}

// ==========================================
// ➕ 1. ADD TESTIMONIAL
// ==========================================
if ($action === 'add') {
    $name = trim($_POST['name'] ?? '');
    $designation = trim($_POST['designation'] ?? '');
    $rating = intval($_POST['rating'] ?? 5);
    $message = trim($_POST['message'] ?? '');
    $image_path = ''; 

    if (empty($name) || empty($designation) || empty($message)) {
        echo json_encode(['success' => false, 'message' => 'Name, Designation, and Message are required!']);
        exit;
    }

    if ($rating < 1 || $rating > 5) { $rating = 5; } // Fallback to 5 if someone hacks the dropdown

    // Image Upload Logic
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $new_file_name = uniqid('client_', true) . '.' . $file_ext;
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) { mkdir($upload_dir, 0777, true); }
        $target_file = $upload_dir . $new_file_name;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_path = $target_file; 
        }
    }

    $stmt = $conn->prepare("INSERT INTO testimonials (name, designation, rating, message, image_url) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiss", $name, $designation, $rating, $message, $image_path);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Testimonial successfully uploaded!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error.']);
    }
    $stmt->close();
} 

// ==========================================
// ✏️ 2. UPDATE TESTIMONIAL
// ==========================================
elseif ($action === 'update') {
    $id = intval($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $designation = trim($_POST['designation'] ?? '');
    $rating = intval($_POST['rating'] ?? 5);
    $message = trim($_POST['message'] ?? '');
    
    if ($id <= 0 || empty($name) || empty($message)) {
        echo json_encode(['success' => false, 'message' => 'Required fields are missing!']);
        exit;
    }

    // Check if new image is uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $new_file_name = uniqid('client_', true) . '.' . $file_ext;
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) { mkdir($upload_dir, 0777, true); }
        $target_file = $upload_dir . $new_file_name;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            // Update Query with new image
            $stmt = $conn->prepare("UPDATE testimonials SET name=?, designation=?, rating=?, message=?, image_url=? WHERE id=?");
            $stmt->bind_param("ssissi", $name, $designation, $rating, $message, $target_file, $id);
        } else {
            echo json_encode(['success' => false, 'message' => 'File upload failed.']);
            exit;
        }
    } else {
        // Update Query without changing old image
        $stmt = $conn->prepare("UPDATE testimonials SET name=?, designation=?, rating=?, message=? WHERE id=?");
        $stmt->bind_param("ssisi", $name, $designation, $rating, $message, $id);
    }

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Testimonial successfully updated!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database update error.']);
    }
    $stmt->close();
}

// ==========================================
// 🗑️ 3. DELETE TESTIMONIAL
// ==========================================
elseif ($action === 'delete') {
    $id = $json_data['id'] ?? $_POST['id'] ?? 0;
    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM testimonials WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete.']);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid ID.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action request.']);
}
$conn->close();
?>