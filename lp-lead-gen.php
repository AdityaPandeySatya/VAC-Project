<?php 
/* landing-page.php - Avansa Digital Engine V8 (Fully Dynamic) */
require_once 'db_connect.php'; 
ini_set('display_errors', 0);
error_reporting(E_ALL);

// डेटाबेस से सभी सेटिंग्स एक साथ फेच करना
$stmt_set = $conn->prepare("SELECT setting_key, setting_value FROM site_settings");
$stmt_set->execute();
$set_res = $stmt_set->get_result();
$s = []; // Short variable for settings
if ($set_res && $set_res->num_rows > 0) {
    while($row = $set_res->fetch_assoc()) { $s[$row['setting_key']] = $row['setting_value']; }
}
$stmt_set->close();

// Variables with Fallbacks
$whatsapp = $s['whatsapp_number'] ?? '+917309392739';
$wa_clean = preg_replace('/[^0-9]/', '', $whatsapp);
$hero_title = $s['lp_hero_title'] ?? 'Grow Your Business Online';
$hero_sub   = $s['lp_hero_subtitle'] ?? 'We build systems that generate leads.';
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>B2B Growth Engine | Avansa Digital</title>
    <link rel="stylesheet" href="style.css?v=9.2">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .landing-header { padding: 20px 0; border-bottom: 1px solid var(--glass-border); background: var(--bg-main); position: sticky; top: 0; z-index: 100; }
        .lp-hero-card { display: flex; gap: 50px; align-items: center; padding: 40px 0; }
        .landing-footer { text-align: center; padding: 40px; border-top: 1px solid var(--glass-border); color: var(--text-p); }
        @media (max-width: 991px) { .lp-hero-card { flex-direction: column; text-align: center; } }
    </style>
