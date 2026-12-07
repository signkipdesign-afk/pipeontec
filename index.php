<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'PIPEONTEC — Pipeline Intervention & Integrity Solutions';
$activeNav = 'home';

$pdo = pt_db();
$clients     = $pdo->query( 'SELECT name FROM clients ORDER BY sort_order ASC, id ASC' )->fetchAll();
$homeServices = array_slice( pt_get_services(), 0, 6 );
$latestPosts = $pdo->query( "SELECT slug, title, category, excerpt, content, image_url FROM blog_posts WHERE status = 'published' ORDER BY published_at DESC, id DESC LIMIT 3" )->fetchAll();
$faqs        = $pdo->query( 'SELECT question, answer FROM faqs ORDER BY sort_order ASC, id ASC LIMIT 10' )->fetchAll();

$faqEntities = [];
foreach ( $faqs as $fq ) {
    $faqEntities[] = [
        '@type' => 'Question',
        'name'  => $fq['question'],
        'acceptedAnswer' => [ '@type' => 'Answer', 'text' => $fq['answer'] ],
    ];
}
$pageSchema = [
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => $faqEntities,
];

require __DIR__ . '/includes/header.php';
?>

<!-- 1. MODERN ARCHITECTURAL BENTO HERO -->
<section class="pt-hero pt-hero-modern">
    <div class="pt-hero-photo" style="background-image: url('/assets/img/hero-plant.jpg');" aria-hidden="true"></div>
    <div class="pt-hero-mesh" aria-hidden="true"></div>
    <div class="pt-hero-grid" aria-hidden="true"></div>

    <div class="pt-container pt-hero-modern-inner">
        <div class="pt-hero-badge-row">
            <span class="pt-hero-live-pill">
                <span class="pt-pulse-dot"></span>
                <span><?php echo pt_e( pt_setting( 'hero_eyebrow' ) ); ?></span>
            </span>
            <span class="pt-hero-region-pill">Middle East &bull; Caspian &bull; Africa</span>
        </div>

        <h1 class="pt-hero-display">
            Pipeline Intervention &amp; <span class="pt-text-gradient">Integrity Solutions</span>
        </h1>

        <p class="pt-hero-lead-center"><?php echo pt_e( pt_setting( 'hero_subtitle' ) ); ?></p>

        <div class="pt-hero-ctas-center">
            <a href="/contact-us" class="pt-btn pt-btn-gold pt-btn-lg">
                <span>Book an Appointment</span>
                <?php echo pt_icon( 'arrow', 'pt-icon-sm' ); ?>
            </a>
            <button type="button" class="pt-btn pt-btn-glass pt-btn-lg" id="pt-open-capabilities">
                <span>Explore 9 Core Capabilities</span>
            </button>
            <a href="/services" class="pt-btn pt-btn-glass pt-btn-lg">
                <span>All 10 Services</span>
            </a>
        </div>

        <!-- Bottom Floating Bento Dock -->
        <div class="pt-hero-bento">
            <a href="/services" class="pt-bento-card">
                <div class="pt-bento-top">
                    <span class="pt-bento-icon"><?php echo pt_icon( 'flame', 'pt-icon-md' ); ?></span>
                    <span class="pt-bento-tag">UP TO 48&quot;</span>
                </div>
                <h3>Hot Tapping &amp; Line Stopping</h3>
                <p>Live pressurized tie-ins &amp; isolation with zero shutdown.</p>
            </a>
            <a href="/services" class="pt-bento-card">
                <div class="pt-bento-top">
                    <span class="pt-bento-icon"><?php echo pt_icon( 'snowflake', 'pt-icon-md' ); ?></span>
                    <span class="pt-bento-tag">NON-INTRUSIVE</span>
                </div>
                <h3>Cryogenic Pipe Freezing</h3>
                <p>Controlled liquid-nitrogen ice plugs for valve swaps.</p>
            </a>
            <a href="/services" class="pt-bento-card">
                <div class="pt-bento-top">
                    <span class="pt-bento-icon"><?php echo pt_icon( 'shield', 'pt-icon-md' ); ?></span>
                    <span class="pt-bento-tag">24/7 EMERGENCY</span>
                </div>
                <h3>Online Leak Sealing</h3>
                <p>Custom clamps &amp; composite wraps under live pressure.</p>
            </a>
            <a href="/services" class="pt-bento-card">
                <div class="pt-bento-top">
                    <span class="pt-bento-icon"><?php echo pt_icon( 'cog', 'pt-icon-md' ); ?></span>
                    <span class="pt-bento-tag">PRECISION</span>
                </div>
                <h3>In-Situ Machining &amp; Bolting</h3>
                <p>Flange facing, cold cutting, torquing &amp; tensioning.</p>
            </a>
        </div>
    </div>
