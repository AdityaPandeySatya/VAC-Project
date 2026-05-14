<?php 
require_once 'db_connect.php'; 

//ini_set('display_errors', 0);
//error_reporting(E_ALL);

$stmt_set = $conn->prepare("SELECT setting_key, setting_value FROM site_settings");
$stmt_set->execute();
$set_res = $stmt_set->get_result();

$site_settings = [];

if ($set_res && $set_res->num_rows > 0) {
    while($row = $set_res->fetch_assoc()) {
        $site_settings[$row['setting_key']] = $row['setting_value'];
    }
}

$stmt_set->close();

// --- VARIABLES ---
$phone     = htmlspecialchars($site_settings['contact_phone'] ?? '7309392739');
$email     = htmlspecialchars($site_settings['contact_email'] ?? '');
$address   = htmlspecialchars($site_settings['contact_address'] ?? '');
$youtube   = htmlspecialchars($site_settings['youtube_link'] ?? '#');
$whatsapp  = htmlspecialchars($site_settings['whatsapp_number'] ?? '');
$instagram = htmlspecialchars($site_settings['instagram_link'] ?? '#');
$linkedin  = htmlspecialchars($site_settings['linkedin_link'] ?? '#');
$facebook  = htmlspecialchars($site_settings['facebook_link'] ?? '#');
$github    = htmlspecialchars($site_settings['github_link'] ?? '#');
$wa_clean  = preg_replace('/[^0-9]/', '', $whatsapp);

// --- SEO VARIABLES ---
$seo_title = htmlspecialchars($site_settings['seo_title'] ?? 'Avansa Digital | Premium Web Development & Cyber Security Agency');
$seo_desc  = htmlspecialchars($site_settings['seo_description'] ?? 'Avansa Digital builds high-performance, secure web applications. We specialize in custom MERN stack development, PHP, and technical SEO for B2B growth.');
$seo_keys  = htmlspecialchars($site_settings['seo_keywords'] ?? 'Avansa Digital, web development agency, cyber security, MERN stack, SEO optimization, lead generation');

