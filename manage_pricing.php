<?php
/**
 * AVANSA DIGITAL - PRICING PLANS BACKEND PROCESSOR
 * Handles: INSERT, UPDATE, DELETE & TOGGLE STATUS
 */

session_start();
require_once 'db_connect.php'; // Aapki database connection file

// 1. SECURITY AUTH CHECK
if (!isset($_SESSION['admin_id']) || ($_SESSION['admin_role'] !== 'SuperAdmin' && $_SESSION['admin_role'] !== 'Manager')) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized Access!']);
    exit;
}

// 2. INPUT HANDLING (Fetch API sends JSON or FormData)
$data = json_decode(file_get_contents("php://input"), true);
$action = isset($_POST['action']) ? $_POST['action'] : ($data['action'] ?? '');

// ---------------------------------------------------------
// 🚀 ACTION: ADD OR UPDATE PLAN
// ---------------------------------------------------------
if ($action == 'add' || $action == 'update') {
    
    // Data Sanitization
    $plan_name      = mysqli_real_escape_string($conn, $_POST['plan_name']);
    $plan_subtitle  = mysqli_real_escape_string($conn, $_POST['plan_subtitle']);
    $price          = mysqli_real_escape_string($conn, $_POST['price']);
    $features       = mysqli_real_escape_string($conn, $_POST['features']);
    $missing        = mysqli_real_escape_string($conn, $_POST['missing_features']);
    $cta_text       = mysqli_real_escape_string($conn, $_POST['cta_text']);
    $display_order  = (int)$_POST['display_order'];
    $is_popular     = isset($_POST['is_popular']) ? 1 : 0; // Checkbox logic

    if ($action == 'add') {
        // SQL Columns based on your table screenshot
        $sql = "INSERT INTO pricing_plans (plan_name, plan_subtitle, price, features, missing_features, cta_text, is_popular, display_order, is_active) 
                VALUES ('$plan_name', '$plan_subtitle', '$price', '$features', '$missing', '$cta_text', '$is_popular', '$display_order', 1)";
        $msg = "Naya plan successfully add ho gaya!";
    } else {
        $id = (int)$_POST['id'];
        $sql = "UPDATE pricing_plans SET 
                plan_name='$plan_name', plan_subtitle='$plan_subtitle', price='$price', 
                features='$features', missing_features='$missing', cta_text='$cta_text', 
                is_popular='$is_popular', display_order='$display_order' 
                WHERE id=$id";
        $msg = "Plan details update ho gayi hain!";
    }

    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => $msg]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database Error: ' . $conn->error]);
    }
}

// ---------------------------------------------------------
// 👁️ ACTION: TOGGLE STATUS (HIDE/SHOW)
// ---------------------------------------------------------
elseif ($action == 'toggle') {
    $id = (int)$data['id'];
    
    // Current status check karo aur use ulat (toggle) do
    $check = $conn->query("SELECT is_active FROM pricing_plans WHERE id=$id");
    if($row = $check->fetch_assoc()) {
        $new_status = $row['is_active'] ? 0 : 1;
        $sql = "UPDATE pricing_plans SET is_active=$new_status WHERE id=$id";
        
        if ($conn->query($sql)) {
            echo json_encode(['success' => true, 'message' => 'Status updated!']);
        }
    }
}

// ---------------------------------------------------------
// 🗑️ ACTION: DELETE PLAN
// ---------------------------------------------------------
elseif ($action == 'delete') {
    $id = (int)$data['id'];
    
    $sql = "DELETE FROM pricing_plans WHERE id=$id";
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Plan permanently delete kar diya gaya!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Delete failed!']);
    }
}

$conn->close();