</section>

<!-- 2. CLIENT LOGO MARQUEE -->
<section class="pt-clients-strip">
    <div class="pt-container">
        <p class="pt-clients-label">TRUSTED BY LEADING ENERGY &amp; INDUSTRIAL OPERATORS</p>
        <div class="pt-marquee">
            <div class="pt-marquee-track">
                <?php
                $logoFiles = [
                    [ 'ADNOC', '/assets/img/clients/adnoc.png' ],
                    [ 'Saudi Aramco', '/assets/img/clients/aramco.jpg' ],
                    [ 'QatarEnergy', '/assets/img/clients/qp.jpg' ],
                    [ 'KNPC', '/assets/img/clients/knpc.png' ],
                    [ 'PDO', '/assets/img/clients/pdo.png' ],
                    [ 'OQ', '/assets/img/clients/oq.png' ],
                    [ 'KOC', '/assets/img/clients/koc.png' ],
                    [ 'SABIC', '/assets/img/clients/sabic.png' ],
                    [ 'Bapco Energies', '/assets/img/clients/bapco.jpg' ],
                    [ 'ENOC', '/assets/img/clients/enoc.png' ],
                    [ 'Shell', '/assets/img/clients/shell.jpg' ],
                ];
                for ( $loop = 0; $loop < 2; $loop++ ) : foreach ( $logoFiles as $lf ) : ?>
                    <div class="pt-client-logo-card">
                        <img src="<?php echo pt_e( $lf[1] ); ?>" alt="<?php echo pt_e( $lf[0] ); ?>" loading="lazy" />
                    </div>
                <?php endforeach; endfor; ?>
            </div>
        </div>
    </div>
</section>

<!-- 3. WHO WE ARE -->
<section class="pt-section pt-bg-white">
    <div class="pt-container pt-split">
        <div class="pt-split-content">
            <span class="pt-eyebrow">WHO WE ARE</span>
            <h2>Comprehensive Pipeline Engineering &amp; Technical Solutions for Your Needs.</h2>
            <p class="pt-lead">
                At PIPEONTEC, we minimize downtime and strengthen pipeline integrity across the Middle East, Caspian, and Africa. Our certified engineers execute complex live interventions safely without interrupting critical production.
            </p>
            <div class="pt-pillar-list">
                <div class="pt-pillar">
                    <div class="pt-pillar-icon"><?php echo pt_icon( 'shield', 'pt-icon-md' ); ?></div>
                    <div>
                        <h4>Integrity &amp; Maintenance Solutions</h4>
                        <p>Proactive leak sealing, composite repair, and online valve testing to keep pressurized assets compliant and leak-free.</p>
                    </div>
                </div>
                <div class="pt-pillar">
                    <div class="pt-pillar-icon"><?php echo pt_icon( 'flame', 'pt-icon-md' ); ?></div>
                    <div>
                        <h4>Flow Assurance &amp; Intervention Services</h4>
                        <p>Precision hot tapping, line stopping, and cryogenic pipe freezing for zero-shutdown tie-ins and valve replacements.</p>
                    </div>
                </div>
                <div class="pt-pillar">
                    <div class="pt-pillar-icon"><?php echo pt_icon( 'cog', 'pt-icon-md' ); ?></div>
                    <div>
                        <h4>On-Site &amp; Specialized Services</h4>
                        <p>In-situ flange facing, cold pipe cutting, controlled bolting, and intelligent pigging delivered directly at your facility.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-split-visual">
            <div class="pt-photo-frame">
                <img src="/assets/img/hero-plant.jpg" alt="PIPEONTEC Industrial Petrochemical Facility" class="pt-frame-img" loading="lazy" />
                <div class="pt-exp-badge pt-exp-float">
                    <strong>20+</strong>
                    <span>YEARS EXPERIENCED LEADERSHIP</span>
                </div>
                <div class="pt-photo-caption-bar">
                    <div><strong>Zero</strong><span>Plant Shutdown</span></div>
                    <div><strong>3 Regions</strong><span>ME &bull; Caspian &bull; Africa</span></div>
                    <div><strong>ASME / API</strong><span>Certified</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. OUR VALUE -->
