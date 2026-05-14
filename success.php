<?php 
include 'header.php'; 
require_once 'db_connect.php'; // DB connection zaroori hai

// 1. Get UTR from URL safely
$utr = isset($_GET['utr']) ? mysqli_real_escape_string($conn, $_GET['utr']) : 'PENDING';

$whatsapp_link = "";
$assigned_batch_display = "Under Verification";

if ($utr !== 'PENDING') {
    // 2. Bache ka batch details nikalo table se
    $sql_user = "SELECT batch_date, batch_month, batch_year FROM intern_applications WHERE transaction_id = '$utr' LIMIT 1";
    $res_user = mysqli_query($conn, $sql_user);
    
    if ($res_user && mysqli_num_rows($res_user) > 0) {
        $user_data = mysqli_fetch_assoc($res_user);
        $b_date = $user_data['batch_date'];
        $b_month = $user_data['batch_month'];
        $b_year = $user_data['batch_year'];

        $assigned_batch_display = $b_date . " " . $b_month . " " . $b_year;

        // 3. SMART LOGIC: Us particular batch ka link dhoondho batch_configs se
        $sql_link = "SELECT whatsapp_link FROM batch_configs WHERE batch_type = '$b_date' AND batch_month = '$b_month' AND batch_year = '$b_year' LIMIT 1";
        $res_link = mysqli_query($conn, $sql_link);
        
        if ($res_link && mysqli_num_rows($res_link) > 0) {
            $link_data = mysqli_fetch_assoc($res_link);
            if (!empty($link_data['whatsapp_link'])) {
                $whatsapp_link = $link_data['whatsapp_link'];
            }
        }
    }
}
?>

<style>
    .success-portal {
        min-height: 85vh;
        display: flex;
        align-items: center;
        background-color: var(--bg-main);
        padding: 40px 0;
    }

    .success-solid-card {
        background: var(--glass-bg);
        border: 2px solid var(--glass-border);
        border-radius: 24px;
        padding: 50px;
        box-shadow: var(--card-shadow);
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    /* Dark mode accent */
    [data-theme="dark"] .success-solid-card {
        border-color: rgba(0, 229, 255, 0.15);
    }

    .icon-circle {
        width: 90px; 
        height: 90px; 
        background: rgba(34, 197, 94, 0.1); 
        border-radius: 50%; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        margin: 0 auto 30px; 
        border: 3px solid #22c55e;
        box-shadow: 0 0 20px rgba(34, 197, 94, 0.2);
    }

    .main-heading { color: var(--text-h); font-size: 2.8rem; margin-bottom: 10px; font-weight: 800; }
    .main-heading .highlight { color: #22c55e; } /* Green for success */

    .ref-badge {
        display: inline-block;
        background: var(--gold-glow);
        color: var(--highlight-text);
        padding: 8px 20px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.95rem;
        border: 1px solid var(--highlight-text);
        margin-bottom: 30px;
        letter-spacing: 1px;
    }

    .info-box {
        margin: 30px 0; 
        text-align: left; 
        background: var(--bg-main); 
        padding: 30px; 
        border-radius: 16px; 
        border: 2px dashed var(--glass-border);
    }
    
    .info-box ul { list-style: none; padding: 0; line-height: 2.2; color: var(--text-p); font-size: 1.05rem; }
    .info-box ul li { display: flex; align-items: flex-start; gap: 15px; margin-bottom: 10px; }
    .info-box ul li i { margin-top: 6px; font-size: 1.2rem; color: var(--highlight-text); }

    .btn-action {
        padding: 16px 30px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .btn-outline {
        background: transparent;
        color: var(--text-h);
        border: 2px solid var(--glass-border);
    }
    .btn-outline:hover { background: var(--bg-main); border-color: var(--highlight-text); }

    .btn-whatsapp {
        background: #25D366; /* WhatsApp Brand Color */
        color: #fff;
        border: none;
        box-shadow: 0 10px 20px rgba(37, 211, 102, 0.3);
    }
    .btn-whatsapp:hover { transform: translateY(-3px); background: #1ebe57; box-shadow: 0 15px 30px rgba(37, 211, 102, 0.4); }

</style>

<div class="success-portal">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="success-solid-card">
                    
                    <div class="icon-circle">
                        <i class="fa-solid fa-check" style="font-size: 3rem; color: #22c55e;"></i>
                    </div>

                    <h1 class="main-heading">Payment Proof <span class="highlight">Submitted!</span></h1>
                    <div class="ref-badge">UTR / REF: <?php echo htmlspecialchars($utr); ?></div>
                    
                    <div class="info-box">
                        <h4 style="color: var(--text-h); margin-bottom: 20px; font-weight: 800;">
                            <i class="fa-solid fa-shield-halved" style="color: var(--highlight-text); margin-right: 10px;"></i> What happens next?
                        </h4>
                        <ul>
                            <li>
                                <i class="fa-solid fa-magnifying-glass-dollar"></i> 
                                <div><b>Verification in Progress:</b> Our automated system and admin team are verifying your transaction ID. Expected time: 2 - 6 Hours.</div>
                            </li>
                            <li>
                                <i class="fa-solid fa-envelope-circle-check"></i> 
                                <div><b>Welcome Kit & Offer Letter:</b> Once approved, your official AD-ID and Offer Letter will be sent directly to your registered email.</div>
                            </li>
                            <li>
                                <i class="fa-solid fa-calendar-star"></i> 
                                <div><b>Your Batch Assigned:</b> You are enrolled for the <b><?php echo $assigned_batch_display; ?></b> Batch.</div>
                            </li>
                        </ul>
                    </div>
                    
                    <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
                        <a href="index.php" class="btn-action btn-outline">Back to Home</a>
                        
                        <?php 
                        // SMART WHATSAPP LOGIC
                        // Button sirf tab dikhega jab database me uss mahine ka link available hoga
                        if (!empty($whatsapp_link)) { 
                        ?>
                            <a href="<?php echo htmlspecialchars($whatsapp_link); ?>" target="_blank" class="btn-action btn-whatsapp">
                                Join Batch WhatsApp Group <i class="fa-brands fa-whatsapp" style="font-size: 1.2rem;"></i>
                            </a>
                        <?php } else { ?>
                            <div style="width: 100%; text-align: center; margin-top: 15px; color: var(--text-p); font-size: 0.9rem;">
                                <i class="fa-solid fa-circle-info"></i> WhatsApp group link will be sent to your email upon verification.
                            </div>
                        <?php } ?>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>