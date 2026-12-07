<?php
$pageTitle  = $pageTitle ?? 'PIPEONTEC — Pipeline Intervention & Integrity Solutions';
$pageDesc   = $pageDesc ?? 'At PIPEONTEC, we minimize downtime and strengthen pipeline integrity across the Middle East, Caspian, and Africa. Hot tapping, pipe freezing, leak sealing & machining.';
$activeNav  = $activeNav ?? '';
$ogType     = $ogType ?? 'website';
$scheme     = ( ! empty( $_SERVER['HTTPS'] ) && $_SERVER['HTTPS'] !== 'off' ) ? 'https' : 'http';
$baseUrl    = $scheme . '://' . ( $_SERVER['HTTP_HOST'] ?? 'pipeontec.com' );
$reqPath    = parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH ) ?: '/';
$canonical  = $canonicalUrl ?? ( $baseUrl . ( $reqPath === '/' ? '/' : rtrim( $reqPath, '/' ) ) );
$ogImage    = $ogImage ?? ( $baseUrl . '/assets/img/hero-plant.jpg' );
if ( str_starts_with( $ogImage, '/' ) ) {
    $ogImage = $baseUrl . $ogImage;
}

$orgSchema = [
    '@context'    => 'https://schema.org',
    '@type'       => 'EngineeringService',
    'name'        => 'PIPEONTEC Specialty Services',
    'url'         => $baseUrl,
    'logo'        => $baseUrl . '/assets/img/pipeontec-logo.png',
    'image'       => $baseUrl . '/assets/img/hero-plant.jpg',
    'telephone'   => pt_setting( 'phone_primary' ),
    'email'       => pt_setting( 'email' ),
    'address'     => [
        '@type'           => 'PostalAddress',
        'streetAddress'   => pt_setting( 'address' ),
        'addressLocality' => 'Dubai',
        'addressCountry'  => 'AE',
    ],
    'areaServed'  => [ 'Middle East', 'UAE', 'Saudi Arabia', 'Oman', 'Qatar', 'Kuwait', 'Caspian', 'Africa' ],
    'sameAs'      => array_values( array_filter( [ pt_setting( 'linkedin_url' ), pt_setting( 'instagram_url' ), pt_setting( 'facebook_url' ) ] ) ),
];

