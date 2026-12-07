<?php
require_once dirname( __DIR__ ) . '/includes/functions.php';
require_once __DIR__ . '/_layout.php';

pt_admin_header( 'Dashboard', 'dashboard' );
$pdo = pt_db();
$counts = [
    'Blog Posts' => $pdo->query( 'SELECT COUNT(*) FROM blog_posts' )->fetchColumn(),
    'Services'   => $pdo->query( 'SELECT COUNT(*) FROM services' )->fetchColumn(),
    'Products'   => $pdo->query( 'SELECT COUNT(*) FROM products' )->fetchColumn(),
    'FAQs'       => $pdo->query( 'SELECT COUNT(*) FROM faqs' )->fetchColumn(),
    'Enquiries'  => $pdo->query( 'SELECT COUNT(*) FROM enquiries' )->fetchColumn(),
];
$recentEnq = $pdo->query( 'SELECT * FROM enquiries ORDER BY id DESC LIMIT 5' )->fetchAll();
$recentBlogs = $pdo->query( 'SELECT id, slug, title, category, status, published_at FROM blog_posts ORDER BY id DESC LIMIT 5' )->fetchAll();
?>

<div class="adm-top">
    <h1>Dashboard Overview</h1>
    <a href="/admin/blog-edit" class="adm-btn adm-btn-gold">+ New Blog Post</a>
</div>

<div class="adm-stats">
    <?php foreach ( $counts as $lbl => $val ) : ?>
        <div class="adm-stat">
            <strong><?php echo (int) $val; ?></strong>
            <span><?php echo pt_e( $lbl ); ?></span>
        </div>
    <?php endforeach; ?>
</div>

<div class="adm-card">
    <div class="adm-top" style="margin-bottom:12px;">
        <h2 style="margin:0;font-size:1.1rem;">Recent Blog Posts</h2>
        <a href="/admin/blogs" class="adm-btn adm-btn-navy adm-btn-sm">Manage All Blogs</a>
    </div>
    <table class="adm-table">
        <thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
            <?php foreach ( $recentBlogs as $b ) : ?>
                <tr>
                    <td><strong><?php echo pt_e( $b['title'] ); ?></strong></td>
                    <td><?php echo pt_e( $b['category'] ); ?></td>
                    <td><span class="adm-badge <?php echo $b['status'] === 'published' ? 'adm-badge-pub' : 'adm-badge-draft'; ?>"><?php echo pt_e( $b['status'] ); ?></span></td>
                    <td><a href="/admin/blog-edit?id=<?php echo (int) $b['id']; ?>" class="adm-btn adm-btn-gold adm-btn-sm">Edit</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="adm-card">
    <div class="adm-top" style="margin-bottom:12px;">
        <h2 style="margin:0;font-size:1.1rem;">Recent Enquiries</h2>
        <a href="/admin/enquiries" class="adm-btn adm-btn-navy adm-btn-sm">View Inbox</a>
    </div>
    <?php if ( $recentEnq ) : ?>
        <table class="adm-table">
            <thead><tr><th>Name</th><th>Email</th><th>Source</th><th>Date</th></tr></thead>
            <tbody>
                <?php foreach ( $recentEnq as $e ) : ?>
                    <tr>
                        <td><?php echo pt_e( $e['name'] ); ?></td>
                        <td><?php echo pt_e( $e['email'] ); ?></td>
                        <td><?php echo pt_e( $e['source'] ); ?></td>
                        <td><?php echo pt_e( $e['created_at'] ); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else : ?>
        <p style="color:#64748B;margin:0;">No enquiries submitted yet.</p>
    <?php endif; ?>
</div>

<?php pt_admin_footer(); ?>
