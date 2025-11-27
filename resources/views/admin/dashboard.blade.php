<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Harvard University</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --harvard-crimson: #A51C30;
            --harvard-crimson-dark: #8c1628;
            --harvard-crimson-light: #d62d45;
            --harvard-black: #0a0a0a;
            --harvard-gray: #6c757d;
            --harvard-light: #f8f9fa;
            --harvard-bg: #f5f5f5;
            --harvard-card: #ffffff;
            --harvard-card-hover: #f0f0f0;
            --harvard-text: #1a1a1a;
            --harvard-text-light: #6c757d;
            --border-color: rgba(0, 0, 0, 0.06);
            --box-shadow: 0 10px 40px rgba(0, 0, 0, 0.06);
            --transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--harvard-bg);
            color: var(--harvard-text);
            min-height: 100vh;
            display: flex;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 280px;
            background: #ffffff;
            box-shadow: 2px 0 15px rgba(0, 0, 0, 0.05);
            padding: 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: var(--transition);
            z-index: 1000;
            border-right: 1px solid #e9ecef;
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
            background: #ffffff;
        }

        .logo img {
            width: 60px;
            height: 60px;
            margin-bottom: 15px;
            filter: drop-shadow(0 5px 15px rgba(165, 28, 48, 0.3));
        }

        .logo h2 {
            color: var(--harvard-crimson);
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            font-weight: 800;
            margin: 0;
            letter-spacing: 1px;
            text-shadow: 0 2px 10px rgba(165, 28, 48, 0.3);
        }

        .logo p {
            color: var(--harvard-gray);
            font-size: 0.85rem;
            margin-top: 5px;
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .nav-menu {
            padding: 25px 15px;
        }

        .nav-menu h3 {
            color: var(--harvard-gray);
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin: 25px 0 12px 15px;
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
            transform: translateX(5px);
        }

        .nav-menu a:hover::before,
        .nav-menu a.active::before {
            transform: scaleY(1);
        }

        .nav-menu a i {
            margin-right: 15px;
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 30px;
            transition: var(--transition);
        }

        /* Top Bar Styles */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: transparent;
            padding: 20px 30px;
            border-radius: 16px;
            box-shadow: none;
            margin-bottom: 30px;
            border: none;
        }

        .welcome-section h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.4rem;
            font-weight: 700;
            color: var(--harvard-crimson);
            margin-bottom: 5px;
        }

        .welcome-section p {
            color: var(--harvard-gray);
            font-size: 0.9rem;
        }

        .search-bar {
            position: relative;
            width: 380px;
        }

        .search-bar i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--harvard-text-light);
            font-size: 1rem;
        }

        .search-bar input {
            width: 100%;
            padding: 14px 20px 14px 50px;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            font-size: 0.9rem;
            outline: none;
            transition: var(--transition);
            background: var(--harvard-light);
            color: var(--harvard-black);
        }

        .search-bar input::placeholder {
            color: var(--harvard-text-light);
        }

        .search-bar input:focus {
            border-color: var(--harvard-crimson);
            box-shadow: 0 0 0 4px rgba(165, 28, 48, 0.1);
            background: rgba(255, 255, 255, 0.05);
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .notification-icon {
            position: relative;
            color: var(--harvard-text-light);
            font-size: 1.3rem;
            cursor: pointer;
            padding: 12px;
            border-radius: 12px;
            transition: var(--transition);
            background: rgba(255, 255, 255, 0.03);
        }

        .notification-icon:hover {
            background: rgba(165, 28, 48, 0.15);
            color: var(--harvard-crimson);
            transform: translateY(-2px);
        }

        .notification-badge {
            position: absolute;
            top: 6px;
            right: 6px;
            background: linear-gradient(135deg, var(--harvard-crimson) 0%, var(--harvard-crimson-dark) 100%);
            color: white;
            border-radius: 50%;
            min-width: 20px;
            height: 20px;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            box-shadow: 0 2px 10px rgba(165, 28, 48, 0.5);
        }

        .user-profile {
            display: flex;
            align-items: center;
            cursor: pointer;
            padding: 8px 15px 8px 8px;
            border-radius: 30px;
            transition: var(--transition);
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border-color);
        }

        .user-profile:hover {
            background: rgba(165, 28, 48, 0.15);
            border-color: var(--harvard-crimson);
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(165, 28, 48, 0.2);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--harvard-crimson) 0%, var(--harvard-crimson-dark) 100%);
            margin-right: 12px;
            overflow: hidden;
            border: 2px solid rgba(165, 28, 48, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1rem;
            color: white;
            box-shadow: 0 4px 15px rgba(165, 28, 48, 0.3);
        }

        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .user-info h4 {
            font-size: 0.95rem;
            font-weight: 600;
            margin: 0;
            color: var(--harvard-text);
        }

        .user-info p {
            font-size: 0.75rem;
            color: var(--harvard-text-light);
            margin: 2px 0 0 0;
        }

        .dropdown-arrow {
            margin-left: 10px;
            color: var(--harvard-text-light);
            font-size: 0.7rem;
            transition: var(--transition);
        }

        /* Dashboard Cards */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .card {
            background: #ffffff;
            border-radius: 20px;
            padding: 28px;
            box-shadow: var(--box-shadow);
            border: 1px solid #e9ecef;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--harvard-crimson) 0%, transparent 100%);
            opacity: 0;
            transition: var(--transition);
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 60px rgba(165, 28, 48, 0.25);
            border-color: var(--harvard-crimson);
        }

        .card:hover::before {
            opacity: 1;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .card-title {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--harvard-text-light);
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .card-icon {
            width: 55px;
            height: 55px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            position: relative;
        }

        .card-icon::before {
            content: '';
            position: absolute;
            inset: -2px;
            border-radius: 14px;
            padding: 2px;
            background: linear-gradient(135deg, rgba(255,255,255,0.2), transparent);
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
        }

        .card-icon.photos {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .card-icon.categories {
            background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
        }

        .card-icon.admins {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
        }

        .card-icon.activity {
            background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
        }

        .card-value {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--harvard-crimson);
            margin: 15px 0 8px;
            font-family: 'Inter', sans-serif;
        }

        .card-label {
            font-size: 0.85rem;
            color: var(--harvard-gray);
            font-weight: 500;
        }

        .card-footer {
            display: flex;
            align-items: center;
            font-size: 0.8rem;
            font-weight: 600;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid var(--border-color);
        }

        .card-footer.up {
            color: #10b981;
        }

        .card-footer.down {
            color: #ef4444;
        }

        .card-footer i {
            margin-right: 6px;
            font-size: 0.75rem;
        }

        /* Recent Activity Section */
        .recent-activity {
            background: #ffffff;
            border-radius: 20px;
            padding: 30px;
            box-shadow: var(--box-shadow);
            border: 1px solid #e9ecef;
            margin-top: 25px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border-color);
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--harvard-text);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title i {
            color: var(--harvard-crimson);
            font-size: 1.3rem;
        }

        .view-all {
            color: var(--harvard-crimson);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            transition: var(--transition);
        }

        .view-all:hover {
            background: rgba(165, 28, 48, 0.15);
            border-color: var(--harvard-crimson);
            transform: translateX(5px);
        }

        .view-all i {
            font-size: 0.8rem;
            transition: var(--transition);
        }

        .view-all:hover i {
            transform: translateX(3px);
        }

        .activity-item {
            display: flex;
            align-items: center;
            padding: 18px 0;
            border-bottom: 1px solid var(--border-color);
            transition: var(--transition);
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-item:hover {
            background: rgba(165, 28, 48, 0.05);
            margin: 0 -15px;
            padding: 18px 15px;
            border-radius: 12px;
        }

        .activity-icon {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            background: rgba(165, 28, 48, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 18px;
            color: var(--harvard-crimson);
            font-size: 1.2rem;
            border: 1px solid var(--border-color);
            flex-shrink: 0;
        }

        .activity-info {
            flex: 1;
        }

        .activity-info h4 {
            font-size: 0.95rem;
            font-weight: 600;
            margin-bottom: 6px;
            color: var(--harvard-text);
        }

        .activity-info p {
            font-size: 0.85rem;
            color: var(--harvard-text-light);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .activity-info p i {
            font-size: 0.5rem;
            color: var(--harvard-gray);
        }

        .activity-time {
            font-size: 0.75rem;
            color: var(--harvard-text-light);
            background: rgba(165, 28, 48, 0.1);
            padding: 6px 14px;
            border-radius: 20px;
            font-weight: 600;
            border: 1px solid var(--border-color);
            white-space: nowrap;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: 1px solid;
        }

        .status-completed {
            background: rgba(16, 185, 129, 0.15);
            color: #10b981;
            border-color: rgba(16, 185, 129, 0.3);
        }

        .status-pending {
            background: rgba(250, 173, 20, 0.15);
            color: #faad14;
            border-color: rgba(250, 173, 20, 0.3);
        }

        .status-failed {
            background: rgba(239, 68, 68, 0.15);
            color: #ef4444;
            border-color: rgba(239, 68, 68, 0.3);
        }

        .empty-state {
            text-align: center;
            padding: 50px 20px;
        }

        .empty-state i {
            font-size: 4rem;
            color: var(--harvard-crimson);
            opacity: 0.3;
            margin-bottom: 20px;
        }

        .empty-state h4 {
            font-size: 1.2rem;
            color: var(--harvard-text);
            margin-bottom: 10px;
        }

        .empty-state p {
            color: var(--harvard-text-light);
            font-size: 0.9rem;
        }

        /* Menu Toggle for Mobile */
        .menu-toggle {
            display: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--harvard-text);
            padding: 12px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border-color);
            transition: var(--transition);
        }

        .menu-toggle:hover {
            background: rgba(165, 28, 48, 0.15);
            color: var(--harvard-crimson);
        }

        /* Responsive Styles */
        @media (max-width: 1200px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                width: 280px;
            }

            .main-content {
                margin-left: 0;
                width: 100%;
            }

            .sidebar.active {
                transform: translateX(0);
                box-shadow: 4px 0 50px rgba(165, 28, 48, 0.3);
            }

            .menu-toggle {
                display: block;
            }

            .top-bar {
                flex-wrap: wrap;
                gap: 20px;
            }

            .search-bar {
                order: 3;
                width: 100%;
            }
        }

        @media (max-width: 768px) {
            .cards {
                grid-template-columns: 1fr;
            }

            .welcome-section h1 {
                font-size: 1.4rem;
            }

            .user-menu {
                gap: 12px;
            }

            .user-info {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .main-content {
                padding: 15px;
            }

            .card {
                padding: 20px;
            }

            .recent-activity {
                padding: 20px;
            }

            .activity-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .activity-time {
                align-self: flex-end;
            }
        }

        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card, .recent-activity {
            animation: fadeInUp 0.6s ease backwards;
        }

        .card:nth-child(1) { animation-delay: 0.1s; }
        .card:nth-child(2) { animation-delay: 0.2s; }
        .card:nth-child(3) { animation-delay: 0.3s; }
        .recent-activity { animation-delay: 0.4s; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="logo">
            <img src="{{ asset('images/logo harvard.png') }}" alt="Harvard Logo">
            <h2>HARVARD</h2>
            <p>Admin Portal</p>
        </div>

        <nav class="nav-menu">
            <h3>Main Menu</h3>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.manajemen-foto') }}" class="{{ request()->routeIs('admin.manajemen-foto') ? 'active' : '' }}">
                <i class="fas fa-images"></i>
                <span>Manajemen Foto</span>
            </a>
            <a href="{{ route('admin.manajemen-kategori') }}" class="{{ request()->routeIs('admin.manajemen-kategori') ? 'active' : '' }}">
                <i class="fas fa-folder-open"></i>
                <span>Manajemen Kategori</span>
            </a>
            <a href="{{ route('admin.manajemen-post') }}" class="{{ request()->routeIs('admin.manajemen-post') ? 'active' : '' }}">
                <i class="fas fa-newspaper"></i>
                <span>Manajemen Post</span>
            </a>

            <h3>Pengaturan</h3>
            <a href="{{ route('admin.pengaturan') }}" class="{{ request()->routeIs('admin.pengaturan') ? 'active' : '' }}">
                <i class="fas fa-cog"></i>
                <span>Pengaturan Situs</span>
            </a>

            <h3>Akun</h3>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i>
                <span>Keluar</span>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <div class="menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </div>

            <div class="welcome-section">
                <h1>Welcome Admin</h1>
            </div>
        </div>

        <!-- Dashboard Cards -->
        <div class="cards">
            <div class="card">
                <div class="card-header">
                    <span class="card-title">Total Photos</span>
                    <div class="card-icon photos">
                        <i class="fas fa-images"></i>
                    </div>
                </div>
                <div class="card-value">{{ isset($totalPhotos) ? number_format($totalPhotos) : '0' }}</div>
                <div class="card-label">Photos in Gallery</div>
                <div class="card-footer up">
                    <i class="fas fa-arrow-up"></i>
                    <span>12% dari bulan lalu</span>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <span class="card-title">Categories</span>
                    <div class="card-icon categories">
                        <i class="fas fa-folder-open"></i>
                    </div>
                </div>
                <div class="card-value">{{ isset($totalCategories) ? number_format($totalCategories) : '0' }}</div>
                <div class="card-label">Active Categories</div>
                <div class="card-footer up">
                    <i class="fas fa-arrow-up"></i>
                    <span>8% dari bulan lalu</span>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <span class="card-title">Posts</span>
                    <div class="card-icon activity">
                        <i class="fas fa-newspaper"></i>
                    </div>
                </div>
                <div class="card-value">{{ isset($totalPosts) ? number_format($totalPosts) : '0' }}</div>
                <div class="card-label">Total Posts</div>
                <div class="card-footer up">
                    <i class="fas fa-arrow-up"></i>
                    <span>5% dari minggu lalu</span>
                </div>
            </div>

        </div>

        <!-- Recent Activity -->
        <div class="recent-activity">
            <div class="section-header">
                <h3 class="section-title">
                    <i class="fas fa-clock"></i>
                    Aktivitas Terbaru
                </h3>
                <a href="#" class="view-all">
                    View All
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            @forelse($recentActivities ?? [] as $activity)
                <div class="activity-item">
                    <div class="activity-icon">
                        <i class="{{ $activity['icon'] }}"></i>
                    </div>
                    <div class="activity-info">
                        <h4>{{ $activity['title'] }}</h4>
                        <p>
                            {{ $activity['description'] }}
                            <i class="fas fa-circle"></i>
                            <span class="status-badge {{ $activity['status_class'] }}">{{ $activity['status_label'] }}</span>
                        </p>
                    </div>
                    <span class="activity-time">
                        {{ optional($activity['created_at'])->diffForHumans() ?? '-' }}
                    </span>
                </div>
            @empty
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h4>Belum ada aktivitas</h4>
                    <p>Tambahkan foto atau kategori baru untuk melihat aktivitas di sini</p>
                </div>
            @endforelse
        </div>
    </div>

    <script>
        // Toggle sidebar on mobile
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');

        if (menuToggle && sidebar) {
            menuToggle.addEventListener('click', function() {
                sidebar.classList.toggle('active');
            });

            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', function(event) {
                const isClickInsideSidebar = sidebar.contains(event.target);
                const isClickOnToggle = menuToggle.contains(event.target);

                if (!isClickInsideSidebar && !isClickOnToggle && sidebar.classList.contains('active')) {
                    sidebar.classList.remove('active');
                }
            });
        }

        // Add smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Search functionality
        const searchInput = document.querySelector('.search-bar input');
        if (searchInput) {
            searchInput.addEventListener('input', function(e) {
                console.log('Searching for:', e.target.value);
                // Add your search logic here
            });
        }

        // Notification click handler
        const notificationIcon = document.querySelector('.notification-icon');
        if (notificationIcon) {
            notificationIcon.addEventListener('click', function() {
                alert('Notifications feature coming soon!');
                // Add your notification logic here
            });
        }

        // User profile dropdown
        const userProfile = document.querySelector('.user-profile');
        if (userProfile) {
            userProfile.addEventListener('click', function() {
                // Add dropdown menu logic here
                console.log('User profile clicked');
            });
        }

        // Add loading animation for cards
        window.addEventListener('load', function() {
            const cards = document.querySelectorAll('.card');
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });

        // Real-time clock (optional)
        function updateClock() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit'
            });
            const dateString = now.toLocaleDateString('id-ID', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });

            // You can add a clock element to display this
            console.log(timeString, dateString);
        }

        // Update clock every minute
        setInterval(updateClock, 60000);
        updateClock(); // Initial call
    </script>
</body>
</html>
