<?php 
/* services.php - Avansa Digital Engine V8 (Fully Dynamic) */
include 'header.php'; 

// ✅ FIXED QUERY: Sirf wahi columns select kiye jo aapke table mein hain
$stmt_all_services = $conn->prepare("SELECT id, icon_class, title, description, is_active FROM services WHERE is_active = 1 ORDER BY id ASC");
$stmt_all_services->execute();
$result_all = $stmt_all_services->get_result();
?>

<main id="services-hub-page">

    <section class="aurora-hero" style="min-height: 50vh; padding: 80px 0;">
        <div class="liquid-blob blob-1"></div>
        <div class="liquid-blob blob-2" style="background: var(--royal-blue); opacity: 0.2;"></div>
        
        <div class="container text-center" style="max-width: 800px; position: relative; z-index: 2;">
            <span class="badge"><i class="fa-solid fa-layer-group"></i> Our Premium Solutions</span>
            <h1 class="main-heading" style="margin-top: 20px;">Digital Solutions Engineered for <span class="highlight">Growth & Security.</span></h1>
            <p class="hero-subtext" style="margin-top: 25px;">
                Explore our core capabilities. Every service is powered by data-driven strategies and hardened with SOC-level security protocols.
            </p>
        </div>
    </section>

    <section class="premium-portfolio-section" style="padding-top: 20px;">
        <div class="container">
            <div class="portfolio-grid-glass">
                
                <?php 
                if ($result_all && $result_all->num_rows > 0): 
                    $delay = 100;
                    while($service = $result_all->fetch_assoc()):
                        // ✅ image_url nahi hai toh default image use hogi
                        $img = 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?q=80&w=1000&auto=format&fit=crop';
                        // ✅ service_tag nahi hai toh 'Premium Service' dikhayega
                        $tag = 'Premium Service';
                ?>
                
                <div class="glass-portfolio-card" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                    <div class="portfolio-img-wrapper">
                        <div class="portfolio-img-premium" style="background-image: url('<?php echo $img; ?>');"></div>
                    </div>
                    <div class="portfolio-content-glass">
                        <span class="badge project-tag-premium" style="background: rgba(11, 61, 145, 0.1); color: var(--gold); border-color: var(--gold);">
                            <i class="<?php echo htmlspecialchars($service['icon_class']); ?>" style="margin-right: 5px;"></i> 
                            <?php echo htmlspecialchars($tag); ?>
                        </span>
                        <h3 class="project-title-premium"><?php echo htmlspecialchars($service['title']); ?></h3>
                        <p class="project-desc-premium"><?php echo htmlspecialchars($service['description']); ?></p>
                        
                        <a href="contact.php?interest=<?php echo urlencode($service['title']); ?>" class="project-link-premium btn btn-primary" style="color: #fff !important; width: 100%; text-align: center; justify-content: center; padding: 12px; margin-top: 15px;">
                            Consult Now <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <?php 
                    $delay += 100;
                    endwhile; 
                else: 
                ?>
                    <p class="text-center" style="grid-column: 1/-1;">Our architects are updating the service modules. Check back soon!</p>
                <?php endif; ?>

            </div>
        </div>
    </section>

    <!-- Rest of the sections (Integrated, Security, Scaling) remain the same -->
    <section class="premium-features-section" style="padding-top: 100px;">
        <div class="container text-center">
            <h2 class="main-heading" style="font-size: 2.2rem; margin-bottom: 40px;">The Avansa <span class="highlight">Ecosystem</span></h2>
            <div class="features-grid-3d">
                <div class="glass-feature-card">
                    <i class="fa-solid fa-link" style="font-size: 2.5rem; color: var(--gold); margin-bottom: 20px;"></i>
                    <h3 style="color: var(--text-h); margin-bottom: 15px;">Fully Integrated</h3>
                    <p>Your website, SEO, and marketing work together flawlessly under one expert team.</p>
                </div>
                <div class="glass-feature-card">
                    <i class="fa-solid fa-shield-halved" style="font-size: 2.5rem; color: var(--royal-blue); margin-bottom: 20px;"></i>
                    <h3 style="color: var(--text-h); margin-bottom: 15px;">Security at the Core</h3>
                    <p>Your business data is protected by military-grade protocols.</p>
                </div>
                <div class="glass-feature-card">
                    <i class="fa-solid fa-chart-pie" style="font-size: 2.5rem; color: var(--gold); margin-bottom: 20px;"></i>
                    <h3 style="color: var(--text-h); margin-bottom: 15px;">Data-Driven Scaling</h3>
                    <p>We use real-time analytics to refine strategies and maximize your ROI.</p>
                </div>
            </div>
        </div>
    </section>

</main>

<?php 
$stmt_all_services->close();
include 'footer.php'; 
?>