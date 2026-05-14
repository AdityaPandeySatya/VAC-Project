<?php 
include 'header.php'; 

// 1. Caching Mechanism to reduce TTFB and DB load
function get_cached_query($conn, $query, $cache_key, $ttl = 3600) {
    $cache_file = __DIR__ . "/cache/{$cache_key}.json";
    if (file_exists($cache_file) && (time() - filemtime($cache_file)) < $ttl) {
        return json_decode(file_get_contents($cache_file), true);
    }
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    if (!is_dir(__DIR__ . '/cache')) mkdir(__DIR__ . '/cache', 0777, true);
    file_put_contents($cache_file, json_encode($result));
    return $result;
}

// 2. Fetch all data at once (Cached)
$settings_data = get_cached_query($conn, "SELECT setting_key, setting_value FROM site_settings", 'site_settings');
$settings = array_column($settings_data, 'setting_value', 'setting_key');

$tech_items = get_cached_query($conn, "SELECT icon_class, title FROM tech_marquee WHERE is_active = 1 ORDER BY display_order ASC", 'tech_marquee');
$why_us_items = get_cached_query($conn, "SELECT icon_class, icon_color_class, title, description FROM why_us WHERE is_active = 1 ORDER BY display_order ASC LIMIT 3", 'why_us');
$services_items = get_cached_query($conn, "SELECT icon_class, title, description FROM services WHERE is_active = 1 ORDER BY id ASC LIMIT 3", 'services');
$portfolio_items = get_cached_query($conn, "SELECT project_tag, project_title, project_link, image_url FROM portfolio WHERE is_active = 1 ORDER BY id DESC LIMIT 2", 'portfolio');
$testimonials = get_cached_query($conn, "SELECT name, designation, message, image_url, rating FROM testimonials ORDER BY id DESC LIMIT 5", 'testimonials');

// 3. Fallbacks
$hero_title = $settings['hero_title'] ?? 'We Build High-Converting <span class="highlight">Websites</span> for Small Businesses That Generate Leads'; 
$hero_subtitle = $settings['hero_subtitle'] ?? 'Helping small businesses generate leads and increase conversions with high-performance, secure web applications.';
$hero_image = $settings['hero_image'] ?? 'hero-img.webp'; // Use WebP

$about_badge = $settings['about_badge'] ?? 'Our Philosophy';
$about_heading = $settings['about_heading'] ?? 'Driven by Code, <span class="highlight">Secured by Design.</span>';
$about_desc = $settings['about_desc'] ?? 'We engineer custom web applications from the ground up to ensure high performance...';

$why_us_badge = $settings['why_us_badge'] ?? 'The Avansa Advantage';
$why_us_heading = $settings['why_us_heading'] ?? 'Why High-Paying Clients <br> <span class="highlight">Choose Us</span>';
$services_heading = $settings['services_heading'] ?? 'Core <span class="highlight">Solutions</span>';
$portfolio_badge = $settings['portfolio_badge'] ?? 'Proven Results';
$portfolio_heading = $settings['portfolio_heading'] ?? 'Live <span class="highlight">Deployments</span>';
$testi_heading = $settings['testi_heading'] ?? 'What Clients <span class="highlight">Say</span>';
$video_heading = $settings['video_heading'] ?? 'See The System <br><span class="highlight">In Action</span>';
$video_desc = $settings['video_desc'] ?? 'Watch how our automated lead generation funnels capture traffic...';
$video_id = $settings['video_id'] ?? 'YOUR_VIDEO_ID'; 
$contact_badge = $settings['contact_badge'] ?? 'Let\'s Build It';
$contact_heading = $settings['contact_heading'] ?? 'Ready to Scale <span class="highlight">Your Business?</span>';
$contact_desc = $settings['contact_desc'] ?? 'Fill out the form below and our growth experts will get in touch.';
?>

