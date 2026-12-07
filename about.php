<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'About Us — PIPEONTEC Specialty Services';
$activeNav = 'about';
require __DIR__ . '/includes/header.php';
?>

<section class="pt-page-hero">
    <div class="pt-container">
        <div class="pt-breadcrumb"><a href="/">Home</a> / <span>About Us</span></div>
        <h1>About PIPEONTEC Specialty Services</h1>
        <p class="pt-page-hero-sub">Over two decades of leadership in live pipeline intervention, integrity engineering, and zero-shutdown industrial maintenance across the Middle East, Caspian, and Africa.</p>
    </div>
</section>

<section class="pt-section pt-bg-white">
    <div class="pt-container pt-split">
        <div>
            <span class="pt-eyebrow">WHO WE ARE</span>
            <h2>Minimizing Downtime &amp; Strengthening Pipeline Integrity</h2>
            <p class="pt-lead">PIPEONTEC Specialty Services is a Dubai-headquartered engineering partner serving oil &amp; gas, petrochemical, power, water, and district cooling operators.</p>
            <p>Our multidisciplinary field teams execute complex live pipeline interventions—including hot tapping, line stopping, cryogenic pipe freezing, online leak sealing, composite wrapping, and in-situ machining—while plants remain in full operation.</p>
            <div class="pt-pillar-list">
                <div class="pt-pillar">
                    <div class="pt-pillar-icon pt-pillar-iso">
                        <img src="/assets/img/iso-logos.png" alt="ISO 9001, 14001, 45001" />
                    </div>
                    <div>
                        <h4>ISO 9001, 14001 &amp; 45001 Certified</h4>
                        <p>Every procedure adheres to ASME PCC-2, API 2201, and international HSE standards.</p>
                    </div>
                </div>
                <div class="pt-pillar">
                    <div class="pt-pillar-icon"><?php echo pt_icon( 'map', 'pt-icon-md' ); ?></div>
                    <div>
                        <h4>Regional Rapid Mobilization</h4>
                        <p>Strategically positioned in Dubai, UAE to mobilize crews and tooling rapidly across the GCC, Caspian, and Africa.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-vision-panel">
            <div class="pt-vm-card">
                <span class="pt-vm-tag">OUR VISION</span>
                <h3>Regional Benchmark in Live Pipeline Integrity</h3>
                <p>To be the most trusted specialty pipeline engineering partner across the Middle East, Caspian, and Africa—eliminating costly shutdowns through zero-incident field execution.</p>
            </div>
            <div class="pt-vm-divider"></div>
            <div class="pt-vm-card">
                <span class="pt-vm-tag">OUR MISSION</span>
                <h3>Engineering Continuity Under Live Conditions</h3>
                <p>Delivering rapid, ASME/API-compliant hot tapping, pipe freezing, leak sealing, and on-site machining backed by precision equipment and 24/7 support.</p>
            </div>
        </div>
    </div>
</section>

<section class="pt-stats-bar">
    <div class="pt-container pt-stats-grid">
        <div class="pt-stat-item"><strong class="pt-counter" data-target="<?php echo pt_e( pt_setting( 'stat_clients' ) ); ?>"><?php echo pt_e( pt_setting( 'stat_clients' ) ); ?></strong><span>Happy Clients</span></div>
        <div class="pt-stat-item"><strong class="pt-counter" data-target="<?php echo pt_e( pt_setting( 'stat_projects' ) ); ?>"><?php echo pt_e( pt_setting( 'stat_projects' ) ); ?></strong><span>Projects Done</span></div>
        <div class="pt-stat-item"><strong class="pt-counter" data-target="<?php echo pt_e( pt_setting( 'stat_experts' ) ); ?>"><?php echo pt_e( pt_setting( 'stat_experts' ) ); ?></strong><span>Professional Experts</span></div>
        <div class="pt-stat-item"><strong class="pt-counter" data-target="<?php echo pt_e( pt_setting( 'stat_rating' ) ); ?>"><?php echo pt_e( pt_setting( 'stat_rating' ) ); ?></strong><span>Customer Rating</span></div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