<section class="pt-section pt-bg-slate">
    <div class="pt-container pt-split">
        <div>
            <span class="pt-eyebrow">OUR VALUE</span>
            <h2>Our Core Values</h2>
            <p class="pt-muted">Every field operation is governed by strict HSE discipline, engineering precision, and accountability.</p>
            <ul class="pt-values-list">
                <li><span class="pt-val-num">01</span><div><strong>We Put People First</strong> — Uncompromising commitment to worker safety and HSE excellence.</div></li>
                <li><span class="pt-val-num">02</span><div><strong>We Safeguard Every Step</strong> — Rigorous QA/QC and risk mitigation at every pressure boundary.</div></li>
                <li><span class="pt-val-num">03</span><div><strong>We Act with Integrity</strong> — Transparent engineering advice and reliable project delivery.</div></li>
                <li><span class="pt-val-num">04</span><div><strong>We Pursue Excellence</strong> — Continuous investment in specialized tooling and certified talent.</div></li>
                <li><span class="pt-val-num">05</span><div><strong>We Lead with Empathy</strong> — Collaborative partnerships tailored to your plant schedule.</div></li>
            </ul>
        </div>

        <div class="pt-vision-panel">
            <div class="pt-vm-photo-banner">
                <img src="/assets/img/our-value.jpg" alt="Live Hot Tapping & Pipeline Intervention" loading="lazy" />
            </div>
            <div class="pt-vm-card">
                <span class="pt-vm-tag">OUR VISION</span>
                <h3>Setting the Regional Benchmark in Live Pipeline Integrity</h3>
                <p>To be the most trusted specialty pipeline engineering partner across the Middle East, Caspian, and Africa—eliminating costly shutdowns through innovative, zero-incident field execution.</p>
                <a href="/about-us" class="pt-btn pt-btn-gold">Learn More</a>
            </div>
            <div class="pt-vm-divider"></div>
            <div class="pt-vm-card">
                <span class="pt-vm-tag">OUR MISSION</span>
                <h3>Engineering Continuity Under Live Operating Conditions</h3>
                <p>To deliver rapid, ASME/API-compliant hot tapping, pipe freezing, leak sealing, and on-site machining services backed by custom-engineered equipment and 24/7 field support.</p>
                <a href="/about-us" class="pt-btn pt-btn-gold">Learn More</a>
            </div>
        </div>
    </div>
</section>

<!-- 5. ANIMATED STATS COUNTER BAR -->
<section class="pt-stats-bar">
    <div class="pt-container pt-stats-grid">
        <div class="pt-stat-item">
            <strong class="pt-counter" data-target="<?php echo pt_e( pt_setting( 'stat_clients' ) ); ?>"><?php echo pt_e( pt_setting( 'stat_clients' ) ); ?></strong>
            <span>Happy Clients</span>
        </div>
        <div class="pt-stat-item">
            <strong class="pt-counter" data-target="<?php echo pt_e( pt_setting( 'stat_projects' ) ); ?>"><?php echo pt_e( pt_setting( 'stat_projects' ) ); ?></strong>
            <span>Projects Done</span>
        </div>
        <div class="pt-stat-item">
            <strong class="pt-counter" data-target="<?php echo pt_e( pt_setting( 'stat_experts' ) ); ?>"><?php echo pt_e( pt_setting( 'stat_experts' ) ); ?></strong>
            <span>Professional Experts</span>
        </div>
        <div class="pt-stat-item">
            <strong class="pt-counter" data-target="<?php echo pt_e( pt_setting( 'stat_rating' ) ); ?>"><?php echo pt_e( pt_setting( 'stat_rating' ) ); ?></strong>
            <span>Customer Rating</span>
        </div>
    </div>
</section>

<!-- 6. OUR SERVICES -->
<section class="pt-section pt-bg-white">
    <div class="pt-container">
        <div class="pt-section-head">
            <div>
                <span class="pt-eyebrow">OUR SERVICES</span>
                <h2>Experts in Reliable Pipeline Engineering</h2>
            </div>
            <a href="/services" class="pt-btn pt-btn-navy">
                <span>Discover All Services</span>
                <?php echo pt_icon( 'arrow', 'pt-icon-sm' ); ?>
            </a>
        </div>

        <div class="pt-cards-grid pt-grid-3">
            <?php foreach ( $homeServices as $srv ) : ?>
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
                            Explore Service <?php echo pt_icon( 'arrow', 'pt-icon-xs' ); ?>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 7. WHAT WE OFFER -->
