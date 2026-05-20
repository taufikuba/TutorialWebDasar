<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$site_title = get_setting('site_title');
$site_description = get_setting('site_description');
$site_keywords = get_setting('site_keywords');
$phone = get_setting('phone');
$email = get_setting('email');
$address = get_setting('address');
$facebook = get_setting('facebook');
$instagram = get_setting('instagram');
$tiktok = get_setting('tiktok');
$youtube = get_setting('youtube');
$welcome_heading = get_setting('welcome_heading');
$welcome_description = get_setting('welcome_description');
$logo_url = get_setting('logo_url');
$mobile_logo_url = get_setting('mobile_logo_url');
$favicon_url = get_setting('favicon_url');
$registration_url = get_setting('registration_url');

$hero_slides = get_hero_slides();
$features = get_features();
$vision = get_founder_vision();
$pillars = get_pillars();
$articles = get_articles();
$testimonials = get_testimonials();
$cta = get_cta();
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?php echo sanitize($site_title); ?></title>
    <meta name="author" content="IB School">
    <meta name="description" content="<?php echo sanitize($site_description); ?>">
    <meta name="keywords" content="<?php echo sanitize($site_keywords); ?>">
    <meta name="robots" content="INDEX,FOLLOW">

    <!-- Open Graph Tags -->
    <meta property="og:title" content="<?php echo sanitize($site_title); ?>">
    <meta property="og:description" content="<?php echo sanitize($site_description); ?>">
    <meta property="og:image" content="<?php echo sanitize($favicon_url); ?>">
    <meta property="og:url" content="https://integritasbangsa.sch.id/">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="IB School Medan">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo sanitize($site_title); ?>">
    <meta name="twitter:description" content="<?php echo sanitize($site_description); ?>">
    <meta name="twitter:image" content="<?php echo sanitize($favicon_url); ?>">

    <!-- Canonical URL -->
    <link rel="canonical" href="https://integritasbangsa.sch.id/">

    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="57x57" href="<?php echo sanitize($favicon_url); ?>">
    <link rel="apple-touch-icon" sizes="60x60" href="<?php echo sanitize($favicon_url); ?>">
    <link rel="apple-touch-icon" sizes="72x72" href="<?php echo sanitize($favicon_url); ?>">
    <link rel="apple-touch-icon" sizes="76x76" href="<?php echo sanitize($favicon_url); ?>">
    <link rel="apple-touch-icon" sizes="114x114" href="<?php echo sanitize($favicon_url); ?>">
    <link rel="apple-touch-icon" sizes="120x120" href="<?php echo sanitize($favicon_url); ?>">
    <link rel="apple-touch-icon" sizes="144x144" href="<?php echo sanitize($favicon_url); ?>">
    <link rel="apple-touch-icon" sizes="152x152" href="<?php echo sanitize($favicon_url); ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo sanitize($favicon_url); ?>">
    <link rel="icon" type="image/png" sizes="192x192" href="<?php echo sanitize($favicon_url); ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo sanitize($favicon_url); ?>">
    <link rel="icon" type="image/png" sizes="96x96" href="<?php echo sanitize($favicon_url); ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo sanitize($favicon_url); ?>">
    <link rel="manifest" href="assets/img/favicons/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="<?php echo sanitize($favicon_url); ?>">
    <meta name="theme-color" content="#ffffff">

    <!-- Preload Hero Images -->
    <link rel="preload" as="image" href="assets/img/tkasal.png" fetchpriority="high">
    <link rel="preload" as="image" href="assets/img/sdawal.png" fetchpriority="high">
    <link rel="preload" as="image" href="assets/img/ibsmp.png" fetchpriority="high">
    <link rel="preload" as="image" href="assets/img/logoweb1.png" fetchpriority="high">
    <link rel="preload" as="image" href="assets/img/IBLOGO1.png">

    <!-- Font Awesome (single version) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Google Fonts - Optimized -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400..800&family=Catamaran:wght@100..900&family=Poppins:wght@600&family=Quicksand:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&display=swap" rel="stylesheet">

    <!-- CSS Files - Combined critical path -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/css/magnific-popup.min.css">
    <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/css1.css">

    <!-- Schema.org Structured Data -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "School",
      "name": "IB School - Integritas Bangsa",
      "description": "<?php echo sanitize($site_description); ?>",
      "url": "https://integritasbangsa.sch.id/",
      "logo": "<?php echo sanitize($favicon_url); ?>",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "<?php echo sanitize($address); ?>",
        "addressLocality": "Medan",
        "addressRegion": "North Sumatra",
        "addressCountry": "ID"
      },
      "telephone": "<?php echo sanitize($phone); ?>",
      "email": "<?php echo sanitize($email); ?>",
      "sameAs": [
        "<?php echo sanitize($facebook); ?>",
        "<?php echo sanitize($instagram); ?>",
        "<?php echo sanitize($tiktok); ?>",
        "<?php echo sanitize($youtube); ?>"
      ]
    }
    </script>


