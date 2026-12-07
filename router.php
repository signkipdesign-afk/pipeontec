<?php
/**
 * Clean URL Router for PHP built-in server & front-controller
 */
$path = urldecode( parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ) );
$file = __DIR__ . $path;

// Serve existing static files directly
if ( $path !== '/' && file_exists( $file ) && ! is_dir( $file ) ) {
    return false;
}

// Serve /admin/ routes directly
if ( str_starts_with( $path, '/admin' ) ) {
    $clean = rtrim( $path, '/' );
    if ( $clean === '/admin' ) {
        require __DIR__ . '/admin/index.php';
        return true;
    }
    $target = __DIR__ . $clean . '.php';
    if ( file_exists( $target ) ) {
        require $target;
        return true;
    }
}

// Serve /api/ routes directly
if ( str_starts_with( $path, '/api/' ) ) {
    $target = __DIR__ . rtrim( $path, '/' ) . '.php';
    if ( file_exists( $target ) ) {
        require $target;
        return true;
    }
}

$trimmed = trim( $path, '/' );

if ( $trimmed === '' ) {
    require __DIR__ . '/index.php';
    return true;
}

if ( $trimmed === 'sitemap.xml' ) {
    require __DIR__ . '/sitemap.php';
    return true;
}

if ( $trimmed === 'about-us' ) {
    require __DIR__ . '/about.php';
    return true;
}

if ( $trimmed === 'services' ) {
    require __DIR__ . '/services.php';
    return true;
}

if ( preg_match( '#^service/([^/]+)$#', $trimmed, $m ) ) {
    $_GET['slug'] = $m[1];
    require __DIR__ . '/service-detail.php';
    return true;
}

if ( $trimmed === 'products' ) {
    require __DIR__ . '/products.php';
    return true;
}

if ( preg_match( '#^product-category/([^/]+)$#', $trimmed, $m ) ) {
    $_GET['category'] = $m[1];
    require __DIR__ . '/products.php';
    return true;
}

if ( preg_match( '#^product/([^/]+)$#', $trimmed, $m ) ) {
    $_GET['slug'] = $m[1];
    require __DIR__ . '/product-detail.php';
    return true;
}

if ( $trimmed === 'blog' ) {
    require __DIR__ . '/blog.php';
    return true;
}

if ( preg_match( '#^blog/category/([^/]+)$#', $trimmed, $m ) ) {
    $_GET['category'] = $m[1];
    require __DIR__ . '/blog.php';
    return true;
}

if ( preg_match( '#^blog/([^/]+)$#', $trimmed, $m ) ) {
    $_GET['slug'] = $m[1];
    require __DIR__ . '/blog-detail.php';
    return true;
}

if ( $trimmed === 'contact-us' ) {
    require __DIR__ . '/contact.php';
    return true;
}

if ( $trimmed === 'search' ) {
    require __DIR__ . '/search.php';
    return true;
}

http_response_code( 404 );
require __DIR__ . '/404.php';
