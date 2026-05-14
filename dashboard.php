<?php
// 1. Header Load Karo (Jisme Security, DB Connection, Sidebar aur Top Navbar hai)
include 'admin_header.php';
?>

<?php
// URL se check karo ki kaunsa module manga gaya hai
$page = isset($_GET['page']) ? $_GET['page'] : 'overview';

// Sahi module include karo switch case ke through
switch ($page) {

    case 'interns':
        // Internship Operations
        include 'modules/intern_manager.php';
        break;

    case 'leads':
        // CRM & Lead Management
        include 'modules/crm_manager.php';
        break;

    case 'billing':
        // WhatsApp Smart Billing & Invoices
        include 'modules/billing_system.php';
        break;

    case 'portfolio':
        // Portfolio & Testimonials Management
        include 'modules/portfolio_manager.php';
        break;

    // 🔴 NEW FIX: Pricing Module Add Kiya
    case 'pricing':
        include 'modules/pricing_manager.php';
        break;

    case 'team':
        // Team Access & HR Management
        include 'modules/team_manager.php';
        break;

    case 'settings':
        // Global Settings (Only for Aditya / SuperAdmin)
        if (isset($current_admin_role) && $current_admin_role === 'SuperAdmin') {
            include 'modules/site_configs.php';
        } else {
            echo "<div style='background:#fff5f5; color:#dc3545; padding:20px; border-radius:8px; border:1px solid #ffcdd2; margin-top:20px;'>
                    <i class='fa-solid fa-lock'></i> Access Denied! Only SuperAdmin can view settings.
                  </div>";
        }
        break;

    case 'overview':
    default:
        // Default Stats & Traffic Analytics
        include 'modules/overview.php'; 
        break;
}
?>

<?php
// 2. Footer Load Karo (Jisme JS scripts aur HTML closing tags hain)
include 'admin_footer.php';
?>