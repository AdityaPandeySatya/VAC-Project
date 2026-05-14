<?php 
/* refund.php - Avansa Digital Legal Page */
include 'header.php'; 
?>

<style>
    /* =========================================
       LEGAL PAGE SPECIFIC CSS (Matches Avansa Theme)
       ========================================= */
    .policy-hero {
        padding: 80px 0 40px 0;
        text-align: center;
        position: relative;
    }
    
    .glass-policy-container {
        background: var(--card-bg, rgba(255, 255, 255, 0.7));
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border, rgba(11, 61, 145, 0.1));
        border-radius: 20px;
        padding: 50px;
        margin-bottom: 80px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.05);
        color: var(--text-p);
        line-height: 1.8;
    }

    [data-theme="dark"] .glass-policy-container {
        background: rgba(15, 23, 42, 0.6);
        box-shadow: 0 10px 40px rgba(0,0,0,0.5);
    }

    .policy-section {
        margin-bottom: 40px;
    }

    .policy-section h2 {
        color: var(--text-h);
        font-size: 1.5rem;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
        border-bottom: 1px solid var(--glass-border);
        padding-bottom: 10px;
    }

    .policy-section h2 i {
        color: var(--gold, #008394);
    }

    .policy-list {
        list-style: none;
        padding-left: 0;
    }

    .policy-list li {
        position: relative;
        padding-left: 25px;
        margin-bottom: 12px;
    }

    .policy-list li::before {
        content: '▹';
        position: absolute;
        left: 0;
        color: var(--royal-blue, #0b3d91);
        font-weight: bold;
    }

    [data-theme="dark"] .policy-list li::before {
        color: var(--cyan, #00E5FF);
    }

    .last-updated {
        text-align: center;
        font-size: 13px;
        color: var(--text-muted);
        margin-top: -20px;
        margin-bottom: 40px;
        font-weight: 600;
        letter-spacing: 1px;
    }

    @media (max-width: 768px) {
        .glass-policy-container { padding: 30px 20px; }
        .policy-section h2 { font-size: 1.3rem; }
    }
</style>

<main id="refund-policy-page">

    <section class="policy-hero">
        <div class="container">
            <span class="badge" style="background: rgba(11, 61, 145, 0.1); color: var(--gold); border: 1px solid var(--gold); padding: 5px 15px; border-radius: 20px; font-weight: 700; font-size: 12px;">Legal & Compliance</span>
            <h1 class="main-heading" style="font-size: 3rem; margin-top: 20px; color: var(--text-h);">Refund & <span class="highlight">Cancellation Policy</span></h1>
            <p class="hero-subtext" style="max-width: 600px; margin: 20px auto 0; color: var(--text-p);">We believe in 100% transparency. Please read our refund rules carefully before engaging in our digital services.</p>
        </div>
    </section>

    <div class="last-updated">
        <i class="fa-regular fa-clock"></i> LAST UPDATED: <?php echo date('F d, Y'); ?>
    </div>

    <section class="container" style="max-width: 900px;">
        <div class="glass-policy-container reveal-scale">
            
            <div class="policy-section">
                <h2><i class="fa-solid fa-handshake-angle"></i> 1. General Philosophy</h2>
                <p>At <strong>Avansa Digital</strong>, we strive to deliver high-quality, secure, and scalable digital solutions. Because our services involve significant human labor, technical resources, and dedicated time from our engineering and marketing teams, our refund policy reflects the irreversible nature of digital services.</p>
            </div>

            <div class="policy-section">
                <h2><i class="fa-solid fa-code"></i> 2. Web Development & Custom Software</h2>
                <p>Web design and custom development projects require extensive planning and resource allocation. Therefore:</p>
                <ul class="policy-list">
                    <li><strong>Advance Payments:</strong> The initial deposit/advance payment is strictly <strong>non-refundable</strong> once the project kickoff phase has commenced.</li>
                    <li><strong>Mid-Project Cancellation:</strong> If a project is canceled by the client after work has begun but before completion, the client will be billed for the pro-rated hours worked up to that point.</li>
                    <li><strong>Completed Projects:</strong> No refunds are possible once the website/software has been deployed or the final source code has been handed over.</li>
                </ul>
            </div>

            <div class="policy-section">
                <h2><i class="fa-solid fa-chart-line"></i> 3. SEO, Lead Generation & Marketing</h2>
                <p>Digital marketing and SEO are ongoing, dynamic processes that yield results over time.</p>
                <ul class="policy-list">
                    <li>SEO and Marketing retainer fees are <strong>non-refundable</strong> for the active month.</li>
                    <li>Clients may cancel month-to-month retainers by providing a <strong>30-day written notice</strong> to our team.</li>
                    <li>We do not guarantee specific search engine rankings or exact lead volumes, as these depend on third-party algorithms (like Google/Meta) beyond our direct control.</li>
                </ul>
            </div>

            <div class="policy-section">
                <h2><i class="fa-solid fa-server"></i> 4. Hosting, Domains & Third-Party Assets</h2>
                <ul class="policy-list">
                    <li>Domain name registrations, SSL certificates, and cloud server hosting fees are processed through third-party vendors and are <strong>100% non-refundable</strong> under any circumstances.</li>
                    <li>Any third-party premium plugins, APIs, or software licenses purchased on behalf of the client cannot be refunded once bought.</li>
                </ul>
            </div>

            <div class="policy-section">
                <h2><i class="fa-solid fa-money-bill-transfer"></i> 5. Refund Processing</h2>
                <p>If a refund is legally approved by the Avansa Digital management team (in exceptional cases before project initiation):</p>
                <ul class="policy-list">
                    <li>The refund will be processed to the original payment method used.</li>
                    <li>Processing time may take between <strong>7 to 14 business days</strong> depending on the banking gateway.</li>
                    <li>Any transaction fees or payment gateway charges incurred during the original transaction will be deducted from the final refund amount.</li>
                </ul>
            </div>

            <div class="policy-section" style="margin-bottom: 0; border-top: 1px dashed var(--glass-border); padding-top: 30px; margin-top: 40px;">
                <h2><i class="fa-solid fa-envelope-open-text"></i> Questions? Let's Talk</h2>
                <p>If you have any questions regarding our Refund and Cancellation Policy, or if you wish to discuss an ongoing project, please contact our support team immediately.</p>
                <a href="contact.php" class="btn btn-outline" style="display: inline-block; margin-top: 15px; border: 1px solid var(--royal-blue); color: var(--text-h); padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: bold;">
                    Contact Support Team <i class="fa-solid fa-arrow-right" style="margin-left: 8px;"></i>
                </a>
            </div>

        </div>
    </section>

</main>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = "1";
                    entry.target.style.transform = "translateY(0)";
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.reveal-scale').forEach(el => {
            el.style.opacity = "0";
            el.style.transform = "translateY(20px)";
            el.style.transition = "all 0.6s ease-out";
            observer.observe(el);
        });
    });
</script>

<?php include 'footer.php'; ?>