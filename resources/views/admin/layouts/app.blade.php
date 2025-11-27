<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --harvard-crimson: #A51C30;
            --harvard-crimson-dark: #8B1628;
            --harvard-gray: #6c757d;
            --harvard-black: #1a1a1a;
            --harvard-white: #ffffff;
            --transition: 0.3s ease;
        }

        body {
            display: flex;
            min-height: 100vh;
            background: #f5f5f5;
            font-family: 'Inter', sans-serif;
            color: var(--harvard-black);
        }

        a {
            color: inherit;
        }

        .sidebar {
            width: 280px;
            background: var(--harvard-white);
            box-shadow: 2px 0 15px rgba(0, 0, 0, 0.05);
            padding: 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            border-right: 1px solid #e9ecef;
            z-index: 1000;
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: var(--harvard-crimson);
            border-radius: 10px;
        }

        .logo {
            padding: 35px 25px;
            display: flex;
            flex-direction: column;
            align-items: center;
            border-bottom: 1px solid #e9ecef;
            text-align: center;
            background: var(--harvard-white);
        }

        .logo img {
            width: 60px;
            height: 60px;
            margin-bottom: 15px;
            filter: drop-shadow(0 5px 15px rgba(165, 28, 48, 0.3));
        }

        .logo h2 {
            margin: 0;
            color: var(--harvard-crimson);
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            text-shadow: 0 2px 10px rgba(165, 28, 48, 0.3);
        }

        .logo .text-muted {
            font-size: 0.85rem;
            color: var(--harvard-gray);
            letter-spacing: 2px;
        }

        .nav-menu {
            padding: 25px 15px;
        }

        .nav-menu h3 {
            color: var(--harvard-gray);
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin: 25px 10px 12px;
            font-weight: 700;
        }

        .nav-menu a {
            display: flex;
            align-items: center;
            padding: 14px 18px;
            color: var(--harvard-black);
            text-decoration: none;
            border-radius: 12px;
            margin-bottom: 8px;
            transition: var(--transition);
            font-size: 0.95rem;
            font-weight: 500;
            gap: 12px;
            position: relative;
            overflow: hidden;
        }

        .nav-menu a::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 3px;
            background: var(--harvard-crimson);
            transform: scaleY(0);
            transition: var(--transition);
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            background: rgba(165, 28, 48, 0.1);
            color: var(--harvard-crimson);
            transform: translateX(3px);
        }

        .nav-menu a:hover::before,
        .nav-menu a.active::before {
            transform: scaleY(1);
        }

        .nav-menu a i {
            width: 22px;
            text-align: center;
            font-size: 1.1rem;
        }

        .main {
            flex: 1;
            margin-left: 280px;
            padding: 30px;
            transition: var(--transition);
        }

        .card-shadow {
            background: var(--harvard-white);
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="logo">
            <img src="{{ asset('images/logo harvard.png') }}" alt="Harvard Logo">
            <h2>Harvard</h2>
            <div class="text-muted" style="font-size:.85rem">Admin Portal</div>
        </div>
        <nav class="nav-menu">
            <h3>Main Menu</h3>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.manajemen-foto') }}" class="{{ request()->routeIs('admin.manajemen-foto') ? 'active' : '' }}">
                <i class="fas fa-images"></i> <span>Manajemen Foto</span>
            </a>
            <a href="{{ route('admin.manajemen-kategori') }}" class="{{ request()->routeIs('admin.manajemen-kategori') ? 'active' : '' }}">
                <i class="fas fa-folder-open"></i> <span>Manajemen Kategori</span>
            </a>
            <a href="{{ route('admin.pengaturan') }}" class="{{ request()->routeIs('admin.pengaturan') ? 'active' : '' }}">
                <i class="fas fa-cog"></i> <span>Pengaturan</span>
            </a>

            <h3>Akun</h3>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i> <span>Keluar</span>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
        </nav>
    </aside>

    <main class="main">
        @yield('content')
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
</body>
</html>
