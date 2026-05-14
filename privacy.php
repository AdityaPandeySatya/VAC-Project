<?php 
/* privacy.php - Avansa Digital Engine V8 (Fully Dynamic Legal Page) */
include 'header.php'; 

// डेटाबेस से कांटेक्ट डिटेल्स फेच करना
$email = $site_settings['email'] ?? 'info@avansadigital.com';
$phone = $site_settings['whatsapp'] ?? '+91 7309392739';
$address = $site_settings['address'] ?? 'Paina, Deoria, Uttar Pradesh';
?>

<main id="legal-pages-layout">

    <section class="aurora-hero" style="min-height: 30vh; padding: 80px 0 40px 0;">
        <div class="liquid-blob blob-1" style="opacity: 0.1;"></div>
        
        <div class="container text-center" style="max-width: 800px; position: relative; z-index: 2;">
            <span class="badge" style="background: rgba(48, 48, 241, 0.1); border-color: var(--royal-blue); color: var(--text-h);">
                <i class="fa-solid fa-shield-halved"></i> Data Protection
            </span>
            <h1 class="main-heading" style="font-size: 3rem; margin-top: 20px;">Privacy <span class="highlight">Policy</span></h1>
            <p class="hero-subtext" style="margin-top: 15px; font-size: 1rem; color: var(--text-p);">
                <strong>Last Updated:</strong> <?php echo date('F j, Y'); ?>
            </p>
        </div>
    </section>

    <section style="padding-bottom: 100px;">
        <div class="container" style="max-width: 900px;">
            <div class="split-glass-card" style="flex-direction: column; padding: 60px; border-color: var(--glass-border); box-shadow: var(--card-shadow); display: block; background: var(--card-bg);">
                
                <style>
                    .legal-content h2 { color: var(--text-h); font-size: 1.6rem; margin-top: 45px; margin-bottom: 20px; border-left: 3px solid var(--gold); padding-left: 15px; }
                    .legal-content h2:first-child { margin-top: 0; }
                    .legal-content p { color: #b0b0b0; font-size: 1.05rem; line-height: 1.8; margin-bottom: 25px; }
                    .legal-content ul { color: #b0b0b0; font-size: 1.05rem; line-height: 1.8; margin-bottom: 25px; padding-left: 25px; }
                    .legal-content li { margin-bottom: 12px; position: relative; }
                    .legal-content li::marker { color: var(--gold); }
                    .legal-content strong { color: var(--text-h); }
                    .contact-box { background: rgba(255,255,255,0.03); padding: 30px; border-radius: 15px; border: 1px solid var(--glass-border); margin-top: 30px; }
                </style>

                <div class="legal-content">
                    
                    <h2>1. Introduction</h2>
                    <p>Welcome to <strong>Avansa Digital</strong>. We respect your privacy and are committed to protecting your personal data. This privacy policy will inform you as to how we look after your personal data when you visit our website and tell you about your privacy rights and how the law protects you.</p>

                    <h2>2. The Data We Collect About You</h2>
                    <p>Personal data means any information about an individual from which that person can be identified. We may collect, use, store and transfer different kinds of personal data about you which we have grouped together as follows:</p>
                    <ul>
                        <li><strong>Identity Data:</strong> includes first name, last name, or similar identifier.</li>
                        <li><strong>Contact Data:</strong> includes billing address, email address and telephone numbers.</li>
                        <li><strong>Technical Data:</strong> includes IP address, browser type, time zone setting, and operating system.</li>
                        <li><strong>Usage Data:</strong> includes information about how you use our website, products and services.</li>
                    </ul>

                    <h2>3. How We Use Your Personal Data</h2>
                    <p>We will only use your personal data when the law allows us to. Most commonly, we use it for:</p>
                    <ul>
                        <li>Executing service contracts (Web Development, Lead Gen, etc.).</li>
                        <li>Managing our relationship with you (Project updates).</li>
                        <li>Improving our website and service security.</li>
                    </ul>

                    <h2>4. Data Security</h2>
                    <p>As a digital agency focused on <strong>Cyber Security</strong>, data integrity is our top priority. We have put in place robust security measures to prevent your personal data from being accidentally lost, used or accessed in an unauthorized way. We use encrypted servers and SOC-standard protocols for data handling.</p>

                    <h2>5. Third-Party Links</h2>
                    <p>This website may include links to third-party websites. Clicking on those links may allow third parties to collect or share data about you. We do not control these third-party websites and are not responsible for their privacy statements.</p>

                    <h2>6. Contact Us</h2>
                    <p>If you have any questions about this privacy policy or our privacy practices, please contact us:</p>
                    
                    <div class="contact-box">
                        <strong>Avansa Digital</strong><br>
                        <p style="margin: 5px 0;"><i class="fa-solid fa-envelope" style="color: var(--gold); margin-right: 10px;"></i> <?php echo $email; ?></p>
                        <p style="margin: 5px 0;"><i class="fa-solid fa-phone" style="color: var(--gold); margin-right: 10px;"></i> <?php echo $phone; ?></p>
                        <p style="margin: 5px 0;"><i class="fa-solid fa-location-dot" style="color: var(--gold); margin-right: 10px;"></i> <?php echo $address; ?></p>
                    </div>

                </div>
            </div>
        </div>
    </section>

</main>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const content = document.querySelector('.split-glass-card');
        if (content) {
            content.style.opacity = "0";
            content.style.transform = "translateY(30px)";
            content.style.transition = "all 0.8s ease-out";
            
            setTimeout(() => {
                content.style.opacity = "1";
                content.style.transform = "translateY(0)";
            }, 200);
        }
    });
</script>

<?php include 'footer.php'; ?>