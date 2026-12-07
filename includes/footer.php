<?php
$pdo = pt_db();
$footerServices = $pdo->query( "SELECT slug, title FROM services WHERE status = 'published' ORDER BY sort_order ASC, id ASC LIMIT 6" )->fetchAll();
$footerCats     = $pdo->query( "SELECT slug, name FROM product_categories ORDER BY sort_order ASC, id ASC LIMIT 6" )->fetchAll();
?>
</main>

<!-- Completely Redesigned Modern Architectural Footer -->
<footer class="pt-footer-v2">
    <div class="pt-footer-v2-grid-bg" aria-hidden="true"></div>
    <div class="pt-container pt-footer-v2-inner">

        <!-- Top Integrated Spotlight CTA Banner -->
        <div class="pt-footer-spotlight">
            <div class="pt-spotlight-copy">
                <span class="pt-spotlight-tag">
                    <span class="pt-pulse-dot"></span>
                    24/7 EMERGENCY &amp; SCHEDULED INTERVENTION
                </span>
                <h2>Empowering Your Operations with Zero-Shutdown Pipeline Integrity</h2>
                <p>Rapid crew &amp; equipment mobilization across the Middle East, Caspian, and Africa.</p>
            </div>
            <div class="pt-spotlight-actions">
                <a href="/contact-us" class="pt-btn pt-btn-gold pt-btn-lg">
                    <span>Enquire With Us</span>
                    <?php echo pt_icon( 'arrow', 'pt-icon-sm' ); ?>
                </a>
                <a href="tel:<?php echo pt_e( preg_replace( '/\s+/', '', pt_setting( 'phone_mobile' ) ) ); ?>" class="pt-btn pt-btn-glass pt-btn-lg">
                    <?php echo pt_icon( 'phone', 'pt-icon-sm' ); ?>
                    <span><?php echo pt_e( pt_setting( 'phone_mobile' ) ); ?></span>
                </a>
            </div>
        </div>

        <!-- Asymmetric Bento Main Footer -->
        <div class="pt-footer-bento">
            <!-- Left: Brand + ISO Certification Card -->
            <div class="pt-footer-brand-box">
                <a href="/" class="pt-footer-logo">
                    <img src="/assets/img/pipeontec-logo.png" alt="PIPEONTEC" class="pt-logo-img pt-logo-img-footer" />
                </a>
                <p class="pt-footer-desc">
                    Dubai-headquartered specialty engineering partner delivering ASME/API-compliant hot tapping, pipe freezing, leak sealing, and on-site machining.
                </p>

                <div class="pt-iso-cert-card">
                    <img src="/assets/img/iso-logos.png" alt="ISO 9001, ISO 14001, ISO 45001 Certified" class="pt-iso-logo-img" loading="lazy" />
                    <div>
                        <strong>Internationally Certified</strong>
                        <span>ISO 9001:2015 &bull; 14001:2015 &bull; 45001:2018</span>
                    </div>
                </div>

                <div class="pt-socials">
                    <a href="<?php echo pt_e( pt_setting( 'linkedin_url' ) ); ?>" target="_blank" rel="noopener" aria-label="LinkedIn">LinkedIn</a>
                    <a href="<?php echo pt_e( pt_setting( 'instagram_url' ) ); ?>" target="_blank" rel="noopener" aria-label="Instagram">Instagram</a>
                    <a href="<?php echo pt_e( pt_setting( 'facebook_url' ) ); ?>" target="_blank" rel="noopener" aria-label="Facebook">Facebook</a>
                </div>
            </div>

            <!-- Right: Links Grid + Contact Strip -->
            <div class="pt-footer-right-area">
                <div class="pt-footer-links-3">
                    <div class="pt-footer-col">
                        <h4>Navigation</h4>
                        <ul>
                            <li><a href="/">Home</a></li>
                            <li><a href="/about-us">About Us</a></li>
                            <li><a href="/services">All Services</a></li>
                            <li><a href="/products">All Products</a></li>
                            <li><a href="/blog">Blogs &amp; Insights</a></li>
                            <li><a href="/contact-us">Contact Us</a></li>
                        </ul>
                    </div>

                    <div class="pt-footer-col">
                        <h4>Core Services</h4>
                        <ul>
                            <?php foreach ( $footerServices as $fs ) : ?>
                                <li><a href="/service/<?php echo pt_e( $fs['slug'] ); ?>"><?php echo pt_e( $fs['title'] ); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="pt-footer-col">
                        <h4>Equipment Categories</h4>
                        <ul>
                            <?php foreach ( $footerCats as $fc ) : ?>
                                <li><a href="/product-category/<?php echo pt_e( $fc['slug'] ); ?>"><?php echo pt_e( $fc['name'] ); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <!-- Direct Contact Bento Strip -->
                <div class="pt-footer-contact-strip">
                    <div class="pt-fc-card">
                        <span class="pt-fc-icon"><?php echo pt_icon( 'map', 'pt-icon-sm' ); ?></span>
                        <div>
                            <small>HEADQUARTERS</small>
                            <strong><?php echo pt_e( pt_setting( 'address' ) ); ?></strong>
                        </div>
                    </div>
                    <a href="mailto:<?php echo pt_e( pt_setting( 'email' ) ); ?>" class="pt-fc-card">
                        <span class="pt-fc-icon"><?php echo pt_icon( 'mail', 'pt-icon-sm' ); ?></span>
                        <div>
                            <small>ENGINEERING DESK</small>
                            <strong><?php echo pt_e( pt_setting( 'email' ) ); ?></strong>
                        </div>
                    </a>
                    <a href="tel:<?php echo pt_e( preg_replace( '/\s+/', '', pt_setting( 'phone_primary' ) ) ); ?>" class="pt-fc-card">
                        <span class="pt-fc-icon"><?php echo pt_icon( 'phone', 'pt-icon-sm' ); ?></span>
                        <div>
                            <small>OFFICE LINE</small>
                            <strong><?php echo pt_e( pt_setting( 'phone_primary' ) ); ?></strong>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Minimalist Bottom Bar -->
        <div class="pt-footer-v2-bottom">
            <p>Copyright &copy; <?php echo date( 'Y' ); ?> PIPEONTEC Specialty Services. All rights reserved.</p>
            <div class="pt-legal-links">
                <a href="/admin">Admin Portal</a>
                <a href="#pt-legal-modal" data-legal="terms">Terms of Service</a>
                <a href="#pt-legal-modal" data-legal="privacy">Privacy Policy</a>
                <a href="#pt-legal-modal" data-legal="cookies">Cookie Policy</a>
            </div>
        </div>
    </div>