<section class="pt-section pt-bg-navy">
    <div class="pt-container">
        <div class="pt-section-head pt-head-center">
            <span class="pt-eyebrow-gold">WHAT WE OFFER</span>
            <h2 class="pt-text-white">Specialized Coverage Across Critical Industries</h2>
        </div>

        <div class="pt-cards-grid pt-grid-3">
            <?php
            $sectors = [
                [ 'Onshore & Offshore Pipelines', 'Full lifecycle live intervention, hot tapping, and line stopping for upstream and midstream networks.', 'flame', '/services' ],
                [ 'Operational Integrity Services', 'Online leak sealing, composite wrapping, and valve maintenance without depressurizing live lines.', 'shield', '/services' ],
                [ 'Specialized Technical Solutions', 'Precision in-situ flange facing, cold cutting, drilling, and milling for hazardous plant zones.', 'cog', '/services' ],
                [ 'Oil & Gas Sector', 'Refineries, petrochemical complexes, and LNG terminals supported 24/7 with ASME-compliant crews.', 'gauge', '/services' ],
                [ 'Construction & Infrastructure', 'District cooling, chilled water tie-ins, and structural piping modifications with pipe freezing.', 'snowflake', '/services' ],
                [ 'Water & Utilities', 'High-capacity pipeline isolation, valve testing, and pigging for municipal and desalination networks.', 'activity', '/services' ],
            ];
            foreach ( $sectors as $sec ) :
            ?>
                <div class="pt-offer-card">
                    <div class="pt-offer-icon"><?php echo pt_icon( $sec[2], 'pt-icon-lg' ); ?></div>
                    <h3><?php echo pt_e( $sec[0] ); ?></h3>
                    <p><?php echo pt_e( $sec[1] ); ?></p>
                    <a href="<?php echo pt_e( $sec[3] ); ?>" class="pt-btn pt-btn-gold pt-btn-sm">Learn More</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 8. WHY CHOOSE US -->
<section class="pt-section pt-bg-white">
    <div class="pt-container pt-split">
        <div class="pt-why-visual-col">
            <span class="pt-eyebrow">WHY CHOOSE US</span>
            <h2>Your Perfect Solution Partner for Pipeline Integrity and Repair Services</h2>
            <p class="pt-lead">We combine decades of Middle East field experience, proprietary tooling, and rapid mobilization to protect your plant uptime.</p>
            <div class="pt-why-photo-wrap">
                <img src="/assets/img/why-choose.jpg" alt="PIPEONTEC On-Site Machining and Pipeline Repair" loading="lazy" />
                <img src="/assets/img/engineer-cutout.png" alt="PIPEONTEC Certified Field Engineer" class="pt-engineer-overlay" loading="lazy" />
            </div>
            <a href="/contact-us" class="pt-btn pt-btn-navy" style="margin-top:20px;">Schedule a Consultation</a>
        </div>
        <div class="pt-why-grid">
            <div class="pt-why-card">
                <div class="pt-why-icon"><?php echo pt_icon( 'shield', 'pt-icon-md' ); ?></div>
                <h4>Certified Expert &amp; Team</h4>
                <p>ASME, API, and ISO-trained technicians with proven offshore and refinery safety records.</p>
            </div>
            <div class="pt-why-card">
                <div class="pt-why-icon"><?php echo pt_icon( 'activity', 'pt-icon-md' ); ?></div>
                <h4>Fast Reliable Services</h4>
                <p>Rapid mobilization from our Dubai hub across the GCC, Caspian, and African corridors.</p>
            </div>
            <div class="pt-why-card">
                <div class="pt-why-icon"><?php echo pt_icon( 'check', 'pt-icon-md' ); ?></div>
                <h4>The Best Quality</h4>
                <p>Calibrated hydraulic, machining, and hot-tap equipment tested before every deployment.</p>
            </div>
            <div class="pt-why-card">
                <div class="pt-why-icon"><?php echo pt_icon( 'phone', 'pt-icon-md' ); ?></div>
                <h4>24/7 Premium Support</h4>
                <p>Round-the-clock emergency response desk for critical leak sealing and isolation.</p>
            </div>
        </div>
    </div>
</section>

