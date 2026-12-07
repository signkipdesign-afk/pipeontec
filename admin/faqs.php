<?php
require_once dirname( __DIR__ ) . '/includes/functions.php';
require_once __DIR__ . '/_layout.php';
pt_admin_header( 'FAQs & Clients', 'faqs' );

$pdo = pt_db();
$msg = '';

if ( isset( $_GET['del_faq'] ) ) {
    $pdo->prepare( 'DELETE FROM faqs WHERE id = ?' )->execute( [ (int) $_GET['del_faq'] ] );
    $msg = 'FAQ deleted.';
}
if ( isset( $_GET['del_client'] ) ) {
    $pdo->prepare( 'DELETE FROM clients WHERE id = ?' )->execute( [ (int) $_GET['del_client'] ] );
    $msg = 'Client removed.';
}
if ( $_SERVER['REQUEST_METHOD'] === 'POST' ) {
    if ( isset( $_POST['add_faq'] ) ) {
        $pdo->prepare( 'INSERT INTO faqs (question, answer) VALUES (?, ?)' )
            ->execute( [ trim( $_POST['question'] ), trim( $_POST['answer'] ) ] );
        $msg = 'FAQ added.';
    }
    if ( isset( $_POST['add_client'] ) ) {
        $pdo->prepare( 'INSERT INTO clients (name) VALUES (?)' )->execute( [ trim( $_POST['client_name'] ) ] );
        $msg = 'Client added.';
    }
}

$faqs = $pdo->query( 'SELECT * FROM faqs ORDER BY sort_order ASC, id ASC' )->fetchAll();
$clients = $pdo->query( 'SELECT * FROM clients ORDER BY sort_order ASC, id ASC' )->fetchAll();
?>

<div class="adm-top"><h1>FAQs &amp; Client Logos</h1></div>
<?php if ( $msg ) : ?><div class="adm-alert"><?php echo pt_e( $msg ); ?></div><?php endif; ?>

<div class="adm-row-2">
    <div class="adm-card">
        <h3 style="margin-top:0;">Add FAQ</h3>
        <form method="post" class="adm-form">
            <input type="hidden" name="add_faq" value="1" />
            <div class="adm-field"><label>Question *</label><input type="text" name="question" required /></div>
            <div class="adm-field"><label>Answer *</label><textarea name="answer" rows="3" required></textarea></div>
            <button type="submit" class="adm-btn adm-btn-gold">Add FAQ</button>
        </form>
        <hr style="margin:20px 0;border:none;border-top:1px solid #E2E8F0;" />
        <table class="adm-table">
            <thead><tr><th>Question</th><th>Action</th></tr></thead>
            <tbody>
                <?php foreach ( $faqs as $f ) : ?>
                    <tr>
                        <td><?php echo pt_e( $f['question'] ); ?></td>
                        <td><a href="/admin/faqs?del_faq=<?php echo (int) $f['id']; ?>" class="adm-btn adm-btn-danger adm-btn-sm">Delete</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="adm-card">
        <h3 style="margin-top:0;">Add Client Logo / Name</h3>
        <form method="post" class="adm-form">
            <input type="hidden" name="add_client" value="1" />
            <div class="adm-field"><label>Client Name *</label><input type="text" name="client_name" required placeholder="e.g. ADNOC" /></div>
            <button type="submit" class="adm-btn adm-btn-gold">Add Client</button>
        </form>
        <hr style="margin:20px 0;border:none;border-top:1px solid #E2E8F0;" />
        <table class="adm-table">
            <thead><tr><th>Client</th><th>Action</th></tr></thead>
            <tbody>
                <?php foreach ( $clients as $c ) : ?>
                    <tr>
                        <td><?php echo pt_e( $c['name'] ); ?></td>
                        <td><a href="/admin/faqs?del_client=<?php echo (int) $c['id']; ?>" class="adm-btn adm-btn-danger adm-btn-sm">Delete</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php pt_admin_footer(); ?>
