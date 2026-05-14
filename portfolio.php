<?php 
/* portfolio.php - Avansa Digital Engine V8 (Fully Dynamic) */
include 'header.php'; 

// 1. Featured Success Story फेच करना (is_featured = 1)
$feat_sql = "SELECT * FROM portfolio WHERE is_active = 1 AND is_featured = 1 ORDER BY id DESC LIMIT 1";
$feat_res = $conn->query($feat_sql);
$featured = ($feat_res && $feat_res->num_rows > 0) ? $feat_res->fetch_assoc() : null;

// 2. बाकी प्रोजेक्ट्स फेच करना (जो Featured नहीं हैं)
$port_sql = "SELECT * FROM portfolio WHERE is_active = 1 AND is_featured = 0 ORDER BY id DESC";
$port_res = $conn->query($port_sql);
?>

<style>
    /* 👇 BLUR REMOVE KARNE KE LIYE OVERRIDE ADD KIYA HAI 👇 */
    .split-glass-card, 
    .glass-portfolio-card, 
    .portfolio-content-glass {
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
    }
</style>

<main id="portfolio-case-studies-page">

    <section class="aurora-hero" style="min-height: 40vh; padding: 80px 0;">
        <div class="liquid-blob blob-1"></div>
        <div class="container text-center" style="max-width: 800px; position: relative; z-index: 2;">
            <span class="badge"><i class="fa-solid fa-chart-line"></i> Proven Results</span>
            <h1 class="main-heading" style="margin-top: 20px;">Don't Just Take Our Word.<br><span class="highlight">Look At The Data.</span></h1>
            <p class="hero-subtext" style="margin-top: 25px;">
                Explore our case studies to see how our custom web architectures and marketing strategies deliver measurable ROI.
            </p>
        </div>
    </section>

    <?php if ($featured): ?>
    <section class="premium-services-section" style="padding-bottom: 80px;">
        <div class="container">
            <div class="text-center" style="margin-bottom: 40px;">
                <h2 class="main-heading" style="font-size: 2.2rem;">Featured <span class="highlight">Success Story</span></h2>
            </div>

            <div class="split-glass-card" style="border-color: var(--gold); box-shadow: 0 0 40px var(--blue-glow); padding: 50px;">
                
                <div class="hero-image-right" style="flex: 1;">
                    <div class="portfolio-img-wrapper" style="border: none; height: 100%;">
                        <?php $f_img = !empty($featured['image_url']) ? 'uploads/portfolio/'.$featured['image_url'] : 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=1000'; ?>
                        <img src="<?php echo $f_img; ?>" alt="Featured Project" style="width: 100%; height: 100%; object-fit: cover; border-radius: 20px;">
                    </div>
                </div>

                <div class="hero-content-left" style="flex: 1.2;">
                    <span class="badge" style="background: rgba(0, 229, 255, 0.1); color: var(--gold); border-color: var(--gold);"><?php echo htmlspecialchars($featured['project_tag']); ?></span>
                    <h3 class="feature-title" style="font-size: 2rem; margin-top: 15px;"><?php echo htmlspecialchars($featured['project_title']); ?></h3>
                    
                    <p class="feature-desc" style="margin-bottom: 25px;">
                        <strong>The Challenge:</strong> <?php echo htmlspecialchars($featured['challenge'] ?? $featured['project_desc']); ?>
                    </p>
                    <p class="feature-desc" style="margin-bottom: 30px;">
                        <strong>The Avansa Solution:</strong> <?php echo htmlspecialchars($featured['solution'] ?? 'We optimized the core architecture for growth.'); ?>
                    </p>

                    <div style="display: flex; gap: 20px; margin-bottom: 30px;">
                        <div style="background: rgba(220, 53, 69, 0.1); border: 1px solid rgba(220, 53, 69, 0.3); padding: 15px 25px; border-radius: 15px; flex: 1;">
                            <span style="display: block; color: #dc3545; font-size: 0.8rem; font-weight: 700; text-transform: uppercase;">Before</span>
                            <h4 style="color: var(--text-h); font-size: 1.3rem; margin-top: 5px;"><?php echo htmlspecialchars($featured['before_stat'] ?? 'Inactive'); ?></h4>
                        </div>
                        <div style="background: rgba(40, 167, 69, 0.1); border: 1px solid rgba(40, 167, 69, 0.3); padding: 15px 25px; border-radius: 15px; flex: 1; position: relative;">
                            <span style="display: block; color: #28a745; font-size: 0.8rem; font-weight: 700; text-transform: uppercase;">After</span>
                            <h4 style="color: var(--text-h); font-size: 1.3rem; margin-top: 5px;"><?php echo htmlspecialchars($featured['after_stat'] ?? 'Growth'); ?></h4>
                        </div>
                    </div>

                    <a href="contact.php?interest=<?php echo urlencode($featured['project_title']); ?>" class="btn btn-outline" style="border: 1px solid var(--gold); color: var(--gold);">I Want Similar Results <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <section class="premium-portfolio-section" style="padding-top: 50px;">
        <div class="container">
            <h2 class="main-heading text-center" style="font-size: 2.2rem; margin-bottom: 50px;">Recent <span class="highlight">Deployments</span></h2>
            
            <div class="portfolio-grid-glass">
                
                <?php 
                if ($port_res && $port_res->num_rows > 0): 
                    $delay = 100;
                    while($row = $port_res->fetch_assoc()):
                        $p_img = !empty($row['image_url']) ? 'uploads/portfolio/'.$row['image_url'] : 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?q=80&w=1000';
                ?>
                
                <div class="glass-portfolio-card" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                    <div class="portfolio-img-wrapper">
                        <div class="portfolio-img-premium" style="background-image: url('<?php echo $p_img; ?>');"></div>
                    </div>
                    <div class="portfolio-content-glass">
                        <span class="badge project-tag-premium"><?php echo htmlspecialchars($row['project_tag']); ?></span>
                        <h3 class="project-title-premium"><?php echo htmlspecialchars($row['project_title']); ?></h3>
                        <p class="project-desc-premium"><?php echo htmlspecialchars($row['project_desc']); ?></p>
                        <a href="<?php echo htmlspecialchars($row['project_link']); ?>" target="_blank" class="project-link-premium">View Project <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                    </div>
                </div>

                <?php 
                    $delay += 100;
                    endwhile; 
                else:
                    echo "<p class='text-center' style='grid-column: 1/-1;'>Our architects are deploying new projects. Check back soon!</p>";
                endif; 
                ?>

            </div>
        </div>
    </section>

    <section style="padding: 100px 0;">
        <div class="container">
            <div class="split-glass-card" style="text-align: center; flex-direction: column; padding: 60px 40px; border-color: var(--royal-blue);">
                <h2 class="main-heading" style="font-size: 2.5rem; margin-bottom: 15px;">Your Business Could Be Our Next Success Story.</h2>
                <p class="hero-subtext" style="margin-bottom: 30px; max-width: 600px; margin-left: auto; margin-right: auto;">We don't just promise results; we engineer them. Let's look at your current numbers and figure out how to double them.</p>
                <a href="contact.php" class="btn btn-primary" style="font-size: 1.1rem; padding: 15px 35px;">Start Your Growth Project <i class="fa-solid fa-rocket"></i></a>
            </div>
        </div>
    </section>

</main>

<?php include 'footer.php'; ?>