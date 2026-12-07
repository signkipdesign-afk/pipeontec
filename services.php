<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Services — PIPEONTEC Specialty Services';
$activeNav = 'services';
$services = pt_db()->query( "SELECT * FROM services WHERE status = 'published' ORDER BY sort_order ASC, id ASC" )->fetchAll();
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
                <article class="pt-service-card">
                    <div class="pt-service-icon"><?php echo pt_icon( $srv['icon'], 'pt-icon-lg' ); ?></div>
                    <h3><a href="/service/<?php echo pt_e( $srv['slug'] ); ?>"><?php echo pt_e( $srv['title'] ); ?></a></h3>
                    <p><?php echo pt_e( $srv['summary'] ); ?></p>
                    <a href="/service/<?php echo pt_e( $srv['slug'] ); ?>" class="pt-card-link">
                        View Technical Details <?php echo pt_icon( 'arrow', 'pt-icon-xs' ); ?>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
