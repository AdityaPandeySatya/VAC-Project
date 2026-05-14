<?php
session_start();

// 🛑 THE REAL FIX: Logout karte hi switch off (0) karo, par time abhi ka rakho
if (isset($_SESSION['admin_id'])) {
    require_once 'db_connect.php';
    $admin_id = $_SESSION['admin_id'];
    
    // Yahan humne is_online = 0 kar diya, aur time bilkul abhi ka (NOW) rakha hai
    $admin_id_safe = intval($admin_id);
    $conn->query("UPDATE admins SET last_active = NOW(), is_online = 0 WHERE id = $admin_id_safe");
    
    $conn->close();
}

session_unset();
session_destroy();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

header("Location: secure-login");
exit();
?>