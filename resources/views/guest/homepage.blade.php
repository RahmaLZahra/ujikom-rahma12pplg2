<!DOCTYPE html>
@php use Illuminate\Support\Str; @endphp
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Harvard University - School Gallery</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --harvard-crimson: #A41E22;
            --harvard-dark: #8B1538;
            --harvard-light: #C5282F;
            --harvard-accent: #B8860B;
            --dark-bg: #1a1a1a;
            --darker-bg: #0a0a0a;
            --white: #ffffff;
            --light-gray: #f5f5f5;
            --medium-gray: #666666;
            --dark-gray: #2a2a2a;
            --border-color: #e0e0e0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: var(--dark-gray);
            overflow-x: hidden;
            background: var(--white);
        }

        /* Navigation - Museum Style */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            z-index: 1000;
            padding: 20px 0;
            transition: all 0.3s ease;
            border-bottom: 1px solid var(--border-color);
        }

        .navbar.scrolled {
            background: rgba(255, 255, 255, 1);
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-text {
            color: var(--dark-bg);
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .nav-menu {
            display: flex;
            gap: 40px;
            align-items: center;
        }

        .nav-link {
            color: var(--dark-gray);
            text-decoration: none;
            font-weight: 400;
            font-size: 0.95rem;
            letter-spacing: 0.3px;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link:hover {
            color: var(--harvard-crimson);
        }

        .social-icons {
            display: flex;
            gap: 15px;
        }

        .social-icon {
            width: 36px;
            height: 36px;
            border: 1px solid var(--border-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--dark-gray);
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .social-icon:hover {
            background: var(--harvard-crimson);
            border-color: var(--harvard-crimson);
            color: white;
        }

        /* Hero Section - Museum Style */
        .hero {
            height: 90vh;
            background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)),
                        url('{{ asset("images/background 2.webp") }}?v={{ filemtime(public_path('images/background 2.webp')) }}') center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            position: relative;
            margin-top: 80px;
        }

        .hero-content {
            max-width: 900px;
            padding: 0 30px;
            z-index: 2;
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: 5rem;
            font-weight: 700;
            margin-bottom: 25px;
            letter-spacing: -1px;
            line-height: 1.1;
            opacity: 0;
            transform: translateY(20px);
            animation: heroTitleIn 1.2s ease-out forwards;
        }

        .hero-subtitle {
            font-size: 1.4rem;
            font-weight: 300;
            margin-bottom: 40px;
            opacity: 0.95;
            letter-spacing: 2px;
            opacity: 0;
            transform: translateY(20px);
            animation: heroSubtitleIn 1.2s ease-out forwards;
            animation-delay: 0.3s;
        }

        @keyframes heroTitleIn {
            0% {
                opacity: 0;
                transform: translateY(30px);
            }
            60% {
                opacity: 1;
                transform: translateY(-5px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes heroSubtitleIn {
            0% {
                opacity: 0;
                transform: translateY(30px);
            }
            60% {
                opacity: 1;
                transform: translateY(-3px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Categories Section - Museum Style */
        .categories-section {
            padding: 100px 0;
            background: white;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 60px;
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .category-card {
            position: relative;
            overflow: hidden;
            cursor: pointer;
            aspect-ratio: 4/5;
            border-radius: 0;
        }

        .category-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .category-card:hover img {
            transform: scale(1.05);
        }

        .category-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, transparent 100%);
            padding: 40px 30px;
            transition: all 0.4s ease;
        }

        .category-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 600;
            color: white;
            margin-bottom: 8px;
        }

        .category-arrow {
            color: white;
            font-size: 1.2rem;
            opacity: 0;
            transform: translateX(-10px);
            transition: all 0.4s ease;
        }

        .category-card:hover .category-arrow {
            opacity: 1;
            transform: translateX(0);
        }

        .category-meta {
            color: rgba(255,255,255,0.8);
            font-size: 0.9rem;
            margin-top: 8px;
        }

        /* Welcome Section - Museum Style */
        .welcome-section {
            padding: 120px 0;
            background: white;
        }

        .welcome-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 100px;
            align-items: center;
        }

        .welcome-text h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            margin-bottom: 30px;
            color: var(--dark-bg);
            line-height: 1.2;
        }

        .welcome-text p {
            font-size: 1.05rem;
            line-height: 1.9;
            color: var(--medium-gray);
            margin-bottom: 25px;
        }

        .welcome-image {
            position: relative;
            padding: 20px;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .welcome-image img {
            width: 100%;
            max-width: 500px;
            height: auto;
            display: block;
            object-fit: contain;
        }

        .btn-explore {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 15px 35px;
            background: var(--dark-bg);
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            margin-top: 20px;
        }

        .btn-explore:hover {
            background: var(--harvard-crimson);
        }

        /* Collection Section - Museum Gallery Style */
        .collection-section {
            padding: 90px 0 70px;
            background: linear-gradient(180deg, #f9fafc 0%, #ffffff 60%, #f4f4f4 100%);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 60px;
            gap: 20px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem;
            color: var(--dark-bg);
            font-weight: 600;
            letter-spacing: -1px;
        }

        .view-all {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--medium-gray);
            text-decoration: none;
            font-weight: 500;
            letter-spacing: 1px;
            font-size: 0.9rem;
            text-transform: uppercase;
            transition: all 0.3s ease;
        }

        .view-all:hover {
            color: var(--harvard-crimson);
            gap: 12px;
        }

        .collection-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(180px, 1fr));
            gap: 18px;
            align-items: stretch;
        }

        .collection-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .collection-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        }

        .collection-media {
            position: relative;
            overflow: hidden;
            height: 150px;
        }

        .collection-media img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            display: block;
            transition: transform 0.3s ease;
        }

        .collection-media:hover img {
            transform: scale(1.05);
        }

        .collection-media-link {
            display: block;
            position: relative;
        }

        .collection-tag {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(0, 0, 0, 0.6);
            color: white;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.2em;
        }

        .collection-badge {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background: rgba(255, 255, 255, 0.95);
            color: var(--dark-bg);
            padding: 4px 9px;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 700;
        }

        .collection-details {
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .collection-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            margin: 0;
        }

        .collection-artist {
            font-size: 0.85rem;
            color: var(--medium-gray);
            margin: 0;
        }

        .collection-footer {
            display: flex;
            justify-content: space-between;
            font-size: 0.75rem;
            color: rgba(0, 0, 0, 0.65);
            margin-top: auto;
        }

        .collection-lightbox {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1200;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease;
        }

        .collection-lightbox.visible {
            opacity: 1;
            visibility: visible;
        }

        .collection-lightbox-content {
            position: relative;
            max-width: 720px;
            width: 60vw;
            max-height: 80vh;
        }

        .collection-lightbox-content img {
            max-width: 90%;
            max-height: 60vh;
            width: auto;
            height: auto;
            display: block;
            margin: 0 auto;
            border-radius: 12px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            object-fit: contain;
        }

        .lightbox-close,
        .lightbox-prev,
        .lightbox-next {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255,255,255,0.9);
            border: none;
            border-radius: 999px;
            padding: 10px 12px;
            font-size: 1.2rem;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .lightbox-prev {
            left: -50px;
        }

        .lightbox-next {
            right: -50px;
        }

        .collection-lightbox-controls {
            position: absolute;
            top: 12px;
            right: 12px;
            display: flex;
            gap: 10px;
        }

        .lightbox-close {
            transform: none;
            font-size: 1.4rem;
        }

        .collection-lightbox-title {
            color: white;
            margin-top: 12px;
            text-align: center;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .collection-lightbox-meta {
            margin-top: 16px;
            background: rgba(15, 23, 42, 0.7);
            border-radius: 16px;
            padding: 12px 16px;
            color: #e5e7eb;
            max-width: 640px;
            width: 100%;
            margin-left: auto;
            margin-right: auto;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
        }

        .lightbox-like-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 10px;
        }

        .lightbox-like-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 999px;
            border: 1px solid rgba(249, 250, 251, 0.2);
            background: rgba(15,23,42,0.8);
            color: #f9fafb;
            cursor: pointer;
            font-size: 0.85rem;
            transition: background 0.2s ease, border-color 0.2s ease, transform 0.1s ease;
        }

        .lightbox-like-btn i {
            font-size: 0.9rem;
        }

        .lightbox-like-btn:hover {
            background: #A51C30;
            border-color: #A51C30;
            transform: translateY(-1px);
        }

        .lightbox-like-count {
            font-size: 0.85rem;
            color: #e5e7eb;
        }

        .lightbox-comments {
            max-height: 140px;
            overflow-y: auto;
            margin-bottom: 8px;
        }

        .lightbox-comment-item {
            font-size: 0.82rem;
            padding: 6px 8px;
            border-radius: 8px;
            background: rgba(15, 23, 42, 0.9);
            margin-bottom: 4px;
        }

        .lightbox-comment-form-wrapper {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 4px;
        }

        .lightbox-comment-input {
            flex: 1;
            border-radius: 10px;
            border: 1px solid rgba(148, 163, 184, 0.6);
            padding: 6px 10px;
            font-size: 0.82rem;
            resize: none;
            background: rgba(15, 23, 42, 0.95);
            color: #f9fafb;
        }

        .lightbox-comment-input::placeholder {
            color: #9ca3af;
        }

        .lightbox-comment-submit {
            border-radius: 999px;
            border: none;
            background: #A51C30;
            color: #ffffff;
            padding: 6px 14px;
            font-size: 0.8rem;
            cursor: pointer;
            white-space: nowrap;
            transition: background 0.2s ease, box-shadow 0.2s ease;
        }

        .lightbox-comment-submit:hover {
            background: #8c1628;
            box-shadow: 0 1px 4px rgba(165, 28, 48, 0.45);
        }

        .nav-auth {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            margin-left: 1.5rem;
        }

        .nav-auth a,
        .nav-auth button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            padding: 0.4rem 1.1rem;
            font-size: 0.85rem;
            cursor: pointer;
            text-decoration: none;
            border-width: 1px;
            border-style: solid;
            transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .navbar .nav-auth a {
            color: #111827 !important;
        }

        .nav-auth a.nav-login {
            border-color: rgba(0,0,0,0.15);
            background: #ffffff;
        }

        .nav-auth a.nav-register,
        .nav-auth button.nav-logout {
            border-color: #A51C30;
            background: #A51C30;
            color: #ffffff !important;
        }

        .nav-auth a.nav-login:hover {
            background: #f3f4f6;
            border-color: #9ca3af;
            box-shadow: 0 1px 4px rgba(15,23,42,0.15);
        }

        .nav-auth a.nav-register:hover,
        .nav-auth button.nav-logout:hover {
            background: #8c1628;
            border-color: #8c1628;
            box-shadow: 0 1px 4px rgba(165,28,48,0.3);
        }

        .btn-load-more {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin: 50px auto 0;
            padding: 12px 32px;
            background: var(--white);
            color: var(--harvard-crimson);
            border-radius: 999px;
            border: 1px solid rgba(165, 28, 48, 0.25);
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: all 0.4s ease;
            cursor: pointer;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        }

        .btn-load-more:hover {
            background: var(--harvard-crimson);
            color: #fff;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
        }

        .news-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 40px;
            margin-bottom: 60px;
        }

        .main-news {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            transition: all 0.4s ease;
        }

        .main-news:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.15);
        }

        .main-news img {
            width: 100%;
            height: 300px;
            object-fit: cover;
        }

        .news-content {
            padding: 30px;
        }

        .news-meta {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
            font-size: 0.9rem;
            color: var(--medium-gray);
        }

        .news-category {
            background: var(--harvard-crimson);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .news-title {
            font-family: 'Crimson Text', serif;
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--dark-gray);
            margin-bottom: 15px;
            line-height: 1.3;
        }

        .news-excerpt {
            color: var(--medium-gray);
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .read-more {
            color: var(--harvard-crimson);
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .read-more:hover {
            gap: 12px;
        }

        .sidebar-news {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .news-section {
            padding: 90px 0;
            background: linear-gradient(180deg, #fff 0%, #f4f4f4 60%);
        }

        .news-section .section-header {
            margin-bottom: 30px;
        }

        .news-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 40px;
            margin-bottom: 60px;
        }

        .news-banner {
            height: 280px;
            background: linear-gradient(135deg, rgba(164,30,34,0.9), rgba(16,16,16,0.9));
            border-radius: 20px 20px 0 0;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 30px;
            color: white;
        }

        .news-banner .news-category {
            background: rgba(255,255,255,0.15);
            color: #fff;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 0.8rem;
            width: fit-content;
        }

        .news-banner .news-title {
            color: #fff;
            font-size: 2rem;
        }

        .news-banner .news-meta {
            color: rgba(255,255,255,0.85);
        }

        .sidebar-news .news-item {
            border: 1px solid rgba(0,0,0,0.05);
            border-radius: 15px;
            padding: 18px;
        }

        .news-meta-inline {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.85rem;
            color: var(--medium-gray);
        }

        .news-meta-inline span:last-child {
            font-weight: 600;
        }

        .news-item {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .news-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .news-item h4 {
            font-size: 1rem;
            color: var(--dark-gray);
            margin-bottom: 10px;
            line-height: 1.4;
        }

        .news-item .news-meta {
            margin-bottom: 0;
            font-size: 0.8rem;
        }

        /* Call to Action */
        .cta-section {
            background: linear-gradient(135deg, var(--harvard-crimson), var(--harvard-dark));
            color: white;
            padding: 80px 0;
            text-align: center;
        }

        .cta-content h2 {
            font-family: 'Crimson Text', serif;
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .cta-content p {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-bottom: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .cta-button {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: white;
            color: var(--harvard-crimson);
            padding: 15px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        /* Footer - Museum Style */
        .footer {
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
            color: #ffffff;
            padding: 80px 0 0;
            position: relative;
            overflow: hidden;
        }

        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--harvard-crimson) 0%, var(--harvard-accent) 100%);
        }

        .footer-top {
            display: grid;
            grid-template-columns: minmax(260px, 1.4fr) repeat(2, minmax(200px, 1fr));
            gap: 40px;
            margin-bottom: 60px;
            align-items: flex-start;
        }

        .footer-about {
            flex: 1 1 300px;
            position: relative;
            padding-right: 30px;
        }

        .footer-logo {
            font-size: 28px;
            font-weight: 800;
            color: #fff;
            margin-bottom: 20px;
            letter-spacing: 1px;
            position: relative;
            display: inline-block;
        }

        .footer-logo::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--harvard-crimson);
        }

        .footer-description {
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.8;
            margin-bottom: 25px;
            font-size: 15px;
        }

        .footer-column {
            flex: 1 1 220px;
        }

        .footer-heading {
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 18px;
            color: rgba(255, 255, 255, 0.8);
        }

        .footer-links-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .footer-links-list a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            font-size: 0.95rem;
            transition: color 0.3s ease, transform 0.2s ease;
        }

        .footer-links-list a:hover {
            color: #ffffff;
            transform: translateX(3px);
        }

        .footer-contact {
            margin-top: 10px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.8);
        }

        .footer-contact span {
            display: inline-block;
        }

        .footer-feature {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.95rem;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            padding: 25px 0;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.5);
        }

        .copyright {
            margin: 10px 0;
        }

        .footer-legal {
            display: flex;
            gap: 20px;
            margin: 10px 0;
        }

        .footer-legal a {
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
        }

        .footer-legal a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 1px;
            background: var(--harvard-crimson);
            transition: width 0.3s ease;
        }

        .footer-legal a:hover {
            color: #fff;
        }

        .footer-legal a:hover::after {
            width: 100%;
        }

        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: var(--harvard-crimson);
            color: #fff;
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px);
            transition: all 0.3s ease;
            z-index: 99;
            box-shadow: 0 5px 20px rgba(164, 30, 34, 0.3);
        }

        .back-to-top.visible {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .back-to-top:hover {
            background: var(--harvard-dark);
            transform: translateY(-5px) !important;
        }

        @media (max-width: 992px) {
            .footer-top {
                gap: 30px;
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .footer-bottom {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }

            .footer-legal {
                flex-wrap: wrap;
                justify-content: center;
                gap: 15px;
            }

            .back-to-top {
                width: 45px;
                height: 45px;
                bottom: 20px;
                right: 20px;
            }
        }

        /* Mobile Hamburger */
        .mobile-menu {
            display: none;
            flex-direction: column;
            cursor: pointer;
        }

        .mobile-menu span {
            width: 25px;
            height: 3px;
            background: var(--dark-bg);
            margin: 3px 0;
            transition: 0.3s;
        }

        .mobile-menu.active span:nth-child(1) {
            transform: rotate(-45deg) translate(-5px, 6px);
        }

        .mobile-menu.active span:nth-child(2) {
            opacity: 0;
        }

        .mobile-menu.active span:nth-child(3) {
            transform: rotate(45deg) translate(-5px, -6px);
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .categories-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .collection-grid {
                grid-template-columns: repeat(3, minmax(180px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 3rem;
            }

            .categories-grid {
                grid-template-columns: 1fr;
            }

            .welcome-content {
                grid-template-columns: 1fr;
                gap: 50px;
            }

            .welcome-text h2 {
                font-size: 2.5rem;
            }

            .collection-grid {
                grid-template-columns: repeat(2, minmax(160px, 1fr));
                gap: 16px;
            }

            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }

            .nav-menu {
                display: none;
                flex-direction: column;
                position: absolute;
                top: 80px;
                left: 0;
                width: 100%;
                background: white;
                box-shadow: 0 5px 20px rgba(0,0,0,0.1);
                padding: 20px;
            }

            .nav-menu.active {
                display: flex;
            }

            .nav-link {
                padding: 15px 0;
                border-bottom: 1px solid var(--border-color);
            }

            .mobile-menu {
                display: flex;
            }

            .mobile-menu span {
                background: var(--dark-bg);
            }

            .social-icons {
                display: none;
            }

            .footer-bottom {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .hero-title {
                font-size: 2.2rem;
            }

            .hero-subtitle {
                font-size: 1rem;
            }

            .collection-grid {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 0 30px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <div class="logo">
                <div class="logo-text">HARVARD UNIVERSITY</div>
            </div>

            <div class="nav-menu" id="navMenu">
                <a href="#home" class="nav-link">Home</a>
                <a href="#categories" class="nav-link">Categories</a>
                <a href="#about" class="nav-link">About</a>
                <a href="#news" class="nav-link">News</a>
                <a href="#collection" class="nav-link">Collection</a>
                <a href="#contact" class="nav-link">Contact</a>
            </div>

            <div class="nav-auth">
                @if(auth()->guard('user')->check())
                    <span class="nav-auth-name">Hi, {{ auth()->guard('user')->user()->name }}</span>
                    <form method="POST" action="{{ route('user.logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="nav-logout">Logout</button>
                    </form>
                @else
                    <a href="{{ route('user.login') }}" class="nav-login">Login</a>
                    <a href="{{ route('user.register') }}" class="nav-register">Register</a>
                @endif
            </div>

            <div class="mobile-menu" id="mobileMenu">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <section id="home" class="hero">
        <div class="hero-content">
            <h1 class="hero-title">Harvard University<br>School Gallery</h1>
            <p class="hero-subtitle">CAPTURING MOMENTS, CREATING MEMORIES</p>
        </div>
    </section>

    <section id="categories" class="categories-section">
        <div class="container">
            <div class="categories-grid">
                <a href="{{ route('categories.show', 'campus-life') }}" class="category-card">
                    <img src="{{ asset('images/campus.jpg') }}?v={{ filemtime(public_path('images/campus.jpg')) }}" alt="Campus Life">
                    <div class="category-overlay">
                        <h3 class="category-title">Campus Life <i class="fas fa-arrow-right category-arrow"></i></h3>
                    </div>
                </a>

                <a href="{{ route('categories.show', 'atlentic') }}" class="category-card">
                    <img src="{{ asset('images/atlentic.webp') }}?v={{ filemtime(public_path('images/atlentic.webp')) }}" alt="Atlentic">
                    <div class="category-overlay">
                        <h3 class="category-title">Atlentic <i class="fas fa-arrow-right category-arrow"></i></h3>
                    </div>
                </a>

                <a href="{{ route('categories.show', 'achievements') }}" class="category-card">
                    <img src="{{ asset('images/achievements.webp') }}?v={{ filemtime(public_path('images/achievements.webp')) }}" alt="Achievements">
                    <div class="category-overlay">
                        <h3 class="category-title">Achievements <i class="fas fa-arrow-right category-arrow"></i></h3>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <section id="about" class="welcome-section">
        <div class="container">
            <div class="welcome-content">
                <div class="welcome-text">
                    <h2>Welcome To<br>The Harvard University<br>School Gallery</h2>
                    <p>
                        Temukan kehidupan yang dinamis dan kekayaan sejarah Universitas Harvard melalui galeri foto kami yang komprehensif. Dari keunggulan akademik hingga keragaman budaya, setiap gambar menceritakan kisah unik tentang warisan institusi kami.
                    </p>
                    <p>
                        Koleksi kami menampilkan momen sehari-hari, acara spesial, dan pencapaian luar biasa yang mendefinisikan pengalaman Harvard. Jelajahi keindahan kampus kami dan semangat komunitas kami.
                    </p>
                    <a href="#collection" class="btn-explore">
                        EXPLORE MORE <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="welcome-image">
                    <img src="{{ asset('images/background.webp') }}?v={{ filemtime(public_path('images/background.webp')) }}" alt="Gallery">
                </div>
            </div>
        </div>
    </section>


    <section id="news" class="news-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Berita Terbaru</h2>
                <p class="section-subtitle" style="font-size:.95rem; color:var(--medium-gray);">Informasi penting dan cerita terkini dari galeri.</p>
            </div>
            @php
                $mainPost = $posts->first();
                $sidebarPosts = $posts->skip(1);
            @endphp
            @if($mainPost)
                <div class="news-grid">
                    <article class="main-news card-shadow">
                        <div class="news-banner">
                            <span class="news-category">{{ optional($mainPost->kategori)->judul ?? 'Ulasan Galeri' }}</span>
                            <h3 class="news-title">{{ $mainPost->judul }}</h3>
                            <div class="news-meta">
                                {{ optional($mainPost->created_at)->format('d M Y') ?? now()->format('d M Y') }} · {{ optional($mainPost->petugas)->username ?? 'Admin' }}
                            </div>
                        </div>
                        <div class="news-content">
                            <p class="news-excerpt">{{ Str::limit($mainPost->isi, 220) }}</p>
                            <a class="read-more" href="{{ route('guest.post.show', $mainPost) }}">Selengkapnya <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </article>

                    <div class="sidebar-news">
                        @forelse($sidebarPosts as $post)
                            <article class="news-item">
                                <h4>{{ $post->judul }}</h4>
                                <div class="news-meta-inline">
                                    <span>{{ optional($post->kategori)->judul ?? 'Umum' }}</span>
                                    <span>{{ optional($post->created_at)->format('d M Y') ?? now()->format('d M Y') }}</span>
                                </div>
                                <p class="news-excerpt" style="margin-bottom:12px;">{{ Str::limit($post->isi, 120) }}</p>
                                <a class="read-more" href="{{ route('guest.post.show', $post) }}">Baca selengkapnya <i class="fas fa-arrow-right"></i></a>
                            </article>
                        @empty
                            <article class="news-item">
                                <p class="mb-0">Belum ada berita tersedia. Kunjungi kembali untuk pembaruan terbaru.</p>
                            </article>
                        @endforelse
                    </div>
                </div>
            @else
                <div class="news-item">
                    <p class="mb-0">Belum ada berita yang dipublikasikan.</p>
                </div>
            @endif
        </div>
    </section>

    <section id="collection" class="collection-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Collection</h2>
            </div>

            <div class="collection-grid">
                @forelse($galleryAlbums ?? [] as $index => $album)
                    @php
                        $albumPhotos = ($album['photos'] ?? collect())->map(function($p) {
                            return [
                                'id' => $p->id,
                                'src' => asset('storage/'.$p->file_foto),
                                'title' => $p->judul_foto,
                                'likes' => $p->likes_count ?? 0,
                                'comments' => $p->comments_count ?? 0,
                            ];
                        })->values();
                    @endphp
                    <article class="collection-card">
                        <div class="collection-media">
                            @if(!empty($album['cover']))
                                <a href="{{ asset('storage/'.$album['cover']) }}"
                                   class="collection-media-link"
                                   target="_blank"
                                   rel="noreferrer"
                                   aria-label="View {{ $album['title'] }} album cover"
                                   data-index="{{ $index }}"
                                   data-title="{{ $album['title'] }}"
                                   data-photos='@json($albumPhotos)'>
                                    <img src="{{ asset('storage/'.$album['cover']) }}" alt="{{ $album['title'] }}">
                                    <span class="collection-tag">
                                        <i class="fas fa-folder-open"></i>
                                        {{ $album['title'] }}
                                    </span>
                                    <span class="collection-badge">{{ $album['count'] }} foto</span>
                                </a>
                            @else
                                <div class="collection-media-link">
                                    <img src="{{ asset('images/achievements.webp') }}?v={{ filemtime(public_path('images/achievements.webp')) }}" alt="Placeholder">
                                    <span class="collection-badge">Coming Soon</span>
                                </div>
                            @endif
                        </div>
                        <div class="collection-details">
                            <h3 class="collection-title">{{ $album['title'] }}</h3>
                            <p class="collection-artist">{{ $album['count'] }} foto dalam kategori ini</p>
                            <div class="collection-footer">
                                <span>{{ $album['description'] }}</span>
                            </div>
                        </div>
                    </article>
                @empty
                    <article class="collection-card">
                        <div class="collection-media">
                            <img src="{{ asset('images/achievements.webp') }}?v={{ filemtime(public_path('images/achievements.webp')) }}" alt="Harvard Collection Placeholder">
                            <span class="collection-badge">Coming Soon</span>
                        </div>
                        <div class="collection-details">
                            <h3 class="collection-title">Belum ada koleksi</h3>
                            <p class="collection-artist">Manajemen Foto</p>
                            <p class="collection-desc">
                                Tambahkan foto terbaru ke galeri agar pengunjung dapat melihat momen-momen berharga mahasiswa dan sekolah.
                            </p>
                            <div class="collection-footer">
                                <span>Update segera</span>
                                <span>{{ now()->format('M d, Y') }}</span>
                            </div>
                        </div>
                    </article>
                @endforelse
            </div>

        </div>
    </section>

    @if(!empty($mapsProfile?->isi))
        @php
            $mapsContent = trim($mapsProfile->isi ?? '');
        @endphp
        <section id="maps" class="news-section" style="padding-top:40px;">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Lokasi Kami</h2>
                </div>
                <div class="card-shadow" style="overflow:hidden; border-radius:16px;">
                    @if(Str::contains($mapsContent, '<iframe'))
                        {!! $mapsContent !!}
                    @elseif(!empty($mapsContent))
                        <iframe
                            src="{{ $mapsContent }}"
                            width="100%"
                            height="450"
                            style="border:0; display:block;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    @endif
                </div>
            </div>
        </section>
    @endif

    <div class="collection-lightbox" id="collectionLightbox">
        <div class="collection-lightbox-content">
            <button class="lightbox-prev" id="lightboxPrev" aria-label="Previous photo">&#8249;</button>
            <button class="lightbox-next" id="lightboxNext" aria-label="Next photo">&#8250;</button>
            <div class="collection-lightbox-controls">
                <button class="lightbox-close" id="lightboxClose" aria-label="Close">&times;</button>
            </div>
            <img src="" alt="" id="lightboxImage">
            <div class="collection-lightbox-title" id="lightboxTitle"></div>

            <div class="collection-lightbox-meta">
                <div class="lightbox-like-row">
                    <button type="button" id="lightboxLikeBtn" class="lightbox-like-btn">
                        <i class="fas fa-heart"></i>
                        <span>Like</span>
                    </button>
                    <span id="lightboxLikeCount" class="lightbox-like-count">0 Likes</span>
                </div>
                <div class="lightbox-comments" id="lightboxComments"></div>
                <div class="lightbox-comment-form-wrapper">
                    <textarea id="lightboxCommentInput" class="lightbox-comment-input" rows="2" placeholder="Tulis komentar..."></textarea>
                    <button type="button" id="lightboxCommentSubmit" class="lightbox-comment-submit">Kirim</button>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <div class="footer-top">
                <div class="footer-about">
                    <div class="footer-logo">HARVARD GALERI SENI</div>
                    <p class="footer-description">
                        Galeri foto resmi yang mendokumentasikan momen terbaik kegiatan sekolah, prestasi siswa, dan kehidupan kampus Harvard.
                    </p>
                </div>

                <div class="footer-column">
                    <h4 class="footer-heading">Navigasi</h4>
                    <ul class="footer-links-list">
                        <li><a href="#home">Beranda</a></li>
                        <li><a href="#categories">Kategori</a></li>
                        <li><a href="#about">Tentang Galeri</a></li>
                        <li><a href="#collection">Koleksi Foto</a></li>
                        <li><a href="#contact">Kontak</a></li>
                    </ul>
                </div>

                <div class="footer-column" id="contact">
                    <h4 class="footer-heading">Kontak & Sosial</h4>
                    <div class="footer-contact">
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Massachusetts Hall, Cambridge, MA 02138, USA</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-phone-alt"></i>
                            <span>+1 (234) 567-8900</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <span>info@harvardgallery.edu</span>
                        </div>
                    </div>
                    <div class="social-links">
                        <a href="#" class="social-link" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                        <a href="#" class="social-link" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                        <a href="#" class="social-link" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="copyright">
                    &copy; 2024 Harvard University Gallery. All rights reserved.
                </div>
                <div class="footer-legal">
                    <a href="#">Kebijakan Privasi</a>
                    <a href="#">Syarat & Ketentuan</a>
                    <a href="#">Kebijakan Cookie</a>
                </div>
            </div>
        </div>

        <!-- Back to top button -->
        <button id="backToTop" class="back-to-top" aria-label="Back to top">
            <i class="fas fa-arrow-up"></i>
        </button>
    </footer>

    <script>
        const collectionLinks = document.querySelectorAll('.collection-media-link');
        const lightbox = document.getElementById('collectionLightbox');
        const lightboxImage = document.getElementById('lightboxImage');
        const lightboxTitle = document.getElementById('lightboxTitle');
        const lightboxClose = document.getElementById('lightboxClose');
        const lightboxPrev = document.getElementById('lightboxPrev');
        const lightboxNext = document.getElementById('lightboxNext');

        const lightboxLikeBtn = document.getElementById('lightboxLikeBtn');
        const lightboxLikeCount = document.getElementById('lightboxLikeCount');
        const lightboxComments = document.getElementById('lightboxComments');
        const lightboxCommentInput = document.getElementById('lightboxCommentInput');
        const lightboxCommentSubmit = document.getElementById('lightboxCommentSubmit');

        const isUserAuthenticated = {{ auth()->guard('user')->check() ? 'true' : 'false' }};
        const csrfToken = '{{ csrf_token() }}';
        const likeUrlTemplate = '{{ route('foto.like', ['foto' => '__ID__']) }}';
        const commentUrlTemplate = '{{ route('foto.comment', ['foto' => '__ID__']) }}';

        let photos = [];
        let currentIndex = 0;
        let currentPhotoId = null;
        let currentPhotoLikes = 0;

        collectionLinks.forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                try {
                    const data = this.getAttribute('data-photos');
                    photos = data ? JSON.parse(data) : [];
                } catch (err) {
                    photos = [];
                }

                if (!photos.length) {
                    photos = [{
                        id: null,
                        src: this.getAttribute('href'),
                        title: this.dataset.title || '',
                        likes: 0,
                        comments: 0,
                    }];
                }

                openLightbox(0);
            });
        });

        function openLightbox(index) {
            if (!photos[index]) return;
            currentIndex = index;
            const photo = photos[index];
            currentPhotoId = photo.id || null;
            currentPhotoLikes = photo.likes || 0;

            lightboxImage.src = photo.src;
            lightboxImage.alt = photo.title || '';
            lightboxTitle.textContent = photo.title || '';

            // Set like count text
            if (lightboxLikeCount) {
                lightboxLikeCount.textContent = `${currentPhotoLikes} Like${currentPhotoLikes === 1 ? '' : 's'}`;
            }

            // Untuk saat ini, komentar tidak di-load dari server, hanya reset area input
            if (lightboxComments) {
                lightboxComments.innerHTML = '';
            }
            if (lightboxCommentInput) {
                lightboxCommentInput.value = '';
            }
            lightbox.classList.add('visible');
        }

        function closeLightbox() {
            lightbox.classList.remove('visible');
        }

        function showPrev() {
            currentIndex = (currentIndex - 1 + photos.length) % photos.length;
            openLightbox(currentIndex);
        }

        function showNext() {
            currentIndex = (currentIndex + 1) % photos.length;
            openLightbox(currentIndex);
        }

        lightboxClose.addEventListener('click', closeLightbox);
        lightboxPrev.addEventListener('click', (e) => { e.stopPropagation(); showPrev(); });
        lightboxNext.addEventListener('click', (e) => { e.stopPropagation(); showNext(); });
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) closeLightbox();
        });

        // Prevent scroll when lightbox is open
        lightbox.addEventListener('wheel', (e) => e.preventDefault());

        // Handle like button
        if (lightboxLikeBtn) {
            lightboxLikeBtn.addEventListener('click', function () {
                if (!currentPhotoId) return;

                if (!isUserAuthenticated) {
                    window.location.href = '{{ route('user.login') }}';
                    return;
                }

                const url = likeUrlTemplate.replace('__ID__', currentPhotoId);

                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({}),
                })
                    .then(res => res.ok ? res.json() : Promise.reject())
                    .then(data => {
                        if (data && typeof data.likes !== 'undefined') {
                            currentPhotoLikes = data.likes;
                            if (lightboxLikeCount) {
                                lightboxLikeCount.textContent = `${currentPhotoLikes} Like${currentPhotoLikes === 1 ? '' : 's'}`;
                            }
                        }
                    })
                    .catch(() => {
                        // optional: tampilkan error sederhana
                    });
            });
        }

        // Handle comment submit
        if (lightboxCommentSubmit) {
            lightboxCommentSubmit.addEventListener('click', function () {
                if (!currentPhotoId) return;

                const text = (lightboxCommentInput?.value || '').trim();
                if (!text) return;

                if (!isUserAuthenticated) {
                    window.location.href = '{{ route('user.login') }}';
                    return;
                }

                const url = commentUrlTemplate.replace('__ID__', currentPhotoId);

                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ comment_text: text }),
                })
                    .then(res => res.ok ? res.json() : Promise.reject())
                    .then(data => {
                        if (lightboxCommentInput) {
                            lightboxCommentInput.value = '';
                        }
                        if (lightboxComments) {
                            const div = document.createElement('div');
                            div.className = 'lightbox-comment-item';
                            div.textContent = text;
                            lightboxComments.prepend(div);
                        }
                    })
                    .catch(() => {
                        // optional: tampilkan error sederhana
                    });
            });
        }

        const navbar = document.getElementById('navbar');
        const mobileMenu = document.getElementById('mobileMenu');
        const navMenu = document.getElementById('navMenu');
        const backToTopBtn = document.getElementById('backToTop');

        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            // Navbar scroll effect
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }

            // Back to top button
            if (window.pageYOffset > 300) {
                backToTopBtn.classList.add('visible');
            } else {
                backToTopBtn.classList.remove('visible');
            }
        });

        // Mobile menu toggle
        mobileMenu.addEventListener('click', () => {
            mobileMenu.classList.toggle('active');
            navMenu.classList.toggle('active');
        });

        // Back to top button
        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });

                    // Close mobile menu if open
                    if (navMenu.classList.contains('active')) {
                        mobileMenu.classList.remove('active');
                        navMenu.classList.remove('active');
                    }
                }
            });
        });
    </script>
</body>
</html>
