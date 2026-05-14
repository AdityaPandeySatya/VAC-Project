<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Agar CSRF token nahi hai, toh naya banao
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (!isset($_SESSION['admin_id']) || empty($_SESSION['admin_id'])) {
    header("Location: login.php"); // Login page par bhej do
    exit();
}

// 1. Browser Cache Fix (Back button security)
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// 2. Database Connection
require_once 'db_connect.php';

// 3. User Activity & Online Status Tracker
if (isset($_SESSION['admin_id'])) {
    date_default_timezone_set('Asia/Kolkata'); 
    $conn->query("UPDATE admins SET last_active = NOW(), is_online = 1 WHERE id = {$_SESSION['admin_id']}");
}

// 4. Login Verification
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// ====================================================================
// 🚀 5. STRICT ABSOLUTE TIMEOUT (Yahan hua hai asli magic)
// ====================================================================
$timeout_duration = 900; // 15 Mins (900 seconds)

// 'login_time' check karo jo sirf login karte waqt set hua tha
if (isset($_SESSION['login_time'])) {
    $time_passed = time() - $_SESSION['login_time'];
    
    // Agar 15 minute cross ho gaye hain
    if ($time_passed > $timeout_duration) {
        session_unset();
        session_destroy();
        header("Location: login.php?expired=1");
        exit();
    }
    
    // JS timer ke liye EXACT bacha hua time bhejo (Refresh par bhi wahi time aage chalega)
    $remaining_time = $timeout_duration - $time_passed;
} else {
    // Agar kisi purane session mein login_time nahi tha, toh safety ke liye 15 min de do
    $remaining_time = $timeout_duration; 
}

// 🚨 NOTE: Yahan jo $_SESSION['last_activity'] = time(); likha tha wo HATA DIYA GAYA HAI!
// ====================================================================

// 6. Set Global Variables
$current_admin_role = $_SESSION['admin_role']; 
$admin_name = $_SESSION['admin_name'];

