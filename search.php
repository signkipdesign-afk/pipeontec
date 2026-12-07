<?php
require_once __DIR__ . '/includes/functions.php';
$q = trim( (string) ( $_GET['q'] ?? '' ) );
$pdo = pt_db();
$results = [];

if ( $q !== '' ) {
    $like = '%' . $q . '%';
    foreach ( pt_get_services() as $s ) {
        if ( stripos( $s['title'], $q ) !== false || stripos( $s['summary'], $q ) !== false ) {
            $results[] = [ 'title' => $s['title'], 'url' => '/service/' . $s['slug'], 'type' => 'Service', 'img' => $s['image_url'] ];
        }
    }
    foreach ( [
        [ 'products', '/product/', 'Product' ],
        [ 'blog_posts', '/blog/', 'Blog' ],
    ] as $tbl ) {
        $st = $pdo->prepare( "SELECT slug, title, image_url FROM {$tbl[0]} WHERE status = 'published' AND title LIKE ? LIMIT 12" );
        $st->execute( [ $like ] );
        foreach ( $st->fetchAll() as $row ) {
            $results[] = [ 'title' => $row['title'], 'url' => $tbl[1] . $row['slug'], 'type' => $tbl[2], 'img' => $row['image_url'] ];
        }
    }
}

$pageTitle = 'Search Results — PIPEONTEC';
require __DIR__ . '/includes/header.php';
?>

<section class="pt-page-hero">
    <div class="pt-container">
        <div class="pt-breadcrumb"><a href="/">Home</a> / <span>Search</span></div>
        <h1>Search Results<?php echo $q !== '' ? ': &ldquo;' . pt_e( $q ) . '&rdquo;' : ''; ?></h1>
    </div>
</section>

<section class="pt-section pt-bg-white">
    <div class="pt-container">
        <?php if ( $results ) : ?>
            <div class="pt-cards-grid pt-grid-3">
                <?php foreach ( $results as $r ) : ?>
                    <article class="pt-blog-card">
                        <a href="<?php echo pt_e( $r['url'] ); ?>" class="pt-blog-thumb">
                            <?php if ( ! empty( $r['img'] ) ) : ?>
                                <img src="<?php echo pt_e( $r['img'] ); ?>" alt="<?php echo pt_e( $r['title'] ); ?>" loading="lazy" />
                            <?php else : ?>
                                <div class="pt-thumb-fallback"><span><?php echo pt_e( $r['type'] ); ?></span></div>
                            <?php endif; ?>
                        </a>
                        <div class="pt-blog-body">
                            <span class="pt-badge-cat"><?php echo pt_e( $r['type'] ); ?></span>
                            <h3><a href="<?php echo pt_e( $r['url'] ); ?>"><?php echo pt_e( $r['title'] ); ?></a></h3>
                            <a href="<?php echo pt_e( $r['url'] ); ?>" class="pt-card-link">View Details <?php echo pt_icon( 'arrow', 'pt-icon-xs' ); ?></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <div class="pt-spec-box">
                <h3>No matching products, services, or articles found.</h3>
                <p>Try searching for keywords like <em>Hot Tap</em>, <em>Torque</em>, <em>Pipe Freezing</em>, or <em>Leak Sealing</em>.</p>
                <a href="/products" class="pt-btn pt-btn-gold">Browse All Products</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
