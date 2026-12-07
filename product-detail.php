<?php
require_once __DIR__ . '/includes/functions.php';
$slug = $_GET['slug'] ?? '';
$pdo  = pt_db();
$stmt = $pdo->prepare( "SELECT * FROM products WHERE slug = ? AND status = 'published'" );
$stmt->execute( [ $slug ] );
$prod = $stmt->fetch();

if ( ! $prod ) {
    http_response_code( 404 );
    require __DIR__ . '/404.php';
    exit;
}

$pageTitle  = $prod['title'] . ' — PIPEONTEC Products';
$pageDesc   = $prod['summary'] ?: ( $prod['title'] . ' supplied by PIPEONTEC Specialty Services in Dubai, UAE.' );
$ogImage    = $prod['image_url'] ?: '/assets/img/hero-plant.jpg';
$activeNav  = 'products';
$pageSchema = [
    '@context'    => 'https://schema.org',
    '@type'       => 'Product',
    'name'        => $prod['title'],
    'description' => $pageDesc,
    'image'       => $ogImage,
    'brand'       => [ '@type' => 'Brand', 'name' => 'PIPEONTEC' ],
];
require __DIR__ . '/includes/header.php';
?>

<section class="pt-page-hero">
    <div class="pt-container">
        <div class="pt-breadcrumb">
            <a href="/">Home</a> / <a href="/products">Products</a> / <span><?php echo pt_e( $prod['title'] ); ?></span>
        </div>
        <h1><?php echo pt_e( $prod['title'] ); ?></h1>
    </div>
</section>

<section class="pt-section pt-bg-white">
    <div class="pt-container pt-content-sidebar">
        <div class="pt-main-col">
            <?php if ( ! empty( $prod['image_url'] ) ) : ?>
                <img src="<?php echo pt_e( $prod['image_url'] ); ?>" alt="<?php echo pt_e( $prod['title'] ); ?>" class="pt-product-hero-img" />
            <?php else : ?>
                <div class="pt-thumb-fallback pt-thumb-lg"><span><?php echo pt_e( $prod['title'] ); ?></span></div>
            <?php endif; ?>

            <div class="pt-doc-actions">
                <?php if ( ! empty( $prod['catalogue_url'] ) ) : ?>
                    <a href="<?php echo pt_e( $prod['catalogue_url'] ); ?>" target="_blank" rel="noopener" class="pt-btn pt-btn-navy">Download Product Catalogue</a>
                <?php else : ?>
                    <a href="#pt-enquiry-box" class="pt-btn pt-btn-navy">Request Product Catalogue</a>
                <?php endif; ?>
                <?php if ( ! empty( $prod['manual_url'] ) ) : ?>
                    <a href="<?php echo pt_e( $prod['manual_url'] ); ?>" target="_blank" rel="noopener" class="pt-btn pt-btn-outline-navy">Operations Manual</a>
                <?php else : ?>
                    <a href="#pt-enquiry-box" class="pt-btn pt-btn-outline-navy">Request Operations Manual</a>
                <?php endif; ?>
            </div>

            <?php if ( ! empty( $prod['models'] ) ) : ?>
                <div class="pt-spec-box">
                    <h3>Available Model Variants</h3>
                    <div class="pt-model-pills">
                        <?php foreach ( array_filter( array_map( 'trim', explode( ',', $prod['models'] ) ) ) as $m ) : ?>
                            <span class="pt-model-pill"><?php echo pt_e( $m ); ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="pt-prose">
                <h3>Product Details</h3>
                <?php echo $prod['content']; ?>
            </div>

            <?php if ( ! empty( $prod['specs'] ) ) : ?>
                <div class="pt-spec-box">
                    <h3>Technical Specifications</h3>
                    <table class="pt-spec-table">
                        <tbody>
                            <?php foreach ( array_filter( array_map( 'trim', explode( "\n", $prod['specs'] ) ) ) as $sline ) :
                                $parts = explode( '|', $sline, 2 );
                                if ( count( $parts ) < 2 ) continue;
                            ?>
                                <tr>
                                    <th><?php echo pt_e( trim( $parts[0] ) ); ?></th>
                                    <td><?php echo pt_e( trim( $parts[1] ) ); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <aside class="pt-sidebar" id="pt-enquiry-box">
            <?php pt_render_inquiry_form( 'Product: ' . $prod['title'], false, 'Quick Enquiry' ); ?>
        </aside>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
