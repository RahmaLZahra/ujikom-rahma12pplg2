@php use Illuminate\Support\Str; @endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->judul }} | Harvard Gallery</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        :root {
            --harvard-crimson: #A41E22;
            --harvard-dark: #1a1a1a;
            --harvard-light: #f4f4f4;
            --border-radius: 16px;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: #fff;
            color: var(--harvard-dark);
        }
        .hero {
            position: relative;
            padding: 120px 0 60px;
            background: linear-gradient(180deg, rgba(0,0,0,0.6), rgba(0,0,0,0)) , url('{{ asset('images/background 2.webp') }}?v={{ filemtime(public_path('images/background 2.webp')) }}') center/cover;
            color: #fff;
            text-align: center;
        }
        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            margin-bottom: 0.5rem;
        }
        .hero .meta {
            display: flex;
            justify-content: center;
            gap: 1.2rem;
            font-size: 0.95rem;
            letter-spacing: 0.2px;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 40px 24px 80px;
        }
        .post-card {
            background: #fff;
            border-radius: var(--border-radius);
            box-shadow: 0 25px 60px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .post-card .post-body {
            padding: 40px;
            display: flex;
            flex-direction: column;
            gap: 24px;
        }
        .post-card img {
            width: 100%;
            height: 380px;
            object-fit: cover;
        }
        .post-card h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.4rem;
            margin: 0;
        }
        .post-card .lead {
            color: #6c757d;
            font-size: 1rem;
            line-height: 1.8;
        }
        .post-card .content {
            font-size: 1rem;
            line-height: 1.8;
            color: #222;
            white-space: pre-line;
        }
        .post-card .tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .post-card .tag {
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(164, 30, 34, 0.12);
            color: var(--harvard-crimson);
            font-size: 0.85rem;
            font-weight: 600;
        }
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--harvard-crimson);
            font-weight: 600;
            text-decoration: none;
            margin-bottom: 20px;
        }
        @media (max-width: 768px) {
            .post-card .post-body {
                padding: 30px;
            }
            .hero h1 { font-size: 2.4rem; }
        }
    </style>
</head>
<body>
    <section class="hero">
        <h1>Berita Terbaru</h1>
        <p class="meta">
            <span><i class="fas fa-newspaper"></i> {{ optional($post->kategori)->judul ?? 'Pengumuman' }}</span>
            <span><i class="fas fa-calendar-days"></i> {{ optional($post->created_at)->format('d M Y') }}</span>
            <span><i class="fas fa-user"></i> {{ optional($post->petugas)->username ?? optional($post->petugas)->email ?? 'Admin' }}</span>
        </p>
    </section>

    <div class="container">
        <a href="{{ route('homepage') }}" class="back-link"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
        <article class="post-card">
            <img src="{{ asset('images/background.webp') }}" alt="Berita {{ $post->judul }}">
            <div class="post-body">
                <div class="tags">
                    <span class="tag">{{ $post->status === App\Models\Post::STATUS_PUBLISHED ? 'Terkini' : 'Draft' }}</span>
                    <span class="tag">{{ optional($post->kategori)->judul ?? 'Tanpa kategori' }}</span>
                </div>
                <h2>{{ $post->judul }}</h2>
                <p class="lead">{{ Str::limit($post->isi, 150) }}</p>
                <div class="content">{!! nl2br(e($post->isi)) !!}</div>
            </div>
        </article>
    </div>
</body>
</html>
