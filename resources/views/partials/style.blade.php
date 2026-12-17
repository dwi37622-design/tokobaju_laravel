<style>
    * { margin:0; padding:0; box-sizing:border-box; font-family: Arial, sans-serif; }
    body { background:#f8f8f8; color:#333; }
    a { color:#d16b85; }
    nav.top { background:#fff; padding:14px 6%; display:flex; justify-content:space-between; align-items:center; box-shadow:0 2px 10px #ddd; flex-wrap:wrap; gap:10px; }
    nav.top .logo { font-size:22px; font-weight:bold; color:#d16b85; text-decoration:none; }
    nav.top .menu { display:flex; align-items:center; flex-wrap:wrap; gap:6px 18px; }
    nav.top .menu a { text-decoration:none; color:#333; font-weight:bold; font-size:14px; }
    nav.top .menu a.active { color:#d16b85; }
    nav.top .who { font-size:12px; color:#777; }
    .role-badge { background:#633b49; color:#fff; padding:2px 8px; border-radius:20px; font-size:11px; }
    .wrap { padding:30px 6%; }
    .wrap > h1, .page-title { color:#633b49; margin-bottom:18px; font-size:26px; }
    .card-box { background:#fff; border-radius:12px; box-shadow:0 3px 12px #ddd; padding:22px; margin-bottom:22px; }
    .stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(190px,1fr)); gap:16px; margin-bottom:22px; }
    .stat { background:#fff; border-radius:12px; box-shadow:0 3px 12px #ddd; padding:18px; }
    .stat small { color:#777; display:block; margin-bottom:6px; }
    .stat b { font-size:24px; color:#633b49; }
    .btn { display:inline-block; background:#d16b85; color:#fff; padding:9px 18px; border:0; border-radius:8px; text-decoration:none; cursor:pointer; font-size:14px; }
    .btn:hover { opacity:.9; }
    .btn.sec { background:#633b49; }
    .btn.danger { background:#c0392b; }
    .btn.light { background:#eee; color:#333; }
    .btn.sm { padding:5px 11px; font-size:12px; }
    .btn.block { display:block; width:100%; text-align:center; }
    table { width:100%; border-collapse:collapse; background:#fff; }
    th, td { padding:10px 12px; text-align:left; border-bottom:1px solid #eee; font-size:14px; vertical-align:middle; }
    th { background:#fce8ed; color:#633b49; }
    .table-scroll { overflow-x:auto; border-radius:12px; box-shadow:0 3px 12px #ddd; background:#fff; margin-bottom:18px; }
    .inline { display:inline; }
    .form-group { margin-bottom:15px; }
    label { display:block; font-weight:bold; margin-bottom:5px; font-size:14px; }
    input[type=text], input[type=email], input[type=password], input[type=number], input[type=url], select, textarea {
        width:100%; padding:10px 12px; border:1px solid #ccc; border-radius:8px; font-size:14px; }
    input:focus, select:focus, textarea:focus { outline:2px solid #f5cbd6; border-color:#d16b85; }
    .check { display:flex; align-items:flex-start; gap:8px; font-weight:normal; }
    .check input { margin-top:3px; }
    .err { color:#c0392b; font-size:13px; margin-top:4px; }
    .alert { padding:12px 16px; border-radius:8px; margin-bottom:16px; font-size:14px; }
    .alert.success { background:#e6f6ea; color:#1e7a3a; }
    .alert.error { background:#fdeaea; color:#a12a1f; }
    .alert.warning { background:#fff4dc; color:#8a5a00; }
    .badge { display:inline-block; padding:2px 9px; border-radius:20px; font-size:12px; background:#eee; }
    .badge.green { background:#e6f6ea; color:#1e7a3a; }
    .badge.red { background:#fdeaea; color:#a12a1f; }
    .badge.yellow { background:#fff4dc; color:#8a5a00; }
    .badge.blue { background:#e5f0ff; color:#1d4f9c; }
    .products { display:grid; grid-template-columns:repeat(auto-fill,minmax(220px,1fr)); gap:22px; }
    .product { background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 3px 12px #ddd; text-align:center; padding-bottom:16px; }
    .product img { width:100%; height:210px; object-fit:cover; background:#f0e3e7; }
    .product h3 { margin:12px 10px 6px; font-size:16px; }
    .price { color:#d16b85; font-weight:bold; margin-bottom:8px; }
    .muted { color:#777; font-size:13px; }
    .row-actions { display:flex; gap:6px; flex-wrap:wrap; }
    .toolbar { display:flex; justify-content:space-between; gap:10px; flex-wrap:wrap; margin-bottom:16px; align-items:center; }
    .toolbar form { display:flex; gap:8px; flex-wrap:wrap; }
    .toolbar input, .toolbar select { width:auto; }
    .pagination { display:flex; gap:6px; flex-wrap:wrap; margin-top:14px; }
    .pagination a, .pagination span { padding:6px 11px; background:#fff; border-radius:6px; box-shadow:0 1px 4px #ddd; text-decoration:none; font-size:13px; }
    .pagination .cur { background:#d16b85; color:#fff; }
    footer.site { background:#633b49; color:#fff; text-align:center; padding:18px; margin-top:30px; font-size:13px; }
    footer.site a { color:#f5cbd6; }
    /* halaman tamu (login, register, OTP, legal) */
    body.guest { background:linear-gradient(120deg,#f5cbd6,#fce8ed); min-height:100vh; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:24px; }
    .auth-box { background:#fff; width:100%; max-width:430px; padding:30px; border-radius:14px; box-shadow:0 8px 28px rgba(99,59,73,.18); }
    .auth-box.wide { max-width:760px; }
    .auth-box h1 { color:#633b49; margin-bottom:6px; font-size:24px; }
    .auth-box .sub { color:#777; font-size:14px; margin-bottom:20px; }
    .robot { border:1px solid #ccc; border-radius:8px; padding:12px 14px; background:#fafafa; }
    .small-note { font-size:12.5px; color:#666; margin-top:14px; line-height:1.5; }
    .otp-input { text-align:center; font-size:26px !important; letter-spacing:10px; }
    .timer { font-weight:bold; color:#d16b85; }
    .legal h2 { color:#633b49; margin:18px 0 6px; font-size:17px; }
    .legal p, .legal li { font-size:14px; line-height:1.6; margin-bottom:6px; }
    .legal ul { margin-left:20px; }
    @media (max-width:600px) { nav.top { flex-direction:column; } }
</style>