</head>
<body id="landing-page">

    <header class="landing-header">
        <div class="container" style="display: flex; justify-content: space-between; align-items: center;">
            <div class="logo-text">
                <span style="color: transparent; -webkit-text-stroke: 1px #fff;">Avansa</span><span style="color: var(--gold);">Digital.</span>
            </div>
            <a href="https://wa.me/<?php echo $wa_clean; ?>" class="btn btn-outline" style="border-color: #25d366; color: #25d366;">
                <i class="fa-brands fa-whatsapp"></i> Chat Now
            </a>
        </div>
    </header>

    <main>
        <section class="aurora-hero" style="min-height: 80vh; padding: 60px 0;">
            <div class="liquid-blob blob-1"></div>
            
            <div class="container lp-hero-card">
                
                <div style="flex: 1.2;">
                    <span class="badge" style="background: rgba(212, 175, 55, 0.1); color: var(--gold); border-color: var(--gold);">
                        <?php echo $s['lp_hero_badge'] ?? 'B2B Special Offer'; ?>
                    </span>
                    
                    <h1 class="main-heading" style="font-size: 3rem; margin-top: 20px; line-height: 1.2;">
                        <?php echo $hero_title; ?>
                    </h1>
                    
                    <p class="hero-subtext" style="font-size: 1.1rem; margin-top: 20px;">
                        <?php echo $hero_sub; ?>
                    </p>
                    
                    <ul style="list-style: none; margin-top: 30px; color: var(--text-h); text-align: left;">
                        <li style="margin-bottom: 12px;"><i class="fa-solid fa-circle-check" style="color: var(--gold);"></i> Higher Conversion Rate Guaranteed</li>
                        <li style="margin-bottom: 12px;"><i class="fa-solid fa-circle-check" style="color: var(--gold);"></i> 5-Second WhatsApp Automation Setup</li>
                        <li style="margin-bottom: 12px;"><i class="fa-solid fa-circle-check" style="color: var(--gold);"></i> No More Manual Follow-ups</li>
                    </ul>

                    <div style="display: flex; gap: 40px; margin-top: 40px; border-top: 1px solid var(--glass-border); padding-top: 30px;">
                        <div>
                            <h4 style="font-size: 2.2rem; color: var(--text-h); margin:0;"><?php echo $s['lp_stat1_value'] ?? '50+'; ?></h4>
                            <p style="color: var(--text-p); font-size: 0.9rem;"><?php echo $s['lp_stat1_label'] ?? 'Clients'; ?></p>
                        </div>
                        <div>
                            <h4 style="font-size: 2.2rem; color: var(--text-h); margin:0;"><?php echo $s['lp_stat2_value'] ?? '100%'; ?></h4>
                            <p style="color: var(--text-p); font-size: 0.9rem;"><?php echo $s['lp_stat2_label'] ?? 'Security'; ?></p>
                        </div>
                    </div>
                </div>

                <div style="flex: 1; width: 100%;">
                    <div class="split-glass-card" style="flex-direction: column; padding: 40px; border-color: var(--gold); box-shadow: 0 0 50px rgba(212, 175, 55, 0.15);">
                        <h3 style="color: var(--text-h); text-align: center; margin-bottom: 25px;">Get Your Free Strategy Plan</h3>
                        
                        <form id="avansa-secure-form" action="process_form.php" method="POST">
                            <input type="text" name="clientName" class="premium-form-control" placeholder="Full Name" required>
                            <input type="tel" name="clientPhone" class="premium-form-control" placeholder="WhatsApp Number" required>
                            <input type="email" name="clientEmail" class="premium-form-control" placeholder="Work Email" required>
                            
                            <input type="hidden" name="serviceRequired" value="B2B Landing Page Funnel">
                            <input type="text" name="billi_mausi" style="display:none !important">
                            
                            <button type="submit" class="premium-submit-btn" style="width: 100%; padding: 18px; font-size: 1.1rem;">
                                Start Scaling Now <i class="fa-solid fa-bolt"></i>
                            </button>
                            <p style="text-align: center; font-size: 0.75rem; color: var(--text-p); margin-top: 15px;">
                                <i class="fa-solid fa-lock"></i> GDPR Compliant & Secure
                            </p>
                        </form>
                        <div id="form-response" style="text-align: center; margin-top: 15px;"></div>
                    </div>
                </div>

            </div>
        </section>

        <section style="padding: 80px 0; background: rgba(0,0,0,0.3);">
            <div class="container text-center">
                <div style="max-width: 850px; margin: 0 auto;">
                    <div style="color: var(--gold); font-size: 2rem; margin-bottom: 20px;"><i class="fa-solid fa-quote-left"></i></div>
                    <h2 style="color: var(--text-h); font-weight: 500; line-height: 1.6; font-style: italic; font-size: 1.5rem;">
                        <?php echo $s['lp_testimonial'] ?? 'Highly recommended for B2B growth.'; ?>
                    </h2>
                    <div style="margin-top: 30px;">
                        <img src="https://ui-avatars.com/api/?name=Client&background=0b3d91&color=fff" style="width: 60px; border-radius: 50%; margin-bottom: 10px;">
                        <p style="color: var(--gold); font-weight: 700; margin:0;"><?php echo $s['lp_author'] ?? 'Verified Partner'; ?></p>
                        <div style="color: var(--gold); font-size: 0.8rem; margin-top: 5px;">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="landing-footer">
        <p>© <?php echo date('Y'); ?> Avansa Digital. No distraction, just results.</p>
    </footer>

    <script>
        document.getElementById('avansa-secure-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = this.querySelector('.premium-submit-btn');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Processing...';
            
            let formData = new FormData(this);
            fetch('process_form.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success') {
                    btn.innerHTML = '<i class="fa-solid fa-check"></i> Strategy Plan Sent!';
                    btn.style.background = '#28a745';
                    this.reset();
                } else {
                    btn.innerHTML = 'Error. Try WhatsApp.';
                    btn.style.background = '#dc3545';
                    setTimeout(() => { btn.innerHTML = originalText; btn.style.background = ''; }, 3000);
                }
            });
        });
    </script>
</body>
</html>