<?php
require_once dirname( __DIR__ ) . '/includes/functions.php';
require_once __DIR__ . '/_layout.php';
pt_admin_header( 'Blog Posts', 'blogs' );

$pdo = pt_db();
$msg = '';

if ( isset( $_GET['delete'] ) ) {
    $del = $pdo->prepare( 'DELETE FROM blog_posts WHERE id = ?' );
    $del->execute( [ (int) $_GET['delete'] ] );
    $msg = 'Blog post deleted.';
}

$posts = $pdo->query( 'SELECT id, slug, title, category, status, published_at FROM blog_posts ORDER BY published_at DESC, id DESC' )->fetchAll();
?>

<div class="adm-top">
    <h1>Blog Posts (<?php echo count( $posts ); ?>)</h1>
    <a href="/admin/blog-edit" class="adm-btn adm-btn-gold">+ New Blog Post</a>
</div>

<?php if ( $msg ) : ?><div class="adm-alert"><?php echo pt_e( $msg ); ?></div><?php endif; ?>

<div class="adm-card">
    <table class="adm-table">
        <thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Published</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ( $posts as $p ) : ?>
                <tr>
                    <td>
                        <strong><?php echo pt_e( $p['title'] ); ?></strong><br>
                        <small style="color:#64748B;">/blog/<?php echo pt_e( $p['slug'] ); ?></small>
                    </td>
                    <td><?php echo pt_e( $p['category'] ); ?></td>
                    <td><span class="adm-badge <?php echo $p['status'] === 'published' ? 'adm-badge-pub' : 'adm-badge-draft'; ?>"><?php echo pt_e( $p['status'] ); ?></span></td>
                    <td><?php echo date( 'Y-m-d', strtotime( $p['published_at'] ) ); ?></td>
                    <td style="white-space:nowrap;">
                        <a href="/blog/<?php echo pt_e( $p['slug'] ); ?>" target="_blank" class="adm-btn adm-btn-navy adm-btn-sm">View</a>
                        <a href="/admin/blog-edit?id=<?php echo (int) $p['id']; ?>" class="adm-btn adm-btn-gold adm-btn-sm">Edit</a>
                        <a href="/admin/blogs?delete=<?php echo (int) $p['id']; ?>" onclick="return confirm('Delete this blog post?')" class="adm-btn adm-btn-danger adm-btn-sm">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php pt_admin_footer(); ?>
