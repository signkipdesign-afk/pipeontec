<?php
header( 'Content-Type: application/json; charset=UTF-8' );
require_once dirname( __DIR__ ) . '/includes/functions.php';

if ( $_SERVER['REQUEST_METHOD'] !== 'POST' ) {
    http_response_code( 405 );
    echo json_encode( [ 'success' => false, 'message' => 'Method not allowed.' ] );
    exit;
}

$name    = trim( (string) ( $_POST['name'] ?? '' ) );
$company = trim( (string) ( $_POST['company'] ?? '' ) );
$email   = trim( (string) ( $_POST['email'] ?? '' ) );
$phone   = trim( (string) ( $_POST['phone'] ?? '' ) );
$message = trim( (string) ( $_POST['message'] ?? '' ) );
$source  = trim( (string) ( $_POST['source'] ?? 'Website' ) );

if ( $name === '' || ! filter_var( $email, FILTER_VALIDATE_EMAIL ) || $message === '' ) {
    http_response_code( 400 );
    echo json_encode( [ 'success' => false, 'message' => 'Please enter your name, a valid email address, and project details.' ] );
    exit;
}

$stmt = pt_db()->prepare( 'INSERT INTO enquiries (name, company, email, phone, message, source) VALUES (?, ?, ?, ?, ?, ?)' );
$stmt->execute( [ $name, $company, $email, $phone, $message, $source ] );

echo json_encode( [
    'success' => true,
    'message' => 'Thank you! Your enquiry has been received. Our Dubai engineering team will respond shortly.',
] );
