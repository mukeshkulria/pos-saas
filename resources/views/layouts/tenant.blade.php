<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ tenant('company_name') ?? 'SaaS POS' }} - POS System</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Google Fonts: Outfit -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-primary: #0f172a; /* Slate 900 */
            --bg-secondary: #1e293b; /* Slate 800 */
            --bg-tertiary: #334155; /* Slate 700 */
            --text-main: #f8fafc; /* Slate 50 */
            --text-muted: #94a3b8; /* Slate 400 */
            --accent-color: #6366f1; /* Indigo 500 */
            --accent-hover: #4f46e5; /* Indigo 600 */
            --glass-bg: rgba(30, 41, 59, 0.7);
            --glass-border: rgba(255, 255, 255, 0.05);
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-main);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background-color: var(--bg-secondary);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            border-right: 1px solid var(--glass-border);
            padding: 1.5rem 1rem;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }

        .brand-logo {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #a78bfa, #6366f1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
            flex-grow: 1;
        }

        .menu-item a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0.8rem 1rem;
            color: var(--text-muted);
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
        }

        .menu-item a:hover, .menu-item.active a {
            background-color: var(--accent-color);
            color: var(--text-main);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }

        .menu-item a i {
            font-size: 1.2rem;
        }

        .user-panel {
            border-top: 1px solid var(--glass-border);
            padding-top: 1rem;
            margin-top: auto;
        }

        /* Main Content Styling */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 2rem;
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        /* Header Navbar */
        .header-nav {
            background-color: var(--glass-bg);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            border: 1px solid var(--glass-border);
            padding: 1rem 1.5rem;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Glassmorphism Cards */
        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.2);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .glass-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 40px 0 rgba(0, 0, 0, 0.3);
        }

        /* Forms Styling */
        .form-control, .form-select {
            background-color: var(--bg-primary);
            border: 1px solid var(--glass-border);
            color: var(--text-main);
            border-radius: 8px;
            padding: 0.6rem 1rem;
            transition: border-color 0.2s;
        }

        .form-control:focus, .form-select:focus {
            background-color: var(--bg-primary);
            color: var(--text-main);
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.25rem rgba(99, 102, 241, 0.25);
        }

        .form-label {
            color: var(--text-muted);
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        /* Table Styling */
        .table {
            color: var(--text-main);
        }

        .table thead th {
            color: var(--text-muted);
            border-bottom: 2px solid var(--glass-border);
        }

        .table tbody td {
            vertical-align: middle;
            border-bottom: 1px solid var(--glass-border);
        }

        /* Buttons Custom */
        .btn-primary {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
            border-radius: 8px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background-color: var(--accent-hover);
            border-color: var(--accent-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(99, 102, 241, 0.3);
        }

        /* Alert Styling */
        .alert-success {
            background-color: rgba(16, 185, 129, 0.2);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #34d399;
            border-radius: 10px;
        }

        .alert-danger {
            background-color: rgba(239, 68, 68, 0.2);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #f87171;
            border-radius: 10px;
        }

        /* Micro animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fade-in {
            animation: fadeIn 0.4s ease forwards;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="brand-logo">
            <i class="bi bi-shop-window"></i>
            <span>{{ tenant('company_name') }}</span>
        </div>

        <ul class="sidebar-menu">
            <li class="menu-item {{ Request::routeIs('tenant.dashboard') ? 'active' : '' }}">
                <a href="{{ route('tenant.dashboard') }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            @if(Auth::user()->hasRole('Head Office'))
            <li class="menu-item {{ Request::routeIs('tenant.stores.*') ? 'active' : '' }}">
                <a href="{{ route('tenant.stores.index') }}">
                    <i class="bi bi-geo-alt-fill"></i>
                    <span>Stores</span>
                </a>
            </li>
            @endif

            <li class="menu-item {{ Request::routeIs('tenant.products.*') ? 'active' : '' }}">
                <a href="{{ route('tenant.products.index') }}">
                    <i class="bi bi-box-seam-fill"></i>
                    <span>Products</span>
                </a>
            </li>

            <li class="menu-item {{ Request::routeIs('tenant.inventory.index') ? 'active' : '' }}">
                <a href="{{ route('tenant.inventory.index') }}">
                    <i class="bi bi-boxes"></i>
                    <span>Stock Levels</span>
                </a>
            </li>

            @if(Auth::user()->hasAnyRole(['Head Office', 'Store Manager']))
            <li class="menu-item {{ Request::routeIs('tenant.inventory.adjust-form') ? 'active' : '' }}">
                <a href="{{ route('tenant.inventory.adjust-form') }}">
                    <i class="bi bi-sliders2"></i>
                    <span>Adjust Stock</span>
                </a>
            </li>

            <li class="menu-item {{ Request::routeIs('tenant.inventory.transfer-form') ? 'active' : '' }}">
                <a href="{{ route('tenant.inventory.transfer-form') }}">
                    <i class="bi bi-arrow-left-right"></i>
                    <span>Transfer Stock</span>
                </a>
            </li>
            @endif

            @if(Auth::user()->hasAnyRole(['Store Manager', 'Cashier']))
            <li class="menu-item {{ Request::routeIs('tenant.pos.index') ? 'active' : '' }}">
                <a href="{{ route('tenant.pos.index') }}">
                    <i class="bi bi-calculator-fill"></i>
                    <span>POS Terminal</span>
                </a>
            </li>
            @endif

            <li class="menu-item {{ Request::routeIs('tenant.pos.history') ? 'active' : '' }}">
                <a href="{{ route('tenant.pos.history') }}">
                    <i class="bi bi-receipt-cutoff"></i>
                    <span>Receipts / Sales</span>
                </a>
            </li>

            @if(Auth::user()->hasAnyRole(['Head Office', 'Store Manager']))
            <li class="menu-item {{ Request::routeIs('tenant.reports.index') ? 'active' : '' }}">
                <a href="{{ route('tenant.reports.index') }}">
                    <i class="bi bi-bar-chart-line-fill"></i>
                    <span>Reports</span>
                </a>
            </li>
            @endif
        </ul>

        <div class="user-panel">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-person-circle fs-4 text-primary"></i>
                <div class="overflow-hidden">
                    <div class="fw-semibold text-truncate">{{ Auth::user()->name }}</div>
                    <small class="text-muted d-block text-truncate">{{ Auth::user()->roles->first()?->name }}</small>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm w-100 d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="header-nav animate-fade-in">
            <h4 class="mb-0 fw-bold">
                @yield('header_title', 'Overview')
            </h4>
            <div class="d-flex align-items-center gap-3">
                @if(Auth::user()->store_id)
                    <span class="badge bg-secondary p-2 d-flex align-items-center gap-1">
                        <i class="bi bi-shop"></i>
                        <span>{{ Auth::user()->store->name }}</span>
                    </span>
                @else
                    <span class="badge bg-primary p-2 d-flex align-items-center gap-1">
                        <i class="bi bi-building"></i>
                        <span>Head Office</span>
                    </span>
                @endif
                <span class="text-muted">|</span>
                <span id="live-time" class="fw-semibold"></span>
            </div>
        </div>

        <!-- Alerts -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4 animate-fade-in" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4 animate-fade-in" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Content Area -->
        <div class="animate-fade-in">
            @yield('content')
        </div>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Update Time
        function updateTime() {
            const now = new Date();
            document.getElementById('live-time').innerText = now.toLocaleTimeString();
        }
        setInterval(updateTime, 1000);
        updateTime();
    </script>
</body>
</html>
