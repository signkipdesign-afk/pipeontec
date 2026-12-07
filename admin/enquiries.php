<?php
require_once dirname( __DIR__ ) . '/includes/functions.php';
require_once __DIR__ . '/_layout.php';
pt_admin_header( 'Enquiries Inbox', 'enquiries' );

$pdo = pt_db();
if ( isset( $_GET['delete'] ) ) {
    $pdo->prepare( 'DELETE FROM enquiries WHERE id = ?' )->execute( [ (int) $_GET['delete'] ] );
}
$enquiries = $pdo->query( 'SELECT * FROM enquiries ORDER BY id DESC' )->fetchAll();
?>

<div class="adm-top"><h1>Enquiries Inbox (<?php echo count( $enquiries ); ?>)</h1></div>

<div class="adm-card">
    <?php if ( $enquiries ) : ?>
        <table class="adm-table">
            <thead><tr><th>Sender</th><th>Contact</th><th>Message</th><th>Source</th><th>Date</th><th>Action</th></tr></thead>
            <tbody>
                <?php foreach ( $enquiries as $e ) : ?>
                    <tr>
                        <td><strong><?php echo pt_e( $e['name'] ); ?></strong><br><small><?php echo pt_e( $e['company'] ); ?></small></td>
                        <td><?php echo pt_e( $e['email'] ); ?><br><small><?php echo pt_e( $e['phone'] ); ?></small></td>
                        <td><?php echo nl2br( pt_e( $e['message'] ) ); ?></td>
                        <td><?php echo pt_e( $e['source'] ); ?></td>
                        <td><?php echo pt_e( $e['created_at'] ); ?></td>
                        <td><a href="/admin/enquiries?delete=<?php echo (int) $e['id']; ?>" class="adm-btn adm-btn-danger adm-btn-sm">Delete</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else : ?>
        <p style="color:#64748B;margin:0;">No enquiries received yet. Submissions from Quick Enquiry and Contact Us forms appear here.</p>
    <?php endif; ?>
</div>

<?php pt_admin_footer(); ?>