<!-- 9. HOW WE WORK -->
<section class="pt-section pt-bg-slate">
    <div class="pt-container pt-split">
        <div class="pt-steps-grid">
            <div class="pt-step-card">
                <span class="pt-step-badge">STEP 1</span>
                <h4>Consultation</h4>
                <p>Site survey, line data verification (pressure, temperature, medium, metallurgy), and risk assessment.</p>
            </div>
            <div class="pt-step-card">
                <span class="pt-step-badge">STEP 2</span>
                <h4>Solution Development</h4>
                <p>Custom engineering calculations, method statements, and fitting/equipment selection.</p>
            </div>
            <div class="pt-step-card">
                <span class="pt-step-badge">STEP 3</span>
                <h4>Implementation</h4>
                <p>Safe, zero-shutdown field execution by certified PIPEONTEC intervention specialists.</p>
            </div>
            <div class="pt-step-card">
                <span class="pt-step-badge pt-step-last">LAST STEP</span>
                <h4>Quality Assurance</h4>
                <p>Pressure testing, NDT verification, and complete handover documentation.</p>
            </div>
        </div>
        <div class="pt-split-content">
            <span class="pt-eyebrow">HOW WE WORK</span>
            <h2>Your Streamlined Path to Pipeline Solutions.</h2>
            <p class="pt-lead">From initial technical assessment to final pressure test sign-off, our 4-stage methodology ensures predictable, zero-incident delivery.</p>
            <div class="pt-how-photo-wrap">
                <img src="/assets/img/how-we-work.jpg" alt="PIPEONTEC Cryogenic Pipe Freezing Field Execution" loading="lazy" />
            </div>
            <a href="/about-us" class="pt-btn pt-btn-gold" style="margin-top:18px;">Discover More</a>
        </div>
    </div>
</section>

<!-- 10. LATEST BLOG INSIGHTS -->
<section class="pt-section pt-bg-white">
    <div class="pt-container">
        <div class="pt-section-head">
            <div>
                <span class="pt-eyebrow">TECHNICAL INSIGHTS</span>
                <h2>Latest from the PIPEONTEC Blog</h2>
            </div>
            <a href="/blog" class="pt-btn pt-btn-outline-navy">View All Articles &rarr;</a>
        </div>

        <div class="pt-cards-grid pt-grid-3">
            <?php foreach ( $latestPosts as $bp ) : ?>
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
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 11. COMMON QUESTIONS -->
<section class="pt-section pt-bg-slate" id="faq">
    <div class="pt-container">
        <div class="pt-section-head pt-head-center">
            <span class="pt-eyebrow">COMMON QUESTIONS</span>
            <h2>Frequently Asked Questions</h2>
        </div>

        <div class="pt-faq-grid">
            <?php foreach ( $faqs as $idx => $faq ) : ?>
                <div class="pt-faq-item <?php echo $idx === 0 ? 'is-open' : ''; ?>">
                    <button type="button" class="pt-faq-q" aria-expanded="<?php echo $idx === 0 ? 'true' : 'false'; ?>">
                        <span><?php echo pt_e( $faq['question'] ); ?></span>
                        <span class="pt-faq-plus">+</span>
                    </button>
                    <div class="pt-faq-a" <?php echo $idx === 0 ? '' : 'hidden'; ?>>
                        <p><?php echo pt_e( $faq['answer'] ); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Interactive 9 Core Capabilities Modal -->
<div class="pt-modal" id="pt-capabilities-modal" hidden>
    <div class="pt-modal-backdrop" data-close-modal></div>
    <div class="pt-modal-dialog pt-modal-lg">
        <div class="pt-modal-head">
            <h3>PIPEONTEC 9 Core Pipeline Capabilities</h3>
            <button type="button" class="pt-modal-close" data-close-modal>&times;</button>
        </div>
        <div class="pt-modal-body">
            <p class="pt-muted">Select any capability below to explore technical details or request an engineering consultation.</p>
            <div class="pt-cap-modal-grid">
                <a href="/services" class="pt-cap-pill">1. Hot Tapping &amp; Line Stopping</a>
                <a href="/services" class="pt-cap-pill">2. Pipe Freezing</a>
                <a href="/services" class="pt-cap-pill">3. Leak Sealing &amp; Live Repair</a>
                <a href="/product-category/emergency-leak-repair-clamps" class="pt-cap-pill">4. Emergency Pipe Repair Clamps</a>
                <a href="/services" class="pt-cap-pill">5. Cold Pipe Cutting</a>
                <a href="/services" class="pt-cap-pill">6. Bolt Torquing</a>
                <a href="/services" class="pt-cap-pill">7. Bolt Tensioning</a>
                <a href="/services" class="pt-cap-pill">8. Pipeline Pigging</a>
                <a href="/services" class="pt-cap-pill">9. Intelligent Pigging</a>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
