<?php
require_once dirname( __DIR__ ) . '/includes/functions.php';
require_once __DIR__ . '/_layout.php';
pt_admin_header( 'Edit Blog Post', 'blogs' );

$pdo  = pt_db();
$id   = (int) ( $_GET['id'] ?? 0 );
$post = [
    'title' => '', 'slug' => '', 'category' => 'Pipeline Integrity',
    'excerpt' => '', 'content' => '', 'image_url' => '',
    'author' => 'PIPEONTEC Engineering', 'status' => 'published',
];

if ( $id > 0 ) {
    $st = $pdo->prepare( 'SELECT * FROM blog_posts WHERE id = ?' );
    $st->execute( [ $id ] );
    $found = $st->fetch();
    if ( $found ) $post = $found;
}

$msg = '';
if ( $_SERVER['REQUEST_METHOD'] === 'POST' ) {
    $title   = trim( (string) ( $_POST['title'] ?? '' ) );
    $slug    = trim( (string) ( $_POST['slug'] ?? '' ) ) ?: pt_slugify( $title );
    $cat     = trim( (string) ( $_POST['category'] ?? 'Pipeline Integrity' ) );
    $img     = trim( (string) ( $_POST['image_url'] ?? '' ) );
    $author  = trim( (string) ( $_POST['author'] ?? 'PIPEONTEC Engineering' ) );
    $status  = ( $_POST['status'] ?? 'published' ) === 'draft' ? 'draft' : 'published';
    $content = (string) ( $_POST['content'] ?? '' );
    $excerpt = trim( (string) ( $_POST['excerpt'] ?? '' ) ) ?: pt_excerpt( $content, 22 );

    if ( $id > 0 ) {
        $upd = $pdo->prepare( 'UPDATE blog_posts SET title=?, slug=?, category=?, excerpt=?, content=?, image_url=?, author=?, status=?, updated_at=CURRENT_TIMESTAMP WHERE id=?' );
        $upd->execute( [ $title, $slug, $cat, $excerpt, $content, $img, $author, $status, $id ] );
        $msg = 'Blog post updated successfully.';
    } else {
        $ins = $pdo->prepare( 'INSERT INTO blog_posts (title, slug, category, excerpt, content, image_url, author, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)' );
        $ins->execute( [ $title, $slug, $cat, $excerpt, $content, $img, $author, $status ] );
        $id = (int) $pdo->lastInsertId();
        $msg = 'New blog post published!';
    }
    $post = compact( 'title', 'slug', 'category', 'excerpt', 'content', 'image_url', 'author', 'status' );
    $post['category'] = $cat;
    $post['image_url'] = $img;
}
?>

<div class="adm-top">
    <h1><?php echo $id > 0 ? 'Edit Blog Post' : 'Create New Blog Post'; ?></h1>
    <a href="/admin/blogs" class="adm-btn adm-btn-navy">&larr; All Blog Posts</a>
</div>

<?php if ( $msg ) : ?><div class="adm-alert"><?php echo pt_e( $msg ); ?></div><?php endif; ?>

<div class="adm-card">
    <form method="post" class="adm-form">
        <div class="adm-row-2">
            <div class="adm-field">
                <label>Post Title *</label>
                <input type="text" name="title" required value="<?php echo pt_e( $post['title'] ); ?>" />
            </div>
            <div class="adm-field">
                <label>URL Slug (auto-generated if blank)</label>
                <input type="text" name="slug" value="<?php echo pt_e( $post['slug'] ); ?>" placeholder="my-article-slug" />
            </div>
        </div>
        <div class="adm-row-2">
            <div class="adm-field">
                <label>Category</label>
                <input type="text" name="category" value="<?php echo pt_e( $post['category'] ); ?>" />
            </div>
            <div class="adm-field">
                <label>Status</label>
                <select name="status">
                    <option value="published" <?php echo $post['status'] === 'published' ? 'selected' : ''; ?>>Published</option>
                    <option value="draft" <?php echo $post['status'] === 'draft' ? 'selected' : ''; ?>>Draft</option>
                </select>
            </div>
        </div>
        <div class="adm-row-2">
            <div class="adm-field">
                <label>Featured Image URL</label>
                <input type="url" name="image_url" value="<?php echo pt_e( $post['image_url'] ); ?>" placeholder="https://..." />
            </div>
            <div class="adm-field">
                <label>Author</label>
                <input type="text" name="author" value="<?php echo pt_e( $post['author'] ); ?>" />
            </div>
        </div>
        <div class="adm-field">
            <label>Short Excerpt</label>
            <textarea name="excerpt" rows="2"><?php echo pt_e( $post['excerpt'] ); ?></textarea>
        </div>
        <div class="adm-field">
            <label>Article Content (Word-Style Rich Text Editor) *</label>
            <div class="adm-word-sheet">
                <textarea id="pt-word-editor" name="content" rows="14"><?php echo pt_e( $post['content'] ); ?></textarea>
            </div>
            <small style="color:#64748B;display:block;margin-top:6px;">Write directly or paste from Microsoft Word / Google Docs — headings, lists, bold, links, and tables are preserved automatically.</small>
        </div>
        <div>
            <button type="submit" class="adm-btn adm-btn-gold">Save &amp; Publish Blog Post</button>
        </div>
    </form>
</div>

<style>
    .adm-word-sheet { background:#fff; border-radius:10px; overflow:hidden; }
    .ck-editor__editable_inline { min-height: 420px; padding: 20px 28px !important; font-size: 1rem; line-height: 1.75; color: #1E293B; }
    .ck.ck-toolbar { border-color: #CBD5E1 !important; background: #F8FAFC !important; border-top-left-radius: 8px !important; border-top-right-radius: 8px !important; }
    .ck.ck-editor__main > .ck-editor__editable { border-color: #CBD5E1 !important; border-bottom-left-radius: 8px !important; border-bottom-right-radius: 8px !important; }
</style>
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const el = document.getElementById('pt-word-editor');
    if (el && window.ClassicEditor) {
        ClassicEditor.create(el, {
            toolbar: [
                'heading', '|',
                'bold', 'italic', 'link', '|',
                'bulletedList', 'numberedList', 'blockQuote', '|',
                'insertTable', 'undo', 'redo'
            ]
        }).catch(err => console.error(err));
    }
});
</script>

<?php pt_admin_footer(); ?>
