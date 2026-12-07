<?php
require_once __DIR__ . '/includes/functions.php';
$pdo = pt_db();
$catFilter = trim( (string) ( $_GET['cat'] ?? '' ) );
$page      = max( 1, (int) ( $_GET['page'] ?? 1 ) );
$perPage   = 9;
$offset    = ( $page - 1 ) * $perPage;

$cats = $pdo->query( "SELECT DISTINCT category FROM blog_posts WHERE status = 'published' ORDER BY category ASC" )->fetchAll( PDO::FETCH_COLUMN );

$totalAll = (int) $pdo->query( "SELECT COUNT(*) FROM blog_posts WHERE status = 'published'" )->fetchColumn();

if ( $catFilter !== '' ) {
    $countStmt = $pdo->prepare( "SELECT COUNT(*) FROM blog_posts WHERE status = 'published' AND category = ?" );
    $countStmt->execute( [ $catFilter ] );
    $total = (int) $countStmt->fetchColumn();

    $stmt = $pdo->prepare( "SELECT * FROM blog_posts WHERE status = 'published' AND category = ? ORDER BY published_at DESC, id DESC LIMIT ? OFFSET ?" );
    $stmt->execute( [ $catFilter, $perPage, $offset ] );
} else {
    $total = (int) $pdo->query( "SELECT COUNT(*) FROM blog_posts WHERE status = 'published'" )->fetchColumn();
    $stmt = $pdo->prepare( "SELECT * FROM blog_posts WHERE status = 'published' ORDER BY published_at DESC, id DESC LIMIT ? OFFSET ?" );
    $stmt->execute( [ $perPage, $offset ] );
}
$posts      = $stmt->fetchAll();
$totalPages = max( 1, (int) ceil( $total / $perPage ) );

$pageTitle = 'Blogs & Technical Insights — PIPEONTEC';
$activeNav = 'blog';
require __DIR__ . '/includes/header.php';
?>

<section class="pt-page-hero">
    <div class="pt-container">
        <div class="pt-breadcrumb"><a href="/">Home</a> / <span>Blogs</span></div>
        <h1>Engineering Blogs &amp; Technical Insights</h1>
        <p class="pt-page-hero-sub">In-depth guides on hot tapping, line stopping, pipe freezing, leak sealing, and pipeline integrity across the UAE &amp; Middle East.</p>
    </div>
</section>

<section class="pt-section pt-bg-white">
    <div class="pt-container">
        <div class="pt-cat-pills">
            <a href="/blog" class="pt-pill <?php echo $catFilter === '' ? 'is-active' : ''; ?>">All Articles (<?php echo $totalAll; ?>)</a>
            <?php foreach ( $cats as $c ) : ?>
                <a href="/blog?cat=<?php echo urlencode( $c ); ?>" class="pt-pill <?php echo $catFilter === $c ? 'is-active' : ''; ?>"><?php echo pt_e( $c ); ?></a>
            <?php endforeach; ?>
        </div>

        <?php if ( $posts ) : ?>
            <div class="pt-cards-grid pt-grid-3">
                <?php foreach ( $posts as $bp ) : ?>
                    <article class="pt-blog-card">
                        <a href="/blog/<?php echo pt_e( $bp['slug'] ); ?>" class="pt-blog-thumb">
                            <?php if ( ! empty( $bp['image_url'] ) ) : ?>
                                <img src="<?php echo pt_e( $bp['image_url'] ); ?>" alt="<?php echo pt_e( $bp['title'] ); ?>" loading="lazy" />
                            <?php else : ?>
                                <div class="pt-thumb-fallback"><span><?php echo pt_e( $bp['category'] ); ?></span></div>
                            <?php endif; ?>
                        </a>
                        <div class="pt-blog-body">
                            <div class="pt-blog-meta">
                                <span class="pt-badge-cat"><?php echo pt_e( $bp['category'] ); ?></span>
                                <span><?php echo pt_reading_time( $bp['content'] ); ?> min read</span>
                            </div>
                            <h3><a href="/blog/<?php echo pt_e( $bp['slug'] ); ?>"><?php echo pt_e( $bp['title'] ); ?></a></h3>
                            <p><?php echo pt_e( $bp['excerpt'] ); ?></p>
                            <a href="/blog/<?php echo pt_e( $bp['slug'] ); ?>" class="pt-card-link">Read Article <?php echo pt_icon( 'arrow', 'pt-icon-xs' ); ?></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if ( $totalPages > 1 ) : ?>
                <div class="pt-pagination">
                    <?php for ( $p = 1; $p <= $totalPages; $p++ ) :
                        $url = '/blog?page=' . $p . ( $catFilter !== '' ? '&cat=' . urlencode( $catFilter ) : '' );
                    ?>
                        <?php if ( $p === $page ) : ?>
                            <span class="is-current"><?php echo $p; ?></span>
                        <?php else : ?>
                            <a href="<?php echo pt_e( $url ); ?>"><?php echo $p; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        <?php else : ?>
            <div class="pt-spec-box">
                <h3>No articles found</h3>
                <p>Check back soon or add new articles in the <a href="/admin">Admin Portal</a>.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
