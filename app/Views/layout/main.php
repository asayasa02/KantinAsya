<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Kantin Digital' ?></title>
    <style>
        /* ====== CSS RESET & BASE ====== */
        * { margin:0; padding:0; box-sizing:border-box; }

        :root {
            --green-50: #f0fdf4;
            --green-100: #dcfce7;
            --green-200: #bbf7d0;
            --green-300: #86efac;
            --green-400: #4ade80;
            --green-500: #22c55e;
            --green-600: #16a34a;
            --green-700: #15803d;
            --green-800: #166534;
            --green-900: #14532d;
            --dark: #0f172a;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
            --gray-400: #94a3b8;
            --gray-500: #64748b;
            --gray-600: #475569;
            --gray-700: #334155;
            --white: #ffffff;
            --shadow: 0 1px 3px rgba(0,0,0,.08), 0 1px 2px rgba(0,0,0,.06);
            --shadow-md: 0 4px 6px rgba(0,0,0,.07), 0 2px 4px rgba(0,0,0,.06);
            --shadow-lg: 0 10px 15px rgba(0,0,0,.1), 0 4px 6px rgba(0,0,0,.05);
            --radius: 12px;
            --radius-lg: 16px;
            --radius-full: 9999px;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--gray-50);
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
        }

        a { text-decoration:none; color:inherit; }
        img { max-width:100%; display:block; }

        /* ====== NAVBAR ====== */
        .navbar {
            background: var(--white);
            border-bottom: 1px solid var(--gray-200);
            padding: 0 24px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(12px);
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--green-700);
        }

        .nav-brand span {
            background: linear-gradient(135deg, var(--green-600), var(--green-400));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 4px;
            list-style: none;
        }

        .nav-links a {
            padding: 8px 16px;
            border-radius: var(--radius);
            font-size: .875rem;
            font-weight: 500;
            color: var(--gray-600);
            transition: all .2s;
        }

        .nav-links a:hover, .nav-links a.active {
            background: var(--green-50);
            color: var(--green-700);
        }

        .nav-links .cart-badge {
            background: var(--green-500);
            color: white;
            font-size: .7rem;
            padding: 2px 6px;
            border-radius: var(--radius-full);
            margin-left: -4px;
            font-weight: 700;
        }

        .nav-user {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav-user .user-pill {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--green-50);
            padding: 6px 14px 6px 8px;
            border-radius: var(--radius-full);
            font-size: .85rem;
            font-weight: 600;
            color: var(--green-800);
        }

        .nav-user .user-pill .avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: var(--green-500);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .75rem;
            font-weight: 700;
        }

        /* ====== CONTAINER ====== */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .container-sm {
            max-width: 640px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* ====== BUTTONS ====== */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 20px;
            border-radius: var(--radius);
            font-size: .875rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all .2s;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--green-500);
            color: white;
        }
        .btn-primary:hover {
            background: var(--green-600);
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
        }

        .btn-secondary {
            background: var(--gray-100);
            color: var(--gray-700);
        }
        .btn-secondary:hover { background: var(--gray-200); }

        .btn-danger {
            background: #fef2f2;
            color: #dc2626;
        }
        .btn-danger:hover { background: #fee2e2; }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--green-500);
            color: var(--green-600);
        }
        .btn-outline:hover {
            background: var(--green-500);
            color: white;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: .8rem;
        }

        .btn-lg {
            padding: 14px 28px;
            font-size: 1rem;
        }

        .btn-block {
            display: flex;
            width: 100%;
            justify-content: center;
        }

        /* ====== CARDS ====== */
        .card {
            background: var(--white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            overflow: hidden;
            transition: all .3s;
        }

        .card:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-2px);
        }

        .card-body { padding: 20px; }

        .card-img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            background: var(--green-100);
        }

        /* ====== PRODUCT GRID ====== */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 20px;
        }

        .product-card .card-img-wrap {
            position: relative;
            height: 180px;
            background: linear-gradient(135deg, var(--green-100), var(--green-50));
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .product-card .card-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-card .card-img-wrap .placeholder-img {
            font-size: 3rem;
        }

        .product-card .kategori-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: rgba(255,255,255,.9);
            backdrop-filter: blur(8px);
            padding: 4px 10px;
            border-radius: var(--radius-full);
            font-size: .7rem;
            font-weight: 700;
            color: var(--green-700);
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .product-card .product-name {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 4px;
            color: var(--dark);
        }

        .product-card .product-price {
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--green-600);
            margin-bottom: 8px;
        }

        .product-card .product-stock {
            font-size: .8rem;
            color: var(--gray-400);
        }

        .product-card .product-stock.low {
            color: #f59e0b;
        }

        .product-card .card-actions {
            display: flex;
            gap: 8px;
            margin-top: 12px;
        }

        /* ====== FORMS ====== */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: .85rem;
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 6px;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid var(--gray-200);
            border-radius: var(--radius);
            font-size: .9rem;
            transition: all .2s;
            outline: none;
            font-family: inherit;
        }

        .form-control:focus {
            border-color: var(--green-400);
            box-shadow: 0 0 0 3px rgba(34,197,94,.15);
        }

        textarea.form-control { resize: vertical; min-height: 100px; }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23475569' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 36px;
        }

        /* ====== ALERTS ====== */
        .alert {
            padding: 14px 20px;
            border-radius: var(--radius);
            margin-bottom: 20px;
            font-size: .9rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            animation: slideDown .3s ease;
        }

        @keyframes slideDown {
            from { opacity:0; transform:translateY(-8px); }
            to { opacity:1; transform:translateY(0); }
        }

        .alert-success {
            background: var(--green-50);
            color: var(--green-800);
            border: 1px solid var(--green-200);
        }

        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        /* ====== BADGES ====== */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 12px;
            border-radius: var(--radius-full);
            font-size: .75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .3px;
        }

        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-dibayar { background: #dbeafe; color: #1e40af; }
        .badge-diproses { background: #e0e7ff; color: #3730a3; }
        .badge-selesai { background: var(--green-100); color: var(--green-800); }
        .badge-dibatalkan { background: #fee2e2; color: #991b1b; }

        .badge-makanan { background: #fef3c7; color: #92400e; }
        .badge-minuman { background: #dbeafe; color: #1e40af; }
        .badge-snack { background: #fce7f3; color: #9d174d; }
        .badge-lainnya { background: var(--gray-100); color: var(--gray-600); }

        /* ====== TABLE ====== */
        .table-wrap {
            overflow-x: auto;
            border-radius: var(--radius);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px 16px;
            text-align: left;
            font-size: .875rem;
        }

        th {
            background: var(--green-50);
            font-weight: 700;
            color: var(--green-800);
            white-space: nowrap;
        }

        tr { border-bottom: 1px solid var(--gray-100); }
        tr:hover { background: var(--gray-50); }

        /* ====== HERO ====== */
        .hero {
            background: linear-gradient(135deg, var(--green-600) 0%, var(--green-400) 50%, #a7f3d0 100%);
            padding: 60px 24px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 400px;
            height: 400px;
            background: rgba(255,255,255,.08);
            border-radius: 50%;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 300px;
            height: 300px;
            background: rgba(255,255,255,.06);
            border-radius: 50%;
        }

        .hero h1 {
            font-size: 2.5rem;
            font-weight: 900;
            margin-bottom: 12px;
            position: relative;
            z-index: 1;
        }

        .hero p {
            font-size: 1.1rem;
            opacity: .9;
            max-width: 500px;
            margin: 0 auto 24px;
            position: relative;
            z-index: 1;
        }

        /* ====== CATEGORY FILTER ====== */
        .kategori-filter {
            display: flex;
            gap: 8px;
            padding: 20px 0;
            flex-wrap: wrap;
        }

        .kategori-filter a {
            padding: 8px 18px;
            border-radius: var(--radius-full);
            font-size: .85rem;
            font-weight: 600;
            background: var(--white);
            color: var(--gray-600);
            border: 2px solid var(--gray-200);
            transition: all .2s;
        }

        .kategori-filter a:hover, .kategori-filter a.active {
            background: var(--green-500);
            color: white;
            border-color: var(--green-500);
        }

        /* ====== CART TABLE ====== */
        .cart-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 0;
            border-bottom: 1px solid var(--gray-100);
        }

        .cart-item-img {
            width: 72px;
            height: 72px;
            border-radius: var(--radius);
            background: var(--green-100);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
        }

        .cart-item-img img { width:100%; height:100%; object-fit:cover; }
        .cart-item-info { flex:1; }
        .cart-item-info h4 { font-size:.95rem; font-weight:700; }
        .cart-item-info .price { color:var(--green-600); font-weight:700; font-size:.9rem; }

        .qty-control {
            display: flex;
            align-items: center;
            gap: 0;
            border: 2px solid var(--gray-200);
            border-radius: var(--radius);
            overflow: hidden;
        }

        .qty-control button, .qty-control input {
            border: none;
            outline: none;
            font-size: .9rem;
            font-family: inherit;
        }

        .qty-control button {
            width: 36px;
            height: 36px;
            background: var(--gray-50);
            cursor: pointer;
            font-weight: 700;
            color: var(--gray-600);
            transition: all .2s;
        }
        .qty-control button:hover { background: var(--green-100); color:var(--green-700); }

        .qty-control input {
            width: 48px;
            text-align: center;
            font-weight: 600;
        }

        .cart-item-subtotal {
            font-weight: 800;
            font-size: 1rem;
            color: var(--dark);
            min-width: 100px;
            text-align: right;
        }

        /* ====== STAT CARDS ====== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
        }

        .stat-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            padding: 24px;
            box-shadow: var(--shadow);
        }

        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 12px;
        }

        .stat-card .stat-value {
            font-size: 2rem;
            font-weight: 900;
            color: var(--dark);
        }

        .stat-card .stat-label {
            font-size: .85rem;
            color: var(--gray-500);
            font-weight: 500;
        }

        /* ====== SECTION HEADERS ====== */
        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .section-header h2 {
            font-size: 1.5rem;
            font-weight: 800;
        }

        /* ====== AUTH PAGES ====== */
        .auth-wrapper {
            min-height: calc(100vh - 64px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
            background: linear-gradient(135deg, var(--green-50) 0%, var(--white) 100%);
        }

        .auth-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            padding: 40px;
            width: 100%;
            max-width: 440px;
        }

        .auth-card h1 {
            font-size: 1.75rem;
            font-weight: 900;
            text-align: center;
            margin-bottom: 8px;
        }

        .auth-card .subtitle {
            text-align: center;
            color: var(--gray-500);
            margin-bottom: 32px;
            font-size: .9rem;
        }

        .auth-card .auth-footer {
            text-align: center;
            margin-top: 24px;
            font-size: .875rem;
            color: var(--gray-500);
        }

        .auth-card .auth-footer a {
            color: var(--green-600);
            font-weight: 600;
        }

        /* ====== ROLE SELECT ====== */
        .role-select {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .role-option {
            position: relative;
        }

        .role-option input[type="radio"] {
            position: absolute;
            opacity: 0;
        }

        .role-option label {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            padding: 16px;
            border: 2px solid var(--gray-200);
            border-radius: var(--radius);
            cursor: pointer;
            transition: all .2s;
            text-align: center;
        }

        .role-option label .role-icon { font-size: 1.5rem; }
        .role-option label .role-name { font-size: .85rem; font-weight: 700; }

        .role-option input:checked + label {
            border-color: var(--green-500);
            background: var(--green-50);
            color: var(--green-700);
        }

        /* ====== FOOTER ====== */
        .footer {
            background: var(--white);
            border-top: 1px solid var(--gray-200);
            padding: 24px;
            text-align: center;
            color: var(--gray-400);
            font-size: .85rem;
            margin-top: 60px;
        }

        /* ====== ORDER TIMELINE ====== */
        .status-flow {
            display: flex;
            gap: 4px;
            align-items: center;
            flex-wrap: wrap;
        }

        .status-step {
            padding: 6px 14px;
            border-radius: var(--radius-full);
            font-size: .75rem;
            font-weight: 700;
            background: var(--gray-100);
            color: var(--gray-400);
        }

        .status-step.active {
            background: var(--green-500);
            color: white;
        }

        .status-step.passed {
            background: var(--green-100);
            color: var(--green-700);
        }

        .status-arrow {
            color: var(--gray-300);
            font-size: .7rem;
        }

        /* ====== EMPTY STATE ====== */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--gray-400);
        }

        .empty-state .empty-icon { font-size: 4rem; margin-bottom: 16px; }
        .empty-state h3 { font-size: 1.25rem; color: var(--gray-600); margin-bottom: 8px; }
        .empty-state p { margin-bottom: 20px; }

        /* ====== RESPONSIVE ====== */
        @media (max-width: 768px) {
            .hero h1 { font-size: 1.75rem; }
            .product-grid { grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); }
            .stats-grid { grid-template-columns: 1fr 1fr; }
            .navbar { padding: 0 16px; }
            .nav-links { display: none; }
            .cart-item { flex-wrap: wrap; }
            .cart-item-subtotal { min-width: auto; }
        }

        /* ====== PAGE SPACING ====== */
        .page-content {
            padding: 32px 0;
        }

        /* ====== CHECKOUT SUMMARY ====== */
        .summary-card {
            background: var(--green-50);
            border: 2px solid var(--green-200);
            border-radius: var(--radius-lg);
            padding: 24px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: .9rem;
        }

        .summary-row.total {
            border-top: 2px solid var(--green-300);
            margin-top: 8px;
            padding-top: 16px;
            font-size: 1.2rem;
            font-weight: 900;
            color: var(--green-700);
        }

        /* ====== MISC ====== */
        .divider { border: none; border-top: 1px solid var(--gray-200); margin: 24px 0; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-green { color: var(--green-600); }
        .text-gray { color: var(--gray-500); }
        .text-sm { font-size: .85rem; }
        .font-bold { font-weight: 700; }
        .mt-2 { margin-top: 8px; }
        .mt-4 { margin-top: 16px; }
        .mt-6 { margin-top: 24px; }
        .mb-4 { margin-bottom: 16px; }
        .mb-6 { margin-bottom: 24px; }
        .gap-2 { gap: 8px; }
        .flex { display: flex; }
        .flex-between { display:flex; justify-content:space-between; align-items:center; }
        .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:20px; }

        @media(max-width:768px) { .grid-2 { grid-template-columns:1fr; } }
    </style>
</head>
<body>

<!-- ====== NAVBAR ====== -->
<nav class="navbar">
    <a href="/" class="nav-brand">
        🍔 <span>KantinAsya</span>
    </a>

    <ul class="nav-links">
        <li><a href="/" class="<?= uri_string() === '' ? 'active' : '' ?>">Beranda</a></li>
        <li><a href="/menu" class="<?= str_starts_with(uri_string(), 'menu') ? 'active' : '' ?>">Menu</a></li>
        <?php if (session()->get('isLoggedIn')): ?>
            <?php if (session()->get('user_role') === 'siswa'): ?>
                <li>
                    <a href="/cart" class="<?= uri_string() === 'cart' ? 'active' : '' ?>">
                        🛒 Keranjang
                        <?php
                            $cartModel = new \App\Models\CartModel();
                            $cartCount = $cartModel->countItems(session()->get('user_id'));
                            if ($cartCount > 0):
                        ?>
                            <span class="cart-badge"><?= $cartCount ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li><a href="/orders" class="<?= str_starts_with(uri_string(), 'order') ? 'active' : '' ?>">Pesanan</a></li>
            <?php elseif (session()->get('user_role') === 'penjual'): ?>
                <li><a href="/seller" class="<?= uri_string() === 'seller' ? 'active' : '' ?>">Dashboard</a></li>
                <li><a href="/seller/products" class="<?= str_starts_with(uri_string(), 'seller/product') ? 'active' : '' ?>">Produk</a></li>
                <li><a href="/seller/orders" class="<?= str_starts_with(uri_string(), 'seller/order') ? 'active' : '' ?>">Pesanan</a></li>
            <?php endif; ?>
        <?php endif; ?>
    </ul>

    <div class="nav-user">
        <?php if (session()->get('isLoggedIn')): ?>
            <div class="user-pill">
                <div class="avatar"><?= strtoupper(substr(session()->get('user_name'), 0, 1)) ?></div>
                <?= esc(session()->get('user_name')) ?>
            </div>
            <a href="/logout" class="btn btn-sm btn-secondary">Logout</a>
        <?php else: ?>
            <a href="/login" class="btn btn-sm btn-outline">Login</a>
            <a href="/register" class="btn btn-sm btn-primary">Daftar</a>
        <?php endif; ?>
    </div>
</nav>

<!-- ====== ALERTS ====== -->
<div class="container" style="margin-top:16px;">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-error">
            <ul style="margin:0;padding-left:16px;">
                <?php foreach (session()->getFlashdata('errors') as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
</div>

<!-- ====== CONTENT ====== -->
<?= $this->renderSection('content') ?>

<!-- ====== FOOTER ====== -->
<footer class="footer">
    <p>🍔 KantinAsya Digital &copy; <?= date('Y') ?> — Dibuat dengan 💚 untuk siswa</p>
</footer>

</body>
</html>