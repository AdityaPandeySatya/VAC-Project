<?php 
/* terms.php - Avansa Digital Engine V8 (Fully Dynamic Legal Page) */
include 'header.php'; 

// डेटाबेस से कांटेक्ट डिटेल्स फेच करना
$email = $site_settings['email'] ?? 'adityapandey969532@gmail.com';
$phone = $site_settings['whatsapp'] ?? '07309392739';
$address = $site_settings['address'] ?? 'Paina, Deoria, Uttar Pradesh 274604, India';
?>

<main id="legal-pages-layout">

    <section class="aurora-hero" style="min-height: 30vh; padding: 80px 0 40px 0;">
        <div class="liquid-blob blob-1" style="opacity: 0.1;"></div>
        
        <div class="container text-center" style="max-width: 800px; position: relative; z-index: 2;">
            <span class="badge" style="background: rgba(48, 48, 241, 0.1); border-color: var(--royal-blue); color: var(--text-h);">
                <i class="fa-solid fa-scale-balanced"></i> Legal Agreement
            </span>
            <h1 class="main-heading" style="font-size: 3rem; margin-top: 20px;">Terms and <span class="highlight">Conditions</span></h1>
            <p class="hero-subtext" style="margin-top: 15px; font-size: 1rem; color: var(--text-p);">
                <strong>Last Updated:</strong> <?php echo date('F j, Y'); ?>
            </p>
        </div>
    </section>

    <section style="padding-bottom: 100px;">
        <div class="container" style="max-width: 900px;">
            <div class="split-glass-card" style="flex-direction: column; padding: 60px; border-color: var(--glass-border); box-shadow: var(--card-shadow); display: block; background: var(--card-bg);">
                
                <style>
                    .legal-content h2 { color: var(--text-h); font-size: 1.6rem; margin-top: 45px; margin-bottom: 20px; border-left: 3px solid var(--gold); padding-left: 15px; text-transform: uppercase; }
                    .legal-content h2:first-child { margin-top: 0; }
                    .legal-content h3 { color: var(--text-h); font-size: 1.2rem; margin-top: 25px; margin-bottom: 15px; }
                    .legal-content p { color: #b0b0b0; font-size: 1.05rem; line-height: 1.8; margin-bottom: 25px; }
                    .legal-content ul { color: #b0b0b0; font-size: 1.05rem; line-height: 1.8; margin-bottom: 25px; padding-left: 25px; }
                    .legal-content li { margin-bottom: 12px; position: relative; }
                    .legal-content li::marker { color: var(--gold); }
                    .legal-content strong { color: var(--text-h); }
                    .legal-content a { color: var(--gold); text-decoration: none; transition: 0.3s; }
                    .legal-content a:hover { color: var(--text-h); text-decoration: underline; }
                    .contact-box { background: rgba(255,255,255,0.03); padding: 30px; border-radius: 15px; border: 1px solid var(--glass-border); margin-top: 30px; }
                </style>

                <div class="legal-content">
                    
                    <h2>Agreement to our Legal Terms</h2>
                    <p>We are <strong>Avansa Digital</strong> ("Company," "we," "us," "our"), a company registered in <strong>India</strong> at <strong><?php echo $address; ?></strong>. We operate the website <a href="<?php echo $base_url; ?>"><?php echo $base_url; ?></a> (the "Site"), as well as any other related products and services (the "Services").</p>
                    <p><strong>Avansa Digital is a B2B digital agency specializing in custom web development, cyber security audits, and automated lead generation systems for growing businesses.</strong></p>

                    <h2>1. Our Services</h2>
                    <p>The information provided when using the Services is not intended for distribution to or use by any person or entity in any jurisdiction where such use would be contrary to law.</p>

                    <h2>2. Intellectual Property Rights</h2>
                    <p>We are the owner or licensee of all intellectual property rights in our Services, including source code, databases, designs, audio, video, and text. The Content and Marks are provided "AS IS" for your internal business purpose only.</p>

                    <h2>6. Prohibited Activities</h2>
                    <p>As a user, you agree not to:</p>
                    <ul>
                        <li>Systematically retrieve data to create a database without permission.</li>
                        <li>Trick, defraud, or mislead us and other users.</li>
                        <li><strong>Use the Services to advertise or offer to sell goods and services.</strong></li>
                        <li><strong>Sell or otherwise transfer your profile.</strong></li>
                        <li><strong>Attempting to bypass any security measures of the platform.</strong></li>
                        <li><strong>Using the platform to send unsolicited promotional content (SPAM).</strong></li>
                    </ul>

                    <h2>12. Privacy Policy</h2>
                    <p>Please review our Privacy Policy: <a href="privacy.php"><?php echo $base_url; ?>privacy.php</a>. By using the Services, you agree to be bound by our Privacy Policy.</p>

                    <h2>17. Dispute Resolution</h2>
                    <h3>Informal Negotiations</h3>
                    <p>Parties agree to attempt to negotiate any Dispute informally for at least <strong>thirty (30) days</strong>.</p>
                    <h3>Binding Arbitration</h3>
                    <p>The number of arbitrators shall be <strong>one (1)</strong>. The seat of arbitration shall be <strong>DEORIA, India</strong>. The language of the proceedings shall be <strong>Hindi / English</strong>.</p>

                    <h2>20. Limitations of Liability</h2>
                    <p>OUR LIABILITY TO YOU FOR ANY CAUSE WHATSOEVER WILL AT ALL TIMES BE LIMITED TO <strong>THE AMOUNT PAID, IF ANY, BY YOU TO US.</strong></p>

                    <h2>24. SMS Text Messaging</h2>
                    <p>By opting into <strong>Avansa Digital Alerts</strong>, you consent to receive SMS for account alerts and marketing. Reply <strong>"STOP"</strong> to opt out.</p>

                    <h2>26. Contact Us</h2>
                    <p>If you have questions or comments about these terms, you may contact us at:</p>
                    
                    <div class="contact-box">
                        <strong>Avansa Digital</strong><br>
                        <p style="margin: 5px 0;"><i class="fa-solid fa-location-dot" style="color: var(--gold); margin-right: 10px;"></i> <?php echo $address; ?></p>
                        <p style="margin: 5px 0;"><i class="fa-solid fa-phone" style="color: var(--gold); margin-right: 10px;"></i> <?php echo $phone; ?></p>
                        <p style="margin: 5px 0;"><i class="fa-solid fa-envelope" style="color: var(--gold); margin-right: 10px;"></i> <a href="mailto:<?php echo $email; ?>"><?php echo $email; ?></a></p>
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