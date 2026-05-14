<?php
session_start();
require_once 'db_connect.php';

header('Content-Type: application/json');

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_role'] === 'Editor') {
    die("<script>alert('Unauthorized Access!'); window.location.href='dashboard.php';</script>");
}

$action = $_POST['action'] ?? '';

// ==========================================
// ➕ 1. ADD NEW PROJECT
// ==========================================
if ($action === 'add') {
    $title = trim($_POST['title'] ?? '');
    $tag = trim($_POST['tag'] ?? '');
    $desc = trim($_POST['desc'] ?? '');
    $link = trim($_POST['link'] ?? '');
    
    if (empty($title) || empty($desc)) {
        die("<script>alert('Title and Description are required!'); window.history.back();</script>");
    }

    $image_url = 'default_project.jpg';

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileExt = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        
        if (in_array($fileExt, $allowed) && $_FILES['image']['size'] < 2000000) {
            $newName = "proj_" . uniqid() . "." . $fileExt;
            $uploadDir = 'uploads/portfolio/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $newName)) {
                $image_url = $newName;
            }
        }
    }

    $stmt = $conn->prepare("INSERT INTO portfolio (project_title, project_tag, project_desc, project_link, image_url, is_active) VALUES (?, ?, ?, ?, ?, 1)");
    $stmt->bind_param("sssss", $title, $tag, $desc, $link, $image_url);
    
    if ($stmt->execute()) {
        echo "<script>alert('Project added successfully! 🚀'); window.location.href='dashboard.php';</script>";
    }
    $stmt->close();
}

// ==========================================
// ✏️ 2. UPDATE PROJECT (Old Pic Delete Logic Included)
// ==========================================
elseif ($action === 'update') {
    $id = intval($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $tag = trim($_POST['tag'] ?? '');
    $desc = trim($_POST['desc'] ?? '');
    $link = trim($_POST['link'] ?? '');

    if ($id <= 0) die("Invalid ID");

    // --- STEP A: Purani pic ka naam DB se nikalo ---
    $old_img_stmt = $conn->prepare("SELECT image_url FROM portfolio WHERE id = ?");
    $old_img_stmt->bind_param("i", $id);
    $old_img_stmt->execute();
    $res = $old_img_stmt->get_result();
    $old_img_name = '';
    if($row = $res->fetch_assoc()) {
        $old_img_name = $row['image_url'];
    }
    $old_img_stmt->close();

    // --- STEP B: Nayi image upload logic ---
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileExt = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $newName = "proj_" . uniqid() . "." . $fileExt;
        $uploadDir = 'uploads/portfolio/';

        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $newName)) {
            // DB update with new image
            $stmt = $conn->prepare("UPDATE portfolio SET project_title=?, project_tag=?, project_desc=?, project_link=?, image_url=? WHERE id=?");
            $stmt->bind_param("sssssi", $title, $tag, $desc, $link, $newName, $id);
            
            if($stmt->execute()) {
                // --- STEP C: SUCCESS! Ab purani file server se delete karo ---
                if (!empty($old_img_name) && $old_img_name !== 'default_project.jpg') {
                    $old_file_path = $uploadDir . $old_img_name;
                    if (file_exists($old_file_path)) {
                        unlink($old_file_path); // Purani pic server se gayab!
                    }
                }
                echo "<script>alert('Updated with New Image! ✅'); window.location.href='dashboard.php';</script>";
            }
        }
    } else {
        // Bina image change kiye update
        $stmt = $conn->prepare("UPDATE portfolio SET project_title=?, project_tag=?, project_desc=?, project_link=? WHERE id=?");
        $stmt->bind_param("ssssi", $title, $tag, $desc, $link, $id);
        if($stmt->execute()) {
            echo "<script>alert('Text Updated! ✅'); window.location.href='dashboard.php';</script>";
        }
    }
    $stmt->close();
}

// ==========================================
// 🗑️ 3. DELETE PROJECT
// ==========================================
elseif ($action === 'delete') {
    $id = intval($_POST['id'] ?? 0);
    
    // File delete logic
    $img_stmt = $conn->prepare("SELECT image_url FROM portfolio WHERE id = ?");
    $img_stmt->bind_param("i", $id);
    $img_stmt->execute();
    $res = $img_stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        if (!empty($row['image_url']) && $row['image_url'] !== 'default_project.jpg') {
            @unlink('uploads/portfolio/' . $row['image_url']);
        }
    }
    $img_stmt->close();

    $del_stmt = $conn->prepare("DELETE FROM portfolio WHERE id = ?");
    $del_stmt->bind_param("i", $id);
    if ($del_stmt->execute()) {
        echo "<script>alert('Project Deleted! 🗑️'); window.location.href='dashboard.php';</script>";
    }
}
?>