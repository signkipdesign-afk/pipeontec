<?php
function pt_admin_header( string $title, string $active = 'dashboard' ): void {
    pt_require_admin();
    ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo pt_e( $title ); ?> — PIPEONTEC Admin</title>
    <link rel="icon" href="/assets/img/favicon-32x32.png" sizes="32x32" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <style>
        :root { --navy:#0B192C; --gold:#F5B700; --accent:#E04E2A; --bg:#F1F5F9; --border:#E2E8F0; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:'Inter',sans-serif; background:var(--bg); color:#1E293B; display:flex; min-height:100vh; }
        .adm-side { width:250px; background:var(--navy); color:#fff; padding:22px 14px; display:flex; flex-direction:column; flex-shrink:0; position:sticky; top:0; height:100vh; overflow-y:auto; }
        .adm-brand { font-family:'Plus Jakarta Sans',sans-serif; font-weight:800; font-size:1.15rem; color:var(--gold); margin-bottom:22px; padding:0 10px 16px; border-bottom:1px solid rgba(255,255,255,0.08); }
        .adm-brand small { display:block; color:rgba(255,255,255,0.6); font-size:0.7rem; font-weight:500; margin-top:3px; }
        .adm-nav { list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:4px; }
        .adm-nav a { display:flex; align-items:center; gap:10px; padding:9px 12px; border-radius:8px; color:rgba(255,255,255,0.8); text-decoration:none; font-size:0.86rem; font-weight:600; transition:all 0.15s; border-left:3px solid transparent; }
        .adm-nav a:hover, .adm-nav a.is-active { background:rgba(245,183,0,0.14); color:var(--gold); border-left-color:var(--gold); }
        .adm-nav svg { width:16px; height:16px; flex-shrink:0; opacity:0.85; }
        .adm-side-foot { margin-top:auto; border-top:1px solid rgba(255,255,255,0.1); padding-top:14px; display:flex; flex-direction:column; gap:4px; font-size:0.82rem; }
        .adm-side-foot a { color:rgba(255,255,255,0.75); text-decoration:none; padding:7px 12px; border-radius:8px; }
        .adm-side-foot a:hover { background:rgba(255,255,255,0.07); color:#fff; }
        .adm-main { flex:1; padding:32px; max-width:1200px; }
        .adm-top { display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; flex-wrap:wrap; gap:12px; }
        .adm-top h1 { margin:0; font-family:'Plus Jakarta Sans',sans-serif; font-size:1.6rem; color:var(--navy); }
        .adm-btn { display:inline-flex; align-items:center; gap:6px; padding:9px 16px; border-radius:8px; border:none; font-weight:700; font-size:0.84rem; cursor:pointer; text-decoration:none; }
        .adm-btn-gold { background:var(--gold); color:var(--navy); }
        .adm-btn-navy { background:var(--navy); color:#fff; }
        .adm-btn-danger { background:#FEE2E2; color:#B91C1C; }
        .adm-btn-sm { padding:6px 11px; font-size:0.78rem; }
        .adm-stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(170px,1fr)); gap:16px; margin-bottom:28px; }
        .adm-stat { background:#fff; border:1px solid var(--border); border-radius:12px; padding:18px; }
        .adm-stat strong { display:block; font-size:1.8rem; font-family:'Plus Jakarta Sans',sans-serif; color:var(--navy); }
        .adm-stat span { font-size:0.82rem; color:#64748B; font-weight:600; }
        .adm-card { background:#fff; border:1px solid var(--border); border-radius:12px; padding:22px; margin-bottom:24px; overflow-x:auto; }
        table.adm-table { width:100%; border-collapse:collapse; font-size:0.88rem; }
        table.adm-table th, table.adm-table td { padding:11px 12px; border-bottom:1px solid var(--border); text-align:left; vertical-align:top; }
        table.adm-table th { color:#64748B; font-size:0.76rem; text-transform:uppercase; letter-spacing:0.05em; }
        .adm-badge { display:inline-block; padding:3px 8px; border-radius:6px; font-size:0.74rem; font-weight:700; }
        .adm-badge-pub { background:#DCFCE7; color:#15803D; }
        .adm-badge-draft { background:#FEF3C7; color:#92400E; }
        .adm-form { display:grid; gap:14px; }
        .adm-field label { display:block; font-size:0.8rem; font-weight:700; color:var(--navy); margin-bottom:5px; }
        .adm-field input, .adm-field textarea, .adm-field select { width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:8px; font-family:inherit; font-size:0.9rem; }
        .adm-row-2 { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
        .adm-alert { background:#DCFCE7; color:#15803D; padding:12px 16px; border-radius:8px; margin-bottom:18px; font-weight:600; font-size:0.88rem; }
        @media (max-width:860px) { body { flex-direction:column; } .adm-side { width:100%; height:auto; position:static; } .adm-row-2 { grid-template-columns:1fr; } }
    </style>
</head>
<body>
<aside class="adm-side">
    <div class="adm-brand">PIPEONTEC<small>Dynamic CMS &amp; Blog Admin</small></div>
    <ul class="adm-nav">
        <li><a href="/admin" class="<?php echo $active === 'dashboard' ? 'is-active' : ''; ?>"><?php echo pt_icon( 'gauge' ); ?> <span>Dashboard</span></a></li>
        <li><a href="/admin/blogs" class="<?php echo $active === 'blogs' ? 'is-active' : ''; ?>"><?php echo pt_icon( 'activity' ); ?> <span>Blog Posts</span></a></li>
        <li><a href="/admin/services" class="<?php echo $active === 'services' ? 'is-active' : ''; ?>"><?php echo pt_icon( 'wrench' ); ?> <span>Services</span></a></li>
        <li><a href="/admin/products" class="<?php echo $active === 'products' ? 'is-active' : ''; ?>"><?php echo pt_icon( 'cog' ); ?> <span>Products</span></a></li>
        <li><a href="/admin/faqs" class="<?php echo $active === 'faqs' ? 'is-active' : ''; ?>"><?php echo pt_icon( 'shield' ); ?> <span>FAQs &amp; Clients</span></a></li>
        <li><a href="/admin/enquiries" class="<?php echo $active === 'enquiries' ? 'is-active' : ''; ?>"><?php echo pt_icon( 'mail' ); ?> <span>Enquiries Inbox</span></a></li>
        <li><a href="/admin/settings" class="<?php echo $active === 'settings' ? 'is-active' : ''; ?>"><?php echo pt_icon( 'map' ); ?> <span>Site Settings</span></a></li>
    </ul>
    <div class="adm-side-foot">
        <a href="/" target="_blank">&larr; View Live Website</a>
        <a href="/admin/logout">Sign Out (<?php echo pt_e( $_SESSION['pt_admin_name'] ?? 'Admin' ); ?>)</a>
    </div>
</aside>
<main class="adm-main">
    <?php
}

function pt_admin_footer(): void {
    echo '</main></body></html>';
}
