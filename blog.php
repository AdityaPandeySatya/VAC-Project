<?php 
/* blog.php - Avansa Digital Engine V8 (Fully Dynamic) */
include 'header.php'; 

// 1. Featured Post फेच करना (जो सबसे लेटेस्ट और is_featured = 1 हो)
$featured_sql = "SELECT * FROM blog_posts WHERE status = 1 AND is_featured = 1 ORDER BY created_at DESC LIMIT 1";
$featured_res = $conn->query($featured_sql);
$featured_post = ($featured_res && $featured_res->num_rows > 0) ? $featured_res->fetch_assoc() : null;

// 2. बाकी के लेख फेच करना (जो Featured नहीं हैं)
$posts_sql = "SELECT * FROM blog_posts WHERE status = 1 AND is_featured = 0 ORDER BY created_at DESC";
$posts_res = $conn->query($posts_sql);
?>

<main id="blog-resources-page">

    <section class="aurora-hero" style="min-height: 40vh; padding: 80px 0;">
        <div class="liquid-blob blob-1"></div>
        <div class="liquid-blob blob-2" style="background: var(--royal-blue); opacity: 0.2;"></div>
        
        <div class="container text-center" style="max-width: 800px; position: relative; z-index: 2;">
            <span class="badge" style="background: rgba(0, 229, 255, 0.1); border-color: var(--gold); color: var(--gold);">
                <i class="fa-solid fa-book-open"></i> Insights & Resources
            </span>
            <h1 class="main-heading" style="margin-top: 20px;">Master the Art of <span class="highlight">Scaling Online.</span></h1>
            <p class="hero-subtext" style="margin-top: 25px;">
                Expert strategies on B2B lead generation, MERN stack development, and cyber security.
            </p>
        </div>
    </section>

    <?php if ($featured_post): ?>
    <section style="padding-bottom: 60px;">
        <div class="container">
            <div class="text-center" style="margin-bottom: 30px;">
                <h2 style="color: var(--text-h); font-size: 1.8rem; text-align: left;">Featured <span class="highlight">Read</span></h2>
            </div>

            <div class="split-glass-card" style="padding: 40px; border-color: var(--gold); box-shadow: 0 0 30px var(--blue-glow); gap: 40px; cursor: pointer;">
                
                <div class="hero-image-right" style="flex: 1.2;">
                    <div class="portfolio-img-wrapper" style="border: none; height: 100%;">
                        <?php $f_img = !empty($featured_post['image_url']) ? 'uploads/blog/'.$featured_post['image_url'] : 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=1000&auto=format&fit=crop'; ?>
                        <img src="<?php echo $f_img; ?>" alt="<?php echo htmlspecialchars($featured_post['title']); ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 20px;">
                    </div>
                </div>

                <div class="hero-content-left" style="flex: 1;">
                    <span class="badge" style="background: rgba(11, 61, 145, 0.1); color: var(--text-h); border-color: var(--glass-border);"><?php echo htmlspecialchars($featured_post['category']); ?></span>
                    <span style="color: var(--text-p); font-size: 0.9rem; margin-left: 10px;"><i class="fa-regular fa-clock"></i> <?php echo $featured_post['read_time']; ?> Min Read</span>
                    
                    <h3 class="feature-title" style="font-size: 2.2rem; margin-top: 15px; margin-bottom: 15px; line-height: 1.2;">
                        <a href="blog-post.php?slug=<?php echo $featured_post['slug']; ?>" style="color: var(--text-h);"><?php echo htmlspecialchars($featured_post['title']); ?></a>
                    </h3>
                    
                    <p class="feature-desc" style="margin-bottom: 25px;">
                        <?php echo htmlspecialchars($featured_post['excerpt']); ?>
                    </p>

                    <div class="testi-user-premium" style="border: none; padding: 0;">
                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($featured_post['author_name']); ?>&background=0b3d91&color=00E5FF" alt="Author" style="width: 45px; height: 45px;">
                        <div>
                            <h4 class="testi-name" style="font-size: 1rem;"><?php echo htmlspecialchars($featured_post['author_name']); ?></h4>
                            <div class="testi-role" style="font-size: 0.8rem;"><?php echo htmlspecialchars($featured_post['author_role']); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <section class="premium-portfolio-section" style="padding-top: 40px;">
        <div class="container">
            <h2 style="color: var(--text-h); font-size: 1.8rem; margin-bottom: 30px;">Latest <span class="highlight">Resources</span></h2>
            
            <div class="portfolio-grid-glass">
                
                <?php 
                if ($posts_res && $posts_res->num_rows > 0): 
                    $delay = 100;
                    while($post = $posts_res->fetch_assoc()):
                        $img = !empty($post['image_url']) ? 'uploads/blog/'.$post['image_url'] : 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?q=80&w=1000&auto=format&fit=crop';
                ?>
                
                <div class="glass-portfolio-card" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>" style="padding: 25px;">
                    <div class="portfolio-img-wrapper" style="height: 200px;">
                        <div class="portfolio-img-premium" style="background-image: url('<?php echo $img; ?>'); height: 100%;"></div>
                    </div>
                    <div class="portfolio-content-glass">
                        <span class="badge project-tag-premium" style="font-size: 0.8rem;"><?php echo htmlspecialchars($post['category']); ?></span>
                        <h3 class="project-title-premium" style="font-size: 1.4rem;"><?php echo htmlspecialchars($post['title']); ?></h3>
                        <p class="project-desc-premium" style="font-size: 1rem;"><?php echo htmlspecialchars($post['excerpt']); ?></p>
                        <a href="blog-post.php?slug=<?php echo $post['slug']; ?>" class="project-link-premium" style="font-size: 1rem;">Read Article <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>

                <?php 
                    $delay += 100;
                    endwhile; 
                else:
                    echo "<p style='grid-column: 1/-1;' class='text-center'>More insights are being cooked in our tech lab. Stay tuned!</p>";
                endif; 
                ?>

            </div>
        </div>
    </section>

    <section style="padding: 100px 0;">
        <div class="container">
            <div class="split-glass-card" style="align-items: center; padding: 50px; border-color: var(--gold);">
                <div class="hero-content-left" style="flex: 1;">
                    <h2 class="main-heading" style="font-size: 2.2rem; margin-bottom: 15px;">Want These Insights <span class="highlight">In Your Inbox?</span></h2>
                    <p class="hero-subtext">Join our community of founders. No spam, just pure value.</p>
                </div>
                
                <div class="hero-image-right" style="flex: 1; width: 100%;">
                    <form action="process_newsletter.php" method="POST" style="display: flex; flex-direction: column; gap: 15px;">
                        <input type="text" name="name" placeholder="First Name" class="premium-form-control" required>
                        <input type="email" name="email" placeholder="Best Email" class="premium-form-control" required>
                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px;">Subscribe Now <i class="fa-solid fa-paper-plane"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </section>

</main>

<?php include 'footer.php'; ?>