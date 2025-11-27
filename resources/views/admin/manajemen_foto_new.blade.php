<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Manajemen Foto – Harvard University</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Libre+Baskerville:wght@400;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --harvard-crimson: #A51C30;
            --harvard-crimson-dark: #8B1628;
            --harvard-black: #1a1a1a;
            --harvard-gray: #6c757d;
            --harvard-light: #f8f9fa;
            --harvard-ivory: #fdfdf5;
            --border-radius: 8px;
            --box-shadow: 0 2px 12px rgba(165, 28, 48, 0.08);
            --box-shadow-hover: 0 8px 24px rgba(165, 28, 48, 0.15);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .page-header::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 100%;
            height: 6px;
            background: linear-gradient(90deg, rgba(255,255,255,0.25) 0%, rgba(255,255,255,0) 100%);
        }

        .filter-toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem 1rem;
            align-items: center;
            margin-top: 1rem;
        }

        .filter-toolbar .label {
            font-weight: 600;
            color: var(--harvard-black);
            font-size: 0.9rem;
            margin-right: 0.25rem;
        }

        .category-filter {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f5f5f5;
            color: var(--harvard-black);
            min-height: 100vh;
            padding: 0;
            display: flex;
        }

        /* DASHBOARD CHROME (Sidebar + Topbar) */
        .sidebar {
            width: 280px;
            background-color: #ffffff;
            box-shadow: 2px 0 15px rgba(0, 0, 0, 0.05);
            padding: 0;
            position: fixed;
            height: 100vh;
            overflow-y: hidden;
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

        .logo img { width: 60px; height: 60px; margin-bottom: 15px; filter: drop-shadow(0 5px 15px rgba(165, 28, 48, 0.3)); }
        .logo h2 { color: var(--harvard-crimson); font-family: 'Playfair Display', serif; font-size: 1.6rem; font-weight: 800; margin: 0; letter-spacing: 1px; text-shadow: 0 2px 10px rgba(165, 28, 48, 0.3); }
        .logo p { color: var(--harvard-gray); font-size: 0.85rem; margin-top: 5px; font-weight: 500; letter-spacing: 2px; text-transform: uppercase; }

        .nav-menu { padding: 25px 15px; }

        .nav-menu h3 { color: var(--harvard-gray); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1.5px; margin: 25px 0 12px 15px; font-weight: 700; }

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

        .nav-menu a i { margin-right: 15px; width: 20px; text-align: center; font-size: 1.1rem; }

        .main-content { flex: 1; margin-left: 280px; padding: 25px; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; background-color: #fff; padding: 18px 25px; border-radius: 12px; box-shadow: var(--box-shadow); margin: 20px 0 25px; }
        .search-bar { position: relative; width: 350px; }
        .search-bar i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--harvard-gray); }
        .search-bar input { width: 100%; padding: 10px 15px 10px 45px; border: 1px solid #dee2e6; border-radius: 8px; font-size: 0.9rem; outline: none; transition: var(--transition); background-color: var(--harvard-light); }
        .search-bar input:focus { border-color: var(--harvard-crimson); box-shadow: 0 0 0 3px rgba(165,28,48,0.1); }

        /* HEADER */
        .page-header {
            background: linear-gradient(135deg, var(--harvard-crimson) 0%, var(--harvard-crimson-dark) 100%);
            padding: 2rem 2rem;
            border-radius: var(--border-radius);
            color: #fff;
            margin-bottom: 2rem;
            box-shadow: var(--box-shadow);
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            border-radius: 50%;
            transform: translate(30%, -30%);
        }

        .page-title {
            font-family: 'Libre Baskerville', serif;
            font-size: 2rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.5px;
            position: relative;
            z-index: 1;
        }

        .page-subtitle {
            font-size: 0.95rem;
            opacity: 0.9;
            margin-top: 0.5rem;
            font-weight: 400;
        }

        .breadcrumb-custom {
            --bs-breadcrumb-divider: '›';
            font-size: 0.85rem;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 1;
        }
        .breadcrumb-custom .breadcrumb-item a {
            color: #fff;
            opacity: 0.85;
            text-decoration: none;
        }
        .breadcrumb-custom .breadcrumb-item.active {
            color: #fff;
            opacity: 1;
            font-weight: 600;
        }

        .header-actions {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .btn-primary-custom {
            background: #fff;
            color: var(--harvard-crimson);
            border: 2px solid #fff;
            padding: 0.65rem 1.5rem;
            font-weight: 600;
            border-radius: 50px;
            transition: var(--transition);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .btn-primary-custom:hover {
            background: var(--harvard-crimson-dark);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        /* SEARCH AND FILTER */
        .search-filter-section {
            background: #fff;
            padding: 1.5rem;
            border-radius: var(--border-radius);
            margin-bottom: 2rem;
            box-shadow: var(--box-shadow);
        }

        .search-input-wrapper {
            position: relative;
            max-width: 460px;
            margin: 0 auto;
        }

        .search-input {
            padding-left: 3rem;
            border: 2px solid #e9ecef;
            border-radius: 50px;
            padding: 0.75rem 1.5rem 0.75rem 3rem;
            transition: var(--transition);
        }

        .search-input:focus {
            border-color: var(--harvard-crimson);
            box-shadow: 0 0 0 0.2rem rgba(165, 28, 48, 0.15);
        }

        .search-icon {
            position: absolute;
            left: 1.2rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--harvard-gray);
            pointer-events: none;
        }

        .filter-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-top: 1rem;
        }

        .filter-btn {
            background: #fff;
            border: 2px solid #e9ecef;
            color: var(--harvard-black);
            padding: 0.5rem 1.25rem;
            border-radius: 50px;
            font-size: 0.875rem;
            font-weight: 500;
            transition: var(--transition);
            cursor: pointer;
        }

        .filter-btn:hover {
            border-color: var(--harvard-crimson);
            color: var(--harvard-crimson);
        }

        .filter-btn.active {
            background: var(--harvard-crimson);
            color: #fff;
            border-color: var(--harvard-crimson);
        }

        /* PHOTO GRID */
        .photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 1.2rem;
        }

        /* PHOTO CARD */
        .photo-card {
            background: #fff;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .photo-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--box-shadow-hover);
        }

        .photo-image-wrapper {
            position: relative;
            padding-top: 56.25%;
            overflow: hidden;
            background: #f8f9fa;
        }

        .photo-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .photo-card:hover .photo-image {
            transform: scale(1.08);
        }

        .photo-chip {
            position: absolute;
            top: 0.75rem;
            left: 0.75rem;
            z-index: 3;
            background: rgba(255,255,255,0.95);
            color: var(--harvard-crimson);
            border: 1px solid rgba(165,28,48,0.25);
            padding: 0.25rem 0.6rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }

        .photo-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.5) 100%);
            opacity: 0;
            transition: var(--transition);
        }

        .photo-card:hover .photo-overlay {
            opacity: 1;
        }

        .photo-status-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            padding: 0.35rem 0.85rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            z-index: 2;
        }

        .overlay-actions {
            position: absolute;
            top: 0.75rem;
            right: 0.75rem;
            display: flex;
            gap: 0.4rem;
            z-index: 4;
        }
        .overlay-btn {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: rgba(255,255,255,0.95);
            border: 1px solid #e9ecef;
            color: var(--harvard-black);
            transition: var(--transition);
        }
        .overlay-btn:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
        .overlay-btn.edit { color: #0d6efd; border-color: rgba(13,110,253,0.35); }
        .overlay-btn.delete { color: #dc3545; border-color: rgba(220,53,69,0.35); }

        .status-published {
            background: #28a745;
            color: #fff;
        }

        .status-draft {
            background: #6c757d;
            color: #fff;
        }

        .status-archived {
            background: #ffc107;
            color: #000;
        }

        .photo-content {
            padding: 1rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .photo-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--harvard-black);
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }

        .photo-category {
            display: inline-block;
            font-size: 0.8rem;
            color: var(--harvard-crimson);
            background: rgba(165, 28, 48, 0.1);
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            margin-bottom: 0.75rem;
        }

        .photo-description {
            font-size: 0.875rem;
            color: var(--harvard-gray);
            line-height: 1.6;
            margin-bottom: 0.75rem;
            flex-grow: 1;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .photo-meta {
            display: flex;
            align-items: center;
            font-size: 0.8rem;
            color: var(--harvard-gray);
            padding-top: 0.75rem;
            border-top: 1px solid #f0f0f0;
        }

        .photo-meta i {
            margin-right: 0.5rem;
            color: var(--harvard-crimson);
        }

        .photo-actions {
            padding: 1rem 1.25rem;
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
            display: flex;
            gap: 0.5rem;
            justify-content: space-between;
        }

        .btn-action {
            flex: 1;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 500;
            transition: var(--transition);
            border: 2px solid;
        }

        .btn-view {
            background: #fff;
            color: var(--harvard-crimson);
            border-color: var(--harvard-crimson);
        }

        .btn-view:hover {
            background: var(--harvard-crimson);
            color: #fff;
        }

        .btn-edit {
            background: #fff;
            color: #0d6efd;
            border-color: #0d6efd;
        }

        .btn-edit:hover {
            background: #0d6efd;
            color: #fff;
        }

        .btn-delete {
            background: #fff;
            color: #dc3545;
            border-color: #dc3545;
        }

        .btn-delete:hover {
            background: #dc3545;
            color: #fff;
        }

        /* MODAL */
        .modal-header {
            background: linear-gradient(135deg, var(--harvard-crimson) 0%, var(--harvard-crimson-dark) 100%);
            color: #fff;
            border-bottom: none;
            padding: 1.5rem 2rem;
        }

        .modal-title {
            font-family: 'Libre Baskerville', serif;
            font-weight: 700;
            font-size: 1.5rem;
        }

        .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }

        .modal-body {
            padding: 2rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--harvard-black);
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .form-control, .form-select {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            transition: var(--transition);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--harvard-crimson);
            box-shadow: 0 0 0 0.2rem rgba(165, 28, 48, 0.15);
        }

        /* UPLOAD AREA */
        .upload-area {
            border: 3px dashed #dee2e6;
            border-radius: var(--border-radius);
            padding: 3rem 2rem;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
            background: #fafafa;
            min-height: 350px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .upload-area:hover {
            border-color: var(--harvard-crimson);
            background: rgba(165, 28, 48, 0.03);
        }

        .upload-area.dragover {
            border-color: var(--harvard-crimson);
            background: rgba(165, 28, 48, 0.08);
            transform: scale(1.02);
        }

        .upload-icon {
            font-size: 4rem;
            color: var(--harvard-crimson);
            margin-bottom: 1.5rem;
            opacity: 0.7;
        }

        .upload-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--harvard-black);
            margin-bottom: 0.5rem;
        }

        .upload-subtitle {
            color: var(--harvard-gray);
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }

        .btn-select-file {
            background: var(--harvard-crimson);
            color: #fff;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-select-file:hover {
            background: var(--harvard-crimson-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(165, 28, 48, 0.3);
        }

        .preview-image {
            max-width: 100%;
            max-height: 250px;
            border-radius: var(--border-radius);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            margin-top: 1rem;
        }

        .modal-footer {
            border-top: 1px solid #e9ecef;
            padding: 1.5rem 2rem;
        }

        .btn-modal {
            padding: 0.75rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-cancel {
            background: #fff;
            color: var(--harvard-gray);
            border: 2px solid #e9ecef;
        }

        .btn-cancel:hover {
            background: #f8f9fa;
            border-color: var(--harvard-gray);
        }

        .btn-submit {
            background: var(--harvard-crimson);
            color: #fff;
            border: 2px solid var(--harvard-crimson);
        }

        .btn-submit:hover {
            background: var(--harvard-crimson-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(165, 28, 48, 0.3);
        }

        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: #fff;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }

        .empty-icon {
            font-size: 5rem;
            color: #dee2e6;
            margin-bottom: 1.5rem;
        }

        .empty-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--harvard-black);
            margin-bottom: 0.5rem;
        }

        .empty-text {
            color: var(--harvard-gray);
            margin-bottom: 2rem;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .page-title {
                font-size: 1.5rem;
            }

            .photo-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 1rem;
            }

            .btn-primary-custom {
                width: 100%;
                margin-top: 1rem;
            }

            .photo-actions {
                flex-direction: column;
            }
        }

        /* STATS / ALERT */
        .stats-badge {
            background: #fff;
            color: var(--harvard-crimson);
            border: 2px solid rgba(255,255,255,0.8);
            padding: 0.45rem 0.9rem;
            border-radius: 999px;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .alert-harvard {
            background: #eaf4ec;
            border: 1px solid #cfe8d6;
            color: #2f6f3e;
            border-radius: 10px;
        }

        .toast-container {
            z-index: 1080;
        }

        /* LOADING STATE */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.95);
            display: none; /* Awalnya disembunyikan */
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }

        .spinner {
            width: 60px;
            height: 60px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid var(--harvard-crimson);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>

<body>

<div class="loading-overlay" id="loadingOverlay">
    <div class="spinner"></div>
</div>

<div id="toastContainer" class="toast-container position-fixed bottom-0 end-0 p-3"></div>

<!-- Sidebar -->
<div class="sidebar">
    <div class="logo">
        <img src="{{ asset('images/logo harvard.png') }}" alt="Harvard Logo">
        <h2>HARVARD</h2>
        <p>ADMIN PORTAL</p>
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

<!-- Main Content Wrapper -->
<div class="main-content">
    <div class="container py-4">

    <div class="page-header">
        <div class="row g-3 align-items-center">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-custom mb-1">
                        <li class="breadcrumb-item active" aria-current="page">Manajemen Foto</li>
                    </ol>
                </nav>
                <h1 class="page-title d-flex align-items-center">
                    <i class="fas fa-images me-2"></i>
                    Manajemen Foto
                </h1>
                <p class="page-subtitle mb-0">Harvard University – Photo Administration</p>
            </div>
            <div class="col-lg-4">
                <div class="header-actions justify-content-lg-end">
                    <span class="stats-badge" id="totalCountBadge"><i class="fas fa-images me-1"></i>Total: {{ $fotos->count() }} foto</span>
                    <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#modalTambah">
                        <i class="fas fa-plus me-2"></i>Tambah Foto Baru
                    </button>
                </div>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-harvard d-flex align-items-center" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif
    <div class="search-filter-section">
        <div class="search-input-wrapper">
            <i class="fas fa-search search-icon"></i>
            <input type="text" id="searchInput" class="form-control search-input" placeholder="Cari foto berdasarkan judul atau kategori...">
        </div>

        <div class="filter-buttons" id="statusFilters">
            <button class="filter-btn active" data-status="all">
                <i class="fas fa-th me-1"></i> Semua
            </button>
            <button class="filter-btn" data-status="active">
                <i class="fas fa-check-circle me-1"></i> Published
            </button>
            <button class="filter-btn" data-status="inactive">
                <i class="fas fa-file-alt me-1"></i> Draft
            </button>
        </div>

        <div class="filter-toolbar">
            <span class="label"><i class="fas fa-tags me-1 text-danger"></i>Kategori:</span>
            <div class="category-filter" id="categoryFilters">
                <button class="filter-btn active" data-category="all">Semua Kategori</button>
                @foreach($kategori as $k)
                    <button class="filter-btn" data-category="{{ $k->judul }}">{{ $k->judul }}</button>
                @endforeach
            </div>
        </div>
    </div>

    <div class="photo-grid" id="photoGrid">
        @forelse($fotos as $f)
            @php
                $isActive = $f->status === 'aktif';
            @endphp
            <div class="photo-card" data-photo-id="{{ $f->id }}" data-status="{{ $isActive ? 'active' : 'inactive' }}" data-category="{{ optional($f->kategori)->judul }}" data-title="{{ $f->judul_foto }}">
                <div class="photo-image-wrapper">
                    <span class="photo-chip"><i class="fas fa-tag"></i>{{ optional($f->kategori)->judul ?? 'Tanpa Kategori' }}</span>
                    <span class="photo-status-badge {{ $isActive ? 'status-published' : 'status-draft' }}">
                        {{ $isActive ? 'Published' : 'Draft' }}
                    </span>
                    <div class="photo-overlay"></div>
                    <img src="{{ asset('storage/'.$f->file_foto) }}" alt="{{ $f->judul_foto }}" class="photo-image">
                </div>
                <div class="photo-content">
                    <h3 class="photo-title">{{ $f->judul_foto }}</h3>
                    <p class="photo-description">{{ $f->deskripsi_foto }}</p>
                    <div class="photo-meta">
                        <i class="fas fa-calendar-alt"></i>
                        <span>{{ $f->created_at?->format('d M Y') }}</span>
                    </div>
                </div>
                <div class="photo-actions">
                    <button class="btn btn-action btn-view" data-bs-toggle="tooltip" title="Lihat"
                            onclick="viewFoto(this)"
                            data-id="{{ $f->id }}"
                            data-judul="{{ $f->judul_foto }}"
                            data-kategori="{{ optional($f->kategori)->judul }}"
                            data-deskripsi="{{ $f->deskripsi_foto }}"
                            data-status="{{ $isActive ? 'active' : 'inactive' }}"
                            data-file="{{ asset('storage/'.$f->file_foto) }}"
                            data-created="{{ $f->created_at?->format('d M Y') }}">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="btn btn-action btn-edit" data-bs-toggle="tooltip" title="Edit"
                            onclick="editFoto(this)"
                            data-id="{{ $f->id }}"
                            data-judul="{{ $f->judul_foto }}"
                            data-kategori-id="{{ $f->kategori_id }}"
                            data-kategori="{{ optional($f->kategori)->judul }}"
                            data-deskripsi="{{ $f->deskripsi_foto }}"
                            data-status="{{ $isActive ? 'active' : 'inactive' }}"
                            data-file="{{ asset('storage/'.$f->file_foto) }}"
                            data-created="{{ $f->created_at?->format('d M Y') }}">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-action btn-delete" data-bs-toggle="tooltip" title="Hapus" onclick="hapusFoto({{ $f->id }})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="empty-state">
                    <i class="fas fa-image empty-icon"></i>
                    <h3 class="empty-title">Belum ada foto</h3>
                    <p class="empty-text">Silakan tambahkan foto pertama Anda dengan menekan tombol "Tambah Foto Baru".</p>
                </div>
            </div>
        @endforelse
    </div>

</div>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTambahLabel">
                    <i class="fas fa-plus-circle me-2"></i>Tambah Foto Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formTambahFoto" action="{{ route('admin.foto.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="judul" class="form-label">Judul Foto <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="judul" name="judul" placeholder="Masukkan judul foto" required>
                            </div>

                            <div class="mb-3">
                                <label for="kategori_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                                <select class="form-select" id="kategori_id" name="kategori_id" required>
                                    <option value="" selected disabled>Pilih Kategori</option>
                                    @foreach($kategori as $k)
                                        <option value="{{ $k->id }}" data-judul="{{ $k->judul }}">{{ $k->judul }}</option>
                                    @endforeach
                                </select>
                            </div>

                            

                            <div class="mb-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="active">Aktif</option>
                                    <option value="inactive" selected>Nonaktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Upload Foto <span class="text-danger">*</span></label>
                            <div class="upload-area" id="uploadArea">
                                <div class="upload-content" id="uploadContent">
                                    <i class="fas fa-cloud-upload-alt upload-icon"></i>
                                    <h5 class="upload-title">Seret & Jatuhkan Gambar</h5>
                                    <p class="upload-subtitle">atau klik tombol di bawah</p>
                                    <button type="button" class="btn btn-select-file" onclick="document.getElementById('foto').click()">
                                        <i class="fas fa-folder-open me-2"></i>Pilih File
                                    </button>
                                    <input type="file" id="foto" name="foto" accept="image/*" class="d-none" onchange="previewImage(this)" required>
                                    <div class="mt-3">
                                        <img id="previewTambah" src="" alt="Preview" class="preview-image d-none">
                                        <p id="fileNameTambah" class="mt-2 text-muted d-none"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-modal btn-cancel" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-modal btn-submit">
                        <i class="fas fa-save me-1"></i> Simpan Foto
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEditLabel">
                    <i class="fas fa-edit me-2"></i>Edit Foto
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditFoto">
                <input type="hidden" id="edit_id" name="id" value="">
                <div class="modal-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_judul" class="form-label">Judul Foto <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_judul" name="judul" placeholder="Masukkan judul foto" value="" required>
                            </div>

                            <div class="mb-3">
                                <label for="edit_kategori_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit_kategori_id" name="kategori_id" required>
                                    <option value="" disabled selected>Pilih Kategori</option>
                                    @foreach($kategori as $k)
                                        <option value="{{ $k->id }}">{{ $k->judul }}</option>
                                    @endforeach
                                </select>
                            </div>

                            

                            <div class="mb-3">
                                <label for="edit_status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit_status" name="status" required>
                                    <option value="active">Aktif</option>
                                    <option value="inactive">Nonaktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Upload Foto Baru (Opsional)</label>
                            <div class="upload-area" id="uploadAreaEdit">
                                <div class="upload-content">
                                    <img id="previewEdit" src="" alt="Preview" class="preview-image">
                                    <button type="button" class="btn btn-select-file mt-3" onclick="document.getElementById('edit_file_foto').click()">
                                        <i class="fas fa-sync-alt me-2"></i>Ganti Foto
                                    </button>
                                    <input type="file" id="edit_file_foto" name="file_foto" accept="image/*" class="d-none" onchange="previewImageEdit(this)">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-modal btn-cancel" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-modal btn-submit">
                        <i class="fas fa-save me-1"></i> Update Foto
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalView" tabindex="-1" aria-labelledby="modalViewLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalViewLabel">
                    <i class="fas fa-image me-2"></i>Detail Foto
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-md-8">
                        <img id="viewImg" src="" alt="Preview" class="img-fluid w-100" style="max-height: 600px; object-fit: contain; background: #000;">
                    </div>
                    <div class="col-md-4">
                        <div class="p-4">
                            <h4 id="viewTitle" class="mb-3"></h4>
                            <div class="mb-3">
                                <span id="viewStatusBadge" class="photo-status-badge"></span>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block mb-2"><i class="fas fa-tag text-danger me-2"></i>Kategori:</strong>
                                <span id="viewCategory" class="photo-category"></span>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block mb-2"><i class="fas fa-align-left text-danger me-2"></i>Deskripsi:</strong>
                                <p id="viewDesc" class="text-muted"></p>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block mb-2"><i class="fas fa-calendar-alt text-danger me-2"></i>Tanggal Upload:</strong>
                                <p id="viewDate" class="text-muted mb-0"></p>
                            </div>
                            <hr>
                            <div class="d-grid gap-2">
                                <button class="btn btn-action btn-edit" data-bs-toggle="modal" data-bs-target="#modalEdit" data-bs-dismiss="modal">
                                    <i class="fas fa-edit me-2"></i>Edit Foto
                                </button>
                                <button class="btn btn-action btn-delete" onclick="hapusFoto(this)">
                                    <i class="fas fa-trash me-1"></i> Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Menghitung ID Foto baru (simulasi)
let nextPhotoId = 2;

// Fungsi untuk menampilkan preview gambar saat memilih file (Modal Tambah)
function previewImage(input) {
    const preview = document.getElementById('previewTambah');
    const fileNameDisplay = document.getElementById('fileNameTambah');
    const uploadContent = document.getElementById('uploadContent');
    const file = input.files[0];

    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('d-none');
            fileNameDisplay.textContent = file.name;
            fileNameDisplay.classList.remove('d-none');
            // Sembunyikan ikon dan teks utama setelah gambar dipilih
            uploadContent.querySelectorAll('.upload-icon, .upload-title, .upload-subtitle').forEach(el => el.classList.add('d-none'));
            uploadContent.querySelector('.btn-select-file').innerHTML = '<i class="fas fa-sync-alt me-2"></i>Ganti File';
        };
        reader.readAsDataURL(file);
    } else {
        // Reset jika tidak ada file
        preview.src = "";
        preview.classList.add('d-none');
        fileNameDisplay.textContent = "";
        fileNameDisplay.classList.add('d-none');
        uploadContent.querySelectorAll('.upload-icon, .upload-title, .upload-subtitle').forEach(el => el.classList.remove('d-none'));
        uploadContent.querySelector('.btn-select-file').innerHTML = '<i class="fas fa-folder-open me-2"></i>Pilih File';
    }
}

// Fungsi untuk membuat elemen Photo Card baru
function createPhotoCard(data) {
    const isActive = data.status === 'active';
    const statusClass = isActive ? 'status-published' : 'status-draft';
    const statusText = isActive ? 'Published' : 'Draft';

    // Perhatikan: Karena ini front-end, 'data.file_path' akan berisi URL data sementara
    return `
        <div class="photo-card" data-photo-id="${data.id}" data-status="${data.status}" data-category="${data.kategori_judul || ''}" data-title="${data.judul}">
            <div class="photo-image-wrapper">
                <span class="photo-chip"><i class="fas fa-tag"></i>${data.kategori_judul || 'Tanpa Kategori'}</span>
                <span class="photo-status-badge ${statusClass}">${statusText}</span>
                <div class="photo-overlay"></div>
                <img src="${data.file_path}" alt="${data.judul}" class="photo-image">
            </div>
            <div class="photo-content">
                <h3 class="photo-title">${data.judul}</h3>
                <div class="photo-meta">
                    <i class="fas fa-calendar-alt"></i>
                    <span>${data.created_at}</span>
                </div>
            </div>
            <div class="photo-actions">
                <button class="btn btn-action btn-view" data-bs-toggle="tooltip" title="Lihat"
                        onclick="viewFoto(this)"
                        data-id="${data.id}"
                        data-judul="${data.judul}"
                        data-kategori="${data.kategori_judul || ''}"
                        data-deskripsi="${data.deskripsi || ''}"
                        data-status="${data.status}"
                        data-file="${data.file_path}"
                        data-created="${data.created_at || ''}">
                        <i class="fas fa-eye"></i>
                </button>
                <button class="btn btn-action btn-edit" data-bs-toggle="tooltip" title="Edit"
                        onclick="editFoto(this)"
                        data-id="${data.id}"
                        data-judul="${data.judul}"
                        data-kategori-id="${data.kategori_id}"
                        data-kategori="${data.kategori_judul || ''}"
                        data-deskripsi="${data.deskripsi || ''}"
                        data-status="${data.status}"
                        data-file="${data.file_path}"
                        data-created="${data.created_at || ''}">
                        <i class="fas fa-edit"></i>
                </button>
                <button class="btn btn-action btn-delete" data-bs-toggle="tooltip" title="Hapus" onclick="hapusFoto(${data.id})">
                        <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
}

// === HANDLER DRAG & DROP ===
const uploadArea = document.getElementById('uploadArea');
const fileInput = document.getElementById('foto');

if (uploadArea) {
    // Mencegah perilaku default browser saat file diseret
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        uploadArea.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    // Menambah kelas 'dragover' untuk visual feedback
    ['dragenter', 'dragover'].forEach(eventName => {
        uploadArea.addEventListener(eventName, () => uploadArea.classList.add('dragover'), false);
    });

    // Menghapus kelas 'dragover'
    ['dragleave', 'drop'].forEach(eventName => {
        uploadArea.addEventListener(eventName, () => uploadArea.classList.remove('dragover'), false);
    });

    // Menangani file yang dijatuhkan
    uploadArea.addEventListener('drop', handleDrop, false);

    function handleDrop(e) {
        let dt = e.dataTransfer;
        let files = dt.files;

        // Atur file yang dijatuhkan ke input file
        fileInput.files = files;

        // Panggil fungsi preview
        previewImage(fileInput);
    }
}


// === SUBMIT FORM TAMBAH FOTO (AJAX REAL) ===
document.getElementById('formTambahFoto').addEventListener('submit', async function(e) {
    e.preventDefault();
    const form = e.target;
    const loadingOverlay = document.getElementById('loadingOverlay');
    const formData = new FormData(form);

    // Pastikan server mengembalikan JSON
    const fetchOptions = {
        method: 'POST',
        body: formData,
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    };

    try {
        loadingOverlay.style.display = 'flex';
        const resp = await fetch(form.action, fetchOptions);
        let json;
        try { json = await resp.json(); } catch (_) { json = {}; }
        loadingOverlay.style.display = 'none';

        if (resp.status === 422) {
            // Laravel validation error
            const errors = json.errors || {};
            const firstMsg = Object.values(errors)[0]?.[0] || 'Data tidak valid.';
            Swal.fire({ icon: 'error', title: 'Validasi Gagal', text: firstMsg, confirmButtonColor: '#A51C30' });
            return;
        }

        if (!resp.ok || json.success === false) {
            const msg = json.message || 'Gagal menyimpan foto.';
            Swal.fire({ icon: 'error', title: 'Gagal', text: msg, confirmButtonColor: '#A51C30' });
            return;
        }

        const d = json.data;
        const newFotoData = {
            id: d.id,
            judul: d.judul,
            deskripsi: d.deskripsi || 'Tidak ada deskripsi',
            status: d.status,
            kategori_judul: d.kategori_judul || 'Tanpa Kategori',
            file_path: d.file_path,
            created_at: d.created_at || ''
        };

        const photoGrid = document.getElementById('photoGrid');
        const newCardHtml = createPhotoCard(newFotoData);

        const emptyState = document.querySelector('.empty-state');
        if (emptyState) {
            emptyState.closest('.col-12')?.remove();
        }

        photoGrid.insertAdjacentHTML('afterbegin', newCardHtml);
        window.updateTotalCount?.();
        initTooltips(photoGrid.firstElementChild); // init tooltips on the new card

        Swal.fire({ icon: 'success', title: 'Berhasil Disimpan!', text: json.message || 'Foto berhasil ditambahkan.', confirmButtonColor: '#A51C30' });
        showToast('Foto berhasil ditambahkan.');

        form.reset();
        previewImage(document.getElementById('foto')); // reset preview
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalTambah'));
        modal?.hide();

    } catch (err) {
        loadingOverlay.style.display = 'none';
        Swal.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan jaringan.', confirmButtonColor: '#A51C30' });
        console.error(err);
    }
});

// Anda bisa menambahkan kembali fungsi viewFoto, editFoto, hapusFoto jika dibutuhkan,
// tetapi untuk demo ini saya fokus pada fungsi upload dan tampil di grid.

function viewFoto(btn) {
    const d = btn.dataset;
    const img = document.getElementById('viewImg');
    const title = document.getElementById('viewTitle');
    const badge = document.getElementById('viewStatusBadge');
    const cat = document.getElementById('viewCategory');
    const desc = document.getElementById('viewDesc');
    const date = document.getElementById('viewDate');

    img.src = d.file || '';
    title.textContent = d.judul || '';
    cat.textContent = d.kategori || '';
    desc.textContent = d.deskripsi || 'Tidak ada deskripsi';
    date.textContent = d.created || '';

    badge.textContent = (d.status === 'active') ? 'Published' : 'Draft';
    badge.className = 'photo-status-badge ' + ((d.status === 'active') ? 'status-published' : 'status-draft');

    const modalEl = document.getElementById('modalView');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    modal.show();
}

function editFoto(btn) {
    const d = btn.dataset;
    document.getElementById('edit_id').value = d.id || '';
    document.getElementById('edit_judul').value = d.judul || '';

    // Set kategori
    const sel = document.getElementById('edit_kategori_id');
    if (d['kategoriId']) {
        sel.value = d['kategoriId'];
    } else if (d.kategoriId) {
        sel.value = d.kategoriId;
    }

    // Set status (expects active/inactive)
    const statusSel = document.getElementById('edit_status');
    statusSel.value = (d.status === 'active' || d.status === 'inactive') ? d.status : 'active';

    // Preview image
    const img = document.getElementById('previewEdit');
    img.src = d.file || '';

    const modalEl = document.getElementById('modalEdit');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    modal.show();
}

// Preview gambar pada modal Edit ketika memilih file baru
function previewImageEdit(input) {
    const file = input.files && input.files[0];
    const img = document.getElementById('previewEdit');
    if (!img) return;
    if (file) {
        const reader = new FileReader();
        reader.onload = (e) => { img.src = e.target.result; };
        reader.readAsDataURL(file);
    }
}

// Submit Form Edit (PUT) via AJAX untuk mengganti judul/kategori/status dan opsional ganti foto
document.getElementById('formEditFoto').addEventListener('submit', async function(e) {
    e.preventDefault();
    const loadingOverlay = document.getElementById('loadingOverlay');
    const id = document.getElementById('edit_id').value;
    const url = `{{ route('admin.foto.update', ['id' => '__ID__']) }}`.replace('__ID__', id);
    const fd = new FormData(e.target);
    fd.append('_method', 'PUT');
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    try {
        loadingOverlay.style.display = 'flex';
        const resp = await fetch(url, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': token },
            body: fd
        });
        const json = await resp.json().catch(() => ({}));
        loadingOverlay.style.display = 'none';

        if (!resp.ok || json.success === false) {
            Swal.fire({ icon: 'error', title: 'Gagal', text: json.message || 'Gagal memperbarui foto.', confirmButtonColor: '#A51C30' });
            return;
        }

        const d = json.data || {};
        const card = document.querySelector(`.photo-card[data-photo-id="${d.id}"]`);
        if (card) {
            // dataset
            if (d.status) card.dataset.status = d.status;
            if (d.kategori_judul) card.dataset.category = d.kategori_judul;
            if (d.judul) card.dataset.title = d.judul;

            // title
            const titleEl = card.querySelector('.photo-title');
            if (titleEl && d.judul) titleEl.textContent = d.judul;

            // status badge
            const badge = card.querySelector('.photo-status-badge');
            if (badge && d.status) {
                const isActive = d.status === 'active';
                badge.textContent = isActive ? 'Published' : 'Draft';
                badge.className = 'photo-status-badge ' + (isActive ? 'status-published' : 'status-draft');
            }

            // kategori chip
            const chip = card.querySelector('.photo-chip');
            if (chip && d.kategori_judul) chip.innerHTML = `<i class="fas fa-tag"></i>${d.kategori_judul}`;

            // image
            if (d.file_path) {
                const img = card.querySelector('.photo-image');
                if (img) img.src = d.file_path;
            }
        }

        // Tutup modal
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalEdit'));
        modal?.hide();
        showToast('Foto berhasil diperbarui.');
    } catch (err) {
        loadingOverlay.style.display = 'none';
        Swal.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan jaringan.', confirmButtonColor: '#A51C30' });
        console.error(err);
    }
});

async function hapusFoto(id) {
    const confirmRes = await Swal.fire({
        title: 'Yakin?',
        text: 'Foto ini akan dihapus permanen!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#A51C30',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    });

    if (!confirmRes.isConfirmed) return;

    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const url = `{{ route('admin.foto.destroy', ['foto' => '__ID__']) }}`.replace('__ID__', id);

    try {
        const resp = await fetch(url, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const json = await resp.json().catch(() => ({}));
        if (!resp.ok || json.success === false) {
            throw new Error(json.message || 'Gagal menghapus foto.');
        }

        const card = document.querySelector(`.photo-card[data-photo-id="${id}"]`);
        if (card) card.remove();
        window.updateTotalCount?.();

        Swal.fire('Terhapus!', 'Foto berhasil dihapus.', 'success');
        showToast('Foto berhasil dihapus.');
    } catch (e) {
        Swal.fire('Gagal', e.message || 'Gagal menghapus foto.', 'error');
    }
}

// === UI Helpers: Tooltips & Toasts ===
function initTooltips(scope) {
    const root = scope || document;
    const tooltipTriggerList = [].slice.call(root.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.forEach(function (el) {
        const existing = bootstrap.Tooltip.getInstance(el);
        if (existing) existing.dispose();
        new bootstrap.Tooltip(el);
    });
}

function showToast(message, type = 'success') {
    const container = document.getElementById('toastContainer');
    if (!container) return;
    const color = type === 'success' ? 'bg-success' : (type === 'error' ? 'bg-danger' : 'bg-secondary');
    const id = 't' + Date.now();
    const toastEl = document.createElement('div');
    toastEl.className = `toast align-items-center text-white ${color} border-0`;
    toastEl.setAttribute('role', 'alert');
    toastEl.setAttribute('aria-live', 'assertive');
    toastEl.setAttribute('aria-atomic', 'true');
    toastEl.id = id;
    toastEl.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>`;
    container.appendChild(toastEl);
    const toast = new bootstrap.Toast(toastEl, { delay: 2500 });
    toast.show();
    toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
}
// === FILTERING (Status, Kategori, Pencarian) ===
(function() {
    const statusContainer = document.getElementById('statusFilters');
    const categoryContainer = document.getElementById('categoryFilters');
    const searchInput = document.getElementById('searchInput');
    const grid = document.getElementById('photoGrid');

    function updateTotalCount() {
        const badge = document.getElementById('totalCountBadge');
        if (!badge) return;
        const count = grid?.querySelectorAll('.photo-card').length || 0;
        badge.innerHTML = `<i class="fas fa-images me-1"></i>Total: ${count} foto`;
    }
    window.updateTotalCount = updateTotalCount;

    function getActiveStatus() {
        const active = statusContainer?.querySelector('.filter-btn.active');
        return active?.dataset.status || 'all';
    }

    function getActiveCategory() {
        const active = categoryContainer?.querySelector('.filter-btn.active');
        return active?.dataset.category || 'all';
    }

    function normalize(str) {
        return (str || '').toString().toLowerCase().trim();
    }

    function applyFilters() {
        const status = getActiveStatus();
        const category = getActiveCategory();
        const term = normalize(searchInput?.value || '');

        const cards = grid?.querySelectorAll('.photo-card') || [];
        let visibleCount = 0;
        cards.forEach(card => {
            const cStatus = card.dataset.status || '';
            const cCategory = card.dataset.category || '';
            const cTitle = card.dataset.title || '';
            const textHaystack = `${cTitle} ${cCategory}`.toLowerCase();

            const statusOk = (status === 'all') || (cStatus === status);
            const categoryOk = (category === 'all') || (cCategory === category);
            const searchOk = term === '' || textHaystack.includes(term);

            const show = statusOk && categoryOk && searchOk;
            card.style.display = show ? '' : 'none';
            if (show) visibleCount++;
        });
        return visibleCount;
    }

    function setActive(btn, container) {
        container?.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
    }

    // Debounce util
    function debounce(fn, delay) {
        let t;
        return (...args) => {
            clearTimeout(t);
            t = setTimeout(() => fn.apply(null, args), delay);
        };
    }

    statusContainer?.addEventListener('click', (e) => {
        const btn = e.target.closest('.filter-btn');
        if (!btn) return;
        setActive(btn, statusContainer);
        applyFilters();
    });

    categoryContainer?.addEventListener('click', (e) => {
        const btn = e.target.closest('.filter-btn');
        if (!btn) return;
        setActive(btn, categoryContainer);
        applyFilters();
    });

    searchInput?.addEventListener('input', debounce(applyFilters, 200));

    // Initial apply on DOM ready
    document.addEventListener('DOMContentLoaded', () => {
        applyFilters();
        updateTotalCount();
        initTooltips();
    });
})();
</script>
</body>
</html>
