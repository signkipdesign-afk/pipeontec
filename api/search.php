<?php
header( 'Content-Type: application/json; charset=UTF-8' );
require_once dirname( __DIR__ ) . '/includes/functions.php';

$q = trim( (string) ( $_GET['q'] ?? '' ) );
if ( strlen( $q ) < 2 ) {
    echo json_encode( [ 'results' => [] ] );
    exit;
}

$like = '%' . $q . '%';
$pdo  = pt_db();
$results = [];

$stmtP = $pdo->prepare( "SELECT slug, title, image_url FROM products WHERE status = 'published' AND (title LIKE ? OR summary LIKE ?) LIMIT 4" );
$stmtP->execute( [ $like, $like ] );
foreach ( $stmtP->fetchAll() as $r ) {
    $results[] = [ 'title' => $r['title'], 'url' => '/product/' . $r['slug'], 'type' => 'Product', 'thumb' => $r['image_url'] ];
}

$stmtS = $pdo->prepare( "SELECT slug, title, image_url FROM services WHERE status = 'published' AND (title LIKE ? OR summary LIKE ?) LIMIT 3" );
$stmtS->execute( [ $like, $like ] );
foreach ( $stmtS->fetchAll() as $r ) {
    $results[] = [ 'title' => $r['title'], 'url' => '/service/' . $r['slug'], 'type' => 'Service', 'thumb' => $r['image_url'] ];
}

$stmtB = $pdo->prepare( "SELECT slug, title, image_url FROM blog_posts WHERE status = 'published' AND (title LIKE ? OR excerpt LIKE ?) LIMIT 3" );
$stmtB->execute( [ $like, $like ] );
foreach ( $stmtB->fetchAll() as $r ) {
    $results[] = [ 'title' => $r['title'], 'url' => '/blog/' . $r['slug'], 'type' => 'Blog', 'thumb' => $r['image_url'] ];
}

echo json_encode( [ 'results' => $results ] );
