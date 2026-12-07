<?php
require_once dirname( __DIR__ ) . '/includes/functions.php';
require_once __DIR__ . '/_layout.php';
pt_admin_header( 'Site Settings', 'settings' );

$pdo = pt_db();
$msg = '';

$keys = [
    'tagline'         => 'Brand Tagline',
    'hero_eyebrow'    => 'Hero Eyebrow',
    'hero_title'      => 'Hero Headline',
    'hero_subtitle'   => 'Hero Subheadline',
    'stat_clients'    => 'Stat: Happy Clients',
    'stat_projects'   => 'Stat: Projects Done',
    'stat_experts'    => 'Stat: Professional Experts',
    'stat_rating'     => 'Stat: Customer Rating',
    'phone_primary'   => 'Office Phone',
    'phone_secondary' => 'Direct Phone',
    'phone_mobile'    => '24/7 Rapid Response Mobile',
    'whatsapp'        => 'WhatsApp Number (digits only)',
    'email'           => 'Enquiry Email',
    'address'         => 'Office Address',
    'linkedin_url'    => 'LinkedIn URL',
    'instagram_url'   => 'Instagram URL',
    'facebook_url'    => 'Facebook URL',
];

if ( $_SERVER['REQUEST_METHOD'] === 'POST' ) {
    $ins = $pdo->prepare( 'INSERT OR REPLACE INTO settings (setting_key, setting_value) VALUES (?, ?)' );
    foreach ( array_keys( $keys ) as $k ) {
        if ( isset( $_POST[ $k ] ) ) {
            $ins->execute( [ $k, trim( (string) $_POST[ $k ] ) ] );
        }
    }
    $msg = 'Settings saved! Refresh the live site to see your updates.';
}
?>

<div class="adm-top"><h1>Dynamic Site Settings</h1></div>
<?php if ( $msg ) : ?><div class="adm-alert"><?php echo pt_e( $msg ); ?></div><?php endif; ?>

<div class="adm-card">
    <form method="post" class="adm-form">
        <div class="adm-row-2">
            <?php foreach ( $keys as $k => $lbl ) : ?>
                <div class="adm-field">
                    <label><?php echo pt_e( $lbl ); ?></label>
                    <input type="text" name="<?php echo pt_e( $k ); ?>" value="<?php echo pt_e( pt_setting( $k ) ); ?>" />
                </div>
            <?php endforeach; ?>
        </div>
        <div><button type="submit" class="adm-btn adm-btn-gold">Save Site Settings</button></div>
    </form>
</div>

<?php pt_admin_footer(); ?>
