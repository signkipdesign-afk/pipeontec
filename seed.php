<?php
/**
 * Database Seeder: Fetches real Pipeontec services, products, categories, and blog posts.
 */
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = pt_db();

// 1. Default Admin User (admin / Pipeontec@2026)
$stmt = $pdo->prepare( 'INSERT OR IGNORE INTO users (username, password_hash, display_name, role) VALUES (?, ?, ?, ?)' );
$stmt->execute( [ 'admin', password_hash( 'Pipeontec@2026', PASSWORD_DEFAULT ), 'PIPEONTEC Admin', 'admin' ] );

$fetchJson = function( string $url ): array {
    $ch = curl_init( $url );
    curl_setopt_array( $ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_SSL_VERIFYPEER => false,
    ] );
    $res = curl_exec( $ch );
    curl_close( $ch );
    $decoded = json_decode( (string) $res, true );
    return is_array( $decoded ) ? $decoded : [];
};

$iconMap = [
    'hot-tapping'    => 'flame',
    'pipe-freezing'  => 'snowflake',
    'leak-sealing'   => 'shield',
    'valve-testing'  => 'gauge',
    'valve-flushing' => 'gauge',
    'bolt-torquing'  => 'wrench',
    'machining'      => 'cog',
    'drilling'       => 'cog',
    'pigging'        => 'activity',
    'process'        => 'activity',
];
$pickIcon = function( string $slug ) use ( $iconMap ): string {
    foreach ( $iconMap as $k => $v ) {
        if ( str_contains( $slug, $k ) ) return $v;
    }
    return 'wrench';
};

// 2. Services
$services = $fetchJson( 'https://pipeontec.com/wp-json/wp/v2/service?per_page=50&_embed' );
$insS = $pdo->prepare( 'INSERT OR REPLACE INTO services (slug, title, summary, content, icon, image_url, highlights, faqs, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)' );
$i = 1;
foreach ( $services as $s ) {
    $slug  = $s['slug'] ?? 'service-' . $i;
    $title = html_entity_decode( $s['title']['rendered'] ?? 'Service', ENT_QUOTES, 'UTF-8' );
    $html  = $s['content']['rendered'] ?? '<p>Specialized pipeline engineering service by PIPEONTEC.</p>';
    $sum   = pt_excerpt( $s['excerpt']['rendered'] ?? $html, 22 );
    $img   = $s['_embedded']['wp:featuredmedia'][0]['source_url'] ?? '';
    $insS->execute( [
        $slug,
        $title,
        $sum,
        $html,
        $pickIcon( $slug ),
        $img,
        "ASME & API compliant field procedures\nZero-shutdown live pipeline execution\n24/7 rapid mobilization from Dubai, UAE\nFull pressure testing and QA/QC handover",
        "Can this service be performed without shutting down the plant? | Yes, PIPEONTEC executes this service under live operating conditions to eliminate costly downtime.\nWhat regions do you cover? | We mobilize across the UAE, Saudi Arabia, Oman, Qatar, Kuwait, Caspian, and Africa.",
        $i++,
    ] );
}

// 3. Product Categories
$pcats = $fetchJson( 'https://pipeontec.com/wp-json/wp/v2/product-category?per_page=100' );
$insC = $pdo->prepare( 'INSERT OR REPLACE INTO product_categories (slug, name, description, sort_order) VALUES (?, ?, ?, ?)' );
$ci = 1;
foreach ( $pcats as $pc ) {
    $insC->execute( [
        $pc['slug'],
        html_entity_decode( $pc['name'] ?? '', ENT_QUOTES, 'UTF-8' ),
        html_entity_decode( $pc['description'] ?? '', ENT_QUOTES, 'UTF-8' ),
        $ci++,
    ] );
}

// 4. Products
$products = $fetchJson( 'https://pipeontec.com/wp-json/wp/v2/product?per_page=100&_embed' );
$insP = $pdo->prepare( 'INSERT OR REPLACE INTO products (slug, title, category_slug, summary, content, image_url, models, specs) VALUES (?, ?, ?, ?, ?, ?, ?, ?)' );
foreach ( $products as $p ) {
    $slug  = $p['slug'] ?? 'product';
    $title = html_entity_decode( $p['title']['rendered'] ?? 'Product', ENT_QUOTES, 'UTF-8' );
    $html  = $p['content']['rendered'] ?? '<p>Industrial pipeline equipment supplied by PIPEONTEC.</p>';
    $sum   = pt_excerpt( $html, 18 );
    $img   = $p['_embedded']['wp:featuredmedia'][0]['source_url'] ?? '';
    $cat   = $p['_embedded']['wp:term'][0][0]['slug'] ?? 'hot-tap-and-line-stopping';
    $models = str_contains( $slug, 'hot-tap' ) ? 'HTX-150B, HTX-150XL, TBL-322, TBL-444, TBL-664, TBL-1106' : '';
    $insP->execute( [
        $slug,
        $title,
        $cat,
        $sum,
        $html,
        $img,
        $models,
        "Design Standard | ASME B31.3 / API 2201\nOperating Temperature | -20°C to +350°C\nCertification | ISO 9001 & Hydrostatic Tested",
    ] );
}