<body id="avansa-engine-v9">
    <!-- REMOVED PRELOADER: Preloaders artificially delay LCP and penalize Core Web Vitals heavily -->

    <main>
        <section class="aurora-hero reveal-scale" id="home">
            <div class="liquid-blob blob-1"></div>
            <div class="liquid-blob blob-2"></div>
            <div class="container tilt-container">
                <div class="split-glass-card" id="tiltCard">
                    <div class="hero-content-left tilt-content-z">
                        <span class="badge">Premium Growth Partner</span>
                        <h1 class="main-heading"><?= $hero_title; ?></h1>
                        <p class="hero-subtext"><?= $hero_subtitle; ?></p>
                        
                        <div class="hero-buttons">
                            <a href="contact.php" class="btn btn-primary">Book Strategy Call</a>
                            <a href="portfolio.php" class="btn btn-outline btn-glass">View Case Studies</a>
                        </div>
                        
                        <div class="trust-indicators">
                            <span><i class="fa-solid fa-shield-check icon-gold"></i> 100% Secure</span>
                            <span><i class="fa-solid fa-robot icon-gold"></i> Auto-Followups</span>
                            <span><i class="fa-solid fa-bolt icon-gold"></i> Fast Delivery</span>
                        </div>
                    </div>

                    <div class="hero-image-right tilt-image-z">
                        <div class="portfolio-img-wrapper hero-img-clean">
                            <!-- High priority LCP image with WebP fallback -->
                            <picture>
                                <source srcset="<?= htmlspecialchars(str_replace(['.jpg', '.png'], '.webp', $hero_image)); ?>" type="image/webp">
                                <img src="<?= htmlspecialchars($hero_image); ?>" alt="Premium Tech Setup" width="600" height="400" fetchpriority="high" decoding="sync">
                            </picture>
                            <div class="badge hero-badge">
                                <span class="text-gold text-lg">★ 5.0</span>
                                <p class="text-bold text-h m-0">Top Rated Agency</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="premium-marquee-container reveal-scale">
            <div class="premium-tech-track">
                <?php 
                $marquee_html = '';
                if (!empty($tech_items)) {
                    foreach($tech_items as $t) {
                        $marquee_html .= '<span class="premium-tech-item"><i class="' . htmlspecialchars($t['icon_class']) . '"></i> ' . htmlspecialchars($t['title']) . '</span>';
                    }
                } else {
                    $marquee_html = '<div class="premium-tech-item"><i class="fa-solid fa-bolt"></i> 5-Second WhatsApp Automation</div><div class="premium-tech-item"><i class="fa-solid fa-shield-halved"></i> Zero Lead Leakage</div>';
                }
                echo $marquee_html . $marquee_html; // Duplicated for seamless loop
                ?>
            </div>
        </section>

        <section id="about" class="about-premium-section reveal-scale section-padding">
            <div class="container text-center max-w-800 mx-auto">
                <span class="badge mb-20"><?= $about_badge; ?></span>
                <h2 class="about-heading mb-25 text-2xl"><?= $about_heading; ?></h2>
                <p class="about-desc text-lg lh-18"><?= $about_desc; ?></p>
                <div class="mt-30">
                    <a href="about.php" class="btn btn-outline btn-glass">Read Our Full Story</a>
                </div>
            </div>
        </section>

        <section class="premium-features-section reveal-scale section-padding" id="why-us">
            <div class="container">
                <div class="section-header text-center">
                    <span class="badge"><?= $why_us_badge; ?></span>
                    <h2 class="main-heading"><?= $why_us_heading; ?></h2>
                </div>
                
                <div class="features-grid-3d">
                    <?php foreach($why_us_items as $w): ?>
                        <div class="glass-feature-card">
                            <div class="feature-content-z">
                                <div class="feature-icon-smart <?= htmlspecialchars($w['icon_color_class'] ?? '') ?>">
                                    <i class="<?= htmlspecialchars($w['icon_class']) ?>"></i>
                                </div>
                                <h3 class="feature-title"><?= htmlspecialchars($w['title']) ?></h3>
                                <p class="feature-desc"><?= htmlspecialchars($w['description']) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="premium-services-section reveal-scale section-padding bg-light-blue border-y" id="services">
            <div class="container">
                <div class="section-header text-center">
                    <h2 class="main-heading"><?= $services_heading; ?></h2>
                </div>
                
                <div class="services-grid-glass">
                    <?php foreach($services_items as $s): ?>
                        <div class="glass-service-card reveal-scale text-left">
                            <i class="<?= htmlspecialchars($s['icon_class']) ?> service-icon-premium icon-2xl"></i>
                            <h3 class="feature-title"><?= htmlspecialchars($s['title']) ?></h3>
                            <p class="feature-desc"><?= htmlspecialchars($s['description']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="text-center mt-40">
                    <a href="services.php" class="btn btn-outline btn-gold">Explore All Services <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </section>

        <section class="premium-portfolio-section reveal-scale section-padding" id="portfolio">
            <div class="container">
                <div class="section-header text-center">
                    <span class="badge"><?= $portfolio_badge; ?></span>
                    <h2 class="main-heading"><?= $portfolio_heading; ?></h2>
                </div>
                
                <div class="portfolio-grid-glass">
                    <?php 
                    foreach($portfolio_items as $p): 
                        $img_file = !empty($p['image_url']) ? htmlspecialchars($p['image_url']) : 'default_project.jpg';
                        $img_path_webp = 'uploads/portfolio/' . str_replace(['.jpg', '.png'], '.webp', $img_file);
                    ?>
                        <div class="glass-portfolio-card reveal-scale">
                            <div class="portfolio-img-wrapper">
                                <picture>
                                    <source srcset="<?= $img_path_webp ?>" type="image/webp">
                                    <img src="uploads/portfolio/<?= $img_file ?>" alt="<?= htmlspecialchars($p['project_title']) ?>" loading="lazy" width="400" height="250" class="portfolio-img-premium">
                                </picture>
                            </div>
                            <div class="portfolio-content-glass">
                                <span class="badge project-tag-premium"><?= htmlspecialchars($p['project_tag']) ?></span>
                                <h3 class="project-title-premium"><?= htmlspecialchars($p['project_title']) ?></h3>
                                <a href="<?= htmlspecialchars($p['project_link']) ?>" target="_blank" rel="noopener noreferrer" class="project-link-premium">Live Preview <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="text-center mt-40">
                    <a href="portfolio.php" class="btn btn-outline btn-gold">View All Case Studies <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </section>

        <section class="premium-testi-section reveal-scale">
            <div class="container text-center">
                <h2 class="main-heading mb-5"><?= $testi_heading; ?></h2>
            </div>
            <div class="testi-marquee-wrapper mt-4">
                <div class="premium-testi-track">
                    <?php 
                    if (!empty($testimonials)) {
                        for($i = 0; $i < 2; $i++) {
                            foreach($testimonials as $t) {
                                $t_img = !empty($t['image_url']) ? htmlspecialchars($t['image_url']) : 'https://ui-avatars.com/api/?name='.urlencode($t['name']).'&background=0b3d91&color=fff&rounded=true';
                                $rating = !empty($t['rating']) ? (int)$t['rating'] : 5;
                    ?>
                                <div class="glass-testi-card">
                                    <div class="testi-user-premium">
                                        <img src="<?= $t_img ?>" alt="<?= htmlspecialchars($t['name']) ?>" loading="lazy" width="50" height="50">
                                        <div>
                                            <h4 class="testi-name"><?= htmlspecialchars($t['name']) ?></h4>
                                            <span class="testi-role"><?= htmlspecialchars($t['designation']) ?></span>
                                        </div>
                                    </div>
                                    <p class="testi-msg">"<?= htmlspecialchars($t['message']) ?>"</p>
                                    <div class="stars-glow">
                                        <?= str_repeat('<i class="fa-solid fa-star"></i>', $rating) ?>
                                    </div>
                                </div>
                    <?php 
                            }
                        }
                    } 
                    ?>
                </div>
            </div>
        </section>

        <section class="reveal-scale py-80">
            <div class="container">
                <div class="video-glass-container">
                    <div class="flex-wrap-center gap-40">
                        <div class="flex-1 min-w-300">
                            <h2 class="main-heading"><?= $video_heading; ?></h2>
                            <p class="text-lg lh-17 mb-30"><?= $video_desc; ?></p>
                            <div class="tech-logos-grid flex-start">
                                <div class="tech-item"><i class="fa-solid fa-server"></i><span>Secure</span></div>
                                <div class="tech-item"><i class="fa-solid fa-rocket"></i><span>Fast</span></div>
                                <div class="tech-item"><i class="fa-solid fa-mobile-screen"></i><span>Responsive</span></div>
                            </div>
                        </div>
                        <div class="flex-1 min-w-300">
                            <!-- OPTIMIZATION: Removed iframe, used srcdoc facade pattern to defer 500kb+ JS load until clicked -->
                            <div class="video-player-wrapper aspect-video">
                                <iframe width="100%" height="100%"
                                    src="https://www.youtube.com/embed/<?= htmlspecialchars($video_id) ?>"
                                    srcdoc="<style>*{padding:0;margin:0;overflow:hidden}html,body{height:100%}img,span{position:absolute;width:100%;top:0;bottom:0;margin:auto}span{height:1.5em;text-align:center;font:48px/1.5 sans-serif;color:white;text-shadow:0 0 0.5em black}</style><a href=https://www.youtube.com/embed/<?= htmlspecialchars($video_id) ?>?autoplay=1><img src=https://img.youtube.com/vi/<?= htmlspecialchars($video_id) ?>/hqdefault.jpg alt='Video'><span>▶</span></a>"
                                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                    allowfullscreen title="System Demo" loading="lazy">
                                </iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="premium-contact-section reveal-scale section-padding" id="contact">
            <div class="container">
                <div class="section-header text-center">
                    <span class="badge"><?= $contact_badge; ?></span>
                    <h2 class="main-heading"><?= $contact_heading; ?></h2>
                    <p><?= $contact_desc; ?></p>
                </div>

                <div class="contact-glass-wrapper">
                    <form id="avansa-secure-form" action="process_form.php" method="POST">
                        <div class="flex-wrap gap-20">
                            <input type="text" name="clientName" id="clientName" class="premium-form-control flex-1 min-w-250" placeholder="Full Name / Company Name" required>
                            <input type="tel" name="clientPhone" id="clientPhone" class="premium-form-control flex-1 min-w-250" placeholder="Direct WhatsApp Number" required>
                        </div>
                        
                        <input type="email" name="clientEmail" id="clientEmail" class="premium-form-control mt-20" placeholder="Professional Email" required>
                        
                        <select name="serviceRequired" id="serviceRequired" class="premium-form-control mt-20" required>
                            <option value="" disabled selected>Select Your Industry / Needs</option>
                            <option value="Custom Web Development">Custom Web Development</option>
                            <option value="Lead Generation">Lead Generation System</option>
                            <option value="SEO & Marketing">SEO & Marketing</option>
                        </select>
                        
                        <textarea name="clientMessage" id="clientMessage" class="premium-form-control mt-20" rows="4" placeholder="Tell us about your project or business goals..." required></textarea>
                        
                        <!-- Honeypot for spam -->
                        <input type="text" name="billi_mausi" class="d-none" tabindex="-1" autocomplete="off"> 
                        
                        <button type="submit" class="premium-submit-btn mt-20 w-100">
                            <i class="fa-solid fa-lock"></i> Request Free Strategy Quote <i class="fa-solid fa-paper-plane"></i>
                        </button>
                    </form>
                    <div id="form-response" class="form-response-msg"></div>
                </div>
            </div>
        </section>
    </main>

    <!-- Place before closing </body> tag -->
<script defer>
    document.addEventListener("DOMContentLoaded", function() {
        // 1. Optimized Observer (Unobserves after revealing to save CPU)
        const observeElements = document.querySelectorAll('.reveal-scale, .glass-card');
        
        if('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        // Request animation frame batches DOM paints
                        requestAnimationFrame(() => {
                            entry.target.classList.add('clear-focus');
                        });
                        obs.unobserve(entry.target); // Stop tracking once visible
                    }
                });
            }, { rootMargin: "50px" }); // Pre-load slightly before scrolling into view

            observeElements.forEach(el => observer.observe(el));
        }

        // 2. High-Performance 3D Tilt Effect using RequestAnimationFrame
        const tiltCard = document.getElementById('tiltCard');
        if(tiltCard && window.matchMedia("(min-width: 992px)").matches) {
            let ticking = false;

            document.addEventListener('mousemove', (e) => {
                if (!ticking) {
                    window.requestAnimationFrame(() => {
                        let x = (window.innerWidth / 2 - e.pageX) / 45; // slightly reduced intensity
                        let y = (window.innerHeight / 2 - e.pageY) / 45;
                        tiltCard.style.transform = `translateZ(0) rotateY(${x}deg) rotateX(${y}deg)`; // Added translateZ for GPU hardware acceleration
                        ticking = false;
                    });
                    ticking = true;
                }
            }, { passive: true }); // Passive listener improves scroll/mouse perf
        }
    });
</script>
<?php include 'footer.php'; ?>