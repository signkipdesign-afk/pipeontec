<?php
require_once __DIR__ . '/includes/functions.php';
$catSlug = $_GET['category'] ?? '';
$pdo = pt_db();

$cats = $pdo->query( 'SELECT * FROM product_categories ORDER BY sort_order ASC, id ASC' )->fetchAll();
$currentCat = null;
if ( $catSlug !== '' ) {
    $st = $pdo->prepare( 'SELECT * FROM product_categories WHERE slug = ?' );
    $st->execute( [ $catSlug ] );
    $currentCat = $st->fetch();
}

if ( $currentCat ) {
    $stmt = $pdo->prepare( "SELECT * FROM products WHERE status = 'published' AND category_slug = ? ORDER BY title ASC" );
    $stmt->execute( [ $catSlug ] );
    $products = $stmt->fetchAll();
    $pageTitle = $currentCat['name'] . ' — PIPEONTEC Products';
} else {
    $products = $pdo->query( "SELECT * FROM products WHERE status = 'published' ORDER BY title ASC" )->fetchAll();
    $pageTitle = 'Products — PIPEONTEC Specialty Services';
}
$activeNav = 'products';
require __DIR__ . '/includes/header.php';
?>

<section class="pt-page-hero">
    <div class="pt-container">
        <div class="pt-breadcrumb">
            <a href="/">Home</a> / <a href="/products">Products</a>
            <?php if ( $currentCat ) : ?> / <span><?php echo pt_e( $currentCat['name'] ); ?></span><?php endif; ?>
        </div>
        <h1><?php echo $currentCat ? pt_e( $currentCat['name'] ) : 'Industrial Pipeline Equipment &amp; Fittings'; ?></h1>
        <p class="pt-page-hero-sub">Engineered hot tapping machines, plugging equipment, repair clamps, bolting tools, and pigging systems.</p>
    </div>
</section>

<section class="pt-section pt-bg-white">
    <div class="pt-container">
        <div class="pt-cat-pills">
            <a href="/products" class="pt-pill <?php echo ! $currentCat ? 'is-active' : ''; ?>">All Products</a>
            <?php foreach ( $cats as $c ) : ?>
                <a href="/product-category/<?php echo pt_e( $c['slug'] ); ?>" class="pt-pill <?php echo ( $currentCat && $currentCat['slug'] === $c['slug'] ) ? 'is-active' : ''; ?>">
                    <?php echo pt_e( $c['name'] ); ?>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if ( $products ) : ?>
            <div class="pt-cards-grid pt-grid-3">
                <?php foreach ( $products as $prod ) : ?>
                    <article class="pt-product-card">
                        <a href="/product/<?php echo pt_e( $prod['slug'] ); ?>" class="pt-product-thumb">
                            <?php if ( ! empty( $prod['image_url'] ) ) : ?>
                                <img src="<?php echo pt_e( $prod['image_url'] ); ?>" alt="<?php echo pt_e( $prod['title'] ); ?>" loading="lazy" />
                            <?php else : ?>
                                <div class="pt-thumb-fallback"><span><?php echo pt_e( $prod['title'] ); ?></span></div>
                            <?php endif; ?>
                        </a>
                        <div class="pt-product-body">
                            <span class="pt-badge-cat"><?php echo pt_e( str_replace( '-', ' ', ucwords( $prod['category_slug'], '-' ) ) ); ?></span>
                            <h3><a href="/product/<?php echo pt_e( $prod['slug'] ); ?>"><?php echo pt_e( $prod['title'] ); ?></a></h3>
                            <p><?php echo pt_e( $prod['summary'] ); ?></p>
                            <a href="/product/<?php echo pt_e( $prod['slug'] ); ?>" class="pt-card-link">
                                Read Specifications <?php echo pt_icon( 'arrow', 'pt-icon-xs' ); ?>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <div class="pt-spec-box">
                <h3>Custom Engineered Solutions Available</h3>
                <p>Contact our Dubai engineering team for custom specifications and availability in this category.</p>
                <a href="/contact-us" class="pt-btn pt-btn-gold">Request Technical Datasheet</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
