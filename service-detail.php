<?php
require_once __DIR__ . '/includes/functions.php';
$slug = $_GET['slug'] ?? '';
$allServices = pt_get_services();
$currentService = $allServices[ $slug ] ?? null;

if ( ! $currentService ) {
    http_response_code( 404 );
    require __DIR__ . '/404.php';
    exit;
}

$pageTitle  = $currentService['title'] . ' — PIPEONTEC Services';
$pageDesc   = $currentService['summary'];
$ogImage    = $currentService['image_url'] ?: '/assets/img/hero-plant.jpg';
$activeNav  = 'services';
$pageSchema = [
    '@context'    => 'https://schema.org',
    '@type'       => 'Service',
    'name'        => $currentService['title'],
    'description' => $currentService['summary'],
    'provider'    => [ '@type' => 'Organization', 'name' => 'PIPEONTEC Specialty Services' ],
    'areaServed'  => [ 'Middle East', 'UAE', 'Caspian', 'Africa' ],
];
$otherServices = array_slice( array_filter( $allServices, fn( $s ) => $s['slug'] !== $slug ), 0, 6 );

require __DIR__ . '/includes/header.php';
?>

<section class="pt-page-hero pt-hero-split">
    <div class="pt-container pt-hero-split-inner">
        <div>
            <div class="pt-breadcrumb">
                <a href="/">Home</a> / <a href="/services">Services</a> / <span><?php echo pt_e( $currentService['title'] ); ?></span>
            </div>
            <h1><?php echo pt_e( $currentService['title'] ); ?></h1>
            <p class="pt-page-hero-sub">Certified, zero-shutdown field execution across the Middle East, Caspian, and Africa.</p>
        </div>
        <?php if ( ! empty( $currentService['image_url'] ) ) : ?>
            <div class="pt-hero-split-img">
                <img src="<?php echo pt_e( $currentService['image_url'] ); ?>" alt="<?php echo pt_e( $currentService['title'] ); ?>" />
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="pt-section pt-bg-white">
    <div class="pt-container pt-content-sidebar">
        <div class="pt-main-col">
            <div class="pt-prose">
                <?php echo $currentService['content']; ?>
            </div>

            <?php if ( ! empty( $currentService['highlights'] ) ) : ?>
                <div class="pt-spec-box">
                    <h3>Key Engineering Capabilities</h3>
                    <ul class="pt-check-list">
                        <?php foreach ( array_filter( array_map( 'trim', explode( "\n", $currentService['highlights'] ) ) ) as $line ) : ?>
                            <li><?php echo pt_icon( 'check', 'pt-icon-xs' ); ?> <span><?php echo pt_e( $line ); ?></span></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if ( ! empty( $currentService['faqs'] ) ) :
                $faqLines = array_filter( array_map( 'trim', explode( "\n", $currentService['faqs'] ) ) );
                if ( $faqLines ) : ?>
                <div class="pt-service-faqs">
                    <h3>Service-Specific FAQs</h3>
                    <div class="pt-faq-stack">
                        <?php foreach ( $faqLines as $idx => $fline ) :
                            $parts = explode( '|', $fline, 2 );
                            if ( count( $parts ) < 2 ) continue;
                        ?>
                            <div class="pt-faq-item <?php echo $idx === 0 ? 'is-open' : ''; ?>">
                                <button type="button" class="pt-faq-q" aria-expanded="<?php echo $idx === 0 ? 'true' : 'false'; ?>">
                                    <span><?php echo pt_e( trim( $parts[0] ) ); ?></span>
                                    <span class="pt-faq-plus">+</span>
                                </button>
                                <div class="pt-faq-a" <?php echo $idx === 0 ? '' : 'hidden'; ?>>
                                    <p><?php echo pt_e( trim( $parts[1] ) ); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; endif; ?>
        </div>

        <aside class="pt-sidebar">
            <?php pt_render_inquiry_form( 'Service: ' . $currentService['title'], false, 'Request Service Quote' ); ?>

            <div class="pt-sidebar-box">
                <h4>Other Services</h4>
                <ul class="pt-sidebar-links">
                    <?php foreach ( $otherServices as $o ) : ?>
                        <li><a href="/service/<?php echo pt_e( $o['slug'] ); ?>"><?php echo pt_e( $o['title'] ); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </aside>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
