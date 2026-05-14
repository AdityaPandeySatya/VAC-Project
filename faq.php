<?php 
/* faq.php - Avansa Digital Engine V8 */

// Agar $no_header set nahi hai, tabhi header include karo
if (!isset($no_header)) {
    include 'header.php'; 
}

// 1. कांटेक्ट सेटिंग्स फेच करना (WhatsApp लिंक के लिए)
$whatsapp = "+91 7309392739"; // Fallback
$sql_settings = "SELECT setting_value FROM site_settings WHERE setting_key = 'whatsapp' LIMIT 1";
$res_settings = $conn->query($sql_settings);
if ($res_settings && $res_settings->num_rows > 0) {
    $whatsapp = $res_settings->fetch_assoc()['setting_value'];
}
$wa_clean = preg_replace('/[^0-9]/', '', $whatsapp);

// 2. FAQs फेच करना (Ordered by display_order)
$faq_sql = "SELECT * FROM faqs WHERE is_active = 1 ORDER BY display_order ASC";
$faq_res = $conn->query($faq_sql);
?>

<style>
    /* Premium Glass Accordion Styles */
    .premium-faq-item {
        background: var(--card-bg);
        border: 1px solid var(--glass-border);
        border-radius: 15px;
        margin-bottom: 20px;
        overflow: hidden;
        backdrop-filter: blur(20px);
        transition: all 0.3s ease;
        box-shadow: var(--card-shadow);
    }
    
    .premium-faq-item:hover {
        border-color: var(--gold);
        box-shadow: 0 10px 30px rgba(212, 175, 55, 0.15);
    }

    .premium-faq-item details { width: 100%; }

    .premium-faq-item summary {
        padding: 25px 30px;
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--text-h);
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        list-style: none;
    }

    .premium-faq-item summary::after {
        content: '\f067'; /* FontAwesome Plus */
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        color: var(--gold);
        transition: transform 0.3s ease;
    }

    .premium-faq-item details[open] summary::after {
        content: '\f068'; /* FontAwesome Minus */
        transform: rotate(180deg);
    }

    .premium-faq-answer {
        padding: 0 30px 25px 30px;
        color: var(--text-p);
        font-size: 1.05rem;
        line-height: 1.7;
        border-top: 1px solid rgba(128, 128, 128, 0.1);
        margin-top: 10px;
        padding-top: 20px;
    }
</style>

<main id="faq-objections-page">

    <section class="aurora-hero" style="min-height: 35vh; padding: 60px 0;">
        <div class="liquid-blob blob-1"></div>
        <div class="container text-center" style="max-width: 800px; position: relative; z-index: 2;">
            <span class="badge" style="background: rgba(0, 229, 255, 0.1); border-color: var(--gold); color: var(--gold);">
                <i class="fa-solid fa-circle-question"></i> Clear Your Doubts
            </span>
            <h1 class="main-heading" style="margin-top: 20px;">Frequently Asked <span class="highlight">Questions.</span></h1>
            <p class="hero-subtext" style="margin-top: 20px;">
                We believe in 100% transparency. Get all your technical and business questions answered right here.
            </p>
        </div>
    </section>

    <section style="padding-bottom: 100px;">
        <div class="container" style="max-width: 900px;">
            
            <?php 
            if ($faq_res && $faq_res->num_rows > 0): 
                $delay = 100;
                while($faq = $faq_res->fetch_assoc()):
            ?>
                <div class="premium-faq-item" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                    <details <?php echo ($delay == 100) ? 'open' : ''; ?>> <summary><?php echo htmlspecialchars($faq['question']); ?></summary>
                        <div class="premium-faq-answer">
                            <?php echo nl2br($faq['answer']); ?>
                        </div>
                    </details>
                </div>
            <?php 
                $delay += 100;
                endwhile; 
            else:
            ?>
                <p class="text-center">Our team is updating the FAQ list. Please check back soon!</p>
            <?php endif; ?>

        </div>
    </section>

    <section style="padding: 60px 0 100px 0;">
        <div class="container text-center">
            <div class="split-glass-card" style="flex-direction: column; padding: 50px; max-width: 800px; margin: 0 auto; border-color: var(--royal-blue);">
                <h2 class="main-heading" style="font-size: 2.2rem; margin-bottom: 15px;">Still Have Unanswered Questions?</h2>
                <p class="hero-subtext" style="margin-bottom: 30px;">Don't hesitate. Drop us a quick message on WhatsApp or book a free discovery call.</p>
                <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
                    <a href="https://wa.me/<?php echo $wa_clean; ?>?text=Hi%20Avansa,%20I%20have%20a%20question." target="_blank" class="btn btn-primary" style="background: #25d366; color: #fff !important; font-size: 1.1rem; padding: 15px 35px;">
                        <i class="fa-brands fa-whatsapp" style="margin-right: 10px;"></i> Chat With Us
                    </a>
                    <a href="contact.php" class="btn btn-outline" style="border: 1px solid var(--gold); color: var(--text-h); font-size: 1.1rem; padding: 15px 35px;">
                        Go to Contact Form
                    </a>
                </div>
            </div>
        </div>
    </section>

</main>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const revealItems = document.querySelectorAll('.premium-faq-item');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = "1";
                    entry.target.style.transform = "translateY(0px)";
                }
            });
        }, { threshold: 0.1 });

        revealItems.forEach(item => {
            item.style.opacity = "0";
            item.style.transform = "translateY(20px)";
            item.style.transition = "all 0.5s ease-out";
            observer.observe(item);
        });
    });
</script>

<?php 
// Niche jahan footer include hota hai wahan ye likhein
if (!isset($no_footer)) {
    include 'footer.php'; 
}
?>