// 7. Fetch Global Settings for Branding
$set_sql = "SELECT setting_key, setting_value FROM site_settings";
$set_res = $conn->query($set_sql);
$settings = [];
if($set_res) {
    while($s_row = $set_res->fetch_assoc()) {
        $settings[$s_row['setting_key']] = $s_row['setting_value'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal | Avansa Digital</title>
    <meta name="csrf-token" content="<?php echo $_SESSION['csrf_token']; ?>">
	<link rel="icon" type="image/svg+xml" href="/favicon/favicon.svg">
    <link rel="shortcut icon" href="/favicon/favicon.ico">
    <link rel="apple-touch-icon" sizes="180x180" href="/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="96x96" href="/favicon/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon/web-app-manifest-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon/web-app-manifest-16x16.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ========================================== */
        /* 🎨 AVANSA DIGITAL - PREMIUM CSS STYLES     */
        /* ========================================== */
        :root { --primary: #0056b3; --dark: #1a1a2e; --light: #f4f7f6; --avansa: #20c997; }
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--light); margin: 0; padding: 0; color: #333; }
        
        /* SIDEBAR */
        .sidebar { 
            width: 250px; background: var(--dark); color: white; height: 100vh; 
            position: fixed; top: 0; left: 0; padding: 0; z-index: 1000; overflow-y: auto; 
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        .brand-section {
            padding: 30px 20px; text-align: center; border-bottom: 1px solid #2a2a40; background: #151525;
        }
        .brand-section h2 { 
            margin: 0; font-size: 26px; color: var(--avansa); font-weight: 800; text-transform: capitalize; letter-spacing: 0px;
        }
        .brand-section span { font-size: 11px; color: #888; letter-spacing: 3px; display: block; margin-top: 5px; font-weight: bold;}
        
        /* MAIN CONTENT AREA */
        .main-content { 
            margin-left: 250px; width: calc(100% - 250px); padding: 40px; min-height: 100vh;
        }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .logout-btn { background: #dc3545; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; }
        
        /* DATA TABLES */
        .table-container { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); max-height: 500px; overflow-y: auto; }
        .admin-widget-card {
            background: var(--glass-bg, #ffffff);
            border: 2px solid var(--glass-border, #e2e8f0);
            border-radius: 20px;
            padding: 30px;
            max-width: 600px;
            box-shadow: var(--card-shadow, 0 10px 30px rgba(0,0,0,0.05));
            font-family: inherit;
        }

        [data-theme="dark"] .admin-widget-card {
            border-color: rgba(0, 229, 255, 0.15);
        }

        .admin-widget-card h3 {
            color: var(--text-h, #0f172a);
            font-size: 1.5rem;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            border-bottom: 2px solid var(--glass-border, #e2e8f0);
            padding-bottom: 15px;
        }

        .admin-form-group {
            margin-bottom: 20px;
        }

        .admin-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .admin-widget-card label {
            display: block;
            color: var(--text-h, #0f172a);
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 8px;
        }

        .admin-input {
            width: 100%;
            padding: 14px 16px;
            background: var(--bg-main, #f8fafc);
            border: 2px solid var(--glass-border, #cbd5e1);
            border-radius: 10px;
            color: var(--text-h, #0f172a);
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .admin-input:focus {
            outline: none;
            border-color: var(--highlight-text, #0b3d91);
            box-shadow: 0 0 0 4px var(--gold-glow, rgba(11, 61, 145, 0.1));
        }

        .admin-btn {
            width: 100%;
            background: var(--highlight-text, #0b3d91);
            color: var(--bg-main, #ffffff);
            border: none;
            padding: 16px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .admin-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px var(--gold-glow, rgba(11, 61, 145, 0.2));
        }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; color: var(--dark); font-weight: 600; text-transform: uppercase; font-size: 13px; position: sticky; top: 0; z-index: 10; box-shadow: 0 2px 2px -1px rgba(0,0,0,0.1); }
        tr:hover { background: #f1f5f9; }
        .badge { background: #e0f2fe; color: #0284c7; padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .danger-zone { background: #fff5f5; border-left: 5px solid #dc3545; padding: 20px; margin-top: 30px; border-radius: 5px; }
        
        /* MOBILE RESPONSIVENESS */
        .menu-toggle-btn { display: none; background: var(--primary); color: white; border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer; font-size: 18px; transition: 0.3s; }
        .close-sidebar-btn { display: none; background: transparent; color: white; border: none; font-size: 28px; position: absolute; top: 10px; right: 15px; cursor: pointer; }
        
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); transition: transform 0.3s ease-in-out; z-index: 10000; box-shadow: 5px 0 15px rgba(0,0,0,0.2); }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; width: 100%; padding: 20px; }
            .menu-toggle-btn, .close-sidebar-btn { display: block; } 
            .header { flex-direction: column; align-items: flex-start; gap: 15px; }
            .header h1 { font-size: 22px; margin: 0; }
            .header .logout-section { width: 100%; display: flex; justify-content: space-between; }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <button class="close-sidebar-btn" onclick="toggleSidebar()">&times;</button>
        <div class="brand-section">
            <h2>Avansa</h2>
            <span>DIGITAL</span>
        </div>
        
        <nav style="padding: 20px 0; display: flex; flex-direction: column; gap: 10px;">
            
            <a href="dashboard.php" style="color: white; padding: 12px 20px; text-decoration: none; font-weight: bold; border-left: 4px solid <?php echo (!isset($_GET['page']) || $_GET['page'] == 'overview') ? 'var(--avansa)' : 'transparent'; ?>; background: <?php echo (!isset($_GET['page']) || $_GET['page'] == 'overview') ? 'rgba(255,255,255,0.1)' : 'transparent'; ?>;">
                <i class="fa-solid fa-chart-pie" style="width: 25px;"></i> Overview & Stats
            </a>
            
            <a href="dashboard.php?page=interns" style="color: white; padding: 12px 20px; text-decoration: none; font-weight: bold; border-left: 4px solid <?php echo (isset($_GET['page']) && $_GET['page'] == 'interns') ? 'var(--avansa)' : 'transparent'; ?>; background: <?php echo (isset($_GET['page']) && $_GET['page'] == 'interns') ? 'rgba(255,255,255,0.1)' : 'transparent'; ?>;">
                <i class="fa-solid fa-user-graduate" style="width: 25px;"></i> Manage Interns
            </a>

            <a href="dashboard.php?page=leads" style="color: white; padding: 12px 20px; text-decoration: none; font-weight: bold; border-left: 4px solid <?php echo (isset($_GET['page']) && $_GET['page'] == 'leads') ? 'var(--avansa)' : 'transparent'; ?>; background: <?php echo (isset($_GET['page']) && $_GET['page'] == 'leads') ? 'rgba(255,255,255,0.1)' : 'transparent'; ?>;">
                <i class="fa-solid fa-inbox" style="width: 25px;"></i> CRM & Leads
            </a>

            <a href="dashboard.php?page=billing" style="color: white; padding: 12px 20px; text-decoration: none; font-weight: bold; border-left: 4px solid <?php echo (isset($_GET['page']) && $_GET['page'] == 'billing') ? 'var(--avansa)' : 'transparent'; ?>; background: <?php echo (isset($_GET['page']) && $_GET['page'] == 'billing') ? 'rgba(255,255,255,0.1)' : 'transparent'; ?>;">
                <i class="fa-solid fa-file-invoice-dollar" style="width: 25px;"></i> Smart Billing
            </a>

            <a href="dashboard.php?page=portfolio" style="color: white; padding: 12px 20px; text-decoration: none; font-weight: bold; border-left: 4px solid <?php echo (isset($_GET['page']) && $_GET['page'] == 'portfolio') ? 'var(--avansa)' : 'transparent'; ?>; background: <?php echo (isset($_GET['page']) && $_GET['page'] == 'portfolio') ? 'rgba(255,255,255,0.1)' : 'transparent'; ?>;">
                <i class="fa-solid fa-images" style="width: 25px;"></i> Web Portfolio
            </a>

            <?php if(isset($current_admin_role) && $current_admin_role == 'SuperAdmin'): ?>
            <a href="dashboard.php?page=team" style="color: white; padding: 12px 20px; text-decoration: none; font-weight: bold; border-left: 4px solid <?php echo (isset($_GET['page']) && $_GET['page'] == 'team') ? 'var(--avansa)' : 'transparent'; ?>; background: <?php echo (isset($_GET['page']) && $_GET['page'] == 'team') ? 'rgba(255,255,255,0.1)' : 'transparent'; ?>;">
                <i class="fa-solid fa-users-gear" style="width: 25px;"></i> Team Access
            </a>

            <a href="dashboard.php?page=settings" style="color: white; padding: 12px 20px; text-decoration: none; font-weight: bold; border-left: 4px solid <?php echo (isset($_GET['page']) && $_GET['page'] == 'settings') ? 'var(--avansa)' : 'transparent'; ?>; background: <?php echo (isset($_GET['page']) && $_GET['page'] == 'settings') ? 'rgba(255,255,255,0.1)' : 'transparent'; ?>;">
                <i class="fa-solid fa-gear" style="width: 25px;"></i> Global Settings
            </a>
			<a href="dashboard.php?page=pricing" style="color: white; padding: 12px 20px; text-decoration: none; font-weight: bold; border-left: 4px solid <?php echo (isset($_GET['page']) && $_GET['page'] == 'pricing') ? 'var(--avansa)' : 'transparent'; ?>; background: <?php echo (isset($_GET['page']) && $_GET['page'] == 'pricing') ? 'rgba(255,255,255,0.1)' : 'transparent'; ?>; display: flex; align-items: center; gap: 0;">
    <i class="fa-solid fa-tags" style="width: 25px;"></i> Pricing Plans
</a>
            <?php endif; ?>

        </nav>
    </div>

    <div class="main-content">
        
        <div class="header">
            <div style="display: flex; align-items: center; gap: 15px;">
                <button class="menu-toggle-btn" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
                <h1 style="margin: 0;">
                    <?php 
                        // DYNAMIC TITLE LOGIC
                        $p = $_GET['page'] ?? 'overview';
                        if($p == 'interns') { echo "Internship Operations"; }
                        elseif($p == 'leads') { echo "CRM & Leads Management"; }
                        elseif($p == 'billing') { echo "Invoices & Billing"; }
                        elseif($p == 'portfolio') { echo "Website Content"; }
                        elseif($p == 'team') { echo "Team & HR Management"; }
                        elseif($p == 'settings') { echo "Global System Settings"; }
                        else { echo "Business Overview"; } 
                    ?>
                </h1>
            </div>
            
            <div class="logout-section" style="display: flex; align-items: center; gap: 15px;">
                <div id="session-timer" style="background: #fff3cd; color: #856404; padding: 8px 15px; border-radius: 5px; font-weight: bold; border: 1px solid #ffeeba; transition: 0.3s;">
                    ⏱ Session: <span id="time-left">15:00</span>
                </div>
                <button onclick="showLogoutPopup()" class="logout-btn" style="border:none; cursor:pointer;">Log Out</button> 
            </div>
        </div>