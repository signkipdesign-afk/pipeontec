<?php
header( 'Content-Type: application/xml; charset=UTF-8' );
require_once __DIR__ . '/includes/functions.php';

$scheme = ( ! empty( $_SERVER['HTTPS'] ) && $_SERVER['HTTPS'] !== 'off' ) ? 'https' : 'http';
$base   = $scheme . '://' . ( $_SERVER['HTTP_HOST'] ?? 'pipeontec.com' );
$pdo    = pt_db();

$urls = [
    [ '/', '1.0', 'weekly', date( 'Y-m-d' ) ],
    [ '/about-us', '0.8', 'monthly', date( 'Y-m-d' ) ],
    [ '/services', '0.9', 'weekly', date( 'Y-m-d' ) ],
    [ '/products', '0.9', 'weekly', date( 'Y-m-d' ) ],
    [ '/blog', '0.9', 'daily', date( 'Y-m-d' ) ],
    [ '/contact-us', '0.8', 'monthly', date( 'Y-m-d' ) ],
];

foreach ( pt_get_services() as $s ) {
    $urls[] = [ '/service/' . $s['slug'], '0.85', 'monthly', date( 'Y-m-d' ) ];
}

foreach ( $pdo->query( 'SELECT slug FROM product_categories' )->fetchAll() as $c ) {
    $urls[] = [ '/product-category/' . $c['slug'], '0.8', 'weekly', date( 'Y-m-d' ) ];
}

foreach ( $pdo->query( "SELECT slug, created_at FROM products WHERE status = 'published'" )->fetchAll() as $p ) {
    $urls[] = [ '/product/' . $p['slug'], '0.8', 'monthly', substr( $p['created_at'] ?? date( 'Y-m-d' ), 0, 10 ) ];
}

foreach ( $pdo->query( "SELECT slug, updated_at, published_at FROM blog_posts WHERE status = 'published' ORDER BY published_at DESC" )->fetchAll() as $b ) {
    $urls[] = [ '/blog/' . $b['slug'], '0.75', 'weekly', substr( $b['updated_at'] ?: $b['published_at'], 0, 10 ) ];
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ( $urls as $u ) : ?>
    <url>
        <loc><?php echo htmlspecialchars( $base . $u[0], ENT_XML1, 'UTF-8' ); ?></loc>
        <lastmod><?php echo htmlspecialchars( $u[3], ENT_XML1, 'UTF-8' ); ?></lastmod>
        <changefreq><?php echo $u[2]; ?></changefreq>
        <priority><?php echo $u[1]; ?></priority>
    </url>
<?php endforeach; ?>
</urlset>
