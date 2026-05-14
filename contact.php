<?php 
/* contact.php - Avansa Digital Engine V8 (Fully Dynamic) */
include 'header.php'; 

// 1. डेटाबेस से कांटेक्ट डिटेल्स फेच करना (Assuming site_settings table)
// अगर टेबल नहीं है, तो नीचे दिए गए SQL को रन कर लेना।
$whatsapp = "+91 7309392739"; // Fallback values
$email = "adityapandey969532@gmail.com";
$address = "Paina, barhaj, Deoria, Uttar Pradesh 274604";

$sql_settings = "SELECT setting_key, setting_value FROM site_settings WHERE setting_key IN ('whatsapp', 'email', 'address')";
$res_settings = $conn->query($sql_settings);

if ($res_settings && $res_settings->num_rows > 0) {
    while($row = $res_settings->fetch_assoc()) {
        if ($row['setting_key'] == 'whatsapp') $whatsapp = $row['setting_value'];
        if ($row['setting_key'] == 'email') $email = $row['setting_value'];
        if ($row['setting_key'] == 'address') $address = $row['setting_value'];
    }
}

// WhatsApp लिंक के लिए नंबर को क्लीन करना (सिर्फ नंबर्स रखना)
$wa_clean = preg_replace('/[^0-9]/', '', $whatsapp);

// 2. URL से इंटरेस्ट चेक करना (Services page से आने वाले क्लाइंट्स के लिए)
$interest = isset($_GET['interest']) ? $_GET['interest'] : '';
?>

