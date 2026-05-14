<?php 
/* reviews.php - Avansa Digital Engine V8 (Wall of Love) */
include 'header.php'; 

// 1. वीडियो रिव्यु फेच करना (जिनमें video_url मौजूद हो)
$video_sql = "SELECT * FROM testimonials WHERE video_url IS NOT NULL AND video_url != '' ORDER BY id DESC";
$video_res = $conn->query($video_sql);

// 2. लिखित रिव्यु फेच करना (सिर्फ टेक्स्ट वाले)
$text_sql = "SELECT * FROM testimonials WHERE video_url IS NULL OR video_url = '' ORDER BY id DESC";
$text_res = $conn->query($text_sql);
?>

<main id="reviews-wall-of-love">

    <section class="aurora-hero" style="min-height: 40vh; padding: 80px 0;">
        <div class="liquid-blob blob-1"></div>
        <div class="container text-center" style="max-width: 800px; position: relative; z-index: 2;">
            <span class="badge" style="background: rgba(0, 229, 255, 0.1); border-color: var(--gold); color: var(--gold);">
                <i class="fa-solid fa-heart"></i> The Wall of Love
            </span>
            <h1 class="main-heading" style="margin-top: 20px;">Don't Listen To Us.<br><span class="highlight">Listen To Our Clients.</span></h1>
            <p class="hero-subtext">
                We partner with visionaries to build secure, high-scaling digital assets. Here is the proof of our impact.
            </p>
        </div>
    </section>

    <?php if ($video_res && $video_res->num_rows > 0): ?>
    <section style="padding-bottom: 80px;">
        <div class="container">
            <div class="text-center" style="margin-bottom: 50px;">
                <h2 class="main-heading" style="font-size: 2.2rem;">Client <span class="highlight">Stories</span> (Video)</h2>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 40px;">
                <?php while($v_row = $video_res->fetch_assoc()): 
                    // YouTube URL को Embed URL में बदलना
                    $embed_url = str_replace("watch?v=", "embed/", $v_row['video_url']);
                ?>
                <div class="split-glass-card" style="flex-direction: column; padding: 25px; border-color: var(--glass-border);">
                    <div class="video-player-wrapper" style="width: 100%; aspect-ratio: 16/9; border-radius: 15px; overflow: hidden;">
                        <iframe src="<?php echo $embed_url; ?>?controls=1&rel=0" style="width: 100%; height: 100%;" frameborder="0" allowfullscreen></iframe>
                    </div>
                    <div style="margin-top: 20px;">
                        <span class="badge" style="background: rgba(11, 61, 145, 0.1); color: var(--gold); border-color: var(--gold);"><?php echo htmlspecialchars($v_row['category_tag']); ?></span>
                        <h3 style="color: var(--text-h); font-size: 1.3rem; margin: 15px 0;">"<?php echo htmlspecialchars($v_row['message']); ?>"</h3>
                        
                        <div class="testi-user-premium" style="border: none; padding: 0;">
                            <img src="<?php echo !empty($v_row['image_url']) ? $v_row['image_url'] : 'https://ui-avatars.com/api/?name='.urlencode($v_row['name']); ?>" style="width: 50px; border-radius: 50%;">
                            <div>
                                <h4 class="testi-name"><?php echo htmlspecialchars($v_row['name']); ?></h4>
                                <div class="testi-role"><?php echo htmlspecialchars($v_row['designation']); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <section class="premium-services-section" style="padding: 80px 0;">
        <div class="container">
            <div class="text-center" style="margin-bottom: 50px;">
                <h2 class="main-heading" style="font-size: 2.2rem;">Detailed <span class="highlight">Written Reviews</span></h2>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px;">
                <?php 
                if ($text_res && $text_res->num_rows > 0): 
                    while($row = $text_res->fetch_assoc()):
                ?>
                <div class="glass-testi-card" style="width: 100%;" data-aos="fade-up">
                    <div class="testi-user-premium">
                        <img src="<?php echo !empty($row['image_url']) ? $row['image_url'] : 'https://ui-avatars.com/api/?name='.urlencode($row['name']).'&background=0b3d91&color=fff'; ?>" alt="Client">
                        <div>
                            <h4 class="testi-name"><?php echo htmlspecialchars($row['name']); ?></h4>
                            <div class="testi-role"><?php echo htmlspecialchars($row['designation']); ?></div>
                        </div>
                    </div>
                    <p class="testi-msg">"<?php echo htmlspecialchars($row['message']); ?>"</p>
                    <div class="stars-glow">
                        <?php for($i=0; $i<$row['rating']; $i++) echo '<i class="fa-solid fa-star"></i>'; ?>
                    </div>
                </div>
                <?php 
                    endwhile; 
                else:
                    echo "<p class='text-center' style='grid-column: 1/-1;'>Success stories are being added by our architects...</p>";
                endif; 
                ?>
            </div>
        </div>
    </section>

    <section style="padding: 80px 0 120px 0;">
        <div class="container">
            <div class="split-glass-card" style="text-align: center; flex-direction: column; padding: 60px 40px; border-color: var(--gold);">
                <h2 class="main-heading" style="font-size: 2.5rem; margin-bottom: 15px;">Ready to Be Our Next Success Story?</h2>
                <a href="contact.php" class="btn btn-primary" style="font-size: 1.1rem; padding: 15px 40px;">Book Free Strategy Call <i class="fa-solid fa-calendar-check"></i></a>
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
                    entry.target.style.transform = "translateY(0px)";
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.split-glass-card, .glass-testi-card').forEach(item => {
            item.style.opacity = "0";
            item.style.transform = "translateY(20px)";
            item.style.transition = "all 0.6s ease-out";
            observer.observe(item);
        });
    });
</script>

<?php include 'footer.php'; ?>