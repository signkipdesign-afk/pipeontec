<?php
require_once __DIR__ . '/includes/functions.php';
$slug = $_GET['slug'] ?? '';
$pdo  = pt_db();
$stmt = $pdo->prepare( "SELECT * FROM blog_posts WHERE slug = ? AND status = 'published'" );
$stmt->execute( [ $slug ] );
$post = $stmt->fetch();

if ( ! $post ) {
    http_response_code( 404 );
    require __DIR__ . '/404.php';
    exit;
}

$pageTitle = $post['title'] . ' — PIPEONTEC Blog';
$activeNav = 'blog';
$relStmt = $pdo->prepare( "SELECT slug, title, category, image_url FROM blog_posts WHERE slug != ? AND status = 'published' ORDER BY published_at DESC LIMIT 3" );
$relStmt->execute( [ $slug ] );
$related = $relStmt->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<section class="pt-page-hero pt-blog-hero">
    <?php if ( ! empty( $post['image_url'] ) ) : ?>
        <div class="pt-blog-hero-bg" style="background-image: url('<?php echo pt_e( $post['image_url'] ); ?>');"></div>
    <?php endif; ?>
    <div class="pt-blog-hero-overlay"></div>
    <div class="pt-container pt-blog-hero-inner">
        <div class="pt-breadcrumb">
            <a href="/">Home</a> / <a href="/blog">Blogs</a> / <span><?php echo pt_e( $post['category'] ); ?></span>
        </div>
        <h1><?php echo pt_e( $post['title'] ); ?></h1>
        <div class="pt-article-meta">
            <span>By <?php echo pt_e( $post['author'] ); ?></span>
            <span>&bull;</span>
            <span><?php echo date( 'M j, Y', strtotime( $post['published_at'] ) ); ?></span>
            <span>&bull;</span>
            <span><?php echo pt_reading_time( $post['content'] ); ?> min read</span>
        </div>
    </div>
</section>

<section class="pt-section pt-bg-white">
    <div class="pt-container pt-content-sidebar">
        <article class="pt-main-col pt-prose">
            <?php echo $post['content']; ?>
        </article>

        <aside class="pt-sidebar">
            <?php pt_render_inquiry_form( 'Blog: ' . $post['title'], true, "Don't Hesitate to Contact Us" ); ?>
        </aside>
    </div>
</section>

<section class="pt-section pt-bg-slate">
    <div class="pt-container">
        <div class="pt-section-head">
            <div>
                <span class="pt-eyebrow">MORE INSIGHTS</span>
                <h2>Other Engineering Blogs</h2>
            </div>
            <a href="/blog" class="pt-btn pt-btn-outline-navy">All Articles &rarr;</a>
        </div>
        <div class="pt-cards-grid pt-grid-3">
            <?php foreach ( $related as $rp ) : ?>
                <article class="pt-blog-card">
                    <a href="/blog/<?php echo pt_e( $rp['slug'] ); ?>" class="pt-blog-thumb">
                        <?php if ( ! empty( $rp['image_url'] ) ) : ?>
                            <img src="<?php echo pt_e( $rp['image_url'] ); ?>" alt="<?php echo pt_e( $rp['title'] ); ?>" loading="lazy" />
                        <?php else : ?>
                            <div class="pt-thumb-fallback"><span><?php echo pt_e( $rp['category'] ); ?></span></div>
                        <?php endif; ?>
                    </a>
                    <div class="pt-blog-body">
                        <h3><a href="/blog/<?php echo pt_e( $rp['slug'] ); ?>"><?php echo pt_e( $rp['title'] ); ?></a></h3>
                        <a href="/blog/<?php echo pt_e( $rp['slug'] ); ?>" class="pt-card-link">Read Article <?php echo pt_icon( 'arrow', 'pt-icon-xs' ); ?></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
