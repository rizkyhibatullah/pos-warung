<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Warung</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background-color: #f8f9fc;
        font-family: 'Inter', sans-serif;
    }

    .sidebar {
        height: 100vh;
        position: fixed;
        width: 250px;
        background: #212529;
        color: #fff;
        padding-top: 1rem;
    }

    .sidebar a {
        color: #adb5bd;
        text-decoration: none;
        display: block;
        padding: 10px 20px;
        border-radius: 5px;
        transition: all 0.3s ease;
    }

    .sidebar a:hover,
    .sidebar a.active {
        background-color: #495057;
        color: #fff;
    }

    .content {
        margin-left: 250px;
        padding: 2rem;
    }

    .navbar {
        background: #fff;
        border-bottom: 1px solid #dee2e6;
    }

    .navbar-brand {
        color: #0d6efd !important;
        font-weight: 600;
    }

    .card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
    }
    </style>
</head>

<body>
    <div class="sidebar">
        <h4 class="text-center mb-4">💼 POS Warung</h4>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">🏠
            Dashboard</a>
        <a href="{{ route('pos.index') }}" class="{{ request()->routeIs('pos.index') ? 'active' : '' }}">🧾 Kasir</a>
        <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">📦
            Produk</a>
        <a href="{{ route('transactions.index') }}"
            class="{{ request()->routeIs('transactions.*') ? 'active' : '' }}">💳 Transaksi</a>
        <a class="nav-link" href="{{ route('debt.index') }}">💸 Daftar Utang</a>
        <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">📊
            Laporan</a>
    </div>

    <div class="content">
        <nav class="navbar navbar-expand navbar-light bg-white shadow-sm mb-4 rounded">
            <div class="container-fluid">
                <span class="navbar-brand mb-0 h5">Sistem Kasir Modern</span>
                <div class="d-flex">
                    <span class="text-muted small">v1.0</span>
                </div>
            </div>
        </nav>

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>