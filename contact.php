<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Contact Us — PIPEONTEC Specialty Services';
$activeNav = 'contact';
require __DIR__ . '/includes/header.php';
?>

<section class="pt-page-hero">
    <div class="pt-container">
        <div class="pt-breadcrumb"><a href="/">Home</a> / <span>Contact Us</span></div>
        <h1>Contact PIPEONTEC</h1>
        <p class="pt-page-hero-sub">24/7 rapid response for live pipeline intervention, hot tapping, pipe freezing, and equipment enquiries.</p>
    </div>
</section>

<section class="pt-section pt-bg-white">
    <div class="pt-container pt-split">
        <div>
            <span class="pt-eyebrow">GET IN TOUCH</span>
            <h2>Dubai Headquarters &amp; Regional Operations</h2>
            <p class="pt-lead">Serving oil &amp; gas, petrochemical, power, and utility operators across the Middle East, Caspian, and Africa.</p>

            <div class="pt-contact-cards">
                <div class="pt-contact-item">
                    <div class="pt-pillar-icon"><?php echo pt_icon( 'map', 'pt-icon-md' ); ?></div>
                    <div>
                        <h4>Office Address</h4>
                        <p><?php echo pt_e( pt_setting( 'address' ) ); ?></p>
                    </div>
                </div>
                <div class="pt-contact-item">
                    <div class="pt-pillar-icon"><?php echo pt_icon( 'mail', 'pt-icon-md' ); ?></div>
                    <div>
                        <h4>Email Us</h4>
                        <p><a href="mailto:<?php echo pt_e( pt_setting( 'email' ) ); ?>"><?php echo pt_e( pt_setting( 'email' ) ); ?></a></p>
                    </div>
                </div>
                <div class="pt-contact-item">
                    <div class="pt-pillar-icon"><?php echo pt_icon( 'phone', 'pt-icon-md' ); ?></div>
                    <div>
                        <h4>Phone &amp; 24/7 Emergency Desk</h4>
                        <p>
                            Office: <a href="tel:<?php echo pt_e( preg_replace( '/\s+/', '', pt_setting( 'phone_primary' ) ) ); ?>"><?php echo pt_e( pt_setting( 'phone_primary' ) ); ?></a><br>
                            Direct: <a href="tel:<?php echo pt_e( preg_replace( '/\s+/', '', pt_setting( 'phone_secondary' ) ) ); ?>"><?php echo pt_e( pt_setting( 'phone_secondary' ) ); ?></a><br>
                            24/7 Rapid Response: <a href="tel:<?php echo pt_e( preg_replace( '/\s+/', '', pt_setting( 'phone_mobile' ) ) ); ?>"><?php echo pt_e( pt_setting( 'phone_mobile' ) ); ?></a>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <?php pt_render_inquiry_form( 'Contact Us Page', true, 'Send Us a Message' ); ?>
        </div>
    </div>
</section>

<section class="pt-map-section">
    <iframe
        title="PIPEONTEC Specialty Services Location"
        src="https://www.google.com/maps?q=Dubai,United+Arab+Emirates&output=embed"
        width="100%"
        height="400"
        style="border:0;display:block;"
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
