<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Enterprise SaaS POS</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Google Fonts: Outfit -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-primary: #090d16;
            --bg-secondary: #121824;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --accent-color: #6366f1;
            --accent-hover: #4f46e5;
            --glass-bg: rgba(18, 24, 36, 0.7);
            --glass-border: rgba(255, 255, 255, 0.05);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: radial-gradient(circle at 10% 20%, rgba(99, 102, 241, 0.15) 0%, rgba(9, 13, 22, 1) 90.2%);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .login-container {
            width: 100%;
            max-width: 900px;
            display: flex;
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
            animation: slideUp 0.5s ease forwards;
        }

        .login-info-panel {
            flex: 1.2;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.8), rgba(139, 92, 246, 0.8));
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: #ffffff;
            position: relative;
        }

        .login-info-panel::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 100 100'%3E%3Cg fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M50 50c0-5.523 4.477-10 10-10s10 4.477 10 10-4.477 10-10 10c0 5.523-4.477 10-10 10s-10-4.477-10-10 4.477-10 10-10zM10 10a9 9 0 0 1 9-9h62a9 9 0 0 1 9 9v80a9 9 0 0 1-9 9H19a9 9 0 0 1-9-9V10zm10 8h60v64H20V18zm30 56a6 6 0 1 1 0-12 6 6 0 0 1 0 12z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            opacity: 0.1;
        }

        .login-form-panel {
            flex: 1;
            padding: 3rem;
            background-color: var(--bg-secondary);
        }

        .brand-name {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-control {
            background-color: var(--bg-primary);
            border: 1px solid var(--glass-border);
            color: var(--text-main);
            border-radius: 12px;
            padding: 0.8rem 1.2rem;
        }

        .form-control:focus {
            background-color: var(--bg-primary);
            color: var(--text-main);
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.25rem rgba(99, 102, 241, 0.25);
        }

        .btn-primary {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
            border-radius: 12px;
            padding: 0.8rem 1.5rem;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background-color: var(--accent-hover);
            border-color: var(--accent-hover);
            transform: translateY(-1px);
        }

        /* Demo credentials card */
        .demo-creds {
            background: rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            padding: 1rem;
            font-size: 0.85rem;
        }

        .demo-badge {
            cursor: pointer;
            transition: all 0.2s;
        }

        .demo-badge:hover {
            background-color: #ffffff !important;
            color: var(--accent-color) !important;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
            }
            .login-info-panel {
                padding: 2rem;
            }
            .login-form-panel {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <!-- Information Panel -->
        <div class="login-info-panel">
            <div>
                <div class="brand-name">
                    <i class="bi bi-shop-window"></i>
                    <span>Enterprise POS</span>
                </div>
                <p class="text-white-50">Enterprise multi-tenant retail management system.</p>
            </div>

            <!-- Demo helper card -->
            <div class="demo-creds my-4">
                <div class="fw-bold mb-2"><i class="bi bi-info-circle-fill me-1"></i> Demo Sandbox Accounts</div>
                <div class="text-white-50 mb-2">Click to auto-fill credentials:</div>
                
                @if(tenant())
                    <!-- Tenant Credentials helper -->
                    <div class="d-flex flex-column gap-1">
                        <span class="badge bg-secondary p-2 text-start demo-badge" onclick="fillCreds('headoffice@{{ tenant(\'id\') }}.com')">
                            <strong>HO Admin:</strong> headoffice@{{ tenant('id') }}.com
                        </span>
                        <span class="badge bg-secondary p-2 text-start demo-badge" onclick="fillCreds('manager.chandigarh@{{ tenant(\'id\') }}.com')">
                            <strong>Chandigarh Manager:</strong> manager.chandigarh@{{ tenant('id') }}.com
                        </span>
                        <span class="badge bg-secondary p-2 text-start demo-badge" onclick="fillCreds('cashier.chandigarh@{{ tenant(\'id\') }}.com')">
                            <strong>Chandigarh Cashier:</strong> cashier.chandigarh@{{ tenant('id') }}.com
                        </span>
                    </div>
                @else
                    <!-- Central Super Admin Credentials -->
                    <div class="d-flex flex-column gap-1">
                        <span class="badge bg-warning text-dark p-2 text-start demo-badge" onclick="fillCreds('superadmin@pos.com')">
                            <strong>Super Admin:</strong> superadmin@pos.com
                        </span>
                    </div>
                @endif
            </div>

            <div>
                <small class="text-white-50">Current Context: 
                    @if(tenant())
                        <strong class="text-white">{{ tenant('company_name') }} (Tenant)</strong>
                    @else
                        <strong class="text-white">Central Admin Panel</strong>
                    @endif
                </small>
            </div>
        </div>

        <!-- Form Panel -->
        <div class="login-form-panel">
            <h3 class="fw-bold mb-1">Welcome Back</h3>
            <p class="text-muted mb-4">Please log in to your account.</p>

            <!-- Alerts -->
            @if ($errors->any())
                <div class="alert alert-danger p-2" style="font-size: 0.85rem;">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autofocus>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>

                <!-- Remember me -->
                <div class="mb-4 form-check">
                    <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
                    <label class="form-check-label text-muted" for="remember_me">Remember me</label>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2.5">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
                </button>
            </form>
        </div>
    </div>

    <script>
        function fillCreds(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = 'password';
        }
    </script>
</body>
</html>