// 5. Blog Posts
$posts = $fetchJson( 'https://pipeontec.com/wp-json/wp/v2/posts?per_page=25&_embed' );
$insB = $pdo->prepare( 'INSERT OR REPLACE INTO blog_posts (slug, title, category, excerpt, content, image_url, author, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)' );
foreach ( $posts as $bp ) {
    $slug  = $bp['slug'] ?? 'post';
    $title = html_entity_decode( $bp['title']['rendered'] ?? 'Blog Post', ENT_QUOTES, 'UTF-8' );
    $html  = $bp['content']['rendered'] ?? '';
    $exc   = pt_excerpt( $bp['excerpt']['rendered'] ?? $html, 22 );
    $img   = $bp['_embedded']['wp:featuredmedia'][0]['source_url'] ?? '';
    $cat   = $bp['_embedded']['wp:term'][0][0]['name'] ?? 'Pipeline Integrity';
    if ( strtolower( $cat ) === 'uncategorized' ) $cat = 'Pipeline Integrity';
    $insB->execute( [
        $slug,
        $title,
        html_entity_decode( $cat, ENT_QUOTES, 'UTF-8' ),
        $exc,
        $html,
        $img,
        'PIPEONTEC Engineering',
        $bp['date'] ?? date( 'Y-m-d H:i:s' ),
    ] );
}

// 6. FAQs
if ( (int) $pdo->query( 'SELECT COUNT(*) FROM faqs' )->fetchColumn() === 0 ) {
    $faqs = [
        [ 'What is Hot Tapping and why is it used?', 'Hot tapping is the technique of making a branch connection to a live, pressurized pipeline or vessel without shutting down or draining the system, saving substantial production downtime.' ],
        [ 'How does Cryogenic Pipe Freezing isolate a pipeline?', 'Pipe freezing uses liquid nitrogen inside a custom-fitted jacket to freeze a static column of liquid inside the pipe, forming a solid ice plug capable of withstanding test and operating pressures.' ],
        [ 'Can PIPEONTEC seal active leaks on high-pressure steam or hydrocarbon lines?', 'Yes. Our online leak sealing and composite wrapping teams engineer custom clamps and inject specialized sealants under live operating pressures and temperatures.' ],
        [ 'What pipe diameters and pressures do you support?', 'We support pipeline interventions from 1/2 inch up to 48 inches and larger, across ANSI 150# to 2500# pressure classes.' ],
        [ 'Which regions does PIPEONTEC serve?', 'From our Dubai, UAE headquarters, we mobilize rapidly across the Middle East (UAE, KSA, Oman, Qatar, Kuwait, Bahrain), the Caspian region, and Africa.' ],
        [ 'Are your field procedures and equipment certified?', 'Yes, PIPEONTEC operates under ISO 9001:2015, ISO 14001:2015, and ISO 45001:2018 management systems, following ASME PCC-2 and API 2201 standards.' ],
        [ 'Do you supply Hot Tap machines and fittings for sale or rental?', 'Yes, we supply and rent hot tapping machines, plugging heads, sandwich valves, repair clamps, hydraulic torque wrenches, and bolt tensioners.' ],
        [ 'How quickly can you mobilize for an emergency leak or isolation?', 'Our 24/7 emergency response desk (+971 50 398 5146) can initiate engineering assessment immediately and mobilize UAE crews within hours.' ],
    ];
    $insF = $pdo->prepare( 'INSERT INTO faqs (question, answer, sort_order) VALUES (?, ?, ?)' );
    foreach ( $faqs as $idx => $f ) {
        $insF->execute( [ $f[0], $f[1], $idx + 1 ] );
    }
}

// 7. Clients
if ( (int) $pdo->query( 'SELECT COUNT(*) FROM clients' )->fetchColumn() === 0 ) {
    $clients = [ 'ADNOC', 'OQ', 'Kuwait Oil Company (KOC)', 'SABIC', 'Bapco Energies', 'ENOC', 'Shell', 'QatarEnergy', 'PDO', 'Borouge', 'Takreer', 'Saudi Aramco' ];
    $insCl = $pdo->prepare( 'INSERT INTO clients (name, sort_order) VALUES (?, ?)' );
    foreach ( $clients as $idx => $c ) {
        $insCl->execute( [ $c, $idx + 1 ] );
    }
}

echo "Services: " . $pdo->query( 'SELECT COUNT(*) FROM services' )->fetchColumn() . "\n";
echo "Product Categories: " . $pdo->query( 'SELECT COUNT(*) FROM product_categories' )->fetchColumn() . "\n";
echo "Products: " . $pdo->query( 'SELECT COUNT(*) FROM products' )->fetchColumn() . "\n";
echo "Blog Posts: " . $pdo->query( 'SELECT COUNT(*) FROM blog_posts' )->fetchColumn() . "\n";
echo "FAQs: " . $pdo->query( 'SELECT COUNT(*) FROM faqs' )->fetchColumn() . "\n";
echo "Clients: " . $pdo->query( 'SELECT COUNT(*) FROM clients' )->fetchColumn() . "\n";