<main id="contact-page-funnel">

    <section class="aurora-hero" style="min-height: 35vh; padding: 60px 0;">
        <div class="liquid-blob blob-1"></div>
        <div class="container text-center" style="max-width: 800px; position: relative; z-index: 2;">
            <span class="badge"><i class="fa-solid fa-headset"></i> 24/7 Support Setup</span>
            <h1 class="main-heading" style="margin-top: 20px;">Let's Build Something <span class="highlight">Extraordinary.</span></h1>
            <p class="hero-subtext" style="margin-top: 20px;">
                Ready to scale your business? Choose the communication method that works best for you. Our technical team usually responds within 2 hours.
            </p>
        </div>
    </section>

    <section style="padding-bottom: 100px;">
        <div class="container">
            <div class="split-glass-card" style="align-items: flex-start; padding: 50px; border-color: var(--gold); box-shadow: 0 0 40px var(--blue-glow);">

                <div class="hero-content-left" style="flex: 1;">
                    <h2 class="main-heading" style="font-size: 2.2rem; margin-bottom: 15px;">Direct <span class="highlight">Access</span></h2>
                    <p class="hero-subtext" style="font-size: 1.05rem; margin-bottom: 30px;">
                        Hate filling out forms? No problem. Click any card below to reach us instantly.
                    </p>

                    <div style="display: flex; flex-direction: column; gap: 20px;">
                        
                        <a href="https://wa.me/<?php echo $wa_clean; ?>?text=Hi%20Avansa%20Digital,%20I%20want%20to%20discuss%20a%20project." target="_blank" class="glass-feature-card" style="padding: 20px 25px; display: flex; align-items: center; gap: 20px; flex-direction: row; text-decoration: none;">
                            <i class="fa-brands fa-whatsapp" style="font-size: 2.8rem; color: #25D366;"></i>
                            <div style="text-align: left;">
                                <h4 style="color: var(--text-h); font-size: 1.2rem; margin-bottom: 5px;">Chat on WhatsApp</h4>
                                <p style="color: var(--text-p); font-size: 0.95rem; margin: 0;"><?php echo $whatsapp; ?></p>
                            </div>
                        </a>

                        <a href="mailto:<?php echo $email; ?>?subject=New%20Project%20Inquiry" class="glass-feature-card" style="padding: 20px 25px; display: flex; align-items: center; gap: 20px; flex-direction: row; text-decoration: none;">
                            <i class="fa-solid fa-envelope-open-text" style="font-size: 2.5rem; color: var(--gold);"></i>
                            <div style="text-align: left;">
                                <h4 style="color: var(--text-h); font-size: 1.2rem; margin-bottom: 5px;">Email Our Team</h4>
                                <p style="color: var(--text-p); font-size: 0.95rem; margin: 0; word-break: break-all;"><?php echo $email; ?></p>
                            </div>
                        </a>

                        <div class="glass-feature-card" style="padding: 20px 25px; display: flex; align-items: center; gap: 20px; flex-direction: row; cursor: default;">
                            <i class="fa-solid fa-location-dot" style="font-size: 2.5rem; color: var(--royal-blue);"></i>
                            <div style="text-align: left;">
                                <h4 style="color: var(--text-h); font-size: 1.2rem; margin-bottom: 5px;">Headquarters</h4>
                                <p style="color: var(--text-p); font-size: 0.95rem; margin: 0;"><?php echo $address; ?></p>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="hero-image-right" style="flex: 1.2; width: 100%;">
                    <div style="background: var(--card-bg); padding: 40px; border-radius: 20px; border: 1px solid var(--glass-border); position: relative; box-shadow: var(--card-shadow);">
                        
                        <span class="badge" style="margin-bottom: 25px; background: rgba(40, 167, 69, 0.1); color: #28a745; border-color: #28a745;">
                            <i class="fa-solid fa-shield-check"></i> 256-bit Secure Form
                        </span>

                        <h3 style="color: var(--text-h); font-size: 1.6rem; margin-bottom: 25px;">Submit Project Details</h3>

                        <form id="avansa-secure-form" action="process_form.php" method="POST">
                            <div class="premium-form-group">
                                <input type="text" id="clientName" name="clientName" class="premium-form-control" placeholder="Full Name / Company Name" required>
                            </div>

                            <div class="premium-form-group">
                                <input type="email" id="clientEmail" name="clientEmail" class="premium-form-control" placeholder="Professional Email" required>
                            </div>

                            <div class="premium-form-group">
                                <input type="tel" id="clientPhone" name="clientPhone" class="premium-form-control" placeholder="Direct WhatsApp Number" required>
                            </div>

                            <div class="premium-form-group">
                                <select id="serviceRequired" name="serviceRequired" class="premium-form-control" required>
                                    <option value="" disabled <?php echo empty($interest) ? 'selected' : ''; ?>>Select Service Required</option>
                                    <option value="Web Development" <?php echo ($interest == 'Custom Web Development') ? 'selected' : ''; ?>>Custom Web Development</option>
                                    <option value="Lead Generation" <?php echo ($interest == 'Lead Generation Systems') ? 'selected' : ''; ?>>Lead Generation System</option>
                                    <option value="SEO Optimization" <?php echo ($interest == 'SEO & Digital Promotion') ? 'selected' : ''; ?>>SEO & Marketing</option>
                                    <option value="Other Consultation" <?php echo ($interest == 'Social Media Management') ? 'selected' : ''; ?>>Other Consultation</option>
                                </select>
                            </div>

                            <div class="premium-form-group">
                                <textarea id="clientMessage" name="clientMessage" class="premium-form-control" placeholder="Tell us about your project or business goals..." rows="4" required></textarea>
                            </div>
                            
                            <input type="text" name="billi_mausi" style="display:none !important" tabindex="-1" autocomplete="off">
                            
                            <button type="submit" class="premium-submit-btn" style="display: flex; justify-content: center; align-items: center; gap: 10px; width: 100%;">
                                <i class="fa-solid fa-paper-plane"></i> Send Secure Message
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

</main>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const revealItems = document.querySelectorAll('#contact-page-funnel section, .glass-feature-card');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = "1";
                    entry.target.style.filter = "blur(0px)";
                    entry.target.style.transform = "translateY(0px)";
                }
            });
        }, { threshold: 0.1 });

        revealItems.forEach(item => {
            item.style.opacity = "0";
            item.style.filter = "blur(10px)";
            item.style.transform = "translateY(20px)";
            item.style.transition = "all 0.6s ease-out";
            observer.observe(item);
        });
    });
</script>

<?php include 'footer.php'; ?>