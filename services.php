<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Services — PIPEONTEC Specialty Services';
$activeNav = 'services';
$services = pt_get_services();
require __DIR__ . '/includes/header.php';
?>

<section class="pt-page-hero">
    <div class="pt-container">
        <div class="pt-breadcrumb"><a href="/">Home</a> / <span>Services</span></div>
        <h1>Specialized Pipeline Engineering Services</h1>
        <p class="pt-page-hero-sub">Zero-shutdown live pipeline intervention, isolation, leak sealing, and precision on-site machining.</p>
    </div>
</section>

<section class="pt-section pt-bg-white">
    <div class="pt-container">
        <div class="pt-cards-grid pt-grid-3">
            <?php foreach ( $services as $srv ) : ?>
                <article class="pt-service-card pt-service-card-photo">
                    <a href="/service/<?php echo pt_e( $srv['slug'] ); ?>" class="pt-service-photo-wrap">
                        <?php if ( ! empty( $srv['image_url'] ) ) : ?>
                            <img src="<?php echo pt_e( $srv['image_url'] ); ?>" alt="<?php echo pt_e( $srv['title'] ); ?>" loading="lazy" />
                        <?php else : ?>
                            <div class="pt-thumb-fallback"><span><?php echo pt_e( $srv['title'] ); ?></span></div>
                        <?php endif; ?>
                        <span class="pt-service-icon-float"><?php echo pt_icon( $srv['icon'], 'pt-icon-md' ); ?></span>
                    </a>
                    <div class="pt-service-card-body">
                        <h3><a href="/service/<?php echo pt_e( $srv['slug'] ); ?>"><?php echo pt_e( $srv['title'] ); ?></a></h3>
                        <p><?php echo pt_e( $srv['summary'] ); ?></p>
                        <a href="/service/<?php echo pt_e( $srv['slug'] ); ?>" class="pt-card-link">
                            View Technical Details <?php echo pt_icon( 'arrow', 'pt-icon-xs' ); ?>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
