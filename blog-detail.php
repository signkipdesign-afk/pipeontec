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

$pageTitle  = $post['title'] . ' — PIPEONTEC Blog';
$pageDesc   = $post['excerpt'] ?: pt_excerpt( $post['content'], 25 );
$ogImage    = $post['image_url'] ?: '/assets/img/hero-plant.jpg';
$ogType     = 'article';
$activeNav  = 'blog';
$pageSchema = [
    '@context'      => 'https://schema.org',
    '@type'         => 'BlogPosting',
    'headline'      => $post['title'],
    'description'   => $pageDesc,
    'image'         => $ogImage,
    'datePublished' => date( 'c', strtotime( $post['published_at'] ) ),
    'dateModified'  => date( 'c', strtotime( $post['updated_at'] ?: $post['published_at'] ) ),
    'author'        => [ '@type' => 'Person', 'name' => $post['author'] ],
    'publisher'     => [ '@type' => 'Organization', 'name' => 'PIPEONTEC Specialty Services' ],
];
$relStmt = $pdo->prepare( "SELECT slug, title, category, image_url FROM blog_posts WHERE slug != ? AND status = 'published' ORDER BY published_at DESC LIMIT 3" );
$relStmt->execute( [ $slug ] );
$related = $relStmt->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<!-- Reading Progress Bar -->
<div class="pt-read-progress" id="pt-read-progress"></div>

<section class="pt-page-hero pt-blog-hero">
    <?php if ( ! empty( $post['image_url'] ) ) : ?>
        <div class="pt-blog-hero-bg" style="background-image: url('<?php echo pt_e( $post['image_url'] ); ?>');"></div>
    <?php endif; ?>
    <div class="pt-blog-hero-overlay"></div>
    <div class="pt-container pt-blog-hero-inner">
        <div class="pt-breadcrumb">
            <a href="/">Home</a> / <a href="/blog">Blogs</a> / <span><?php echo pt_e( $post['category'] ); ?></span>
        </div>
        <span class="pt-blog-hero-cat"><?php echo pt_e( $post['category'] ); ?></span>
        <h1><?php echo pt_e( $post['title'] ); ?></h1>
        <div class="pt-article-meta">
            <span>By <strong><?php echo pt_e( $post['author'] ); ?></strong></span>
            <span>&bull;</span>
            <span><?php echo date( 'M j, Y', strtotime( $post['published_at'] ) ); ?></span>
            <span>&bull;</span>
            <span><?php echo pt_reading_time( $post['content'] ); ?> min read</span>
        </div>
    </div>
</section>

<section class="pt-section pt-bg-white">
    <div class="pt-container pt-content-sidebar">
        <article class="pt-main-col pt-blog-article-card">
            <?php if ( ! empty( $post['image_url'] ) ) : ?>
                <div class="pt-blog-featured-img">
                    <img src="<?php echo pt_e( $post['image_url'] ); ?>" alt="<?php echo pt_e( $post['title'] ); ?>" />
                </div>
            <?php endif; ?>

            <div class="pt-prose pt-blog-prose">
                <?php echo pt_clean_blog_html( $post['content'] ); ?>
            </div>

            <div class="pt-article-author-box">
                <div class="pt-author-avatar">PT</div>
                <div>
                    <strong><?php echo pt_e( $post['author'] ); ?></strong>
                    <p>PIPEONTEC Specialty Services Engineering Team — Delivering zero-shutdown pipeline integrity across the Middle East, Caspian, and Africa.</p>
                </div>
            </div>
        </article>

        <aside class="pt-sidebar pt-sidebar-sticky">
            <?php pt_render_inquiry_form( 'Blog: ' . $post['title'], true, "Don't Hesitate to Contact Us" ); ?>
        </aside>
    </div>
</section>

<script>
window.addEventListener('scroll', () => {
    const bar = document.getElementById('pt-read-progress');
    if (!bar) return;
    const h = document.documentElement;
    const pct = (h.scrollTop / (h.scrollHeight - h.clientHeight)) * 100;
    bar.style.width = Math.min(100, Math.max(0, pct)) + '%';
});
</script>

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