</head>

<body>
<div id="main-content">
    <a href="#main-content" class="skip-to-content" style="position:absolute;left:-9999px;top:0;z-index:9999;background:#2500A7;color:#fff;padding:8px 16px;text-decoration:none;border-radius:0 0 4px 0;" onfocus="this.style.left='0'" onblur="this.style.left='-9999px'">Skip to main content</a>

    <!-- Mobile Menu -->
    <div class="th-menu-wrapper">
        <div class="th-menu-area text-center">
            <button class="th-menu-toggle" style="background-color: #2500A7" aria-label="Close menu"><i class="fal fa-times"></i></button>
            <div class="mobile-logo">
                <a href="index.php" aria-label="Home"><img src="<?php echo sanitize($mobile_logo_url); ?>" alt="Logo IB School Medan" style="max-width: 82%;" width="200" height="80"></a>
            </div>
            <div class="th-mobile-menu">
                <ul>
                    <li><a href="index.php" style="color: #002245;">Home</a></li>
                    <li><a href="about.php" style="color: #002245;">About</a></li>
                    <li class="menu-item-has-children">
                        <a href="#" style="color: #002245;" aria-haspopup="true">Academics</a>
                        <ul class="sub-menu">
                            <li><a href="ibpreschool.php" style="color: #002245;">Preschool</a></li>
                            <li><a href="ibelementary.php" style="color: #002245;">Elementary</a></li>
                            <li><a href="ibmiddle.php" style="color: #002245;">Middle School</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children">
                        <a href="#" style="color: #002245;" aria-haspopup="true">Information</a>
                        <ul class="sub-menu">
                            <li><a href="ibfacilities.php" style="color: #103741;">Facilities</a></li>
                            <li><a href="ibbrochure.php" style="color: #002245;">Brochure</a></li>
                            <li><a href="ibextracurricular.php" style="color: #002245;">Extracurricular</a></li>
                            <li><a href="ibformletters.php" style="color: #002245;">Form & Letters</a></li>
                        </ul>
                    </li>
                    <li><a href="ibcareer.php" style="color: #002245;">Career</a></li>
                </ul>

            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="th-header header-layout2">
        <div class="header-top" style="background-color: #2500A7; border-bottom: 1px solid white;">
            <div class="container th-container">
                <div class="row justify-content-center justify-content-lg-between align-items-center">
                    <div class="col-auto d-none d-md-block">
                        <div class="header-links">
                            <ul>
                                <li class="d-none d-xl-inline-block">
                                    <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                                    <span>Our Location : <a href="https://maps.app.goo.gl/zqYYbjRCetVts7XKA" target="_blank" rel="noopener noreferrer" aria-label="School location on Google Maps"><?php echo sanitize($address); ?></a></span>
                                </li>
                                <li><i class="fa-solid fa-envelope" aria-hidden="true"></i>Email : <a href="mailto:<?php echo sanitize($email); ?>" class="email-link" target="_blank" rel="noopener noreferrer"><?php echo sanitize($email); ?></a></li>
                                <li><i class="fa-solid fa-phone" aria-hidden="true"></i>Phone : <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $phone); ?>" target="_blank" rel="noopener noreferrer"><?php echo sanitize($phone); ?></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="social-links">
                            <span class="social-title">Follow Us On:</span>
                            <a href="<?php echo sanitize($facebook); ?>" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="<?php echo sanitize($instagram); ?>" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            <a href="<?php echo sanitize($tiktok); ?>" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                            <a href="<?php echo sanitize($youtube); ?>" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="sticky-wrapper">
            <div class="menu-area" style="background-color: #2500A7;">
                <div class="container th-container">
                    <div class="row align-items-center justify-content-between">
                        <div class="logo-container">
                            <div class="header-logo">
                                <a href="index.php" aria-label="Homepage">
                                    <img src="<?php echo sanitize($logo_url); ?>" alt="logo IB School" class="logo-img" width="150" height="60">
                                </a>
                            </div>
                        </div>
                        <div class="col d-flex align-items-center justify-content-end">
                            <nav class="main-menu d-none d-lg-inline-block me-4" aria-label="Main navigation">
                                <ul class="d-flex align-items-center mb-0">
                                    <li><a href="index.php" style="font-size:16px; font-weight: bold;">Home</a></li>
                                    <li><a href="about.php" style="font-size:16px; font-weight: bold;">About</a></li>
                                    <li class="menu-item-has-children">
                                        <a href="#" style="font-size:16px; font-weight: bold;" aria-haspopup="true">Academics</a>
                                        <ul class="sub-menu">
                                            <li><a href="ibpreschool.php" style="color: #103741;">Preschool</a></li>
                                            <li><a href="ibelementary.php" style="color: #103741;">Elementary</a></li>
                                            <li><a href="ibmiddle.php" style="color: #103741;">Middle School</a></li>
                                        </ul>
                                    </li>
                                    <li class="menu-item-has-children">
                                        <a href="#" style="font-size:16px; font-weight: bold;" aria-haspopup="true">Information</a>
                                        <ul class="sub-menu">
                                            <li><a href="ibfacilities.php" style="color: #103741;">Facilities</a></li>
                                            <li><a href="ibbrochure.php" style="color: #103741;">Brochure</a></li>
                                            <li><a href="ibextracurricular.php" style="color: #103741;">Extracurricular</a></li>
                                            <li><a href="ibformletters.php" style="color: #103741;">Form & Letters</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="ibcareer.php" style="font-size:16px; font-weight: bold;">Career</a></li>
                                </ul>
                            </nav>
                            <div class="d-flex align-items-center">
                                <div class="d-none d-lg-block">
                                    <a href="<?php echo sanitize($registration_url); ?>" class="th-btn" style="background: linear-gradient(135deg, #f89b29 0%, #FF5E00 100%); color: #fff; font-weight: 600; padding: 14px 20px; font-size: 14px; border-radius: 6px; display: inline-flex; align-items: center; text-decoration: none; transition: all 0.3s ease; box-shadow: 0 3px 8px rgba(0, 0, 0, 0.15);" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 5px 14px rgba(0, 0, 0, 0.25)'" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 3px 8px rgba(0, 0, 0, 0.15)'" aria-label="Student Registration">
                                        <svg xmlns="http://www.w3.org/2000/svg" style="margin-right: 6px;" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3zm5-6a3 3 0 1 0-0.001-6.001A3 3 0 0 0 8 8z"/></svg>
                                        Registration
                                    </a>
                                </div>
                                <button type="button" class="th-menu-toggle d-block d-lg-none ms-3" style="background-color:#2500A7;" aria-label="Menu">
                                    <i class="fa fa-bars"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Slider -->
    <div class="swiper hero-slider" aria-label="Hero carousel showcasing school values">
        <div class="swiper-wrapper">
            <?php foreach ($hero_slides as $slide): ?>
            <div class="swiper-slide">
                <div class="th-hero-wrapper">
                    <div class="slide-image" style="background-image: url('<?php echo sanitize($slide['image_url']); ?>');" role="img" aria-label="Hero Image"></div>
                    <div class="gradient-overlay"></div>
                    <div class="overlay-dark"></div>
                    <div class="container">
                        <div class="hero-content">
                            <div class="hero-text">
                                <h1 class="hero-title"><?php echo $slide['title']; ?></h1>
                                <p class="hero-subtitle"><?php echo $slide['subtitle']; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Welcome Area -->
    <section class="about-section py-5" style="background-color: #f8f9fa;" aria-label="About IB School">
        <div class="container">
            <div class="section-header text-center mb-5">
                <span class="section-subtitle" style="color: #FF5E00; font-weight: 600; letter-spacing: 1px; font-family: 'Poppins', sans-serif;">HELLO EVERYONE,</span>
                <h2 class="section-title mt-3 mb-4" style="color: #023b68; font-size: 2.5rem;"><?php echo sanitize($welcome_heading); ?></h2>
                <div class="section-description mx-auto" style="max-width: 700px; color: #5a6d80; line-height: 1.8; font-family: 'Quicksand', sans-serif;">
                    <?php echo sanitize($welcome_description); ?>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row align-items-center g-4 justify-content-center">
                <?php
                $split_f = ceil(count($features) / 2);
                $left_f = array_slice($features, 0, $split_f);
                $right_f = array_slice($features, $split_f);
                ?>
                <div class="col-lg-4 col-md-6">
                    <?php foreach ($left_f as $index => $feature): ?>
                    <div class="feature-card <?php echo $index > 0 ? 'mt-3' : ''; ?>" data-feature="feature-<?php echo $feature['id']; ?>">
                        <div class="feature-header" role="button" tabindex="0" aria-expanded="false">
                            <div class="feature-icon" style="background-color: <?php echo $feature['color']; ?>;" aria-hidden="true">
                                <img src="<?php echo sanitize($feature['icon']); ?>" alt="<?php echo sanitize($feature['title']); ?> icon" width="40" height="40" loading="lazy">
                            </div>
                            <h4 class="feature-title" style="font-size: 1.4rem; font-weight: 700;"><?php echo sanitize($feature['title']); ?></h4>
                            <div class="feature-arrow" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 9L12 15L18 9" stroke="#023b68" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </div>
                        </div>
                        <div class="feature-content">
                            <p><?php echo sanitize($feature['description']); ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="col-lg-4 col-md-6">
                    <?php foreach ($right_f as $index => $feature): ?>
                    <div class="feature-card <?php echo $index > 0 ? 'mt-3' : ''; ?>" data-feature="feature-<?php echo $feature['id']; ?>">
                        <div class="feature-header" role="button" tabindex="0" aria-expanded="false">
                            <div class="feature-icon" style="background-color: <?php echo $feature['color']; ?>;" aria-hidden="true">
                                <img src="<?php echo sanitize($feature['icon']); ?>" alt="<?php echo sanitize($feature['title']); ?> icon" width="40" height="40" loading="lazy">
                            </div>
                            <h4 class="feature-title" style="font-size: 1.4rem; font-weight: 700;"><?php echo sanitize($feature['title']); ?></h4>
                            <div class="feature-arrow" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 9L12 15L18 9" stroke="#023b68" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </div>
                        </div>
                        <div class="feature-content">
                            <p><?php echo sanitize($feature['description']); ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Founder's Vision -->
    <div class="founder-vision-section" style="background: #f8f9fa; padding: 50px 0 40px 0;">
        <div class="container">
            <div class="text-center mb-4">
                <span class="section-subtitle" style="color: #FF5E00; font-weight: 600; letter-spacing: 1px; font-family: 'Poppins', sans-serif;">Founder's Vision</span>
                <h2 class="section-title mt-3 mb-4" style="color: #023b68; font-size: 2.5rem;">Computer Science & AI</h2>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div style="background: white; border-radius: 20px; padding: 2rem; box-shadow: 0 5px 20px rgba(0,0,0,0.05); border-left: 4px solid #FF5E00; text-align: center;">
                        <p style="font-family: 'Quicksand', sans-serif; font-size: 1.1rem; line-height: 1.6; color: #4a5568; margin-bottom: 1.5rem; font-style: italic;">
                            <?php echo $vision['text']; ?>
                        </p>
                        <div class="d-flex align-items-center justify-content-center gap-2">
                            <div style="width: 30px; height: 2px; background: #FF5E00;"></div>
                            <div><h6 style="font-family: 'Poppins', sans-serif; color: #023b68; margin-bottom: 0; font-weight: 700;"><?php echo sanitize($vision['author']); ?> <?php echo $vision['author_role'] ? ', ' . sanitize($vision['author_role']) : ''; ?></h6></div>
                            <div style="width: 30px; height: 2px; background: #FF5E00;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 7 Pillars of Integrity -->
    <div class="core-values-area position-relative overflow-hidden" id="7-pillars" style="background-color: #f8f9fa; padding: 80px 0;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 text-center mb-5">
                    <span class="sub-title" style="color: #FF5E00;">Positive Behavior Support</span>
                    <h2 class="sec-title" style="color:#023b68;">7 Pillars of Integrity</h2>
                </div>
            </div>
            <div class="row g-4">
                <?php
                $split = ceil(count($pillars) / 2);
                $left_pillars = array_slice($pillars, 0, $split);
                $right_pillars = array_slice($pillars, $split);
                ?>
                <div class="col-lg-6">
                    <div class="accordion modern-accordion" id="faqAccordionLeft">
                        <?php foreach ($left_pillars as $index => $pillar): ?>
                        <div class="accordion-card mb-3">
                            <div class="accordion-header" id="heading<?php echo $pillar['id']; ?>">
                                <button class="accordion-button <?php echo $index > 0 ? 'collapsed' : ''; ?> d-flex align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $pillar['id']; ?>" aria-expanded="<?php echo $index === 0 ? 'true' : 'false'; ?>" aria-controls="collapse<?php echo $pillar['id']; ?>" style="background: linear-gradient(90deg, <?php echo $pillar['color']; ?>1A 0%, rgba(255,255,255,0.8) 50%); border: none; border-radius: 8px !important; padding: 15px 20px;">
                                    <span class="accordion-number me-3" style="background: <?php echo $pillar['color']; ?>; color: <?php echo (hexdec(substr($pillar['color'], 1, 2)) + hexdec(substr($pillar['color'], 3, 2)) + hexdec(substr($pillar['color'], 5, 2)) > 382) ? 'black' : 'white'; ?>; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;"><?php echo $pillar['number']; ?></span>
                                    <span style="font-weight: 600; color: #023b68;"><?php echo sanitize($pillar['title']); ?></span>
                                    <span class="ms-2" style="font-weight: 500; color: #666; font-size: 0.8rem;"><?php echo sanitize($pillar['subtitle']); ?></span>
                                </button>
                            </div>
                            <div id="collapse<?php echo $pillar['id']; ?>" class="accordion-collapse collapse <?php echo $index === 0 ? 'show' : ''; ?>" aria-labelledby="heading<?php echo $pillar['id']; ?>" data-bs-parent="#faqAccordionLeft">
                                <div class="accordion-body" style="background: rgba(255,255,255,0.7); border-radius: 0 0 8px 8px; border-left: 4px solid <?php echo $pillar['color']; ?>;">
                                    <p class="faq-text" style="color: #333;"><?php echo sanitize($pillar['description']); ?></p>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="accordion modern-accordion" id="faqAccordionRight">
                        <?php foreach ($right_pillars as $pillar): ?>
                        <div class="accordion-card mb-3">
                            <div class="accordion-header" id="heading<?php echo $pillar['id']; ?>">
                                <button class="accordion-button collapsed d-flex align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $pillar['id']; ?>" aria-expanded="false" aria-controls="collapse<?php echo $pillar['id']; ?>" style="background: linear-gradient(90deg, <?php echo $pillar['color']; ?>1A 0%, rgba(255,255,255,0.8) 50%); border: none; border-radius: 8px !important; padding: 15px 20px;">
                                    <span class="accordion-number me-3" style="background: <?php echo $pillar['color']; ?>; color: <?php echo (hexdec(substr($pillar['color'], 1, 2)) + hexdec(substr($pillar['color'], 3, 2)) + hexdec(substr($pillar['color'], 5, 2)) > 382) ? 'black' : 'white'; ?>; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;"><?php echo $pillar['number']; ?></span>
                                    <span style="font-weight: 600; color: #023b68;"><?php echo sanitize($pillar['title']); ?></span>
                                    <span class="ms-2" style="font-weight: 500; color: #666; font-size: 0.8rem;"><?php echo sanitize($pillar['subtitle']); ?></span>
                                </button>
                            </div>
                            <div id="collapse<?php echo $pillar['id']; ?>" class="accordion-collapse collapse" aria-labelledby="heading<?php echo $pillar['id']; ?>" data-bs-parent="#faqAccordionRight">
                                <div class="accordion-body" style="background: rgba(255,255,255,0.7); border-radius: 0 0 8px 8px; border-left: 4px solid <?php echo $pillar['color']; ?>;">
                                    <p class="faq-text" style="color: #333;"><?php echo sanitize($pillar['description']); ?></p>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <p class="text-center font-bold text-sm mt-6" style="color: #666;">*Equivalence to 10 Core Values by Mr. Danny Hidayat</p>
        </div>
    </div>

    <!-- Articles Section -->
    <section class="artGridSection" style="padding: 60px 0; background-color: #f8f9fa;">
        <div class="artGridContainer">
            <div class="artGridHeader">
                <span class="sub-title" style="color: #FF5E00;">Information</span>
                <h2 class="sec-title" style="color:#023b68;">School Articles</h2>
                <div class="artGridLine"></div>
            </div>
            <div class="artGridScroll">
                <div class="artGridTrack">
                    <?php foreach ($articles as $article): ?>
                    <div class="artGridCard">
                        <div class="artGridImage">
                            <img src="<?php echo sanitize($article['image_url']); ?>" alt="<?php echo sanitize($article['title']); ?>" loading="lazy" width="300" height="200">
                            <div class="artGridDate"><strong><?php echo sanitize($article['date_day']); ?></strong><span><?php echo sanitize($article['date_month']); ?></span></div>
                        </div>
                        <div class="artGridContent">
                            <span class="artGridCat"><?php echo sanitize($article['category']); ?></span>
                            <h3><a href="#"><?php echo sanitize($article['title']); ?></a></h3>
                            <p><?php echo sanitize($article['description']); ?></p>
                            <div class="artGridMeta"><span><i class="far fa-user"></i> <?php echo sanitize($article['author']); ?></span><span><i class="far fa-eye"></i> <?php echo $article['views']; ?></span></div>
                            <a href="#" class="artGridLink">Baca Selengkapnya →</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="artGridButtonWrap">
                <a href="#" class="artGridButton">Read More <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonial-modern" style="background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%); position: relative; overflow: hidden; padding: 80px 0;">
        <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; pointer-events: none; z-index: 0;">
            <div style="position: absolute; top: 10%; right: -5%; width: 250px; height: 250px; background: radial-gradient(circle, rgba(37,0,167,0.04) 0%, transparent 70%); border-radius: 50%;"></div>
            <div style="position: absolute; bottom: 5%; left: -3%; width: 200px; height: 200px; background: radial-gradient(circle, rgba(255,94,0,0.04) 0%, transparent 70%); border-radius: 50%;"></div>
            <div style="position: absolute; top: 40%; left: 20%; width: 100px; height: 100px; background: radial-gradient(circle, rgba(37,0,167,0.03) 0%, transparent 70%); border-radius: 50%;"></div>
        </div>
        <div class="container" style="position: relative; z-index: 2;">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center mb-5">
                    <span class="sub-title" style="color: #FF5E00;">Testimonials</span>
                    <h2 class="sec-title" style="color:#023b68;">What Our Parents Say</h2>
                    <div style="width: 60px; height: 3px; background: linear-gradient(90deg, #2500A7, #FF5E00); margin: 0 auto; border-radius: 3px;"></div>
                </div>
            </div>
            <div class="row g-4">
                <?php foreach ($testimonials as $t): ?>
                <div class="col-lg-4 col-md-6">
                    <a href="https://share.google/zXzXAUhAZzh4M4QH5" target="_blank" rel="noopener noreferrer" style="text-decoration: none; display: block;">
                        <div class="testimonial-card h-100" style="background: white; border-radius: 24px; padding: 1.8rem; box-shadow: 0 8px 30px rgba(0,0,0,0.04); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); border: 1px solid rgba(37,0,167,0.06); cursor: pointer;">
                            <div style="margin-bottom: 1.2rem;"><div style="display: flex; gap: 4px; color: #FFB800;">
                                <?php for($i=0; $i<$t['stars']; $i++): ?><i class="fas fa-star" style="font-size: 0.85rem;"></i><?php endfor; ?>
                            </div></div>
                            <p class="testimonial-text" style="font-size: 0.95rem; line-height: 1.65; color: #2d3e50; margin-bottom: 1.5rem;">"<?php echo sanitize($t['text']); ?>"</p>
                            <div class="testimonial-author" style="display: flex; align-items: center; gap: 12px; padding-top: 0.8rem; border-top: 1px solid rgba(0,0,0,0.05); margin-top: auto;">
                                <div class="author-avatar" style="width: 44px; height: 44px; border-radius: 50%; overflow: hidden; border: 2px solid #FF5E00; background: #f0f0f0;">
                                    <img src="<?php echo sanitize($t['avatar_url']); ?>" alt="<?php echo sanitize($t['author']); ?>" loading="lazy" style="width: 100%; height: 100%; object-fit: cover;" width="44" height="44">
                                </div>
                                <div class="author-info"><h6 style="margin: 0; font-weight: 700; color: #012245; font-size: 0.9rem;"><?php echo sanitize($t['author']); ?></h6></div>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="row justify-content-center mt-5">
                <div class="col-auto">
                    <a href="https://share.google/zXzXAUhAZzh4M4QH5" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 10px; background: linear-gradient(135deg, #2500A7, #2500A7); color: white; font-weight: 600; text-decoration: none; font-size: 0.9rem; padding: 12px 28px; border-radius: 40px; transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(37,0,167,0.25);" onmouseover="this.style.gap='15px'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(37,0,167,0.35)'" onmouseout="this.style.gap='10px'; this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(37,0,167,0.25)'">
                        <span>Read More Reviews on Google</span>
                        <i class="fas fa-arrow-right" style="font-size: 0.75rem;"></i>
                    </a>
                </div>
            </div>
        </div>
        <div>
            <div class="social-buttons-container" style="display: flex; justify-content: center; flex-wrap: wrap; gap: 20px; margin-top: 30px;">
                <a href="<?php echo sanitize($tiktok); ?>" target="_blank" class="social-button tiktok" style="display: inline-flex; align-items: center; padding: 12px 25px; border-radius: 30px; color: white; text-decoration: none; font-weight: 600; font-size: 1rem; transition: all 0.3s; box-shadow: 0 4px 12px rgba(0,0,0,0.15); background: linear-gradient(135deg, #25F4EE, #000000);"><i class="fab fa-tiktok" style="margin-right: 10px; font-size: 1.2rem;"></i><span>Follow on TikTok</span></a>
                <a href="<?php echo sanitize($instagram); ?>" target="_blank" class="social-button instagram" style="display: inline-flex; align-items: center; padding: 12px 25px; border-radius: 30px; color: white; text-decoration: none; font-weight: 600; font-size: 1rem; transition: all 0.3s; box-shadow: 0 4px 12px rgba(0,0,0,0.15); background: linear-gradient(45deg, #405DE6, #5851DB, #833AB4, #C13584, #E1306C, #FD1D1D); background-size: 300% 300%;"><i class="fab fa-instagram" style="margin-right: 10px; font-size: 1.2rem;"></i><span>Follow on Instagram</span></a>
            </div>
        </div>
    </section>

<!--==============================
CTA Section Start
==============================-->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">

<section class="cta-section" style="border-bottom: 2px solid #2500A7;">
    <div class="cta-container">
        <div class="cta-content">
            <div class="cta-graphics">
                <div class="graphics-container">
                    <div class="floating-shape top-left">
                        <img alt="Shape" class="shape" src="assets/img/ibpink.png" width="50px" />
                    </div>
                    <div class="floating-shape top-right">
                        <img alt="Shape" class="shape" src="assets/img/ibhijo.png" width="50px" />
                    </div>
                    <div class="floating-shape bottom-left">
                        <img alt="Shape" class="shape" src="assets/img/ibkuning.png" width="50px" />
                    </div>
                    <div class="floating-shape bottom-right">
                        <img alt="Shape" class="shape" src="assets/img/iboren.png" width="50px" />
                    </div>
                </div>
            </div>

            <div class="cta-main">
                <h2 class="cta-title font-fredoka" style="font-size: 2.2rem;">
                    <?php echo $cta['title']; ?>
                </h2>
                <p class="cta-subtitle">
                    <?php echo sanitize($cta['subtitle']); ?>
                </p>
            </div>

            <div class="cta-actions">
                <div class="cta-button-container">
                    <button
                        aria-label="Apply Now"
                        onclick="window.location.href='<?php echo sanitize($registration_url); ?>'"
                        class="cta-button"
                        type="button"
                    >
                        Register Now <i class="fas fa-arrow-right cta-button-icon"></i>
                    </button>
                    <p class="cta-note">
                        <?php echo sanitize($cta['note']); ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Garis pemisah tambahan (opsional) -->
<div style="height: 1px; background: white;"></div>

<footer>
    <div class="copyright-wrap1" style="background-color: #2500A7; border-top: none;">
        <div class="container">
            <div class="row justify-content-center py-3">
                <div class="col-auto text-center">
                    <p class="copyright-text mb-0 text-white fw-bold">Copyright &copy; Integritas Bangsa School. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>
</footer>

    <!-- Semua JS di-load dengan defer agar tidak blocking render -->
    <script src="assets/js/vendor/jquery-3.6.0.min.js" defer></script>
    <script src="assets/js/swiper-bundle.min.js" defer></script>
    <script src="assets/js/bootstrap.min.js" defer></script>
    <script src="assets/js/jquery.magnific-popup.min.js" defer></script>
    <script src="assets/js/jquery.counterup.min.js" defer></script>
    <script src="assets/js/jquery-ui.min.js" defer></script>
    <script src="assets/js/imagesloaded.pkgd.min.js" defer></script>
    <script src="assets/js/jquery.flipster.min.js" defer></script>
    <script src="assets/js/isotope.pkgd.min.js" defer></script>
    <script src="assets/js/ScrollTrigger.min.js" defer></script>
    <script src="assets/js/nice-select.min.js" defer></script>
    <script src="assets/js/ScrollSmoother.min.js" defer></script>
    <script src="assets/js/ScrollToPlugin.min.js" defer></script>
    <script src="assets/js/main.js" defer></script>


</div>
<style>
/* Style untuk feature accordion */
.feature-content {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease-out;
    padding: 0 20px;
}

.feature-card.active .feature-content {
    max-height: 200px; /* Sesuaikan dengan konten */
    padding: 15px 20px;
}

.feature-arrow svg {
    transition: transform 0.3s ease;
}

.feature-card.active .feature-arrow svg {
    transform: rotate(180deg);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Untuk feature cards (Character Building, dll)
    const featureCards = document.querySelectorAll('.feature-card');

    featureCards.forEach(card => {
        const header = card.querySelector('.feature-header');
        if (header) {
            header.addEventListener('click', function(e) {
                e.preventDefault();
                // Toggle class active pada card
                card.classList.toggle('active');

                // Update aria-expanded
                const expanded = card.classList.contains('active');
                header.setAttribute('aria-expanded', expanded);
            });
        }
    });

    // Untuk accordion 7 pillars (sudah pakai Bootstrap, harusnya jalan)
    // Tapi pastikan Bootstrap JS sudah terload dengan benar
    if (typeof bootstrap !== 'undefined') {
        // Bootstrap accordion sudah otomatis
    } else {
        console.warn('Bootstrap JS not loaded properly');
    }
});
</script>
</body>
</html>