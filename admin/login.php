<?php
require_once dirname( __DIR__ ) . '/includes/functions.php';

if ( pt_is_admin() ) {
    header( 'Location: /admin' );
    exit;
}

$error = '';
if ( $_SERVER['REQUEST_METHOD'] === 'POST' ) {
    $user = trim( (string) ( $_POST['username'] ?? '' ) );
    $pass = (string) ( $_POST['password'] ?? '' );

    $stmt = pt_db()->prepare( 'SELECT * FROM users WHERE username = ?' );
    $stmt->execute( [ $user ] );
    $row = $stmt->fetch();

    if ( $row && password_verify( $pass, $row['password_hash'] ) ) {
        $_SESSION['pt_admin_id']   = $row['id'];
        $_SESSION['pt_admin_name'] = $row['display_name'];
        header( 'Location: /admin' );
        exit;
    }
    $error = 'Invalid username or password.';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — PIPEONTEC</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <style>
        body { margin:0; min-height:100vh; display:flex; align-items:center; justify-content:center; background:linear-gradient(135deg,#071222,#132A4A); font-family:'Inter',sans-serif; padding:20px; }
        .login-box { background:#fff; border-radius:16px; padding:36px; width:100%; max-width:400px; box-shadow:0 24px 60px rgba(0,0,0,0.35); }
        h1 { margin:0 0 6px; font-family:'Plus Jakarta Sans',sans-serif; color:#0B192C; font-size:1.5rem; }
        p { margin:0 0 22px; color:#64748B; font-size:0.88rem; }
        label { display:block; font-size:0.8rem; font-weight:700; color:#0B192C; margin-bottom:5px; }
        input { width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:8px; margin-bottom:14px; box-sizing:border-box; font-size:0.92rem; }
        button { width:100%; padding:12px; border:none; border-radius:9px; background:#F5B700; color:#0B192C; font-weight:800; font-size:0.92rem; cursor:pointer; }
        .err { background:#FEE2E2; color:#B91C1C; padding:10px 12px; border-radius:8px; font-size:0.84rem; margin-bottom:14px; font-weight:600; }
        .back { display:block; text-align:center; margin-top:16px; font-size:0.82rem; color:#64748B; text-decoration:none; }
    </style>
</head>
<body>
<div class="login-box">
    <h1>PIPEONTEC Admin</h1>
    <p>Sign in to manage blogs, services, products, enquiries, and site settings.</p>
    <?php if ( $error ) : ?><div class="err"><?php echo pt_e( $error ); ?></div><?php endif; ?>
    <form method="post">
        <label>Username</label>
        <input type="text" name="username" required autofocus placeholder="admin" />
        <label>Password</label>
        <input type="password" name="password" required placeholder="••••••••" />
        <button type="submit">Sign In to Admin Portal</button>
    </form>
    <a href="/" class="back">&larr; Back to PIPEONTEC Website</a>
</div>
</body>
</html>
