<?php
require_once dirname( __DIR__ ) . '/includes/functions.php';
require_once __DIR__ . '/_layout.php';
pt_admin_header( 'Products', 'products' );

$pdo = pt_db();
$msg = '';

if ( isset( $_GET['delete'] ) ) {
    $pdo->prepare( 'DELETE FROM products WHERE id = ?' )->execute( [ (int) $_GET['delete'] ] );
    $msg = 'Product deleted.';
}

if ( $_SERVER['REQUEST_METHOD'] === 'POST' ) {
    $title  = trim( (string) $_POST['title'] );
    $slug   = trim( (string) $_POST['slug'] ) ?: pt_slugify( $title );
    $cat    = trim( (string) $_POST['category_slug'] );
    $models = trim( (string) $_POST['models'] );
    $specs  = (string) $_POST['specs'];
    $cont   = (string) $_POST['content'];
    $sum    = pt_excerpt( $cont, 18 );
    $pdo->prepare( 'INSERT OR REPLACE INTO products (slug, title, category_slug, summary, content, models, specs) VALUES (?, ?, ?, ?, ?, ?, ?)' )
        ->execute( [ $slug, $title, $cat, $sum, $cont, $models, $specs ] );
    $msg = 'Product saved.';
}

$cats = $pdo->query( 'SELECT slug, name FROM product_categories ORDER BY name ASC' )->fetchAll();
$products = $pdo->query( 'SELECT * FROM products ORDER BY id DESC' )->fetchAll();
?>

<div class="adm-top"><h1>Manage Products (<?php echo count( $products ); ?>)</h1></div>
<?php if ( $msg ) : ?><div class="adm-alert"><?php echo pt_e( $msg ); ?></div><?php endif; ?>

<div class="adm-card">
    <h3 style="margin-top:0;">Add / Update Product</h3>
    <form method="post" class="adm-form">
        <div class="adm-row-2">
            <div class="adm-field"><label>Product Title *</label><input type="text" name="title" required /></div>
            <div class="adm-field"><label>Category</label>
                <select name="category_slug">
                    <?php foreach ( $cats as $c ) : ?>
                        <option value="<?php echo pt_e( $c['slug'] ); ?>"><?php echo pt_e( $c['name'] ); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="adm-row-2">
            <div class="adm-field"><label>Slug (optional)</label><input type="text" name="slug" /></div>
            <div class="adm-field"><label>Model Variants (comma-separated)</label><input type="text" name="models" placeholder="HTX-150B, TBL-322" /></div>
        </div>
        <div class="adm-field"><label>Description (HTML) *</label><textarea name="content" rows="3" required></textarea></div>
        <div class="adm-field"><label>Specifications (Parameter | Value, one per line)</label><textarea name="specs" rows="3"></textarea></div>
        <div><button type="submit" class="adm-btn adm-btn-gold">Save Product</button></div>
    </form>
</div>

<div class="adm-card">
    <table class="adm-table">
        <thead><tr><th>Product</th><th>Category</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ( $products as $p ) : ?>
                <tr>
                    <td><strong><?php echo pt_e( $p['title'] ); ?></strong></td>
                    <td><?php echo pt_e( $p['category_slug'] ); ?></td>
                    <td>
                        <a href="/product/<?php echo pt_e( $p['slug'] ); ?>" target="_blank" class="adm-btn adm-btn-navy adm-btn-sm">View</a>
                        <a href="/admin/products?delete=<?php echo (int) $p['id']; ?>" onclick="return confirm('Delete product?')" class="adm-btn adm-btn-danger adm-btn-sm">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php pt_admin_footer(); ?>