// Base URL
$base_url  = "https://avansa-digital.gt.tc/";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    
    <title><?php echo $seo_title; ?></title>
    <meta name="description" content="<?php echo $seo_desc; ?>">
    <meta name="keywords" content="<?php echo $seo_keys; ?>">
    <meta name="author" content="Aditya Pandey | Avansa Digital">
    
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    
    <link rel="icon" type="image/svg+xml" href="/favicon/favicon.svg">
    <link rel="shortcut icon" href="/favicon/favicon.ico">
    <link rel="apple-touch-icon" sizes="180x180" href="/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="96x96" href="/favicon/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon/web-app-manifest-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon/web-app-manifest-16x16.png">

    <link rel="manifest" href="/favicon/site.webmanifest">

    <meta name="theme-color" content="#ffffff">
    <link rel="canonical" href="<?php echo $base_url; ?>">

    <meta property="og:site_name" content="Avansa Digital">
    <meta property="og:title" content="<?php echo $seo_title; ?>">
    <meta property="og:description" content="<?php echo $seo_desc; ?>">
    <meta property="og:image" content="<?php echo $base_url; ?>logo.png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:url" content="<?php echo $base_url; ?>">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_US">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $seo_title; ?>">
    <meta name="twitter:description" content="<?php echo $seo_desc; ?>">
    <meta name="twitter:image" content="<?php echo $base_url; ?>logo.png">

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "ProfessionalService",
      "name": "Avansa Digital",
      "url": "<?php echo $base_url; ?>",
      "logo": "<?php echo $base_url; ?>logo.png",
      "image": "<?php echo $base_url; ?>logo.png",
      "description": <?php echo json_encode($site_settings['seo_description'] ?? 'Avansa Digital builds high-performance, secure web applications. We specialize in custom MERN stack development, PHP, and technical SEO for B2B growth.'); ?>,
      "telephone": <?php echo json_encode($phone); ?>,
      "priceRange": "$$",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": <?php echo json_encode($address); ?>,
        "addressCountry": "IN"
      },
      "sameAs": [
        "<?php echo $youtube; ?>",
        "<?php echo $instagram; ?>",
        "<?php echo $linkedin; ?>",
        "<?php echo $facebook; ?>",
        "<?php echo $github; ?>"
      ]
    }
    </script>

    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://unpkg.com" crossorigin>
    
    <script>
        (function() {
            const savedTheme = localStorage.getItem('user-theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>
    
    <link rel="stylesheet" href="style.css?v=8.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
	<style>
/* Extracted Utility Classes for Performance */
.section-padding { padding: 100px 0; }
.py-80 { padding: 80px 0; }
.mb-5 { margin-bottom: 3rem; }
.mb-20 { margin-bottom: 20px; }
.mb-25 { margin-bottom: 25px; }
.mb-30 { margin-bottom: 30px; }
.mt-20 { margin-top: 20px; }
.mt-30 { margin-top: 30px; }
.mt-40 { margin-top: 40px; }
.m-0 { margin: 0; }

.text-center { text-align: center; }
.text-left { text-align: left; }
.text-lg { font-size: 1.2rem; }
.text-2xl { font-size: 2.5rem; }
.text-bold { font-weight: 800; }
.text-gold { color: var(--gold); }
.text-h { color: var(--text-h); }
.lh-18 { line-height: 1.8; }
.lh-17 { line-height: 1.7; }
.max-w-800 { max-width: 800px; }
.mx-auto { margin-left: auto; margin-right: auto; }

.flex-wrap { display: flex; flex-wrap: wrap; }
.flex-wrap-center { display: flex; flex-wrap: wrap; align-items: center; }
.gap-20 { gap: 20px; }
.gap-40 { gap: 40px; }
.flex-1 { flex: 1; }
.min-w-250 { min-width: 250px; }
.min-w-300 { min-width: 300px; }
.flex-start { justify-content: flex-start; }
.w-100 { width: 100%; }
.d-none { display: none !important; }

/* Custom Component Extracted Styles */
.hero-buttons .btn-glass { border: 1px solid var(--glass-border); color: var(--text-h); }
.trust-indicators { margin-top: 30px; display: flex; gap: 20px; font-weight: 600; }
.icon-gold { color: var(--gold); }
.hero-img-clean { border: none; position: relative; }
.hero-img-clean img { width: 100%; border-radius: 30px; object-fit: cover; }
.hero-badge { position: absolute; bottom: -15px; left: -15px; background: var(--card-bg); backdrop-filter: blur(10px); padding: 15px 25px; border-radius: 20px; border: 1px solid var(--glass-border); }
.bg-light-blue { background: rgba(11, 61, 145, 0.05); }
.border-y { border-top: 1px solid var(--glass-border); border-bottom: 1px solid var(--glass-border); }
.icon-2xl { font-size: 2.5rem; }
.btn-gold { border: 1px solid var(--gold); color: var(--text-h); padding: 12px 30px; }
.portfolio-img-premium { width: 100%; height: 100%; object-fit: cover; }
.aspect-video { aspect-ratio: 16/9; }
.form-response-msg { margin-top: 20px; text-align: center; font-weight: bold; }
/* =========================================
   HERO SECTION FIX (LAPTOP & DESKTOP)
========================================= */

/* 1. Image Visibility Fix (Sabhi screens ke liye) */
.hero-img-clean img {
    width: 100%;
    height: auto !important; /* HTML wali hardcoded height ko override karega */
    object-fit: contain !important; /* Image ko crop hone se rokega, pura image dikhayega */
    border-radius: 20px;
}

@media (min-width: 992px) {
    /* 2. Hero Card ko thoda chota (Scale Down) karna */
    .split-glass-card {
        max-width: 1100px !important; /* Pura card thoda compact ho jayega */
        margin: 0 auto;               /* Center align karega */
        align-items: center;          /* Text aur image ko vertically center rakhega */
        gap: 40px;                    /* Dono side ke beech ka space */
    }

    /* 3. Text aur Typography ko scale down karna */
    .aurora-hero .main-heading {
        font-size: 2.8rem !important; /* Heading thodi choti ki */
        line-height: 1.2;
    }
    
    .aurora-hero .hero-subtext {
        font-size: 1.1rem !important; /* Subtitle chota kiya */
        margin-bottom: 25px;
    }

    /* 4. Dono columns ka width balance karna taaki image daba hua na lage */
    .hero-content-left {
        flex: 1.1; /* Text section ko balance kiya */
    }
    
    .hero-image-right {
        flex: 1; /* Image section ko proper space diya */
        width: 100%;
    }
}
</style>
</head>
<body id="avansa-engine-v8">
    
    <header id="main-header" class="premium-glass-nav">
    <div class="container nav-wrapper">
        
        <!-- ✅ LOGO + BRAND NAME -->
        <div id="brand-logo">
            <a href="index.php" class="logo-wrap">
                <img src="logo.webp" alt="Avansa Digital Logo" class="site-logo">
                <span class="logo-text">
                    <span class="logo-avansa">Avansa</span>
                    <span class="logo-digital">Digital</span>
                </span>
            </a>
        </div>
        
        <!-- Mobile Menu -->
        <div class="menu-toggle" id="mobile-menu">
            <i class="fa-solid fa-bars-staggered"></i>
        </div>
        
        <!-- Navigation -->
        <nav id="primary-nav" class="nav-links">
            <a href="index.php" class="nav-item">Home</a>
            <a href="about.php" class="nav-item">About Us</a>
            <a href="services.php" class="nav-item">Services</a>
            <a href="portfolio.php" class="nav-item">Portfolio</a>
            <a href="pricing.php" class="nav-item">Pricing</a>
            <a href="blog.php" class="nav-item">Blog</a>
            
            <a href="contact.php" class="btn btn-primary">Let's Talk</a>
            
            <!-- Theme Toggle -->
            <button id="theme-toggle" class="theme-btn" title="Toggle Dark/Light Mode">
                <i class="fa-solid fa-moon" id="theme-icon"></i>
            </button>
        </nav>
    </div>
</header>