</footer>

<!-- Floating Call Now (Mobile & Tablet) -->
<a href="tel:<?php echo pt_e( preg_replace( '/\s+/', '', pt_setting( 'phone_mobile' ) ) ); ?>" class="pt-float-call" aria-label="Call Now">
    <?php echo pt_icon( 'phone', 'pt-icon-sm' ); ?>
    <span>Call Now</span>
</a>

<!-- Floating WhatsApp Widget -->
<div class="pt-whatsapp-wrap">
    <div class="pt-whatsapp-card" id="pt-wa-card" hidden>
        <div class="pt-wa-head">
            <strong>PIPEONTEC Engineering Desk</strong>
            <button type="button" id="pt-wa-close" aria-label="Close">&times;</button>
        </div>
        <div class="pt-wa-body">
            <p>Hello &#128075; Need urgent pipeline intervention, hot tapping, or equipment support? Chat with our Dubai team.</p>
            <a href="https://wa.me/<?php echo pt_e( pt_setting( 'whatsapp' ) ); ?>?text=Hello%20PIPEONTEC%2C%20I%20would%20like%20to%20enquire%20about%20your%20services." target="_blank" rel="noopener" class="pt-btn pt-btn-wa">
                Open WhatsApp Chat
            </a>
        </div>
    </div>
    <button type="button" class="pt-whatsapp-btn" id="pt-wa-toggle" aria-label="Chat on WhatsApp">
        <svg viewBox="0 0 24 24" fill="currentColor" width="24" height="24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.531.078-1.203.109-1.938-.125-.453-.141-1.031-.328-1.766-.656-3.094-1.328-5.109-4.469-5.266-4.672-.156-.203-1.266-1.688-1.266-3.219s.797-2.281 1.078-2.594c.281-.313.609-.391.813-.391.203 0 .406 0 .578.016.188.016.438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.031.547-.094.203-.141.328-.297.5-.156.172-.328.391-.469.516-.156.156-.313.328-.141.641.172.313.781 1.297 1.672 2.094 1.156 1.031 2.125 1.344 2.438 1.5.313.156.5.125.688-.078.188-.203.797-.938 1.016-1.25.219-.313.422-.266.719-.156.297.109 1.875.891 2.203 1.047.328.156.547.234.625.375.078.141.078.813-.172 1.516z"/></svg>
    </button>
</div>

<!-- Legal Info Modal -->
<div class="pt-modal" id="pt-legal-modal" hidden>
    <div class="pt-modal-backdrop" data-close-modal></div>
    <div class="pt-modal-dialog">
        <div class="pt-modal-head">
            <h3 id="pt-legal-title">Policy</h3>
            <button type="button" class="pt-modal-close" data-close-modal>&times;</button>
        </div>
        <div class="pt-modal-body" id="pt-legal-body"></div>
    </div>
</div>

<script src="/assets/js/main.js?v=2.1"></script>
</body>
</html>
