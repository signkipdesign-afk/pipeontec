<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/services-data.php';

function pt_e( ?string $str ): string {
    return htmlspecialchars( (string) $str, ENT_QUOTES, 'UTF-8' );
}

function pt_slugify( string $text ): string {
    $text = strtolower( trim( $text ) );
    $text = preg_replace( '/[^a-z0-9-]+/', '-', $text );
    return trim( $text, '-' ) ?: 'item-' . time();
}

function pt_csrf_token(): string {
    if ( empty( $_SESSION['pt_csrf'] ) ) {
        $_SESSION['pt_csrf'] = bin2hex( random_bytes( 24 ) );
    }
    return $_SESSION['pt_csrf'];
}

function pt_verify_csrf( ?string $token ): bool {
    return ! empty( $token ) && ! empty( $_SESSION['pt_csrf'] ) && hash_equals( $_SESSION['pt_csrf'], $token );
}

function pt_is_admin(): bool {
    return ! empty( $_SESSION['pt_admin_id'] );
}

function pt_require_admin(): void {
    if ( ! pt_is_admin() ) {
        header( 'Location: /admin/login' );
        exit;
    }
}

function pt_setting( string $key, string $default = '' ): string {
    static $cache = null;
    if ( $cache === null ) {
        $cache = [];
        try {
            $rows = pt_db()->query( 'SELECT setting_key, setting_value FROM settings' )->fetchAll();
            foreach ( $rows as $r ) {
                $cache[ $r['setting_key'] ] = $r['setting_value'];
            }
        } catch ( Throwable $e ) {
            $cache = [];
        }
    }
    if ( isset( $cache[ $key ] ) && $cache[ $key ] !== '' ) {
        return $cache[ $key ];
    }
    $defaults = [
        'tagline'         => 'KEEP YOUR PIPELINES UP AND RUNNING',
        'hero_eyebrow'    => 'ENSURING CONTINUITY BY MINIMIZING DOWNTIME',
        'hero_title'      => 'Pipeline Intervention & Integrity Solutions',
        'hero_subtitle'   => 'Delivering certified live pipeline intervention, hot tapping, pipe freezing, and on-site machining across the Middle East, Caspian, and Africa.',
        'phone_primary'   => '+971 6 537 6360',
        'phone_secondary' => '+971 5 26790215',
        'phone_mobile'    => '+971 50 398 5146',
        'whatsapp'        => '971503985146',
        'email'           => 'sales@pipeontec.com',
        'address'         => 'P.O. Box 191235, Dubai, United Arab Emirates',
        'stat_clients'    => '13K+',
        'stat_projects'   => '25K+',
        'stat_experts'    => '521+',
        'stat_rating'     => '4.6',
        'linkedin_url'    => 'https://www.linkedin.com/company/pipeontec/',
        'instagram_url'   => 'https://www.instagram.com/pipeontec/',
        'facebook_url'    => 'https://www.facebook.com/pipeontec/',
    ];
    return $defaults[ $key ] ?? $default;
}

function pt_reading_time( string $html ): int {
    $words = str_word_count( strip_tags( $html ) );
    return max( 1, (int) ceil( $words / 200 ) );
}

function pt_excerpt( string $html, int $words = 20 ): string {
    $plain = trim( preg_replace( '/\s+/', ' ', html_entity_decode( strip_tags( $html ), ENT_QUOTES, 'UTF-8' ) ) );
    $parts = explode( ' ', $plain );
    if ( count( $parts ) <= $words ) {
        return $plain;
    }
    return implode( ' ', array_slice( $parts, 0, $words ) ) . '...';
}