$pdo = pt_db();
$navServices = pt_get_services();
$navCats     = $pdo->query( "SELECT slug, name FROM product_categories ORDER BY sort_order ASC, id ASC" )->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo pt_e( $pageTitle ); ?></title>
    <meta name="description" content="<?php echo pt_e( $pageDesc ); ?>">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <link rel="canonical" href="<?php echo pt_e( $canonical ); ?>">

    <!-- Open Graph -->
    <meta property="og:locale" content="en_US">
    <meta property="og:type" content="<?php echo pt_e( $ogType ); ?>">
    <meta property="og:title" content="<?php echo pt_e( $pageTitle ); ?>">
    <meta property="og:description" content="<?php echo pt_e( $pageDesc ); ?>">
    <meta property="og:url" content="<?php echo pt_e( $canonical ); ?>">
    <meta property="og:site_name" content="PIPEONTEC">
    <meta property="og:image" content="<?php echo pt_e( $ogImage ); ?>">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo pt_e( $pageTitle ); ?>">
    <meta name="twitter:description" content="<?php echo pt_e( $pageDesc ); ?>">
    <meta name="twitter:image" content="<?php echo pt_e( $ogImage ); ?>">

    <!-- Structured Data (JSON-LD) -->
    <script type="application/ld+json"><?php echo json_encode( $orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
    <?php if ( ! empty( $pageSchema ) ) : ?>
        <script type="application/ld+json"><?php echo json_encode( $pageSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
    <?php endif; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="/assets/img/favicon-32x32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="/assets/img/favicon-192x192.png" sizes="192x192" type="image/png">
    <link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png">
    <link rel="stylesheet" href="/assets/css/main.css?v=2.1">
</head>
<body>

<!-- Top Utility Bar -->
<div class="pt-topbar">
    <div class="pt-container pt-topbar-inner">
        <div class="pt-topbar-left">
            <span class="pt-topbar-item">
                <?php echo pt_icon( 'map', 'pt-icon-xs' ); ?>
                <span>Middle East &bull; Caspian &bull; Africa</span>
            </span>
            <a href="mailto:<?php echo pt_e( pt_setting( 'email' ) ); ?>" class="pt-topbar-item">
                <?php echo pt_icon( 'mail', 'pt-icon-xs' ); ?>
                <span><?php echo pt_e( pt_setting( 'email' ) ); ?></span>
            </a>
        </div>
        <div class="pt-topbar-right">
            <span class="pt-iso-pill">
                <img src="/assets/img/iso-logos.png" alt="ISO Certified" class="pt-iso-mini" />
                <span>ISO 9001 &bull; 14001 &bull; 45001 Certified</span>
            </span>
            <a href="tel:<?php echo pt_e( preg_replace( '/\s+/', '', pt_setting( 'phone_mobile' ) ) ); ?>" class="pt-topbar-emergency">
                <span class="pt-pulse-dot"></span>
                <span>24/7 Rapid Response: <?php echo pt_e( pt_setting( 'phone_mobile' ) ); ?></span>
            </a>
        </div>
    </div>
</div>

<!-- Main Sticky Header -->
<header class="pt-header" id="pt-header">
    <div class="pt-container pt-header-inner">
        <a href="/" class="pt-logo" aria-label="PIPEONTEC Home">
            <img src="/assets/img/pipeontec-logo.png" alt="PIPEONTEC — Keep Your Pipelines Up and Running" class="pt-logo-img" />
        </a>

        <!-- Desktop Navigation (single row, never wraps) -->
        <nav class="pt-nav" aria-label="Primary Navigation">
            <ul class="pt-nav-list">
                <li class="<?php echo $activeNav === 'home' ? 'is-active' : ''; ?>"><a href="/">Home</a></li>
                <li class="<?php echo $activeNav === 'about' ? 'is-active' : ''; ?>"><a href="/about-us">About Us</a></li>
                <li class="has-dropdown <?php echo $activeNav === 'services' ? 'is-active' : ''; ?>">
                    <a href="/services">Services <span class="pt-chevron" aria-hidden="true">&#9662;</span></a>
                    <div class="pt-dropdown pt-dropdown-mega">
                        <div class="pt-dropdown-header">
                            <span>Specialized Pipeline Services</span>
                            <a href="/services">View All Services &rarr;</a>
                        </div>
                        <div class="pt-dropdown-grid">
                            <?php foreach ( $navServices as $srv ) : ?>
                                <a href="/service/<?php echo pt_e( $srv['slug'] ); ?>" class="pt-dropdown-item">
                                    <span class="pt-dropdown-icon"><?php echo pt_icon( $srv['icon'], 'pt-icon-sm' ); ?></span>
                                    <span><?php echo pt_e( $srv['title'] ); ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </li>
                <li class="has-dropdown <?php echo $activeNav === 'products' ? 'is-active' : ''; ?>">
                    <a href="/products">Products <span class="pt-chevron" aria-hidden="true">&#9662;</span></a>
                    <div class="pt-dropdown pt-dropdown-products">
                        <div class="pt-dropdown-header">
                            <span>Industrial Equipment &amp; Fittings</span>
                            <a href="/products">All Categories &rarr;</a>
                        </div>
                        <ul class="pt-dropdown-list">
                            <?php foreach ( $navCats as $cat ) : ?>
                                <li>
                                    <a href="/product-category/<?php echo pt_e( $cat['slug'] ); ?>">
                                        <span><?php echo pt_e( $cat['name'] ); ?></span>
                                        <span class="pt-arrow-r">&rsaquo;</span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </li>
                <li class="<?php echo $activeNav === 'blog' ? 'is-active' : ''; ?>"><a href="/blog">Blogs</a></li>
                <li class="<?php echo $activeNav === 'contact' ? 'is-active' : ''; ?>"><a href="/contact-us">Contact Us</a></li>
            </ul>
        </nav>

        <!-- Live AJAX Search + CTA -->
        <div class="pt-header-actions">
            <div class="pt-search-wrap">
                <form role="search" method="get" action="/search" class="pt-search-form">
                    <input type="search" id="pt-live-search-input" name="q" placeholder="Search products, services..." autocomplete="off" value="<?php echo pt_e( $_GET['q'] ?? '' ); ?>" />
                    <button type="submit" aria-label="Search"><?php echo pt_icon( 'search', 'pt-icon-sm' ); ?></button>
                </form>
                <div class="pt-search-results" id="pt-live-search-results" hidden></div>
            </div>
            <a href="/contact-us" class="pt-btn pt-btn-navy pt-header-cta">Enquire Now</a>
            <button type="button" class="pt-mobile-toggle" id="pt-mobile-toggle" aria-label="Open menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div class="pt-mobile-drawer" id="pt-mobile-drawer" hidden>
        <form role="search" method="get" action="/search" class="pt-mobile-search">
            <input type="search" name="q" placeholder="Search products, services, blogs..." />
            <button type="submit"><?php echo pt_icon( 'search', 'pt-icon-sm' ); ?></button>
        </form>
        <ul class="pt-mobile-nav">
            <li><a href="/">Home</a></li>
            <li><a href="/about-us">About Us</a></li>
            <li><a href="/services">Services</a></li>
            <li><a href="/products">Products</a></li>
            <li><a href="/blog">Blogs</a></li>
            <li><a href="/contact-us">Contact Us</a></li>
        </ul>
        <a href="tel:<?php echo pt_e( preg_replace( '/\s+/', '', pt_setting( 'phone_mobile' ) ) ); ?>" class="pt-btn pt-btn-gold pt-btn-block">
            Call 24/7: <?php echo pt_e( pt_setting( 'phone_mobile' ) ); ?>
        </a>
    </div>
</header>
<main id="pt-main">
