<?php
require_once dirname( __DIR__ ) . '/includes/functions.php';
require_once __DIR__ . '/_layout.php';
pt_admin_header( 'Services', 'services' );

$pdo = pt_db();
$msg = '';

if ( isset( $_GET['delete'] ) ) {
    $pdo->prepare( 'DELETE FROM services WHERE id = ?' )->execute( [ (int) $_GET['delete'] ] );
    $msg = 'Service deleted.';
}

if ( $_SERVER['REQUEST_METHOD'] === 'POST' ) {
    $title = trim( (string) $_POST['title'] );
    $slug  = trim( (string) $_POST['slug'] ) ?: pt_slugify( $title );
    $icon  = trim( (string) $_POST['icon'] );
    $sum   = trim( (string) $_POST['summary'] );
    $cont  = (string) $_POST['content'];
    $high  = (string) $_POST['highlights'];
    $pdo->prepare( 'INSERT OR REPLACE INTO services (slug, title, summary, content, icon, highlights) VALUES (?, ?, ?, ?, ?, ?)' )
        ->execute( [ $slug, $title, $sum, $cont, $icon, $high ] );
    $msg = 'Service saved.';
}

$services = $pdo->query( 'SELECT * FROM services ORDER BY sort_order ASC, id ASC' )->fetchAll();
?>

<div class="adm-top"><h1>Manage Services (<?php echo count( $services ); ?>)</h1></div>
<?php if ( $msg ) : ?><div class="adm-alert"><?php echo pt_e( $msg ); ?></div><?php endif; ?>

<div class="adm-card">
    <h3 style="margin-top:0;">Add / Update Service</h3>
    <form method="post" class="adm-form">
        <div class="adm-row-2">
            <div class="adm-field"><label>Title *</label><input type="text" name="title" required /></div>
            <div class="adm-field"><label>Icon</label>
                <select name="icon">
                    <option value="flame">Hot Tapping / Flame</option>
                    <option value="snowflake">Pipe Freezing</option>
                    <option value="shield">Leak Sealing / Shield</option>
                    <option value="gauge">Valve Testing / Gauge</option>
                    <option value="wrench">Bolting / Wrench</option>
                    <option value="cog">Machining / Cog</option>
                    <option value="activity">Pigging / Activity</option>
                </select>
            </div>
        </div>
        <div class="adm-row-2">
            <div class="adm-field"><label>Slug (optional)</label><input type="text" name="slug" /></div>
            <div class="adm-field"><label>Summary</label><input type="text" name="summary" /></div>
        </div>
        <div class="adm-field"><label>Content (HTML) *</label><textarea name="content" rows="4" required></textarea></div>
        <div class="adm-field"><label>Key Capabilities (one per line)</label><textarea name="highlights" rows="3"></textarea></div>
        <div><button type="submit" class="adm-btn adm-btn-gold">Save Service</button></div>
    </form>
</div>

<div class="adm-card">
    <table class="adm-table">
        <thead><tr><th>Service</th><th>Slug</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ( $services as $s ) : ?>
                <tr>
                    <td><strong><?php echo pt_e( $s['title'] ); ?></strong></td>
                    <td>/service/<?php echo pt_e( $s['slug'] ); ?></td>
                    <td>
                        <a href="/service/<?php echo pt_e( $s['slug'] ); ?>" target="_blank" class="adm-btn adm-btn-navy adm-btn-sm">View</a>
                        <a href="/admin/services?delete=<?php echo (int) $s['id']; ?>" onclick="return confirm('Delete service?')" class="adm-btn adm-btn-danger adm-btn-sm">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php pt_admin_footer(); ?>