function pt_icon( string $name, string $class = 'pt-icon' ): string {
    $icons = [
        'flame'     => '<svg class="' . pt_e( $class ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg>',
        'snowflake' => '<svg class="' . pt_e( $class ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="2" x2="22" y1="12" y2="12"/><line x1="12" x2="12" y1="2" y2="22"/><path d="m20 16-4-4 4-4"/><path d="m4 8 4 4-4 4"/><path d="m16 4-4 4-4-4"/><path d="m8 20 4-4 4 4"/></svg>',
        'shield'    => '<svg class="' . pt_e( $class ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>',
        'gauge'     => '<svg class="' . pt_e( $class ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m12 14 4-4"/><path d="M3.34 19a10 10 0 1 1 17.32 0"/></svg>',
        'wrench'    => '<svg class="' . pt_e( $class ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>',
        'cog'       => '<svg class="' . pt_e( $class ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>',
        'activity'  => '<svg class="' . pt_e( $class ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>',
        'phone'     => '<svg class="' . pt_e( $class ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
        'mail'      => '<svg class="' . pt_e( $class ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>',
        'map'       => '<svg class="' . pt_e( $class ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>',
        'arrow'     => '<svg class="' . pt_e( $class ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>',
        'search'    => '<svg class="' . pt_e( $class ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>',
        'check'     => '<svg class="' . pt_e( $class ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>',
    ];
    return $icons[ $name ] ?? $icons['wrench'];
}

function pt_clean_blog_html( string $html ): string {
    // 1. Remove embedded contact forms & "Don't hesitate to contact us" headings
    $html = preg_replace( '#<h[1-6][^>]*>[^<]*Don.{0,12}t hesitate to contact us[^<]*</h[1-6]>#i', '', $html );
    $html = preg_replace( '#<form\b[\s\S]*?</form>#i', '', $html );

    // 2. Remove Elementor / ElementsKit decorative black SVG shapes & empty icon groups
    $html = preg_replace( '#<svg[^>]*class=["\'][^"\']*svg-shape[^"\']*["\'][^>]*>[\s\S]*?</svg>#i', '', $html );
    $html = preg_replace( '#<div[^>]*class=["\'][^"\']*ekit_accordion_icon_group[^"\']*["\'][^>]*>[\s\S]*?</div>\s*</div>#i', '', $html );

    // 3. Remove empty "Read More »" links at the top of imported blocks
    $html = preg_replace( '#<a[^>]*>\s*Read More\s*(?:»|&raquo;)?\s*</a>#i', '', $html );

    return trim( $html );
}

function pt_render_inquiry_form( string $source = 'Quick Enquiry', bool $show_company = false, string $title = 'Quick Enquiry' ): void {
    ?>
    <div class="pt-form-card">
        <?php if ( $title ) : ?>
            <h3 class="pt-form-title"><?php echo pt_e( $title ); ?></h3>
            <p class="pt-form-subtitle">Speak directly with our Dubai engineering specialists.</p>
        <?php endif; ?>
        <form class="pt-inquiry-form" data-source="<?php echo pt_e( $source ); ?>">
            <div class="pt-field">
                <label>Full Name *</label>
                <input type="text" name="name" required placeholder="Your full name" />
            </div>
            <?php if ( $show_company ) : ?>
            <div class="pt-field">
                <label>Company</label>
                <input type="text" name="company" placeholder="Company / Organization" />
            </div>
            <?php endif; ?>
            <div class="pt-field-row">
                <div class="pt-field">
                    <label>Email Address *</label>
                    <input type="email" name="email" required placeholder="name@company.com" />
                </div>
                <div class="pt-field">
                    <label>Phone Number</label>
                    <input type="tel" name="phone" placeholder="+971 50 000 0000" />
                </div>
            </div>
            <div class="pt-field">
                <label>Project / Service Details *</label>
                <textarea name="message" rows="4" required placeholder="Tell us about your pipeline size, medium, pressure, or urgency..."></textarea>
            </div>
            <button type="submit" class="pt-btn pt-btn-gold pt-btn-block">
                <span>Send Enquiry</span>
                <?php echo pt_icon( 'arrow', 'pt-icon-sm' ); ?>
            </button>
            <div class="pt-form-status" aria-live="polite"></div>
        </form>
    </div>
    <?php
}
