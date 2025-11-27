<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $category['title'] }} - Harvard Gallery</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body { 
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: #0a0a0a;
            color: #f5f5f5;
            line-height: 1.6;
        }

        /* Navbar dengan gaya Harvard */
        .navbar {
            display: none;
        }

        .navbar.scrolled {
            background: rgba(10, 10, 10, 0.98);
            box-shadow: 0 4px 30px rgba(165, 28, 48, 0.1);
            border-bottom: 1px solid rgba(165, 28, 48, 0.2);
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-text {
            color: #A51C30;
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-shadow: 0 2px 10px rgba(165, 28, 48, 0.3);
        }

        .nav-menu {
            display: flex;
            gap: 45px;
            align-items: center;
        }

        .nav-link {
            color: #e5e5e5;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #A51C30;
            transition: width 0.3s ease;
        }

        .nav-link:hover {
            color: #A51C30;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .social-icons {
            display: flex;
            gap: 15px;
        }

        .social-icon {
            width: 38px;
            height: 38px;
            border: 1.5px solid rgba(165, 28, 48, 0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #e5e5e5;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .social-icon:hover {
            background: #A51C30;
            border-color: #A51C30;
            color: #ffffff;
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(165, 28, 48, 0.4);
        }

        .mobile-menu {
            display: none;
            flex-direction: column;
            cursor: pointer;
        }

        .mobile-menu span {
            width: 25px;
            height: 2px;
            background: #A51C30;
            margin: 4px 0;
            transition: 0.3s;
            border-radius: 2px;
        }

        /* Hero Section tanpa gradient, hanya overlay polos */
        .hero {
            position: relative;
            padding: 180px 20px 140px;
            min-height: 75vh;
            display: flex;
            align-items: center;
            overflow: hidden;
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
        }

        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            z-index: 1;
        }

        .hero-campus-life {
            background-image: url('{{ asset('images/Haravard.jpg') }}');
        }

        .hero-atlentic {
            background-image: url('{{ asset('images/atlentic.webp') }}');
        }

        .hero-achievements {
            background-image: url('{{ asset('images/achievements.webp') }}');
        }

        .hero-inner {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 3;
            text-align: center;
        }

        .breadcrumb {
            font-size: 0.85rem;
            margin-bottom: 20px;
            opacity: 0.9;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-weight: 600;
            color: #ffffff;
        }

        .breadcrumb a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .breadcrumb a:hover {
            color: #ffffff;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 4rem;
            margin: 0 0 25px;
            letter-spacing: -1px;
            font-weight: 700;
            color: #ffffff;
            text-shadow: 0 4px 30px rgba(0, 0, 0, 0.5);
            line-height: 1.1;
        }

        .subtitle {
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto;
            opacity: 0.95;
            color: #ffffff;
            font-weight: 300;
            line-height: 1.8;
        }

        /* Content Section tanpa gradient */
        .page-wrap {
            background: #0a0a0a;
            padding: 80px 0 100px;
            position: relative;
        }

        .page-wrap::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background-color: rgba(165, 28, 48, 0.5);
        }

        .page {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 40px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem;
            font-weight: 700;
            color: #ffffff;
            margin: 0 0 15px;
            letter-spacing: -0.5px;
        }

        .section-subtitle {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.7);
            margin: 0 0 50px;
            line-height: 1.7;
            font-weight: 300;
        }

        .section-label {
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #A51C30;
            margin-bottom: 30px;
            display: inline-block;
            padding: 8px 20px;
            background: rgba(165, 28, 48, 0.1);
            border-radius: 30px;
            border: 1px solid rgba(165, 28, 48, 0.2);
        }

        .two-column {
            display: grid;
            grid-template-columns: 1.6fr 1fr;
            gap: 60px;
            align-items: flex-start;
            margin-bottom: 40px;
        }

        .description {
            color: rgba(255, 255, 255, 0.85);
            line-height: 1.9;
            font-size: 1.05rem;
            font-weight: 300;
        }

        .description p {
            margin-bottom: 25px;
        }

        .description h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            margin: 35px 0 15px;
            color: #A51C30;
            font-weight: 600;
        }

        .description ul {
            margin: 0 0 25px 0;
            padding-left: 0;
            list-style: none;
        }

        .description ul li {
            margin-bottom: 15px;
            padding-left: 30px;
            position: relative;
            color: rgba(255, 255, 255, 0.8);
        }

        .description ul li::before {
            content: '→';
            position: absolute;
            left: 0;
            color: #A51C30;
            font-weight: 700;
        }

        .description strong {
            color: #A51C30;
            font-weight: 600;
        }

        .side-column {
            position: sticky;
            top: 120px;
        }

        .highlight-box {
            padding: 40px;
            border-radius: 20px;
            background: rgba(165, 28, 48, 0.05);
            border: 1px solid rgba(165, 28, 48, 0.2);
            box-shadow: 0 10px 40px rgba(165, 28, 48, 0.1);
            backdrop-filter: blur(10px);
        }

        .highlight-box h3 {
            font-family: 'Playfair Display', serif;
            margin: 0 0 25px;
            font-size: 1.5rem;
            font-weight: 600;
            color: #ffffff;
        }

        .highlight-list {
            margin: 0;
            padding-left: 0;
            list-style: none;
        }

        .highlight-list li {
            margin-bottom: 18px;
            padding-left: 30px;
            position: relative;
            color: rgba(255, 255, 255, 0.85);
            font-size: 0.95rem;
            line-height: 1.7;
        }

        .highlight-list li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: #A51C30;
            font-weight: 700;
            font-size: 1.2rem;
        }

        .divider {
            height: 1px;
            background-color: rgba(165, 28, 48, 0.3);
            margin: 60px 0 40px;
        }

        /* Photo Grid dengan efek hover premium */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 24px;
            margin-top: 30px;
        }

        /* Khusus grid di samping teks dalam two-column */
        .two-column .grid {
            margin-top: 24px;
        }

        .guest-photo-card {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid rgba(165, 28, 48, 0.15);
            padding: 0;
            display: block;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .guest-photo-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, 
                rgba(165, 28, 48, 0.2) 0%, 
                transparent 100%);
            opacity: 0;
            transition: opacity 0.4s ease;
            z-index: 1;
        }

        .guest-photo-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 50px rgba(165, 28, 48, 0.3);
            border-color: rgba(165, 28, 48, 0.4);
        }

        .guest-photo-card:hover::before {
            opacity: 1;
        }

        .guest-photo-image-wrapper {
            position: relative;
            padding-top: 66.67%; /* 3:2 ratio */
            overflow: hidden;
            background: #1a1a1a;
        }

        .guest-photo-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .guest-photo-card:hover .guest-photo-image {
            transform: scale(1.1);
        }

        /* Modal dengan desain cinematic */
        .photo-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.95);
            backdrop-filter: blur(20px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 20px;
            animation: fadeIn 0.3s ease;
        }

        .photo-modal-backdrop.active {
            display: flex;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .photo-modal-inner {
            max-width: 90vw;
            max-height: 90vh;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 30px 90px rgba(165, 28, 48, 0.4);
            background: #000;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid rgba(165, 28, 48, 0.3);
            animation: zoomIn 0.3s ease;
        }

        @keyframes zoomIn {
            from {
                transform: scale(0.9);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .photo-modal-inner img {
            display: block;
            width: auto;
            height: auto;
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .modal-close {
            position: absolute;
            top: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(165, 28, 48, 0.9);
            border: 2px solid rgba(255, 255, 255, 0.2);
            color: #ffffff;
            font-size: 24px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            z-index: 1001;
        }

        .modal-close:hover {
            background: #A51C30;
            transform: rotate(90deg);
            box-shadow: 0 5px 20px rgba(165, 28, 48, 0.5);
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-top: 50px;
            color: #A51C30;
            text-decoration: none;
            font-size: 1rem;
            font-weight: 600;
            padding: 15px 30px;
            border: 2px solid rgba(165, 28, 48, 0.3);
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .back-link:hover {
            background: rgba(165, 28, 48, 0.1);
            border-color: #A51C30;
            transform: translateX(-5px);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .nav-menu {
                display: none;
                flex-direction: column;
                position: absolute;
                top: 72px;
                left: 0;
                width: 100%;
                background: rgba(10, 10, 10, 0.98);
                box-shadow: 0 5px 30px rgba(165, 28, 48, 0.2);
                padding: 30px 20px;
                gap: 20px;
            }

            .nav-menu.active {
                display: flex;
            }

            .nav-link {
                padding: 15px 0;
                border-bottom: 1px solid rgba(165, 28, 48, 0.1);
                text-align: center;
            }

            .social-icons {
                display: none;
            }

            .mobile-menu {
                display: flex;
            }

            h1 {
                font-size: 2.5rem;
            }

            .hero {
                padding: 140px 20px 100px;
                min-height: 60vh;
            }

            .two-column {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .page {
                padding: 0 20px;
            }

            .section-title {
                font-size: 2rem;
            }

            .grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .side-column {
                position: static;
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 2rem;
            }

            .subtitle {
                font-size: 1rem;
            }

            .nav-container {
                padding: 15px 20px;
            }

            .modal-close {
                top: 15px;
                right: 15px;
                width: 40px;
                height: 40px;
                font-size: 20px;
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
                <a href="{{ route('homepage') }}#home" class="nav-link">Home</a>
                <a href="{{ route('homepage') }}#categories" class="nav-link">Categories</a>
                <a href="{{ route('homepage') }}#about" class="nav-link">About</a>
                <a href="{{ route('homepage') }}#news" class="nav-link">News</a>
                <a href="{{ route('homepage') }}#collection" class="nav-link">Collection</a>
                <a href="{{ route('homepage') }}#contact" class="nav-link">Contact</a>
            </div>
            <div class="social-icons">
                <a href="#" class="social-icon"><i class="fab fa-tiktok"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
            </div>
            <div class="mobile-menu" id="mobileMenu">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <section class="hero hero-{{ $slug }}">
        <div class="hero-inner">
            <div class="breadcrumb">
                <a href="{{ route('homepage') }}">Home</a> / <span>{{ $category['title'] }}</span>
            </div>
            @if($slug === 'campus-life')
                <h1>Campus Life at Harvard</h1>
                <p class="subtitle">Experience the vibrant academic atmosphere, daily activities, and rich community interactions that define life at Harvard University</p>
            @elseif($slug === 'atlentic')
                <h1>Harvard Crimson Athletics</h1>
                <p class="subtitle">Discover Harvard's comprehensive athletic programs, from varsity teams to club sports and state-of-the-art training facilities</p>
            @elseif($slug === 'achievements')
                <h1>Harvard's Legacy of Excellence</h1>
                <p class="subtitle">Explore the remarkable achievements and global impact of one of the world's most prestigious institutions</p>
            @else
                <h1>{{ $category['title'] }}</h1>
                <p class="subtitle">{{ $category['description'] }}</p>
            @endif
        </div>
    </section>

    <div class="page-wrap">
        <main class="page">
            @if($slug === 'campus-life')
                <h2 class="section-title">Campus Life at Harvard</h2>
                <p class="section-subtitle">Gambaran singkat tentang suasana kehidupan kampus, aktivitas belajar, dan interaksi komunitas akademik.</p>
            @elseif($slug === 'atlentic')
                <h2 class="section-title">Harvard Crimson Athletics</h2>
                <p class="section-subtitle">Ringkasan program atletik Harvard, dari tim universitas hingga olahraga klub dan fasilitas latihan modern.</p>
            @else
                <h2 class="section-title">{{ $category['title'] }}</h2>
                <p class="section-subtitle">Informasi singkat mengenai koleksi dan momen penting dalam kategori ini.</p>
            @endif
            
            <div class="section-label">Category Overview</div>
            
            <div class="two-column">
                @if($slug === 'campus-life')
                    <div class="description">
                        <p>
                            Kampus Harvard University terdiri dari tiga lokasi utama: kampus bersejarah di Cambridge (terpusat di Harvard Yard),
                            kampus yang lebih baru di Allston, Boston, dan kampus medis di Longwood Medical Area, Boston. Kampus utama di Cambridge
                            memiliki arsitektur bata merah yang khas, pusat bersejarah di Harvard Yard, serta banyak ruang hijau dan perpustakaan.
                            Area sekitarnya di Harvard Square dipenuhi dengan toko, restoran, dan kafe yang mendukung kehidupan mahasiswa.
                        </p>

                        <h3>Lokasi dan fitur utama</h3>
                        <ul>
                            <li><strong>Kampus Cambridge:</strong> kampus utama yang bersejarah, tempat sebagian besar mahasiswa baru tinggal dan mengikuti perkuliahan, berpusat di sekitar Harvard Yard dengan arsitektur bata merah ikonik dan banyak ruang terbuka.</li>
                            <li><strong>Kampus Allston:</strong> area pengembangan baru di seberang Sungai Charles yang menampung berbagai fasilitas riset, olahraga, dan ruang belajar modern.</li>
                            <li><strong>Kampus Medis di Longwood:</strong> terletak di Longwood Medical Area, Boston, menjadi pusat kegiatan fakultas kedokteran dan riset kesehatan.</li>
                        </ul>

                        <h3>Fasilitas</h3>
                        <ul>
                            <li><strong>Perpustakaan:</strong> jaringan perpustakaan Harvard merupakan salah satu yang terbesar di dunia dengan lebih dari 20 juta koleksi.</li>
                            <li><strong>Museum:</strong> berbagai museum seni dan sains yang terbuka untuk mahasiswa dan pengunjung.</li>
                            <li><strong>Ruang belajar & pusat kegiatan:</strong> gedung fakultas, auditorium, Science Center, Gutman Library, serta ruang ibadah atau meditasi di berbagai fakultas.</li>
                        </ul>

                        <h3>Lingkungan dan aksesibilitas</h3>
                        <ul>
                            <li><strong>Harvard Square:</strong> kawasan di sekitar kampus utama yang dipenuhi toko, restoran internasional, kafe, dan teater.</li>
                            <li><strong>Transportasi:</strong> terhubung dengan baik melalui transportasi umum ke berbagai area di Boston sehingga memudahkan akses ke museum, kawasan bersejarah, dan tepi laut.</li>
                            <li><strong>Aksesibilitas kampus:</strong> gedung-gedung dirancang untuk ramah disabilitas dan inklusif bagi seluruh mahasiswa.</li>
                        </ul>

                        <p>
                            Meskipun banyak bangunan bersejarah, Harvard terus berinovasi dengan penambahan fasilitas modern seperti pusat sains, auditorium,
                            dan ruang belajar fleksibel. Sebagai universitas riset, kampus ini dinamis dengan aktivitas akademik dan komunitas mahasiswa
                            pascasarjana yang sangat aktif.
                        </p>
                    </div>
                @elseif($slug === 'atlentic')
                    <div class="description">
                        <p>
                            Program atletik Harvard University yang dikenal dengan nama tim <strong>Harvard Crimson</strong> merupakan salah satu program
                            Divisi I NCAA yang paling komprehensif. Universitas ini menawarkan banyak tim universitas (varsity) di berbagai cabang olahraga,
                            dengan dukungan fasilitas latihan dan kompetisi yang lengkap di Harvard Athletic Complex.
                        </p>

                        <h3>Deskripsi umum</h3>
                        <ul>
                            <li><strong>Partisipasi tinggi:</strong> hampir 80% mahasiswa terlibat dalam kegiatan atletik, mulai dari tim universitas hingga olahraga rekreasi.</li>
                            <li><strong>Divisi I NCAA:</strong> seluruh tim varsity berkompetisi di tingkat Divisi I dan menjadi bagian dari konferensi Ivy League.</li>
                            <li><strong>Fokus pada pendidikan:</strong> atlet didorong untuk menyeimbangkan prestasi olahraga dengan tanggung jawab akademik dan menjunjung standar integritas yang tinggi.</li>
                            <li><strong>Tanpa beasiswa atletik:</strong> sesuai kebijakan Ivy League, penerimaan atlet mengikuti proses seleksi akademik yang ketat.</li>
                        </ul>

                        <h3>Jenis program atletik</h3>
                        <ul>
                            <li><strong>Tim universitas (varsity):</strong> mencakup berbagai cabang seperti sepak bola Amerika, basket, dayung, renang, tenis, atletik, hoki es, rugby, dan banyak lagi.</li>
                            <li><strong>Olahraga klub:</strong> menawarkan kompetisi yang lebih santai namun tetap serius, misalnya panahan, bulu tangkis, atau Ultimate Frisbee.</li>
                            <li><strong>Olahraga intramural:</strong> kompetisi internal antar asrama (House) yang mendorong kebersamaan dan partisipasi santai.</li>
                            <li><strong>Kebugaran rekreasi:</strong> akses ke gym, kolam renang, dan lapangan olahraga untuk digunakan secara mandiri.</li>
                        </ul>

                        <h3>Fasilitas</h3>
                        <p>
                            Harvard Athletic Complex mencakup <strong>Harvard Stadium</strong> yang bersejarah, beberapa gimnasium (seperti Malkin Athletic Center dan
                            Hemenway Gymnasium), kolam renang, serta lapangan untuk berbagai jenis olahraga. Fasilitas ini mendukung latihan harian,
                            pertandingan resmi, dan kegiatan kebugaran bagi seluruh komunitas kampus.
                        </p>
                    </div>
                @elseif($slug === 'achievements')
                    <div class="description">
                        <p>
                            Universitas Harvard adalah institusi pendidikan tinggi tertua di Amerika Serikat, didirikan pada tahun 1636, dan secara luas
                            dianggap sebagai salah satu universitas paling bergengsi dan berpengaruh di dunia.
                        </p>

                        <h3>Pencapaian dan Pengaruh Utama</h3>
                        <ul>
                            <li><strong>Menghasilkan pemimpin dunia:</strong> alumni Harvard meliputi 8 Presiden AS, beberapa kepala negara asing, ratusan miliarder, dan banyak pemenang penghargaan bergengsi seperti Hadiah Nobel, Penghargaan Pulitzer, dan Medali Olimpiade.</li>
                            <li><strong>Inovasi penelitian:</strong> para peneliti dan fakultas Harvard secara konsisten memberikan kontribusi inovatif di berbagai disiplin ilmu, termasuk kedokteran, genetika, kecerdasan buatan, dan energi terbarukan.</li>
                            <li><strong>Terobosan medis:</strong> tim di Harvard Medical School melakukan transplantasi organ manusia pertama yang sukses pada tahun 1954, yang membuka era transplantasi organ modern.</li>
                            <li><strong>Pendidikan bisnis:</strong> menciptakan program Master of Business Administration (MBA) pertama di dunia pada tahun 1908.</li>
                            <li><strong>Peringkat global:</strong> secara konsisten menempati peringkat teratas di antara universitas terbaik di dunia dalam berbagai metrik dan pemeringkatan.</li>
                            <li><strong>Dampak budaya:</strong> anggota fakultas Harvard juga terlibat dalam inisiatif budaya yang signifikan, termasuk peran kunci dalam pembentukan acara televisi anak-anak "Sesame Street".</li>
                        </ul>

                        <p>
                            Secara keseluruhan, Harvard adalah institusi yang mendefinisikan keunggulan dalam pendidikan tinggi dan penelitian, dengan dampak
                            yang mendalam pada sejarah Amerika dan global.
                        </p>
                    </div>
                @else
                    <div class="description">
                        <p>{{ $category['description'] }}</p>
                    </div>
                @endif

                <div>
                    <div class="highlight-box">
                        <h3>What you will discover</h3>
                        <ul class="highlight-list">
                            @if($slug === 'atlentic')
                                <li>Gambaran bagaimana mahasiswa menyeimbangkan prestasi akademik dengan komitmen olahraga.</li>
                                <li>Berbagai jalur partisipasi atletik: tim universitas, olahraga klub, intramural, dan kebugaran rekreasi.</li>
                                <li>Fasilitas latihan dan stadion yang digunakan untuk latihan harian dan pertandingan besar.</li>
                            @elseif($slug === 'achievements')
                                <li>Rangkaian pencapaian historis Harvard dalam pendidikan, riset, dan kepemimpinan global.</li>
                                <li>Pengaruh alumni dan fakultas dalam berbagai bidang, mulai dari politik, bisnis, hingga budaya populer.</li>
                                <li>Momen-momen penting yang membentuk reputasi Harvard sebagai institusi kelas dunia.</li>
                            @else
                                <li>Suasana belajar dan kegiatan harian di lingkungan sekolah.</li>
                                <li>Interaksi antara siswa, guru, dan komunitas kampus.</li>
                                <li>Momen-momen spesial yang menjadi kenangan bagi warga sekolah.</li>
                            @endif
                        </ul>
                    </div>

                    <div class="divider"></div>

                    <div class="section-label">Photo Collection</div>
                    <div class="grid">
                        @foreach($category['images'] as $img)
                            @php
                                $src = \Illuminate\Support\Str::startsWith($img, 'http') ? $img : asset($img);
                            @endphp
                            <button type="button" class="guest-photo-card" data-photo-src="{{ $src }}">
                                <div class="guest-photo-image-wrapper">
                                    <img src="{{ $src }}" alt="{{ $category['title'] }} image" class="guest-photo-image">
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <a href="{{ route('homepage') }}" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
        </main>
    </div>

    <!-- Modal untuk preview foto -->
    <div class="photo-modal-backdrop" id="photoModal">
        <button class="modal-close" id="modalClose">×</button>
        <div class="photo-modal-inner">
            <img src="" alt="Preview photo" id="photoModalImage">
        </div>
    </div>

    <script>
        const navbar = document.getElementById('navbar');
        const mobileMenu = document.getElementById('mobileMenu');
        const navMenu = document.getElementById('navMenu');

        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Mobile menu toggle
        mobileMenu.addEventListener('click', () => {
            mobileMenu.classList.toggle('active');
            navMenu.classList.toggle('active');
        });

        // Modal preview foto
        const photoModal = document.getElementById('photoModal');
        const photoModalImage = document.getElementById('photoModalImage');
        const modalClose = document.getElementById('modalClose');

        // Open modal
        document.querySelectorAll('.guest-photo-card[data-photo-src]').forEach((card) => {
            card.addEventListener('click', () => {
                const src = card.getAttribute('data-photo-src');
                photoModalImage.src = src;
                photoModal.classList.add('active');
                document.body.style.overflow = 'hidden';
            });
        });

        // Close modal
        function closeModal() {
            photoModal.classList.remove('active');
            photoModalImage.src = '';
            document.body.style.overflow = 'auto';
        }

        modalClose.addEventListener('click', (e) => {
            e.stopPropagation();
            closeModal();
        });

        photoModal.addEventListener('click', (e) => {
            if (e.target === photoModal) {
                closeModal();
            }
        });

        // Close modal with ESC key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && photoModal.classList.contains('active')) {
                closeModal();
            }
        });
    </script>
</body>
</html>